import sys
import psycopg2
from PyQt5.QtWidgets import QDialog, QApplication, QMessageBox, QHeaderView
from PyQt5 import QtWidgets
from PyQt5.uic import loadUi
from datetime import datetime
from PyQt5.QtGui import QStandardItemModel, QStandardItem


def create_db_connection():
    try:
        conn = psycopg2.connect("postgresql://postgres.ejuajxhkwzgugkihkvhi:saveandsmile@aws-0-ap-southeast-1.pooler.supabase.com:6543/postgres")
        print("Connected to the database successfully.")
        return conn
    except Exception as e:
        print(f"Error connecting to database: {e}")
        return None


class AppController:
    def __init__(self, widget_stack):
        self.widget = widget_stack
        self.db_conn = create_db_connection()
        self.login = login(self)
        self.home = home_page(self)
        self.walk_in = walk_in(self)
        self.new_patient = new_patient_form(self)
        self.existing_patient = existing_patient_form(self)
        self.appointment = appointment_request(self)

        self.widget.addWidget(self.login)
        self.widget.addWidget(self.home)
        self.widget.addWidget(self.walk_in)
        self.widget.addWidget(self.new_patient)
        self.widget.addWidget(self.existing_patient)
        self.widget.addWidget(self.appointment)

        self.widget.setCurrentWidget(self.login)

    def navigate(self, target):
        page_map = {
            "login": self.login,
            "home": self.home,
            "walk_in": self.walk_in,
            "new_patient": self.new_patient,
            "existing_patient": self.existing_patient,
            "appointment": self.appointment
        }
        self.widget.setCurrentWidget(page_map[target])


class login(QDialog):
    def __init__(self, controller):
        super().__init__()
        self.controller = controller
        loadUi("save-and-smile-desktop/login.ui", self)
        self.login_button.clicked.connect(self.loginfunction)
        self.password.setEchoMode(QtWidgets.QLineEdit.Password)

    def loginfunction(self):
        username = self.username.text()
        password = self.password.text()

        if self.controller.db_conn:
            if self.verify_login(self.controller.db_conn, username, password):
                self.controller.navigate("home")
            else:
                self.show_error_message()
        else:
            self.show_error_message()

    def verify_login(self, conn, username, password):
        try:
            cursor = conn.cursor()
            cursor.execute("SELECT * FROM ADMIN WHERE USERNAME = %s AND PASSWORD = %s", (username, password))
            user = cursor.fetchone()
            cursor.close()
            return user is not None
        except Exception as e:
            print(f"Error verifying login: {e}")
            return False

    def show_error_message(self):
        error_msg = QMessageBox()
        error_msg.setIcon(QMessageBox.Critical)
        error_msg.setText("Invalid credentials!")
        error_msg.setWindowTitle("Login Error")
        error_msg.exec_()


class home_page(QDialog):
    def __init__(self, controller):
        super().__init__()
        self.controller = controller
        loadUi("save-and-smile-desktop/home_page.ui", self)
        self.walk_in_button.clicked.connect(lambda: self.controller.navigate("walk_in"))
        self.appointment_request_button.clicked.connect(lambda: self.controller.navigate("appointment"))


class walk_in(QDialog):
    def __init__(self, controller):
        super().__init__()
        self.controller = controller
        loadUi("save-and-smile-desktop/new_or_existing.ui", self)
        self.go_back_button.clicked.connect(lambda: self.controller.navigate("home"))
        self.new_patient_button.clicked.connect(lambda: self.controller.navigate("new_patient"))
        self.existing_patient_button.clicked.connect(lambda: self.controller.navigate("existing_patient"))


class new_patient_form(QDialog):
    def __init__(self, controller):
        super().__init__()
        self.controller = controller
        loadUi("save-and-smile-desktop/new_patient_form.ui", self)
        self.go_back_button.clicked.connect(lambda: self.controller.navigate("walk_in"))
        self.submit_button.clicked.connect(self.submit_patient)

    def submit_patient(self):
        try:
            cursor = self.controller.db_conn.cursor()

            first_name = self.first_name.text().lower()
            last_name = self.last_name.text().lower()
            middle_name = self.middle_name.text().lower()
            address = self.address.text().lower()
            occupation = self.occupation.text().lower()
            date_of_birth = self.date_of_birth.text() 
            contact_number = self.contact_number.text()
            office_address = self.office_address.text().lower()
            email = self.email.text().lower()
            emergency_cont_num = self.emergency_cont_num.text()

            try:
                date_of_birth = datetime.strptime(self.date_of_birth.text(), "%d/%m/%Y").date()
            except ValueError:
                QMessageBox.warning(self, "Invalid Date", "Please enter the date as DD/MM/YYYY.")
                return

            # This is where we use the cursor to execute the SQL query
            cursor.execute("""
                INSERT INTO patient (
                    "pat_fname", "pat_lname", "pat_mname", "pat_address", 
                    "pat_occupation", "pat_dob", "pat_contact", 
                    "pat_email", "pat_off_add", "pat_emer_cont"
                )
                VALUES (%s, %s, %s, %s, %s, %s, %s, %s, %s, %s)
            """, (
                first_name, last_name, middle_name, address, occupation,
                date_of_birth, contact_number, email, office_address, emergency_cont_num
            ))

            self.controller.db_conn.commit()  # Commit the transaction
            cursor.close()  # Close the cursor
            QMessageBox.information(self, "Success", "Patient added successfully!")

        except Exception as e:
            self.controller.db_conn.rollback()
            QMessageBox.critical(self, "Error", f"Failed to add patient:\n{e}")

class existing_patient_form(QDialog):
    def __init__(self, controller):
        super().__init__()
        self.controller = controller
        loadUi("save-and-smile-desktop/existing_patient_form.ui", self)
        self.go_back_button.clicked.connect(lambda: self.controller.navigate("walk_in"))


class appointment_request(QDialog):
    def __init__(self, controller):
        super().__init__()
        self.controller = controller
        loadUi("save-and-smile-desktop/appointment_request.ui", self)
        self.load_appointments()
        self.confirm_button.clicked.connect(self.confirm_appointment)

    def load_appointments(self):
        try:
            cursor = self.controller.db_conn.cursor()
            cursor.execute("SELECT appointment_id, first_name, last_name, email, contact, appointment_date, services_availed, status FROM appointment ORDER BY appointment_date DESC")
            appointments = cursor.fetchall()

            model = QStandardItemModel()
            model.setHorizontalHeaderLabels(["ID", "FIRST NAME", "LAST NAME", "EMAIL", "CONTACT", "DATE", "SERVICES", "STATUS"])

            for row in appointments:
                items = [QStandardItem(str(field)) for field in row]
                model.appendRow(items)

            self.appointment_list_view.setModel(model)
            header = self.appointment_list_view.horizontalHeader()
            header.setSectionResizeMode(QHeaderView.Stretch)
            cursor.close()
        except Exception as e:
            QMessageBox.critical(self, "Error", f"Failed to load appointments: \n{e}")

    def confirm_appointment(self):
        selected = self.appointment_list_view.selectionModel().selectedRows()
        if not selected:
            QMessageBox.warning(self, "No Selection", "Please select a row first.")
            return

        index = selected[0]
        appointment_id = int(index.sibling(index.row(), 0).data())

        try:
            cursor = self.controller.db_conn.cursor()
            cursor.execute("UPDATE appointment SET status = 'approved' WHERE appointment_id = %s", (appointment_id,))
            self.controller.db_conn.commit()
            cursor.close()

            QMessageBox.information(self, "Success", f"Appointment {appointment_id} confirmed!")
            self.load_appointments()
        except Exception as e:
            QMessageBox.critical(self, "Error", f"Failed to confirm appointment:\n{e}")


if __name__ == '__main__':
    app = QApplication(sys.argv)
    widget = QtWidgets.QStackedWidget()
    controller = AppController(widget)
    widget.setFixedWidth(1000)
    widget.setFixedHeight(600)
    widget.show()
    sys.exit(app.exec_())

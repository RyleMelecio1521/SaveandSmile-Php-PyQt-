import sys
import psycopg2
from PyQt5.QtWidgets import QDialog, QApplication, QMessageBox, QHeaderView
from PyQt5 import QtWidgets
from PyQt5.uic import loadUi
from datetime import datetime
from PyQt5.QtGui import QStandardItemModel, QStandardItem

def create_db_connection():
    try:
        conn = psycopg2.connect("postgresql://postgres.mlwsqopgxpkqcisbpbhx:Tirolpanot@aws-0-ap-southeast-1.pooler.supabase.com:6543/postgres")
        print("Connected to the database successfully.")
        return conn
    except Exception as e:
        print(f"Error connecting to database: {e}")
        return None

db_conn = create_db_connection()

class login(QDialog):
    def __init__(self):
        super(login, self).__init__()
        loadUi("save-and-smile-desktop/login.ui", self)
        self.login_button.clicked.connect(self.loginfunction)
        self.password.setEchoMode(QtWidgets.QLineEdit.Password)
    
    def loginfunction(self):
        username = self.username.text()
        password = self.password.text()
      
        global db_conn

        if db_conn:
            if self.verify_login(db_conn, username, password):
                print(f"Successfully logged in with username: {username} || password: {password}")
                self.go_to_homepage()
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
    
    def go_to_homepage(self):
        home_page_window = home_page()
        widget.addWidget(home_page_window)
        widget.setCurrentIndex(widget.currentIndex() + 1)

    def show_error_message(self):
        error_msg = QMessageBox()
        error_msg.setIcon(QMessageBox.Critical)
        error_msg.setText("Invalid credentials!")
        error_msg.setWindowTitle("Login Error")
        error_msg.exec_()

class home_page(QDialog):
    def __init__(self):
        super(home_page, self).__init__()
        loadUi("save-and-smile-desktop/home_page.ui", self)
        self.add_patient_button.clicked.connect(self.go_to_add_patient)
        self.appointment_list_button.clicked.connect(self.go_to_appointment_list)
        
    def go_to_add_patient(self):
        add_patient_window = add_patient()
        widget.addWidget(add_patient_window)
        widget.setCurrentIndex(widget.currentIndex() + 1)
    
    def go_to_appointment_list(self):
        appointment_list_window = appointment_list()
        widget.addWidget(appointment_list_window)
        widget.setCurrentIndex(widget.currentIndex() + 1)

class add_patient(QDialog):
    def __init__(self):
        super(add_patient, self).__init__()
        loadUi("save-and-smile-desktop/add_patient.ui", self)
        self.go_back_button.clicked.connect(self.go_back)
        self.submit_button.clicked.connect(self.submit_patient)

    def go_back(self):
        widget.setCurrentIndex(widget.currentIndex() - 1)

    def submit_patient(self):
        try:
            cursor = db_conn.cursor()

            first_name = self.first_name.text()
            last_name = self.last_name.text()
            middle_name = self.middle_name.text()
            address = self.address.text()
            occupation = self.occupation.text()
            date_of_birth = self.date_of_birth.text()
            status = self.status_combo_box.currentText()
            contact_number = self.contact_number.text()
            office_address = self.office_address.text()
            email = self.email.text()
            emergency_cont_num = self.emergency_cont_num.text()

            try:
                date_of_birth = datetime.strptime(self.date_of_birth.text(), "%d/%m/%Y").date()
            except ValueError:
                QMessageBox.warning(self, "Invalid Date", "Please enter the date as DD/MM/YYYY.")
                return

            cursor.execute("""
                INSERT INTO patient (
                    "pat_fname", "pat_lname", "pat_mname", "pat_address", 
                    "pat_occupation", "pat_dob", "pat_status", 
                    "pat_contact", "pat_email", "pat_off_add", "pat_emer_cont"
                ) 
                VALUES (%s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s)
            """, (
                first_name, last_name, middle_name, address, occupation,
                date_of_birth, status, contact_number, email, office_address, emergency_cont_num
            ))

            db_conn.commit()
            cursor.close()

            QMessageBox.information(self, "Success", "Patient added successfully!")

        except Exception as e:
            db_conn.rollback()  # <--- THIS CLEARS THE ERROR STATE
            QMessageBox.critical(self, "Error", f"Failed to add patient:\n{e}")

class appointment_list(QDialog):
    def __init__(self):
        super(appointment_list, self).__init__()
        loadUi("save-and-smile-desktop/appointment_list.ui", self)
        self.load_appointments()
        self.confirm_button.clicked.connect(self.confirm_appointment)
    

    def load_appointments(self):
        try:
            cursor = db_conn.cursor()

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
            cursor = db_conn.cursor()
            cursor.execute("UPDATE appointment SET status = 'approved' WHERE appointment_id = %s", (appointment_id,))
            db_conn.commit()
            cursor.close()

            QMessageBox.information(self, "Success", f"Appointment {appointment_id} confirmed!")
            self.load_appointments()
        except Exception as e:
            QMessageBox.critical(self, "Error", f"Failed to confirm appointment:\n{e}")

app = QApplication(sys.argv)
mainwindow = login()
widget = QtWidgets.QStackedWidget()
widget.addWidget(mainwindow)
widget.setFixedWidth(1000)
widget.setFixedHeight(600)
widget.show()
app.exec_()

import sys
import psycopg2
from PyQt5.QtWidgets import QDialog, QApplication, QMessageBox
from PyQt5 import QtWidgets
from PyQt5.uic import loadUi
from datetime import datetime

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
        loadUi("SaveandSmile-php-pyqt-/save-and-smile-desktop/login.ui", self)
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
        loadUi("SaveandSmile-php-pyqt-/save-and-smile-desktop/home_page.ui", self)
        self.add_patient_button.clicked.connect(self.go_to_add_patient)

    def go_to_add_patient(self):
        add_patient_window = add_patient()
        widget.addWidget(add_patient_window)
        widget.setCurrentIndex(widget.currentIndex() + 1)

class add_patient(QDialog):
    def __init__(self):
        super(add_patient, self).__init__()
        loadUi("SaveandSmile-php-pyqt-/save-and-smile-desktop/add_patient.ui", self)
        self.go_back_button.clicked.connect(self.go_back)
        self.submit_button.clicked.connect(self.submit_patient)

    def go_back(self):
        widget.setCurrentIndex(widget.currentIndex() - 1)

    def submit_patient(self):
        try:
            cursor = db_conn.cursor()

            # Gather all values from the form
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



app = QApplication(sys.argv)
mainwindow = login()
widget = QtWidgets.QStackedWidget()
widget.addWidget(mainwindow)
widget.setFixedWidth(800)
widget.setFixedHeight(600)
widget.show()
app.exec_()

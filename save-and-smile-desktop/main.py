import sys
import psycopg2
from PyQt5.QtWidgets import QDialog, QApplication, QMessageBox, QHeaderView
from PyQt5 import QtWidgets
from PyQt5.uic import loadUi
from datetime import datetime
from PyQt5.QtGui import QStandardItemModel, QStandardItem
import os
import pickle
from google_auth_oauthlib.flow import InstalledAppFlow
from googleapiclient.discovery import build
from googleapiclient.errors import HttpError
from email.mime.multipart import MIMEMultipart  
from email.mime.text import MIMEText
from google.auth.transport.requests import Request
import base64
from PyQt5.QtCore import QTimer


SCOPES = ['https://www.googleapis.com/auth/gmail.send']
def authenticate_google_account():
    """Handles authentication with Google and returns the service object."""
    creds = None
    if os.path.exists('token.pickle'):
        with open('token.pickle', 'rb') as token:
            creds = pickle.load(token)

    if not creds or not creds.valid:
        if creds and creds.expired and creds.refresh_token:
            creds.refresh(Request())
        else:
            flow = InstalledAppFlow.from_client_secrets_file(
                'save-and-smile-desktop/credentials.json', SCOPES)
            creds = flow.run_local_server(port=0)
        with open('token.pickle', 'wb') as token:
            pickle.dump(creds, token)

    try:
        # Build the Gmail API service
        service = build('gmail', 'v1', credentials=creds)
        return service
    except HttpError as error:
        print(f'An error occurred: {error}')
        return None

def send_email(service, to, subject, first_name, last_name, current_timestamp, services):
    """Send an HTML email using the Gmail API"""
    # Read the HTML template
    with open("save-and-smile-desktop/email_template.html", "r") as file:
        html_content = file.read()

    # Replace placeholders with actual values
    html_content = html_content.replace("{{first_name}}", first_name)
    html_content = html_content.replace("{{last_name}}", last_name)
    html_content = html_content.replace("{{current_timestamp}}", current_timestamp)
    html_content = html_content.replace("{{services}}", services)

    message = MIMEMultipart()
    message['to'] = to  
    message['subject'] = subject
    message['from'] = 'rylemelecio7894@gmail.com'
    message['reply-to'] = 'rylemelecio7894@gmail.com'

    msg = MIMEText(html_content, "html")
    message.attach(msg)

    raw_message = base64.urlsafe_b64encode(message.as_bytes()).decode()

    try:
        message = service.users().messages().send(userId="me", body={'raw': raw_message}).execute()
        print(f"Message sent to {to}, Message Id: {message['id']}")
    except HttpError as error:
        print(f"An error occurred: {error}")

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
        self.list = appointment_list(self)
        self.patient_list = patient_list(self)  # Add patient_list

        self.widget.addWidget(self.login)
        self.widget.addWidget(self.home)
        self.widget.addWidget(self.walk_in)
        self.widget.addWidget(self.new_patient)
        self.widget.addWidget(self.existing_patient)
        self.widget.addWidget(self.appointment)
        self.widget.addWidget(self.list)
        self.widget.addWidget(self.patient_list)  # Add patient_list to widget stack

        self.widget.setCurrentWidget(self.login)

    def navigate(self, target):
        page_map = {
            "login": self.login,
            "home": self.home,
            "walk_in": self.walk_in,
            "new_patient": self.new_patient,
            "existing_patient": self.existing_patient,
            "appointment": self.appointment,
            "list": self.list,
            "patient_list": self.patient_list  # Add patient_list to navigation map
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
        self.appointment_list_button.clicked.connect(lambda: self.controller.navigate("list"))
        self.patient_list_button.clicked.connect(lambda: self.controller.navigate("patient_list"))  # Add navigation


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
        #sender_email = "rylemelecio7894@gmail.com"  # Replace with your email 
        # #sender_password = "twbv lihy xhal qzct"  # Use app password or actual password

    def submit_patient(self):
        try:
            cursor = self.controller.db_conn.cursor()

            first_name = self.first_name.text().lower()
            last_name = self.last_name.text().lower()
            middle_name = self.middle_name.text().lower()
            address = self.address.text().lower()
            occupation = self.occupation.text().lower()
            contact_number = self.contact_number.text()
            office_address = self.office_address.text().lower()
            email = self.email.text().lower()
            emergency_cont_num = self.emergency_cont_num.text()
            services = self.services_combo_box.currentText().lower()

            current_timestamp = datetime.now().strftime("%Y-%m-%d %H:%M:%S")

            
            try:
                date_of_birth = datetime.strptime(self.date_of_birth.text(), "%d/%m/%Y").date()
            except ValueError:
                QMessageBox.warning(self, "Invalid Date", "Please enter the date as DD/MM/YYYY.")
                return

            
            cursor.execute("""
                INSERT INTO patient (
                    pat_fname, pat_lname, pat_mname, pat_address, 
                    pat_occupation, pat_dob, pat_contact, 
                    pat_email, pat_off_add, pat_emer_cont
                )
                VALUES (%s, %s, %s, %s, %s, %s, %s, %s, %s, %s)
                RETURNING id
            """, (
                first_name, last_name, middle_name, address, occupation,
                date_of_birth, contact_number, email, office_address, emergency_cont_num
            ))

            patient_id = cursor.fetchone()[0]

            cursor.execute("""
                INSERT INTO appointment (
                    patient_id, first_name, last_name, middle_name, email, contact, 
                    appointment_date, services_availed, status, appointment_type, 
                    approved_at, completed_at, dob
                )
                VALUES (%s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s)
            """, (
                patient_id, first_name, last_name, middle_name, email, contact_number,
                current_timestamp, services, 'completed', 'walkin',
                current_timestamp, current_timestamp, date_of_birth
            ))

            
            self.controller.db_conn.commit()

            
            service = authenticate_google_account()
            if service:
                subject = "Your Appointment Confirmation"
                body = f"Dear {first_name} {last_name},\n\nYour registration was successful!"
                send_email(service, email, subject, first_name, last_name, current_timestamp, services)


            QMessageBox.information(self, "Success", "Patient and Appointment successfully saved!")

        except Exception as e:
            self.controller.db_conn.rollback()
            QMessageBox.critical(self, "Database Error", f"Error: {str(e)}")

class existing_patient_form(QDialog):
    def __init__(self, controller):
        super().__init__()
        self.controller = controller
        loadUi("save-and-smile-desktop/existing_patient_form.ui", self)
        self.go_back_button.clicked.connect(lambda: self.controller.navigate("walk_in"))
        self.search_button.clicked.connect(self.search_and_create_appointment)

    def search_and_create_appointment(self):
        first_name = self.first_name.text().strip().lower()
        last_name = self.last_name.text().strip().lower()
        email = self.email.text().strip().lower()
        services = self.services_combo_box.currentText().lower()
        current_timestamp = datetime.now().strftime("%Y-%m-%d %H:%M:%S")

        if not first_name or not last_name:
            QMessageBox.warning(self, "Missing Info", "First name and last name are required.")
            return

        try:
            cursor = self.controller.db_conn.cursor()

            if email:
                cursor.execute("""
                    SELECT id, pat_fname, pat_lname, pat_mname, pat_email, pat_contact
                    FROM patient
                    WHERE LOWER(pat_fname) = %s AND LOWER(pat_lname) = %s AND LOWER(pat_email) = %s
                """, (first_name, last_name, email))
            else:
                cursor.execute("""
                    SELECT id, pat_fname, pat_lname, pat_mname, pat_email, pat_contact
                    FROM patient
                    WHERE LOWER(pat_fname) = %s AND LOWER(pat_lname) = %s
                """, (first_name, last_name))

            patient = cursor.fetchone()

            if patient:
                patient_id, db_first_name, db_last_name, db_middle_name, db_email, db_contact_number = patient

                cursor.execute("""
                    INSERT INTO appointment (
                        patient_id, first_name, last_name, middle_name, email, contact, 
                        appointment_date, services_availed, status, appointment_type, 
                        approved_at, completed_at
                    )
                    VALUES (%s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s)
                """, (
                    patient_id,
                    db_first_name.lower(), 
                    db_last_name.lower(), 
                    db_middle_name.lower() if db_middle_name else None,
                    db_email.lower() if db_email else None,
                    db_contact_number,
                    current_timestamp,
                    services,
                    'completed',
                    'walkin',
                    current_timestamp,
                    current_timestamp
                ))

                self.controller.db_conn.commit()
                QMessageBox.information(self, "Success", f"Appointment created for patient ID {patient_id}!")
            else:
                QMessageBox.warning(self, "Not Found", "Patient not found.")

            cursor.close()
            service = authenticate_google_account()
            if service and db_email:
                subject = "Your Appointment Confirmation"
                body = f"Dear {db_first_name} {db_last_name},\n\nYour registration was successful!"
                send_email(service, db_email, subject, db_first_name, db_last_name, current_timestamp, services)

        except Exception as e:
            self.controller.db_conn.rollback()
            QMessageBox.critical(self, "Database Error", f"Error: {str(e)}")

class patient_list(QDialog):
    def __init__(self, controller):
        super().__init__()
        self.controller = controller
        loadUi("save-and-smile-desktop/patient_list.ui", self)
        self.go_back_button.clicked.connect(lambda: self.controller.navigate("home"))

    def showEvent(self, event):
        super().showEvent(event)
        self.load_patient_list()

    def load_patient_list(self):
        try:
            cursor = self.controller.db_conn.cursor()
            cursor.execute("SELECT id, pat_fname, pat_lname, pat_email, pat_contact FROM patient ORDER BY pat_fname ASC")
            patients = cursor.fetchall()

            model = QStandardItemModel()
            model.setHorizontalHeaderLabels(["ID", "First Name", "Last Name", "Email", "Contact"])

            for row in patients:
                items = [QStandardItem(str(field)) for field in row]
                model.appendRow(items)

            self.patient_list_view.setModel(model)
            header = self.patient_list_view.horizontalHeader()
            header.setSectionResizeMode(QHeaderView.Stretch)
            cursor.close()
        except Exception as e:
            QMessageBox.critical(self, "Error", f"Failed to load patient list: \n{e}")

class appointment_request(QDialog):
    def __init__(self, controller):
        super().__init__()
        self.controller = controller
        loadUi("save-and-smile-desktop/appointment_request.ui", self)
        self.load_appointments()

        # Start a timer to refresh appointments every 30 seconds
        self.timer = QTimer(self)
        self.timer.timeout.connect(self.load_appointments)
        self.timer.start(5000)  # 30,000 milliseconds = 30 seconds

        self.confirm_button.clicked.connect(self.confirm_appointment)
        self.go_back_button.clicked.connect(lambda: self.controller.navigate("home"))

    def load_appointments(self):
        try:
            cursor = self.controller.db_conn.cursor()
            cursor.execute("SELECT appointment_id, first_name, last_name, email, contact, appointment_date, services_availed, status FROM appointment WHERE status = \'pending\' ORDER BY appointment_date DESC")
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

            # Get the appointment details
            cursor.execute("""
                SELECT first_name, last_name, email, appointment_date, services_availed 
                FROM appointment 
                WHERE appointment_id = %s
            """, (appointment_id,))
            result = cursor.fetchone()

            if result:
                first_name, last_name, email, appointment_date, services = result
                formatted_date = appointment_date.strftime("%Y-%m-%d %H:%M:%S")

                # Update the status
                cursor.execute("UPDATE appointment SET status = 'approved', approved_at = NOW() WHERE appointment_id = %s", (appointment_id,))
                self.controller.db_conn.commit()

                # Send confirmation email
                service = authenticate_google_account()
                if service:
                    subject = "Your Appointment is Confirmed"
                    send_email(service, email, subject, first_name, last_name, formatted_date, services)

                QMessageBox.information(self, "Success", f"Appointment {appointment_id} confirmed and email sent!")
                self.load_appointments()
            else:
                QMessageBox.warning(self, "Not Found", "Could not find appointment details.")

            cursor.close()

        except Exception as e:
            self.controller.db_conn.rollback()
            QMessageBox.critical(self, "Error", f"Failed to confirm appointment:\n{e}")

class appointment_list(QDialog):
    def __init__(self, controller):
        super().__init__()
        self.controller = controller
        loadUi("save-and-smile-desktop/appointment_list.ui", self)
        self.go_back_button.clicked.connect(lambda: self.controller.navigate("home"))
    
    def showEvent(self, event):
        super().showEvent(event)
        self.load_appointment_list()

    def load_appointment_list(self):
        try:
            cursor = self.controller.db_conn.cursor()
            cursor.execute("SELECT appointment_id, first_name, last_name, email, contact, appointment_date, services_availed, status FROM appointment WHERE status != \'pending\' ORDER BY appointment_date DESC")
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

if __name__ == '__main__':
    app = QApplication(sys.argv)
    widget = QtWidgets.QStackedWidget()
    controller = AppController(widget)
    widget.setFixedWidth(1000)
    widget.setFixedHeight(600)
    widget.show()
    sys.exit(app.exec_())

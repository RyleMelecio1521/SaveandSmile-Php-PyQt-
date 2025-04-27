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

SCOPES = ['https://www.googleapis.com/auth/gmail.send']
def authenticate_google_account():
    """Handles authentication with Google and returns the service object."""
    creds = None
    # The token.pickle file stores the user's access and refresh tokens, and is
    # created automatically when the authorization flow completes for the first time.
    if os.path.exists('token.pickle'):
        with open('token.pickle', 'rb') as token:
            creds = pickle.load(token)

    # If there are no (valid) credentials available, let the user log in.
    if not creds or not creds.valid:
        if creds and creds.expired and creds.refresh_token:
            creds.refresh(Request())
        else:
            flow = InstalledAppFlow.from_client_secrets_file(
                'save-and-smile-desktop/credentials.json', SCOPES)
            creds = flow.run_local_server(port=0)
        # Save the credentials for the next run
        with open('token.pickle', 'wb') as token:
            pickle.dump(creds, token)

    try:
        # Build the Gmail API service
        service = build('gmail', 'v1', credentials=creds)
        return service
    except HttpError as error:
        print(f'An error occurred: {error}')
        return None
    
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

        self.widget.addWidget(self.login)
        self.widget.addWidget(self.home)
        self.widget.addWidget(self.walk_in)
        self.widget.addWidget(self.new_patient)
        self.widget.addWidget(self.existing_patient)
        self.widget.addWidget(self.appointment)
        self.widget.addWidget(self.list)

        self.widget.setCurrentWidget(self.login)

    def navigate(self, target):
        page_map = {
            "login": self.login,
            "home": self.home,
            "walk_in": self.walk_in,
            "new_patient": self.new_patient,
            "existing_patient": self.existing_patient,
            "appointment": self.appointment,
            "list":self.list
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

    def send_email(self, service, to, subject, body):
        """Send an email using the Gmail API"""
        message = MIMEMultipart()
        message['to'] = to  # This will now use the email input from the user
        message['subject'] = subject
        message['from'] = 'rylemelecio7894@gmail.com'  # Your Gmail address (sender)
        message['reply-to'] = 'rylemelecio7894@gmail.com'  # Your Gmail address for replies

        # Plain text body
        msg = MIMEText(body)
        message.attach(msg)

        # Encode the message to base64
        raw_message = base64.urlsafe_b64encode(message.as_bytes()).decode()

        try:
            # Send the message via the Gmail API
            message = service.users().messages().send(userId="me", body={'raw': raw_message}).execute()
            print(f"Message sent to {to}, Message Id: {message['id']}")
        except HttpError as error:
            print(f"An error occurred: {error}")

    def submit_patient(self):
        try:
            cursor = self.controller.db_conn.cursor()

            # Collect the data from the form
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

            # Handle the date of birth input
            try:
                date_of_birth = datetime.strptime(self.date_of_birth.text(), "%d/%m/%Y").date()
            except ValueError:
                QMessageBox.warning(self, "Invalid Date", "Please enter the date as DD/MM/YYYY.")
                return

            # Insert the patient details into the database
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

            # Get the newly inserted patient's ID
            patient_id = cursor.fetchone()[0]

            # Insert the appointment details into the database
            cursor.execute("""
                INSERT INTO appointment (
                    patient_id, first_name, last_name, middle_name, email, contact, 
                    appointment_date, services_availed, status, appointment_type, 
                    approved_at, completed_at
                )
                VALUES (%s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s)
            """, (
                patient_id, first_name, last_name, middle_name, email, contact_number,
                current_timestamp, services, 'completed', 'walkin',
                current_timestamp, current_timestamp
            ))

            # Commit the transaction
            self.controller.db_conn.commit()

            # Send confirmation email
            service = authenticate_google_account()
            if service:
                subject = "New Patient Registered"
                body = f"Dear {first_name} {last_name},\n\nYour registration was successful!\n\nThank you for choosing Save and Smile."
                self.send_email(service, email, subject, body)  # Call the send_email function

            # Display success message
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

        except Exception as e:
            self.controller.db_conn.rollback()
            QMessageBox.critical(self, "Database Error", f"Error: {str(e)}")

class appointment_request(QDialog):
    def __init__(self, controller):
        super().__init__()
        self.controller = controller
        loadUi("save-and-smile-desktop/appointment_request.ui", self)
        self.load_appointments()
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
            cursor.execute("UPDATE appointment SET status = 'approved' WHERE appointment_id = %s", (appointment_id,))
            self.controller.db_conn.commit()
            cursor.close()

            QMessageBox.information(self, "Success", f"Appointment {appointment_id} confirmed!")
            self.load_appointments()
        except Exception as e:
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

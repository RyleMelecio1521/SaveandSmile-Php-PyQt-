import sys
import psycopg2
from PyQt5.QtWidgets import QDialog, QApplication, QMessageBox, QHeaderView, QTableView, QShortcut, QDesktopWidget
from PyQt5 import QtWidgets
from PyQt5.uic import loadUi
from datetime import datetime
from PyQt5.QtGui import QStandardItemModel, QStandardItem, QKeySequence
import os
import pickle
from google_auth_oauthlib.flow import InstalledAppFlow
from googleapiclient.discovery import build
from googleapiclient.errors import HttpError
from email.mime.multipart import MIMEMultipart  
from email.mime.text import MIMEText
from google.auth.transport.requests import Request
import base64
from PyQt5.QtCore import QTimer, Qt, QDate
from PyQt5.QtWidgets import QVBoxLayout, QHBoxLayout, QCheckBox, QTableWidgetItem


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
        service = build('gmail', 'v1', credentials=creds)
        return service
    except HttpError as error:
        print(f'An error occurred: {error}')
        return None

def send_email(service, to, subject, first_name, last_name, current_timestamp, services):
    """Send an HTML email using the Gmail API"""
    with open("save-and-smile-desktop/email_template.html", "r") as file:
        html_content = file.read()

    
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

def send_cancellation_email(service, to, subject, first_name, last_name, current_timestamp, services):
    """Send an appointment cancellation email using the Gmail API"""
    with open("save-and-smile-desktop/cancellation_template.html", "r") as file:
        html_content = file.read()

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
        print(f"Cancellation email sent to {to}, Message Id: {message['id']}")
    except HttpError as error:
        print(f"An error occurred: {error}")

def send_no_show_email(service, to, subject, first_name, last_name, current_timestamp, services):
    """Send a 'No Show' appointment email using the Gmail API"""
    with open("save-and-smile-desktop/no_show_template.html", "r") as file:
        html_content = file.read()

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
        print(f"No Show email sent to {to}, Message Id: {message['id']}")
    except HttpError as error:
        print(f"An error occurred: {error}")

def send_reschedule_email(service, to, subject, first_name, last_name, current_timestamp, services):
    with open("save-and-smile-desktop/reschedule_template.html", "r") as file:
        html_content = file.read()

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
        result = service.users().messages().send(userId="me", body={'raw': raw_message}).execute()
        print(f"Reschedule email sent to {to}, Message Id: {result['id']}")
    except HttpError as error:
        print(f"Failed to send reschedule email: {error}")

def create_db_connection():
    try:
        conn = psycopg2.connect("postgresql://postgres.hneveemxoemcebzavysw:saveandsmile@aws-0-ap-southeast-1.pooler.supabase.com:6543/postgres")
        print("Connected to the database successfully.")
        return conn
    except Exception as e:
        print(f"Error connecting to database: {e}")
        return None

class AppController:
    def __init__(self, widget_stack):
        self.widget = widget_stack
        self.is_fullscreen = True

        # Add shortcuts for fullscreen toggle
        self.shortcut_f11 = QShortcut(QKeySequence("F11"), self.widget)
        self.shortcut_f11.activated.connect(self.toggle_fullscreen)
        
        self.shortcut_esc = QShortcut(QKeySequence("Esc"), self.widget)
        self.shortcut_esc.activated.connect(self.exit_fullscreen)

        self.patient_data = {}
        self.db_conn = create_db_connection()
        self.login = login(self)
        self.home = home_page(self)
        self.walk_in = walk_in(self)
        self.new_patient = new_patient_form(self)
        self.existing_patient = existing_patient_form(self)
        self.appointment = appointment_request(self)
        self.list = appointment_list(self)
        self.medical_history = medical_history(self)
        self.dental_history = dental_history(self)
        self.existing_medical_history = existing_medical_history(self)
        self.existing_dental_history = existing_dental_history(self)
        self.patient_record = patient_record(self)
        self.medical_history_view = medical_history_view(self)
        self.dental_history_view = dental_history_view(self)

        self.widget.addWidget(self.login)
        self.widget.addWidget(self.home)
        self.widget.addWidget(self.walk_in)
        self.widget.addWidget(self.new_patient)
        self.widget.addWidget(self.existing_patient)
        self.widget.addWidget(self.appointment)
        self.widget.addWidget(self.list)
        self.widget.addWidget(self.medical_history)
        self.widget.addWidget(self.dental_history)
        self.widget.addWidget(self.existing_medical_history)
        self.widget.addWidget(self.existing_dental_history)
        self.widget.addWidget(self.patient_record)
        self.widget.addWidget(self.medical_history_view)
        self.widget.addWidget(self.dental_history_view)

        self.widget.setCurrentWidget(self.login)

    def navigate(self, target):
        page_map = {
            "login": self.login,
            "home": self.home,
            "walk_in": self.walk_in,
            "new_patient": self.new_patient,
            "existing_patient": self.existing_patient,
            "appointment": self.appointment,
            "list":self.list,
            "medical_history": self.medical_history,
            "dental_history": self.dental_history,
            "existing_medical_history": self.existing_medical_history,
            "existing_dental_history": self.existing_dental_history,
            "patient_record": self.patient_record,
            "medical_history_view": self.medical_history_view,
            "dental_history_view": self.dental_history_view,
        }
        self.widget.setCurrentWidget(page_map[target])

    def set_patient_data(self, data):
        self.patient_data = data

    def get_patient_data(self):
        return self.patient_data
    
    def set_pending_medical_history(self, conditions):
        self.pending_medical_history = conditions

    def get_pending_medical_history(self):
        return getattr(self, 'pending_medical_history', [])
    
    def toggle_fullscreen(self):
        if self.is_fullscreen:
            self.exit_fullscreen()
        else:
            self.enter_fullscreen()
 
    def exit_fullscreen(self):
        if self.is_fullscreen:
            self.widget.showMaximized()
            self.is_fullscreen = False
 
    def enter_fullscreen(self):
        if not self.is_fullscreen:
            self.widget.showFullScreen()
            self.is_fullscreen = True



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
            conn.rollback()  # Clear any previous error state before query
            cursor = conn.cursor()
            cursor.execute("SELECT * FROM ADMIN WHERE USERNAME = %s AND PASSWORD = %s", (username, password))
            user = cursor.fetchone()
            cursor.close()
            return user is not None
        except Exception as e:
            conn.rollback()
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
        self.home_button.clicked.connect(lambda: self.controller.navigate("home"))
        self.walk_in_button.clicked.connect(lambda: self.controller.navigate("walk_in"))
        self.appointment_request_button.clicked.connect(lambda: self.controller.navigate("appointment"))
        self.appointment_list_button.clicked.connect(lambda: self.controller.navigate("list"))
        self.patient_record_button.clicked.connect(lambda: self.controller.navigate("patient_record"))
        self.medical_history_button.clicked.connect(lambda: self.controller.navigate("medical_history_view"))
        self.dental_history_button.clicked.connect(lambda: self.controller.navigate("dental_history_view"))

class walk_in(QDialog):
    def __init__(self, controller):
        super().__init__()
        self.controller = controller
        loadUi("save-and-smile-desktop/new_or_existing.ui", self)
        self.home_button.clicked.connect(lambda: self.controller.navigate("home"))
        # self.walk_in_button.clicked.connect(lambda: self.controller.navigate("walk_in"))
        self.appointment_request_button.clicked.connect(lambda: self.controller.navigate("appointment"))
        self.appointment_list_button.clicked.connect(lambda: self.controller.navigate("list"))
        self.patient_record_button.clicked.connect(lambda: self.controller.navigate("patient_record"))
        self.medical_history_button.clicked.connect(lambda: self.controller.navigate("medical_history_view"))
        self.dental_history_button.clicked.connect(lambda: self.controller.navigate("dental_history_view"))

        # self.go_back_button.clicked.connect(lambda: self.controller.navigate("home"))
        self.new_patient_button.clicked.connect(lambda: self.controller.navigate("new_patient"))
        self.existing_patient_button.clicked.connect(lambda: self.controller.navigate("existing_patient"))

class new_patient_form(QDialog):
    def __init__(self, controller):
        super().__init__()
        self.controller = controller
        loadUi("save-and-smile-desktop/new_patient_form.ui", self)
        
        # Navigation buttons
        self.home_button.clicked.connect(lambda: self.controller.navigate("home"))
        # self.walk_in_button.clicked.connect(lambda: self.controller.navigate("walk_in"))
        self.appointment_request_button.clicked.connect(lambda: self.controller.navigate("appointment"))
        self.appointment_list_button.clicked.connect(lambda: self.controller.navigate("list"))
        self.patient_record_button.clicked.connect(lambda: self.controller.navigate("patient_record"))
        self.medical_history_button.clicked.connect(lambda: self.controller.navigate("medical_history_view"))
        self.dental_history_button.clicked.connect(lambda: self.controller.navigate("dental_history_view"))
        self.go_back_button.clicked.connect(lambda: self.controller.navigate("walk_in"))
        
        self.next_button.clicked.connect(self.validate_and_go_next)
        self.date_of_birth.setDate(QDate.currentDate())

    def populate_services_combo_box(self):
        conn = create_db_connection()
        if conn:
            try:
                cur = conn.cursor()
                cur.execute("SELECT services_name FROM services ORDER BY services_name ASC")
                services = cur.fetchall()
                self.services_combo_box.clear()
                for service in services:
                    self.services_combo_box.addItem(service[0])
            except Exception as e:
                print(f"Error fetching services: {e}")
            finally:
                conn.close()
        else:
            print("Unable to connect to the database to load services.")

    def showEvent(self, event):
        super().showEvent(event)
        # Clear inputs on form show
        self.first_name.clear()
        self.last_name.clear()
        self.middle_name.clear()
        self.address.clear()
        self.contact_number.clear()
        self.email.clear()
        self.emergency_cont_num.clear()
        self.occupation.clear()
        self.office_address_2.clear()

        self.date_of_birth.setDate(QDate.currentDate())

        self.populate_services_combo_box()
        self.services_combo_box.setCurrentIndex(0)

        self.controller.set_patient_data({})

    def validate_and_go_next(self):
        first_name = self.first_name.text().strip()
        last_name = self.last_name.text().strip()
        address = self.address.text().strip()
        dob_text = self.date_of_birth.text().strip()
        email = self.email.text().strip().lower()

        if not first_name or not last_name or not address or not dob_text:
            QMessageBox.warning(self, "Missing Input", "Please fill out all required fields.")
            return

        try:
            dob_obj = datetime.strptime(dob_text, "%d/%m/%Y").date()
            dob = dob_obj.strftime("%Y-%m-%d")
        except ValueError:
            QMessageBox.warning(self, "Invalid Date", "Please enter the date as DD/MM/YYYY.")
            return

        try:
            cursor = self.controller.db_conn.cursor()

            # Check if patient exists with same first_name, last_name, and dob
            cursor.execute("""
                SELECT id FROM patient 
                WHERE LOWER(pat_fname) = %s 
                  AND LOWER(pat_lname) = %s 
                  AND pat_dob = %s
                """, (first_name.lower(), last_name.lower(), dob))
            patient_exists = cursor.fetchone()
            if patient_exists:
                QMessageBox.warning(self, "Existing Patient",
                                    "You are already an existing patient in the system.")
                cursor.close()
                return

            # Check if email is duplicated (ignore empty emails)
            if email != "":
                cursor.execute("""
                    SELECT id FROM patient WHERE LOWER(pat_email) = %s
                """, (email,))
                email_exists = cursor.fetchone()
                if email_exists:
                    QMessageBox.warning(self, "Duplicate Email",
                                        "The email address is already registered.")
                    cursor.close()
                    return

            cursor.close()

        except Exception as e:
            QMessageBox.critical(self, "Database Error",
                                 f"An error occurred while validating patient data:\n{e}")
            return

        # Save data to controller's patient_data dict
        self.controller.patient_data["first_name"] = first_name.lower()
        self.controller.patient_data["last_name"] = last_name.lower()
        self.controller.patient_data["address"] = address.lower()
        self.controller.patient_data["date_of_birth"] = dob
        self.controller.patient_data["middle_name"] = self.middle_name.text().strip().lower()
        self.controller.patient_data["contact_number"] = self.contact_number.text().strip()
        self.controller.patient_data["email"] = self.email.text().strip().lower()
        self.controller.patient_data["emergency_cont_num"] = self.emergency_cont_num.text().strip()
        self.controller.patient_data["services"] = self.services_combo_box.currentText().strip().lower()

        self.controller.navigate("medical_history")

class medical_history(QDialog):
    def __init__(self, controller):
        super().__init__()
        self.controller = controller
        loadUi("save-and-smile-desktop/medical_history.ui", self)
        self.populate_checkboxes_from_db()

        self.home_button.clicked.connect(lambda: self.controller.navigate("home"))
        # self.walk_in_button.clicked.connect(lambda: self.controller.navigate("walk_in"))
        self.appointment_request_button.clicked.connect(lambda: self.controller.navigate("appointment"))
        self.appointment_list_button.clicked.connect(lambda: self.controller.navigate("list"))
        self.patient_record_button.clicked.connect(lambda: self.controller.navigate("patient_record"))
        self.medical_history_button.clicked.connect(lambda: self.controller.navigate("medical_history_view"))
        self.dental_history_button.clicked.connect(lambda: self.controller.navigate("dental_history_view"))

        self.go_back_button.clicked.connect(lambda: self.controller.navigate("new_patient"))
        self.next_button.clicked.connect(self.save_and_next)

    def populate_checkboxes_from_db(self):
        conn = create_db_connection()
        saved_states = self.controller.patient_data.get("medical_history", {})  # previously saved states
        if conn:
            try:
                cur = conn.cursor()
                cur.execute("SELECT condition_name FROM condition ORDER BY condition_id ASC")
                services = cur.fetchall()

                if self.frame.layout() is None:
                    main_layout = QHBoxLayout(self.frame)
                    self.frame.setLayout(main_layout)
                else:
                    main_layout = self.frame.layout()
                    # Clear old items
                    while main_layout.count():
                        item = main_layout.takeAt(0)
                        if item.widget():
                            item.widget().deleteLater()
                        elif item.layout():
                            layout_to_delete = item.layout()
                            while layout_to_delete.count():
                                sub_item = layout_to_delete.takeAt(0)
                                if sub_item.widget():
                                    sub_item.widget().deleteLater()
                            layout_to_delete.deleteLater()

                column = QVBoxLayout()
                main_layout.addLayout(column)

                count = 0
                for service in services:
                    service_name = service[0]
                    checkbox = QCheckBox(service_name)
                    checkbox.setChecked(saved_states.get(service_name, False))
                    column.addWidget(checkbox)
                    count += 1
                    if count % 6 == 0:
                        column = QVBoxLayout()
                        main_layout.addLayout(column)

            except Exception as e:
                print(f"Error loading checkboxes: {e}")
            finally:
                conn.close()

    def showEvent(self, event):
        super().showEvent(event)
        self.reset_checkboxes()

    def reset_checkboxes(self):
        layout = self.frame.layout()
        if not layout:
            return
        for i in range(layout.count()):
            column_layout = layout.itemAt(i).layout()
            if column_layout:
                for j in range(column_layout.count()):
                    widget = column_layout.itemAt(j).widget()
                    if isinstance(widget, QCheckBox):
                        widget.setChecked(False)

    def save_and_next(self):
        medical_history_dict = {}
        layout = self.frame.layout()
        if not layout:
            return

        for i in range(layout.count()):
            column_layout = layout.itemAt(i).layout()
            if column_layout:
                for j in range(column_layout.count()):
                    widget = column_layout.itemAt(j).widget()
                    if isinstance(widget, QCheckBox):
                        medical_history_dict[widget.text()] = widget.isChecked()

        self.controller.patient_data["medical_history"] = medical_history_dict

        print("Collected Medical History:")
        for key, value in medical_history_dict.items():
            print(f"{key}: {'Checked' if value else 'Unchecked'}")

        self.controller.navigate("dental_history")

class dental_history(QDialog):
    def __init__(self, controller):
        super().__init__()
        self.controller = controller
        loadUi("save-and-smile-desktop/dental_history.ui", self)
        self.procedure_checkboxes = []  # Initialize here to avoid attribute errors
        self.populate_procedures_from_db()
        
        # Connect checkbox signals
        self.no_dental_history.stateChanged.connect(self.on_no_dental_history_checked)
        self.have_dental_history.stateChanged.connect(self.on_have_dental_history_checked)

        # Set the initial state
        self.set_initial_state()

        self.home_button.clicked.connect(lambda: self.controller.navigate("home"))
        # self.walk_in_button.clicked.connect(lambda: self.controller.navigate("walk_in"))
        self.appointment_request_button.clicked.connect(lambda: self.controller.navigate("appointment"))
        self.appointment_list_button.clicked.connect(lambda: self.controller.navigate("list"))
        self.patient_record_button.clicked.connect(lambda: self.controller.navigate("patient_record"))
        self.medical_history_button.clicked.connect(lambda: self.controller.navigate("medical_history_view"))
        self.dental_history_button.clicked.connect(lambda: self.controller.navigate("dental_history_view"))
        
        self.go_back_button.clicked.connect(lambda: self.controller.navigate("medical_history"))
        self.submit_button.clicked.connect(self.submit_dental_history)

    def showEvent(self, event):
        super().showEvent(event)
        # Optionally, reset initial state when shown
        self.set_initial_state()

    def set_initial_state(self):
        # Block signals temporarily to avoid triggering slots unintentionally
        self.no_dental_history.blockSignals(True)
        self.have_dental_history.blockSignals(True)
        
        self.no_dental_history.setChecked(False)
        self.have_dental_history.setChecked(False)
        
        self.no_dental_history.blockSignals(False)
        self.have_dental_history.blockSignals(False)
        
        self.dental_visit_date.setEnabled(False)
        self.set_other_checkboxes_enabled(False)

    def set_other_checkboxes_enabled(self, state):
        """ Enable/Disable other checkboxes based on the state """
        for checkbox in self.procedure_checkboxes:
            checkbox.setEnabled(state)

    def on_no_dental_history_checked(self, state):
        """ Handle when 'No Dental History' checkbox is checked/unchecked """
        if state:  # 'No Dental History' is checked
            # Block signals to avoid recursion
            self.have_dental_history.blockSignals(True)
            self.have_dental_history.setChecked(False)
            self.have_dental_history.blockSignals(False)

            self.dental_visit_date.setEnabled(False)
            self.set_other_checkboxes_enabled(False)

            # Uncheck all dental procedure checkboxes
            for checkbox in self.procedure_checkboxes:
                checkbox.setChecked(False)
        else:
            # When unchecked, just ensure have_dental_history is also unchecked
            self.have_dental_history.blockSignals(True)
            self.have_dental_history.setChecked(False)
            self.have_dental_history.blockSignals(False)

    def on_have_dental_history_checked(self, state):
        """ Handle when 'Have Dental History' checkbox is checked/unchecked """
        if state:  # 'Have Dental History' is checked
            self.dental_visit_date.setEnabled(True)
            self.set_other_checkboxes_enabled(True)

            # Block signals to avoid recursion
            self.no_dental_history.blockSignals(True)
            self.no_dental_history.setChecked(False)
            self.no_dental_history.blockSignals(False)
        else:
            self.dental_visit_date.setEnabled(False)
            self.set_other_checkboxes_enabled(False)

            self.no_dental_history.blockSignals(True)
            self.no_dental_history.setChecked(False)
            self.no_dental_history.blockSignals(False)

            # Uncheck all dental procedure checkboxes
            for checkbox in self.procedure_checkboxes:
                checkbox.setChecked(False)

            self.dental_visit_date.clear()
    
    def populate_procedures_from_db(self):
        conn = create_db_connection()
        saved_states = self.controller.patient_data.get("dental_procedures", {})  # optional: previously saved state
        if conn:
            try:
                cur = conn.cursor()
                cur.execute("SELECT procedure_name FROM procedure ORDER BY procedure_name ASC")
                procedures = cur.fetchall()

                if self.frame.layout() is None:
                    main_layout = QHBoxLayout(self.frame)
                    self.frame.setLayout(main_layout)
                else:
                    main_layout = self.frame.layout()
                    while main_layout.count():
                        item = main_layout.takeAt(0)
                        if item.widget():
                            item.widget().deleteLater()
                        elif item.layout():
                            sub_layout = item.layout()
                            while sub_layout.count():
                                sub_item = sub_layout.takeAt(0)
                                if sub_item.widget():
                                    sub_item.widget().deleteLater()
                            sub_layout.deleteLater()

                column = QVBoxLayout()
                main_layout.addLayout(column)

                count = 0
                self.procedure_checkboxes = []

                for proc in procedures:
                    proc_name = proc[0]
                    checkbox = QCheckBox(proc_name)
                    checkbox.setChecked(saved_states.get(proc_name, False))  # if you have saved states
                    column.addWidget(checkbox)
                    self.procedure_checkboxes.append(checkbox)
                    count += 1

                    if count % 6 == 0:
                        column = QVBoxLayout()
                        main_layout.addLayout(column)

            except Exception as e:
                print(f"Error loading procedures: {e}")
            finally:
                conn.close()
            
    def submit_dental_history(self):
        try:
            cursor = self.controller.db_conn.cursor()
            pd = self.controller.patient_data
            mh = pd.get("medical_history", {})  # safer get with default empty dict

            print(f"DEBUG: Patient data (pd): {pd}")
            print(f"DEBUG: Medical history dict (mh): {mh}")

            # Insert patient data
            cursor.execute("""
                INSERT INTO patient (
                    pat_fname, pat_lname, pat_mname, pat_address,
                    pat_dob, pat_contact,
                    pat_email, pat_emer_cont
                )
                VALUES (%s, %s, %s, %s, %s, %s, %s, %s)
                RETURNING id
            """, (
                pd["first_name"].lower(), pd["last_name"].lower(), pd["middle_name"].lower(),
                pd["address"].lower(), pd["date_of_birth"],
                pd["contact_number"], pd["email"].lower(), pd["emergency_cont_num"]
            ))

            patient_id = cursor.fetchone()[0]
            print(f"DEBUG: Inserted patient_id: {patient_id}")

            now = datetime.now()

            # Lookup services_id from services table
            cursor.execute("SELECT services_id FROM services WHERE LOWER(services_name) = %s", (pd["services"].lower(),))
            service_row = cursor.fetchone()
            services_id = service_row[0] if service_row else None
            print(f"DEBUG: services_id found: {services_id}")

            # Insert appointment data
            cursor.execute("""
                INSERT INTO appointment (
                    pat_id, first_name, last_name, middle_name, email, contact,
                    appointment_date, appointment_time, status, appointment_type,
                    approved_at, completed_at, dob, address, services_id
                )
                VALUES (%s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s)
            """, (
                patient_id, pd["first_name"], pd["last_name"], pd["middle_name"],
                pd["email"], pd["contact_number"],
                now.date(), now.time(),
                'completed', 'walkin',
                now, now, pd["date_of_birth"], pd["address"].lower(), services_id
            ))

            # Insert medical history only if any condition is checked
            checked_conditions = [cond for cond, checked in mh.items() if checked]

            if checked_conditions:
                for condition in checked_conditions:
                    condition_clean = condition.strip().lower()
                    cursor.execute("SELECT condition_id FROM condition WHERE LOWER(condition_name) = %s", (condition_clean,))
                    cond_row = cursor.fetchone()
                    if cond_row:
                        condition_id = cond_row[0]
                        cursor.execute("""
                            INSERT INTO medical_history (patient_id, condition_id, recorded_at)
                            VALUES (%s, %s, %s)
                        """, (patient_id, condition_id, now))
                        print(f"DEBUG: Inserted medical history: {condition_clean} for patient_id {patient_id}")
                    else:
                        print(f"DEBUG: Condition '{condition_clean}' not found in condition table.")
            else:
                print("DEBUG: No medical history conditions checked, skipping insertion.")

            # Insert dental history only if NOT no_dental_history checked
            if not self.no_dental_history.isChecked():
                visit_date = self.dental_visit_date.date().toPyDate() if self.dental_visit_date.isEnabled() else None

                for checkbox in self.procedure_checkboxes:
                    if checkbox.isChecked():
                        procedure_name = checkbox.text().lower()
                        cursor.execute("SELECT procedure_id FROM procedure WHERE LOWER(procedure_name) = %s", (procedure_name,))
                        proc_row = cursor.fetchone()
                        if proc_row:
                            procedure_id = proc_row[0]
                            cursor.execute("""
                                INSERT INTO dental_history (patient_id, visit_date, procedure_id)
                                VALUES (%s, %s, %s)
                            """, (patient_id, visit_date, procedure_id))
            else:
                print("DEBUG: No dental history provided, skipping dental_history insertion.")

            self.controller.db_conn.commit()

            # Optional: Send confirmation email if implemented
            service = authenticate_google_account()
            if service:
                subject = "Your Appointment Confirmation"
                body = f"Dear {pd['first_name']} {pd['last_name']},\n\nYour registration was successful!"
                send_email(service, pd["email"], subject, pd["first_name"], pd["last_name"], now.strftime("%Y-%m-%d %H:%M:%S"), pd["services"])

            QMessageBox.information(self, "Success", "Patient and appointment successfully saved!")
            self.controller.navigate("home")

        except Exception as e:
            self.controller.db_conn.rollback()
            print(f"DEBUG: Exception occurred: {e}")
            QMessageBox.critical(self, "Database Error", f"Error: {str(e)}")
    
class existing_patient_form(QDialog):
    def __init__(self, controller):
        super().__init__()
        self.controller = controller
        loadUi("save-and-smile-desktop/existing_patient_form.ui", self)
        
        # Navigation buttons
        self.home_button.clicked.connect(lambda: self.controller.navigate("home"))
        self.appointment_request_button.clicked.connect(lambda: self.controller.navigate("appointment"))
        self.appointment_list_button.clicked.connect(lambda: self.controller.navigate("list"))
        self.patient_record_button.clicked.connect(lambda: self.controller.navigate("patient_record"))
        self.medical_history_button.clicked.connect(lambda: self.controller.navigate("medical_history_view"))
        self.dental_history_button.clicked.connect(lambda: self.controller.navigate("dental_history_view"))
        self.go_back_button.clicked.connect(lambda: self.controller.navigate("walk_in"))
        
        self.next_button.clicked.connect(self.search_and_create_appointment)

        self.populate_services_combo_box()

    def populate_services_combo_box(self):
        conn = create_db_connection()
        if conn:
            try:
                cur = conn.cursor()
                cur.execute("SELECT services_name FROM services ORDER BY services_name ASC")
                services = cur.fetchall()
                self.services_combo_box.clear()
                for service in services:
                    self.services_combo_box.addItem(service[0])
            except Exception as e:
                print(f"Error fetching services: {e}")
            finally:
                conn.close()
        else:
            print("Unable to connect to the database to load services.")

    def showEvent(self, event):
        super().showEvent(event)
        self.first_name.clear()
        self.last_name.clear()
        self.email.clear()
        self.services_combo_box.setCurrentIndex(0)

    def search_and_create_appointment(self):
        first_name = self.first_name.text().strip().lower()
        last_name = self.last_name.text().strip().lower()
        email = self.email.text().strip().lower()
        services = self.services_combo_box.currentText().strip().lower()

        if not first_name or not last_name:
            QMessageBox.warning(self, "Missing Information", "First name and last name are required.")
            return

        try:
            cursor = self.controller.db_conn.cursor()

            # Find the patient
            if email:
                cursor.execute("""
                    SELECT * FROM patient 
                    WHERE LOWER(pat_fname) = %s AND LOWER(pat_lname) = %s AND LOWER(pat_email) = %s
                """, (first_name, last_name, email))
            else:
                cursor.execute("""
                    SELECT * FROM patient
                    WHERE LOWER(pat_fname) = %s AND LOWER(pat_lname) = %s
                """, (first_name, last_name))

            patient = cursor.fetchone()

            if patient:
                # Fetch medical history using JOIN
                cursor.execute("""
                    SELECT c.condition_name
                    FROM medical_history mh
                    JOIN condition c ON mh.condition_id = c.condition_id
                    WHERE mh.patient_id = %s
                """, (patient[0],))
                
                medical_history = [row[0] for row in cursor.fetchall()]

                patient_info = {
                    "id": patient[0],
                    "first_name": patient[1],
                    "last_name": patient[2],
                    "middle_name": patient[3],
                    "address": patient[4], 
                    "dob": patient[5],
                    "contact": patient[6],
                    "email": patient[7],
                    "emergency_contact": patient[8],
                    "services": services,
                    "medical_history": medical_history
                }

                self.controller.set_patient_data(patient_info)
                self.controller.navigate("existing_medical_history")
                print("Stored patient data:", self.controller.patient_data)
            else:
                QMessageBox.information(self, "Not Found", "No matching patient found.")

        except Exception as e:
            QMessageBox.critical(self, "Database Error", str(e))
            print(f"Database error: {str(e)}")
            self.controller.db_conn.rollback()
        finally:
            if cursor:
                cursor.close()


class existing_medical_history(QDialog):
    def __init__(self, controller):
        super().__init__()
        self.controller = controller
        loadUi("save-and-smile-desktop/existing_medical_history.ui", self)

        self.home_button.clicked.connect(lambda: self.controller.navigate("home"))
        self.appointment_request_button.clicked.connect(lambda: self.controller.navigate("appointment"))
        self.appointment_list_button.clicked.connect(lambda: self.controller.navigate("list"))
        self.patient_record_button.clicked.connect(lambda: self.controller.navigate("patient_record"))
        self.medical_history_button.clicked.connect(lambda: self.controller.navigate("medical_history_view"))
        self.dental_history_button.clicked.connect(lambda: self.controller.navigate("dental_history_view"))
        self.go_back_button.clicked.connect(lambda: self.controller.navigate("existing_patient"))

        self.disabled_from_db = set()
        self.other_checkboxes = []

        self.next_button.clicked.connect(self.save_and_next)
        self.no_checkbox.stateChanged.connect(self.toggle_checkboxes)
        self.yes_checkbox.stateChanged.connect(self.toggle_checkboxes)

    def showEvent(self, event):
        super().showEvent(event)
        self.populate_checkboxes_from_db()
        self.reset_checkboxes()
        self.load_existing_conditions()

    def populate_checkboxes_from_db(self):
        conn = create_db_connection()
        if conn:
            try:
                cursor = conn.cursor()
                cursor.execute("SELECT condition_name FROM condition ORDER BY condition_id ASC")
                conditions = cursor.fetchall()

                if self.frame_3.layout() is None:
                    main_layout = QHBoxLayout(self.frame_3)
                    self.frame_3.setLayout(main_layout)
                else:
                    main_layout = self.frame_3.layout()
                    while main_layout.count():
                        item = main_layout.takeAt(0)
                        if item.widget():
                            item.widget().deleteLater()
                        elif item.layout():
                            layout_to_delete = item.layout()
                            while layout_to_delete.count():
                                sub_item = layout_to_delete.takeAt(0)
                                if sub_item.widget():
                                    sub_item.widget().deleteLater()
                            layout_to_delete.deleteLater()

                column = QVBoxLayout()
                main_layout.addLayout(column)

                count = 0
                self.other_checkboxes.clear()

                for condition in conditions:
                    condition_name = condition[0]
                    checkbox = QCheckBox(condition_name)
                    checkbox.setEnabled(False)
                    self.other_checkboxes.append(checkbox)
                    column.addWidget(checkbox)
                    count += 1
                    if count % 6 == 0:
                        column = QVBoxLayout()
                        main_layout.addLayout(column)

                cursor.close()

            except Exception as e:
                QMessageBox.critical(self, "Database Error", f"Failed to load medical conditions: {e}")
            finally:
                conn.close()

    def reset_checkboxes(self):
        self.disabled_from_db.clear()
        for checkbox in self.other_checkboxes:
            checkbox.setChecked(False)
            checkbox.setEnabled(False)
        self.no_checkbox.setChecked(False)
        self.yes_checkbox.setChecked(False)

    def load_existing_conditions(self):
        try:
            cursor = self.controller.db_conn.cursor()
            pat_id = self.controller.get_patient_data().get("id")

            if not pat_id:
                QMessageBox.critical(self, "Error", "Patient ID not found.")
                return

            # ✅ Use JOIN to fetch condition names based on patient ID
            cursor.execute("""
                SELECT c.condition_name
                FROM medical_history mh
                JOIN condition c ON mh.condition_id = c.condition_id
                WHERE mh.patient_id = %s
            """, (pat_id,))
            existing_conditions = {row[0].lower() for row in cursor.fetchall()}

            for checkbox in self.other_checkboxes:
                if checkbox.text().lower() in existing_conditions:
                    checkbox.setChecked(True)
                    checkbox.setEnabled(False)
                    self.disabled_from_db.add(checkbox)

            cursor.close()

        except Exception as e:
            QMessageBox.critical(self, "Database Error", f"Failed to load medical history: {e}")

    def toggle_checkboxes(self, state):
        sender = self.sender()
        if sender == self.no_checkbox and state == Qt.Checked:
            self.yes_checkbox.setChecked(False)
            for checkbox in self.other_checkboxes:
                if checkbox not in self.disabled_from_db:
                    checkbox.setChecked(False)
                    checkbox.setEnabled(False)

        elif sender == self.yes_checkbox and state == Qt.Checked:
            self.no_checkbox.setChecked(False)
            for checkbox in self.other_checkboxes:
                if checkbox not in self.disabled_from_db:
                    checkbox.setEnabled(True)

    def save_and_next(self):
        if not self.yes_checkbox.isChecked() and not self.no_checkbox.isChecked():
            QMessageBox.warning(self, "Selection Required", "Please select YES or NO before proceeding.")
            return

        if self.no_checkbox.isChecked():
            self.controller.navigate("existing_dental_history")
            return

        selected_conditions = [
            cb.text() for cb in self.other_checkboxes if cb.isChecked() and cb.isEnabled()
        ]

        if not selected_conditions:
            QMessageBox.information(self, "No New Selections", "No new conditions selected to save.")
            self.controller.navigate("existing_dental_history")
            return

        self.controller.set_pending_medical_history(selected_conditions)
        self.controller.navigate("existing_dental_history")
            
class existing_dental_history(QDialog):
    def __init__(self, controller):
        super().__init__()
        self.controller = controller
        loadUi("save-and-smile-desktop/existing_dental_history.ui", self)

        self.procedure_checkboxes = []
        self.disabled_from_db = set()

        self.populate_procedures_from_db()

        # Connect checkbox signals
        self.no_checkbox.stateChanged.connect(self.on_no_checkbox_checked)
        self.yes_checkbox.stateChanged.connect(self.on_yes_checkbox_checked)

        self.set_initial_state()

        # Navigation buttons
        self.home_button.clicked.connect(lambda: self.controller.navigate("home"))
        self.appointment_request_button.clicked.connect(lambda: self.controller.navigate("appointment"))
        self.appointment_list_button.clicked.connect(lambda: self.controller.navigate("list"))
        self.patient_record_button.clicked.connect(lambda: self.controller.navigate("patient_record"))
        self.medical_history_button.clicked.connect(lambda: self.controller.navigate("medical_history_view"))
        self.dental_history_button.clicked.connect(lambda: self.controller.navigate("dental_history_view"))
        self.go_back_button.clicked.connect(lambda: self.controller.navigate("existing_medical_history"))
        self.submit_button.clicked.connect(self.submit_dental_history)

    def showEvent(self, event):
        super().showEvent(event)
        self.set_initial_state()
        self.load_existing_procedures()

    def set_initial_state(self):
        # Block signals to prevent unwanted triggers during setup
        self.no_checkbox.blockSignals(True)
        self.yes_checkbox.blockSignals(True)

        self.no_checkbox.setChecked(False)
        self.yes_checkbox.setChecked(False)

        self.no_checkbox.blockSignals(False)
        self.yes_checkbox.blockSignals(False)

        self.dental_visit_date.setEnabled(False)
        self.set_procedure_checkboxes_enabled(False)

        # Uncheck all checkboxes except those disabled from DB (which remain checked and disabled)
        for cb in self.procedure_checkboxes:
            if cb not in self.disabled_from_db:
                cb.setChecked(False)
                cb.setEnabled(False)

    def set_procedure_checkboxes_enabled(self, state):
        for cb in self.procedure_checkboxes:
            if cb not in self.disabled_from_db:
                cb.setEnabled(state)

    def on_no_checkbox_checked(self, state):
        if state == Qt.Checked:
            # Uncheck yes_checkbox without triggering signals
            self.yes_checkbox.blockSignals(True)
            self.yes_checkbox.setChecked(False)
            self.yes_checkbox.blockSignals(False)

            self.dental_visit_date.setEnabled(False)
            self.set_procedure_checkboxes_enabled(False)

            # Uncheck all procedure checkboxes except disabled ones
            for cb in self.procedure_checkboxes:
                if cb not in self.disabled_from_db:
                    cb.setChecked(False)
        else:
            # When unchecked, also uncheck yes_checkbox to keep both unchecked
            self.yes_checkbox.blockSignals(True)
            self.yes_checkbox.setChecked(False)
            self.yes_checkbox.blockSignals(False)

    def on_yes_checkbox_checked(self, state):
        if state == Qt.Checked:
            # Uncheck no_checkbox without triggering signals
            self.no_checkbox.blockSignals(True)
            self.no_checkbox.setChecked(False)
            self.no_checkbox.blockSignals(False)

            self.dental_visit_date.setEnabled(True)
            self.set_procedure_checkboxes_enabled(True)
        else:
            self.dental_visit_date.setEnabled(False)
            self.set_procedure_checkboxes_enabled(False)

            self.no_checkbox.blockSignals(True)
            self.no_checkbox.setChecked(False)
            self.no_checkbox.blockSignals(False)

            # Uncheck all procedure checkboxes except disabled ones
            for cb in self.procedure_checkboxes:
                if cb not in self.disabled_from_db:
                    cb.setChecked(False)

            self.dental_visit_date.clear()

    def populate_procedures_from_db(self):
        conn = self.controller.db_conn
        if not conn:
            print("No database connection")
            return

        try:
            cursor = conn.cursor()
            cursor.execute("SELECT procedure_id, procedure_name FROM procedure ORDER BY procedure_name ASC")
            procedures = cursor.fetchall()

            # Clear layout if it exists
            if self.frame3.layout() is None:
                main_layout = QHBoxLayout(self.frame3)
                self.frame3.setLayout(main_layout)
            else:
                main_layout = self.frame3.layout()
                while main_layout.count():
                    item = main_layout.takeAt(0)
                    if item.widget():
                        item.widget().deleteLater()
                    elif item.layout():
                        sub_layout = item.layout()
                        while sub_layout.count():
                            sub_item = sub_layout.takeAt(0)
                            if sub_item.widget():
                                sub_item.widget().deleteLater()
                        sub_layout.deleteLater()

            self.procedure_checkboxes = []
            column = QVBoxLayout()
            main_layout.addLayout(column)

            count = 0
            for proc_id, proc_name in procedures:
                checkbox = QCheckBox(proc_name)
                checkbox.procedure_id = proc_id
                checkbox.setEnabled(False)  # initially disabled until yes_checkbox is checked
                column.addWidget(checkbox)
                self.procedure_checkboxes.append(checkbox)

                count += 1
                if count % 6 == 0:
                    column = QVBoxLayout()
                    main_layout.addLayout(column)

            cursor.close()
        except Exception as e:
            print("Failed to load dental procedures:", e)

    def load_existing_procedures(self):
        try:
            cursor = self.controller.db_conn.cursor()
            pat_id = self.controller.get_patient_data().get("id")
            if not pat_id:
                QMessageBox.critical(self, "Error", "Patient ID not found.")
                return

            cursor.execute("""
                SELECT p.procedure_name
                FROM dental_history dh
                JOIN procedure p ON dh.procedure_id = p.procedure_id
                WHERE dh.patient_id = %s
            """, (pat_id,))
            existing_procedures = {row[0].lower() for row in cursor.fetchall()}

            self.disabled_from_db.clear()
            for cb in self.procedure_checkboxes:
                if cb.text().lower() in existing_procedures:
                    cb.setChecked(True)
                    cb.setEnabled(False)
                    self.disabled_from_db.add(cb)
                else:
                    cb.setChecked(False)
                    cb.setEnabled(False)

            cursor.close()
        except Exception as e:
            QMessageBox.critical(self, "Database Error", f"Failed to load dental history: {e}")

    def submit_dental_history(self):
        selected_procedures = [cb.procedure_id for cb in self.procedure_checkboxes if cb.isChecked()]
        visit_date = self.dental_visit_date.date().toPyDate()

        if not selected_procedures:
            QMessageBox.warning(self, "Warning", "Please select at least one dental procedure.")
            return

        try:
            cursor = self.controller.db_conn.cursor()
            pat_data = self.controller.get_patient_data()
            pat_id = pat_data.get("id")
            current_timestamp = datetime.now()

            # 🔍 Get services_id from services name
            cursor.execute("SELECT services_id FROM services WHERE services_name ILIKE %s", (pat_data["services"],))
            service_result = cursor.fetchone()

            if not service_result:
                QMessageBox.critical(self, "Error", f"Service '{pat_data['services']}' not found in database.")
                return

            services_id = service_result[0]

            pending_conditions = self.controller.get_pending_medical_history()  # List of condition names
            print("DEBUG - Pending Medical Conditions:", pending_conditions)  # 🐞 Debug print

            for condition_name in pending_conditions:
                print(f"DEBUG - Checking condition name: {condition_name}")  # 🐞 Debug print
                cursor.execute("SELECT condition_id FROM condition WHERE condition_name ILIKE %s", (condition_name,))
                condition_result = cursor.fetchone()

                if condition_result:
                    condition_id = condition_result[0]
                    print(f"DEBUG - Found condition_id for '{condition_name}': {condition_id}")  # 🐞 Debug print
                    cursor.execute(
                        "INSERT INTO medical_history (patient_id, condition_id, recorded_at) VALUES (%s, %s, %s)",
                        (pat_id, condition_id, current_timestamp)
                    )
                else:
                    print(f"DEBUG - Condition '{condition_name}' not found in database!")  # 🐞 Debug warning


            # 🦷 Insert selected dental history records
            for proc_id in selected_procedures:
                cursor.execute(
                    "INSERT INTO dental_history (patient_id, visit_date, procedure_id) VALUES (%s, %s, %s)",
                    (pat_id, visit_date, proc_id)
                )

            # 📅 Insert appointment record with services_id
            cursor.execute("""
                INSERT INTO appointment (
                    pat_id, first_name, last_name, middle_name, email, contact,
                    appointment_date, appointment_time, status, appointment_type,
                    approved_at, completed_at, dob, address, services_id
                ) VALUES (%s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s)
            """, (
                pat_id, pat_data["first_name"], pat_data["last_name"], pat_data.get("middle_name"),
                pat_data["email"], pat_data["contact"],
                current_timestamp.date(), current_timestamp.time(), 'completed', 'walkin',
                current_timestamp, current_timestamp, pat_data["dob"], pat_data["address"],
                services_id
            ))

            self.controller.db_conn.commit()
            cursor.close()
            QMessageBox.information(self, "Success", "Dental history and appointment saved successfully.")
            self.controller.navigate("home")

        except Exception as e:
            self.controller.db_conn.rollback()
            QMessageBox.critical(self, "Database Error", f"An error occurred: {e}")


class appointment_request(QDialog):
    def __init__(self, controller):
        super().__init__()
        self.controller = controller
        loadUi("save-and-smile-desktop/appointment_request.ui", self)
        self.load_appointments()

        self.timer = QTimer(self)
        self.timer.timeout.connect(self.load_appointments)
        self.timer.start(5000)  

        self.home_button.clicked.connect(lambda: self.controller.navigate("home"))
        self.walk_in_button.clicked.connect(lambda: self.controller.navigate("walk_in"))
        self.appointment_list_button.clicked.connect(lambda: self.controller.navigate("list"))
        self.patient_record_button.clicked.connect(lambda: self.controller.navigate("patient_record"))
        self.medical_history_button.clicked.connect(lambda: self.controller.navigate("medical_history_view"))
        self.dental_history_button.clicked.connect(lambda: self.controller.navigate("dental_history_view"))
        self.confirm_button.clicked.connect(self.confirm_appointment)
        self.go_back_button.clicked.connect(lambda: self.controller.navigate("home"))
    
    def showEvent(self, event):
        super().showEvent(event)
        self.load_appointments()
        self.timer.start(5000)

    def hideEvent(self, event):
        super().hideEvent(event)
        self.timer.stop()

    def load_appointments(self):
        try:
            cursor = self.controller.db_conn.cursor()

            cursor.execute("""
                SELECT 
                    a.appointment_id, 
                    a.first_name, 
                    a.last_name, 
                    a.email, 
                    a.contact, 
                    a.appointment_date, 
                    a.appointment_time, 
                    s.services_name
                FROM appointment a
                LEFT JOIN services s ON a.services_id = s.services_id
                WHERE a.status = 'pending'
                ORDER BY a.appointment_date, a.appointment_time
            """)

            results = cursor.fetchall()

            model = QStandardItemModel()
            headers = ["Appointment ID", "First Name", "Last Name", "Email", "Contact", "Date", "Time", "Service"]
            model.setHorizontalHeaderLabels(headers)

            for row in results:
                items = [QStandardItem(str(item)) if item is not None else QStandardItem("") for item in row]
                model.appendRow(items)

            self.appointment_list_view.setModel(model)
            self.appointment_list_view.setColumnHidden(0, True)  # Hide appointment_id
            self.appointment_list_view.resizeColumnsToContents()
            self.appointment_list_view.horizontalHeader().setSectionResizeMode(QHeaderView.Stretch)

            cursor.close()

        except Exception as e:
            QMessageBox.critical(self, "Error", f"Failed to load appointments:\n{e}")

    def confirm_appointment(self):
        selected = self.appointment_list_view.selectionModel().selectedRows()
        if not selected:
            QMessageBox.warning(self, "No Selection", "Please select a row first.")
            return

        index = selected[0]
        appointment_id = int(index.sibling(index.row(), 0).data())  # Hidden appointment_id

        try:
            cursor = self.controller.db_conn.cursor()

            cursor.execute("""
                SELECT 
                    a.first_name, 
                    a.last_name, 
                    a.email, 
                    a.appointment_date, 
                    a.appointment_time, 
                    s.services_name 
                FROM appointment a
                LEFT JOIN services s ON a.services_id = s.services_id
                WHERE a.appointment_id = %s
            """, (appointment_id,))
            result = cursor.fetchone()

            if result:
                first_name, last_name, email, appointment_date, appointment_time, services_name = result

                appointment_datetime = datetime.combine(appointment_date, appointment_time)
                formatted_date = appointment_datetime.strftime("%Y-%m-%d %I:%M %p")

                cursor.execute("""
                    UPDATE appointment 
                    SET status = 'approved', approved_at = NOW()
                    WHERE appointment_id = %s
                """, (appointment_id,))
                self.controller.db_conn.commit()

                service = authenticate_google_account()
                if service:
                    subject = "Your Appointment is Confirmed"
                    send_email(service, email, subject, first_name, last_name, formatted_date, services_name)

                QMessageBox.information(self, "Success", f"Appointment confirmed and email sent!")
                self.load_appointments()
            else:
                QMessageBox.warning(self, "Not Found", "Could not find appointment details.")

            cursor.close()

        except Exception as e:
            self.controller.db_conn.rollback()
            QMessageBox.critical(self, "Error", f"Failed to confirm appointment:\n{e}")


class patient_record(QDialog):
    def __init__(self, controller):
        super().__init__()
        self.controller = controller
        loadUi("save-and-smile-desktop/patient_record.ui", self)

        self.home_button.clicked.connect(lambda: self.controller.navigate("home"))
        self.walk_in_button.clicked.connect(lambda: self.controller.navigate("walk_in"))
        self.appointment_request_button.clicked.connect(lambda: self.controller.navigate("appointment"))
        self.appointment_list_button.clicked.connect(lambda: self.controller.navigate("list"))
        self.medical_history_button.clicked.connect(lambda: self.controller.navigate("medical_history_view"))
        self.dental_history_button.clicked.connect(lambda: self.controller.navigate("dental_history_view"))
        self.go_back_button.clicked.connect(lambda: self.controller.navigate("home"))

        self.search_patient.textChanged.connect(self.search_patient_records)

        self.timer = QTimer(self)
        self.timer.timeout.connect(self.load_patient_record)
        self.timer.start(10000)

    def showEvent(self, event):
        super().showEvent(event)
        self.timer.start(5000)
        self.search_patient.clear()
        self.load_patient_record()

    def hideEvent(self, event):
        super().hideEvent(event)
        self.timer.stop()

    def load_patient_record(self):
        query = """
            SELECT id, pat_fname, pat_lname, pat_email, pat_contact, pat_dob
            FROM patient
            ORDER BY created_at DESC
        """
        self.load_patients_from_query(query)

    def search_patient_records(self):
        keyword = self.search_patient.text().strip()

        if keyword == "":
            self.timer.start(10000)
            self.load_patient_record()
            return

        self.timer.stop()

        query = """
            SELECT id, pat_fname, pat_lname, pat_email, pat_contact, pat_dob
            FROM patient
            WHERE pat_fname ILIKE %s OR pat_lname ILIKE %s
            ORDER BY created_at DESC
        """
        param = f"%{keyword}%"
        self.load_patients_from_query(query, (param, param))

    def load_patients_from_query(self, query, params=None):
        try:
            cursor = self.controller.db_conn.cursor()
            cursor.execute(query, params if params else ())
            rows = cursor.fetchall()

            model = QStandardItemModel()
            model.setHorizontalHeaderLabels(["FIRST NAME", "LAST NAME", "EMAIL", "CONTACT", "DATE OF BIRTH"])

            for row in rows:
                # row = (id, pat_fname, pat_lname, pat_email, pat_contact, pat_dob)
                display_fields = row[1:6]  # Exclude id, get pat_fname to pat_dob
                items = [QStandardItem(str(field)) for field in display_fields]
                model.appendRow(items)

            self.patient_record_view.setModel(model)
            self.patient_record_view.horizontalHeader().setSectionResizeMode(QHeaderView.Stretch)
            cursor.close()

        except Exception as e:
            QMessageBox.critical(self, "Error", f"Failed to load patients:\n{e}")

class appointment_list(QDialog):
    def __init__(self, controller):
        super().__init__()
        self.controller = controller

        loadUi("save-and-smile-desktop/appointment_list.ui", self)

        self.home_button.clicked.connect(lambda: self.controller.navigate("home"))
        self.walk_in_button.clicked.connect(lambda: self.controller.navigate("walk_in"))
        self.appointment_request_button.clicked.connect(lambda: self.controller.navigate("appointment"))
        # self.appointment_list_button.clicked.connect(lambda: self.controller.navigate("list"))
        self.patient_record_button.clicked.connect(lambda: self.controller.navigate("patient_record"))
        self.medical_history_button.clicked.connect(lambda: self.controller.navigate("medical_history_view"))
        self.dental_history_button.clicked.connect(lambda: self.controller.navigate("dental_history_view"))

        self.go_back_button.clicked.connect(lambda: self.controller.navigate("home"))

        self.timer = QTimer(self)
        self.timer.timeout.connect(self.load_appointment_list)
        self.timer.start(5000)

        self.completed_button.clicked.connect(self.complete_appointment)
        self.cancel_button.clicked.connect(self.cancel_appointment)
        self.reschedule_button.clicked.connect(self.reschedule_appointment)

    def showEvent(self, event):
        super().showEvent(event)
        self.load_appointment_list()
        self.timer.start(5000)
        self.mark_no_shows_and_send_emails()

    def hideEvent(self, event):
        super().hideEvent(event)
        self.timer.stop()

    def load_appointment_list(self):
        try:
            cursor = self.controller.db_conn.cursor()

            query = """
                SELECT 
                    a.appointment_id,
                    a.first_name,
                    a.last_name,
                    s.services_name,
                    a.appointment_date,
                    a.appointment_time,
                    a.status
                FROM appointment a
                LEFT JOIN services s ON a.services_id = s.services_id
                WHERE a.status != 'pending'
                ORDER BY a.status;
            """
            cursor.execute(query)
            appointments = cursor.fetchall()

            model = QStandardItemModel()
            headers = ["ID", "First Name", "Last Name", "Service", "Date", "Time", "Status"]
            model.setHorizontalHeaderLabels(headers)

            for row_data in appointments:
                appointment_id, first_name, last_name, service, date, time, status = row_data
                
                date_str = date.strftime("%Y-%m-%d") if date else ""
                # Format time without milliseconds, fallback empty string if None
                time_str = time.strftime("%H:%M:%S") if time else ""
                # Handle possible None service
                service_str = service if service is not None else ""

                row_items = [
                    QStandardItem(str(appointment_id)),
                    QStandardItem(first_name),
                    QStandardItem(last_name),
                    QStandardItem(service_str),
                    QStandardItem(date_str),
                    QStandardItem(time_str),
                    QStandardItem(status)
                ]
                model.appendRow(row_items)

            self.appointment_list_view.setModel(model)
            self.appointment_list_view.setColumnHidden(0, True)  # Hide the ID column
            self.appointment_list_view.resizeColumnsToContents()
            self.appointment_list_view.horizontalHeader().setSectionResizeMode(QHeaderView.Stretch)

        except Exception as e:
            QMessageBox.critical(self, "Error", f"Failed to load appointments: {e}")


    def complete_appointment(self):
        selected = self.appointment_list_view.selectionModel().selectedRows()
        if not selected:
            QMessageBox.warning(self, "No Selection", "Please select a row first.")
            return

        index = selected[0]
        appointment_id = int(index.sibling(index.row(), 0).data())

        try:
            cursor = self.controller.db_conn.cursor()

            # Fetch appointment info including status
            cursor.execute("""
                SELECT first_name, last_name, middle_name, email, contact, appointment_date, appointment_time, dob, address, status
                FROM appointment 
                WHERE appointment_id = %s
            """, (appointment_id,))
            result = cursor.fetchone()

            if not result:
                QMessageBox.warning(self, "Not Found", "Appointment not found.")
                return

            first_name, last_name, middle_name, email, contact, appointment_date, appointment_time, dob, address, status = result

            # Check appointment status for edge cases
            if status == 'cancelled':
                QMessageBox.warning(self, "Cancelled", "Cannot complete a cancelled appointment.")
                return
            elif status == 'completed':
                QMessageBox.information(self, "Already Completed", "Appointment is already completed.")
                return
            elif status == 'no_show':
                QMessageBox.warning(self, "No Show", "Cannot complete a no-show appointment.")
                return

            # Combine date and time for display
            try:
                appointment_datetime = datetime.combine(appointment_date, appointment_time)
                formatted_datetime = appointment_datetime.strftime("%Y-%m-%d %I:%M %p")
            except Exception as e:
                print(f"Error combining date and time: {e}")
                formatted_datetime = "Invalid date/time"

            # Check if patient exists
            cursor.execute("""
                SELECT id FROM patient 
                WHERE pat_email = %s AND pat_fname = %s AND pat_lname = %s AND pat_dob = %s
            """, (email, first_name, last_name, dob))
            patient = cursor.fetchone()

            if patient:
                patient_id = patient[0]
            else:
                # Insert new patient
                cursor.execute("""
                    INSERT INTO patient (pat_fname, pat_lname, pat_mname, pat_email, pat_contact, pat_dob, pat_address)
                    VALUES (%s, %s, %s, %s, %s, %s, %s)
                    RETURNING id
                """, (first_name, last_name, middle_name, email, contact, dob, address))
                patient_id = cursor.fetchone()[0]

            # Insert medical history if any exists
            cursor.execute("""
                SELECT COUNT(*) FROM appointment_medical_history WHERE appointment_id = %s
            """, (appointment_id,))
            med_count = cursor.fetchone()[0]
            if med_count > 0:
                cursor.execute("""
                    INSERT INTO medical_history (patient_id, condition_id, recorded_at)
                    SELECT %s, condition_id, recorded_at FROM appointment_medical_history
                    WHERE appointment_id = %s
                """, (patient_id, appointment_id))

            # Insert dental history if any exists
            cursor.execute("""
                SELECT visit_date, procedure_id FROM appointment_DENTAL_HISTORY
                WHERE appointment_id = %s
            """, (appointment_id,))
            dental_rows = cursor.fetchall()
            if dental_rows:
                for visit_date, procedure_id in dental_rows:
                    cursor.execute("""
                        INSERT INTO dental_history (patient_id, visit_date, procedure_id)
                        VALUES (%s, %s, %s)
                    """, (patient_id, visit_date, procedure_id))

            # Update appointment as completed with linked patient
            cursor.execute("""
                UPDATE appointment 
                SET pat_id = %s, status = 'completed', completed_at = CURRENT_TIMESTAMP 
                WHERE appointment_id = %s
            """, (patient_id, appointment_id))

            # Cleanup histories from appointment tables
            cursor.execute("DELETE FROM appointment_medical_history WHERE appointment_id = %s", (appointment_id,))
            cursor.execute("DELETE FROM appointment_DENTAL_HISTORY WHERE appointment_id = %s", (appointment_id,))

            self.controller.db_conn.commit()

            QMessageBox.information(self, "Success", f"Appointment {appointment_id} completed. Appointment date: {formatted_datetime}")

            self.load_appointment_list()

        except Exception as e:
            self.controller.db_conn.rollback()
            QMessageBox.critical(self, "Error", f"Failed to complete appointment:\n{e}")

    def cancel_appointment(self):
        selected = self.appointment_list_view.selectionModel().selectedRows()
        if not selected:
            QMessageBox.warning(self, "No Selection", "Please select a row to cancel.")
            return

        index = selected[0]
        appointment_id = int(index.sibling(index.row(), 0).data())

        confirm = QMessageBox.question(
            self,
            "Confirm Cancellation",
            f"Are you sure you want to cancel appointment ID {appointment_id}?",
            QMessageBox.Yes | QMessageBox.No
        )

        if confirm == QMessageBox.No:
            return

        try:
            cursor = self.controller.db_conn.cursor()

            # Fetch appointment info including status
            cursor.execute("""
                SELECT first_name, last_name, email, appointment_date, appointment_time, status
                FROM appointment
                WHERE appointment_id = %s
            """, (appointment_id,))
            data = cursor.fetchone()

            if not data:
                QMessageBox.warning(self, "Not Found", "Appointment not found.")
                return

            first_name, last_name, email, app_date, app_time, status = data

            # Worst case checks for status
            if status == 'cancelled':
                QMessageBox.information(self, "Already Cancelled", "This appointment is already cancelled.")
                return
            elif status == 'completed':
                QMessageBox.information(self, "Already Completed", "Cannot cancel an appointment that is already completed.")
                return
            elif status == 'no_show':
                QMessageBox.warning(self, "No Show", "Cannot cancel an appointment marked as no-show.")
                return

            formatted_datetime = datetime.combine(app_date, app_time).strftime("%Y-%m-%d %I:%M %p")

            # Update appointment status to cancelled
            cursor.execute("""
                UPDATE appointment
                SET status = 'cancelled'
                WHERE appointment_id = %s
            """, (appointment_id,))

            self.controller.db_conn.commit()

            # Send cancellation email (assuming these functions are defined elsewhere)
            service = authenticate_google_account()
            if service:
                subject = "Appointment Cancelled - Save and Smile Dental Clinic"
                send_cancellation_email(
                    service,
                    to=email,
                    subject=subject,
                    first_name=first_name,
                    last_name=last_name,
                    current_timestamp=formatted_datetime,
                    services=""  # adjust if needed
                )

            QMessageBox.information(self, "Cancelled", f"Appointment ID {appointment_id} has been cancelled.")
            self.load_appointment_list()

        except Exception as e:
            self.controller.db_conn.rollback()
            QMessageBox.critical(self, "Error", f"Failed to cancel appointment:\n{e}")

    def mark_no_shows_and_send_emails(self):
        try:
            cursor = self.controller.db_conn.cursor()

            # Debug print
            print("Running no-show check for appointments on:", datetime.today().date())

            cursor.execute("""
                SELECT appointment_id, first_name, last_name, email, appointment_date, appointment_time, status
                FROM appointment
                WHERE status NOT IN ('completed', 'cancelled', 'no_show')
                AND appointment_date = CURRENT_DATE - INTERVAL '1 day'
            """)

            missed_appointments = cursor.fetchall()

            print(f"Found {len(missed_appointments)} appointments to mark as no_show.")

            service = authenticate_google_account()
            if not service:
                print("Google authentication failed, emails won't be sent.")

            for row in missed_appointments:
                appointment_id, first_name, last_name, email, app_date, app_time, current_status = row

                # Validate critical fields
                if not email:
                    print(f"Skipping appointment {appointment_id} due to missing email.")
                    continue

                if not app_date or not app_time:
                    print(f"Skipping appointment {appointment_id} due to missing date/time.")
                    continue

                try:
                    formatted_datetime = datetime.combine(app_date, app_time).strftime("%Y-%m-%d %I:%M %p")
                except Exception as e:
                    print(f"Error formatting date/time for appointment {appointment_id}: {e}")
                    formatted_datetime = "Unknown date/time"

                # Update status to 'no_show'
                cursor.execute("""
                    UPDATE appointment
                    SET status = 'no_show'
                    WHERE appointment_id = %s
                """, (appointment_id,))

                print(f"Appointment {appointment_id} marked as no_show.")

                # Send no show email if authenticated
                if service:
                    subject = "Appointment No Show - Save and Smile Dental Clinic"
                    try:
                        send_no_show_email(
                            service,
                            to=email,
                            subject=subject,
                            first_name=first_name,
                            last_name=last_name,
                            current_timestamp=formatted_datetime,
                            services=""  # no services_availed field
                        )
                        print(f"No-show email sent to {email} for appointment {appointment_id}.")
                    except Exception as e:
                        print(f"Failed to send email for appointment {appointment_id}: {e}")

            self.controller.db_conn.commit()
            cursor.close()

        except Exception as e:
            self.controller.db_conn.rollback()
            print(f"Error while updating no shows: {e}")

    def reschedule_appointment(self):
        selected = self.appointment_list_view.selectionModel().selectedRows()
        if not selected:
            QMessageBox.warning(self, "No Selection", "Please select an appointment to reschedule.")
            return

        index = selected[0]
        appointment_id = int(index.sibling(index.row(), 0).data())

        try:
            cursor = self.controller.db_conn.cursor()
            cursor.execute("""
                SELECT first_name, last_name, email, appointment_date, appointment_time, status
                FROM appointment
                WHERE appointment_id = %s
            """, (appointment_id,))
            result = cursor.fetchone()

            if not result:
                QMessageBox.warning(self, "Not Found", "Appointment not found.")
                return

            first_name, last_name, email, app_date, app_time, status = result

            if status in ('cancelled',):
                QMessageBox.warning(self, "Cancelled", "Cannot reschedule a cancelled appointment.")
                return
            if status in ('completed',):
                QMessageBox.information(self, "Already Completed", "This appointment has already been completed.")
                return
            if status == 'no_show':
                QMessageBox.warning(self, "No Show", "Cannot reschedule a no-show appointment.")
                return

            if not email or not app_date or not app_time:
                QMessageBox.warning(self, "Invalid Data", "Appointment data incomplete. Cannot reschedule.")
                return

            try:
                formatted_datetime = datetime.combine(app_date, app_time).strftime("%Y-%m-%d %I:%M %p")
            except Exception as e:
                formatted_datetime = "Unknown date/time"

            cursor.execute("""
                UPDATE appointment
                SET status = 'reschedule'
                WHERE appointment_id = %s
            """, (appointment_id,))
            self.controller.db_conn.commit()

            service = authenticate_google_account()
            if service:
                subject = "Appointment Rescheduling - Save and Smile Dental Clinic"
                send_reschedule_email(
                    service=service,
                    to=email,
                    subject=subject,
                    first_name=first_name,
                    last_name=last_name,
                    current_timestamp=formatted_datetime,
                    services=""  # no services_availed field anymore
                )

            QMessageBox.information(self, "Rescheduled", f"Appointment ID {appointment_id} marked for rescheduling.")
            self.load_appointment_list()

        except Exception as e:
            self.controller.db_conn.rollback()
            QMessageBox.critical(self, "Error", f"Failed to mark reschedule:\n{e}")

class medical_history_view(QDialog):
    def __init__(self, controller):
        super().__init__()
        self.controller = controller
        loadUi("save-and-smile-desktop/medical_history_view.ui", self)

        self.home_button.clicked.connect(lambda: self.controller.navigate("home"))
        self.walk_in_button.clicked.connect(lambda: self.controller.navigate("walk_in"))
        self.appointment_request_button.clicked.connect(lambda: self.controller.navigate("appointment"))
        self.appointment_list_button.clicked.connect(lambda: self.controller.navigate("list"))
        self.patient_record_button.clicked.connect(lambda: self.controller.navigate("patient_record"))
        self.dental_history_button.clicked.connect(lambda: self.controller.navigate("dental_history_view"))

        self.go_back_button.clicked.connect(lambda: self.controller.navigate("home"))
        self.search_patient.textChanged.connect(self.perform_search)

        self.timer = QTimer(self)
        self.timer.timeout.connect(self.load_medical_history)

    def hideEvent(self, event):
        super().hideEvent(event)
        self.timer.stop()

    def showEvent(self, event):
        super().showEvent(event)
        self.timer.start(10000)
        self.search_patient.clear()
        self.load_medical_history()

    def load_medical_history(self):
        query = """
            SELECT 
                mh.id,
                p.id AS patient_id,
                p.pat_fname,
                p.pat_lname,
                c.condition_name,
                mh.recorded_at
            FROM medical_history mh
            JOIN patient p ON mh.patient_id = p.id
            JOIN condition c ON mh.condition_id = c.condition_id
            ORDER BY mh.recorded_at DESC
        """
        self.load_history_from_query(query)

    def perform_search(self):
        keyword = self.search_patient.text().strip()

        if keyword == "":
            self.load_medical_history()
            return

        query = """
            SELECT 
                mh.id,
                p.id AS patient_id,
                p.pat_fname,
                p.pat_lname,
                c.condition_name,
                mh.recorded_at
            FROM medical_history mh
            JOIN patient p ON mh.patient_id = p.id
            JOIN condition c ON mh.condition_id = c.condition_id
            WHERE p.pat_fname ILIKE %s OR p.pat_lname ILIKE %s
            ORDER BY mh.recorded_at DESC
        """
        param = f"%{keyword}%"
        self.load_history_from_query(query, (param, param))

    def load_history_from_query(self, query, params=None):
        try:
            cursor = self.controller.db_conn.cursor()
            cursor.execute(query, params if params else ())
            rows = cursor.fetchall()

            model = QStandardItemModel()
            model.setHorizontalHeaderLabels([
                "First Name", "Last Name", "Condition Name", "Recorded At"
            ])

            for row in rows:
                # row = (mh.id, patient_id, pat_fname, pat_lname, condition_name, recorded_at)
                display_fields = list(row[2:])  # Start from index 2

                # Format 'recorded_at' (index 3 of display_fields) to remove milliseconds
                if isinstance(display_fields[3], (str,)):
                    # In case it's already a string, just slice
                    display_fields[3] = display_fields[3].split('.')[0]
                else:
                    # If it's a datetime object
                    display_fields[3] = display_fields[3].strftime('%Y-%m-%d %H:%M:%S')

                items = [QStandardItem(str(field)) for field in display_fields]
                model.appendRow(items)

            self.medical_history_view.setModel(model)
            self.medical_history_view.horizontalHeader().setSectionResizeMode(QHeaderView.Stretch)
            cursor.close()

        except Exception as e:
            QMessageBox.critical(self, "Error", f"Failed to load medical history:\n{e}")

class dental_history_view(QDialog):
    def __init__(self, controller):
        super().__init__()
        self.controller = controller
        loadUi("save-and-smile-desktop/dental_history_view.ui", self)

        self.home_button.clicked.connect(lambda: self.controller.navigate("home"))
        self.walk_in_button.clicked.connect(lambda: self.controller.navigate("walk_in"))
        self.appointment_request_button.clicked.connect(lambda: self.controller.navigate("appointment"))
        self.appointment_list_button.clicked.connect(lambda: self.controller.navigate("list"))
        self.patient_record_button.clicked.connect(lambda: self.controller.navigate("patient_record"))
        self.medical_history_button.clicked.connect(lambda: self.controller.navigate("medical_history_view"))
        # self.dental_history_button.clicked.connect(lambda: self.controller.navigate("dental_history_view"))

        self.go_back_button.clicked.connect(lambda: self.controller.navigate("home"))
        self.search_patient.textChanged.connect(self.dental_search_patient)

        self.timer = QTimer(self)
        self.timer.timeout.connect(self.load_dental_history)

    def hideEvent(self, event):
        super().hideEvent(event)
        self.timer.stop()

    def showEvent(self, event):
        super().showEvent(event)
        self.timer.start(10000)
        self.search_patient.clear()
        self.load_dental_history()

    def load_dental_history(self):
        query = """
            SELECT 
                dh.id,
                p.id AS patient_id,
                p.pat_fname,
                p.pat_lname,
                dh.visit_date,
                pr.procedure_name,
                dh.recorded_at
            FROM DENTAL_HISTORY dh
            JOIN patient p ON dh.patient_id = p.id
            JOIN procedure pr ON dh.procedure_id = pr.procedure_id
            ORDER BY dh.recorded_at DESC
        """
        self.load_history_from_query(query)

    def dental_search_patient(self):
        keyword = self.search_patient.text().strip()

        if keyword == "":
            self.load_dental_history()
            return

        query = """
            SELECT 
                dh.id,
                p.id AS patient_id,
                p.pat_fname,
                p.pat_lname,
                dh.visit_date,
                pr.procedure_name,
                dh.recorded_at
            FROM DENTAL_HISTORY dh
            JOIN patient p ON dh.patient_id = p.id
            JOIN procedure pr ON dh.procedure_id = pr.procedure_id
            WHERE p.pat_fname ILIKE %s OR p.pat_lname ILIKE %s
            ORDER BY dh.recorded_at DESC
        """
        param = f"%{keyword}%"
        self.load_history_from_query(query, (param, param))

    def load_history_from_query(self, query, params=None):
        try:
            cursor = self.controller.db_conn.cursor()
            cursor.execute(query, params if params else ())
            rows = cursor.fetchall()

            model = QStandardItemModel()
            model.setHorizontalHeaderLabels([
                "First Name", "Last Name", "Visit Date", "Procedure Done", "Recorded At"
            ])

            for row in rows:
                # row = (dh.id, patient_id, pat_fname, pat_lname, visit_date, procedure_name, recorded_at)
                display_fields = list(row[2:])  # Exclude dh.id and patient_id

                # Format 'visit_date' and 'recorded_at' to remove milliseconds if they exist
                for i in [2, 4]:  # Indices in display_fields for visit_date and recorded_at
                    if isinstance(display_fields[i], str):
                        display_fields[i] = display_fields[i].split('.')[0]
                    else:
                        display_fields[i] = display_fields[i].strftime('%Y-%m-%d %H:%M:%S')

                items = [QStandardItem(str(field)) for field in display_fields]
                model.appendRow(items)

            self.dental_history_view.setModel(model)
            self.dental_history_view.horizontalHeader().setSectionResizeMode(QHeaderView.Stretch)
            cursor.close()

        except Exception as e:
            QMessageBox.critical(self, "Error", f"Failed to load dental history:\n{e}")
    
if __name__ == '__main__':
    app = QApplication(sys.argv)
    widget = QtWidgets.QStackedWidget()
    controller = AppController(widget)
    screen = QDesktopWidget().screenGeometry()
    # print(f"Screen size: {screen.width()}x{screen.height()}")
    widget.setFixedWidth(screen.width())
    widget.setFixedHeight(screen.height())
    widget.showFullScreen()
    
    
    sys.exit(app.exec_())
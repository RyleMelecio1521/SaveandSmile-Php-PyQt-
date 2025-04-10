import sys
import psycopg2
from PyQt5.QtWidgets import QDialog, QApplication, QMessageBox
from PyQt5 import QtWidgets
from PyQt5.uic import loadUi

class login(QDialog):
    def __init__(self):
        super(login, self).__init__()
        loadUi("SaveandSmile-php-pyqt-/save-and-smile-desktop/login.ui", self)
        self.login_button.clicked.connect(self.loginfunction)
        self.password.setEchoMode(QtWidgets.QLineEdit.Password)
    
    def loginfunction(self):
        username = self.username.text()
        password = self.password.text()
        
        conn = self.connect_to_db()
        
        if conn:
            if self.verify_login(conn, username, password):
                print(f"Successfully logged in with username: {username} || password: {password}")
                self.go_to_homepage()
            else:
                self.show_error_message()
            conn.close()
        else:
            self.show_error_message()

    def connect_to_db(self):
        try:
            conn = psycopg2.connect(
                dbname="admin",
                user="postgres",
                password="123",
                host="localhost",
                port="5432"
            )
            print("Connected to the database successfully.")
            return conn
        except Exception as e:
            print(f"Error connecting to database: {e}")
            return None
    
    def verify_login(self, conn, username, password):
        try:
            cursor = conn.cursor()

            cursor.execute("SELECT * FROM ADMIN WHERE USERNAME = 'admin' AND PASSWORD = 'admin'", (username, password))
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
    
    def home_page_function(self):
        pass

app = QApplication(sys.argv)
mainwindow = login()
widget = QtWidgets.QStackedWidget()
widget.addWidget(mainwindow)
widget.setFixedWidth(800)
widget.setFixedHeight(600)
widget.show()
app.exec_()

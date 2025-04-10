import sys
from PyQt5.QtWidgets import QDialog, QApplication
from PyQt5 import QtWidgets
from PyQt5.uic import loadUi

class login(QDialog):
    def __init__(self):
        super(login, self).__init__()
        loadUi("SaveandSmile-php-pyqt-/save-and-smile-desktop/login.ui", self)
        self.login_button.clicked.connect(self.loginfunction)
        self.password.setEchoMode(QtWidgets.QLineEdit.Password)
        self.login_button.clicked.connect(self.go_to_homepage)
    
    def loginfunction(self):
        username = self.username.text()
        password = self.password.text()  
        print(f"successfully logged in with username : {username} || password : {password}")
        
    
    def go_to_homepage(self):
        home_page_window = home_page()
        widget.addWidget(home_page_window)
        widget.setCurrentIndex(widget.currentIndex() + 1)
        print("asd")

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

import sys
from PyQt5.QtWidgets import QDialog, QApplication
from PyQt5 import QtWidgets
from PyQt5.uic import loadUi

class Login(QDialog):
    def __init__(self):
        super(Login, self).__init__()
        loadUi("SaveandSmile-php-pyqt-/save-and-smile-desktop/login.ui", self)
        self.login_button.clicked.connect(self.loginfunction)
        self.password.setEchoMode(QtWidgets.QLineEdit.Password)
    
    def loginfunction(self):
        username = self.username.text()
        password = self.password.text()
        print(f"successfully logged in with username : {username} || password : {password}")

app = QApplication(sys.argv)
mainwindow = Login()
widget = QtWidgets.QStackedWidget()
widget.addWidget(mainwindow)
widget.setFixedWidth(800)
widget.setFixedHeight(600)
widget.show()
app.exec_()

import sys
from PyQt5.QtWidgets import QApplication, QMainWindow, QLabel
from PyQt5.QtGui import QIcon
from PyQt5.QtGui import QFont

class MainWindow(QMainWindow):
    def __init__(self):
        super().__init__()
        self.setWindowTitle("ROLLY BAYOT")
        self.setGeometry(280, 150, 800, 500)
        self.setWindowIcon(QIcon("images_pyqt/RobloxScreenShot20250126_232029825.png"))
        label = QLabel("ROLLYBAYOT", self)
        label.setFont(QFont("Arial", 20))
        label.setGeometry(0,0,200,30)

def main():
    app = QApplication(sys.argv)
    window = MainWindow()
    window.show()
    sys.exit(app.exec_())

if __name__ == "__main__":
    main()
# 🎓 Student Form & Bonafide Generator

A web-based application developed using PHP and MySQL to manage student records and generate Bonafide certificates in PDF format.

The system simplifies student data handling and automates certificate generation using the Dompdf library.

---

## 📱 About The Project

The **Student Form & Bonafide Generator** is designed to provide a simple and efficient way for administrators to:

- Collect and manage student information  
- Store records securely in a database  
- Generate Bonafide certificates instantly in PDF format  

This project reduces manual work and improves accuracy in document generation.

---

## 🎯 Objectives

- To digitize student data management  
- To automate Bonafide certificate generation  
- To reduce paperwork and time consumption  
- To provide an easy-to-use admin interface  

---

## ✨ Features

### 🔹 Admin Module
- Secure Admin Login  
- Dashboard for navigation  
- Access to all functionalities  

### 🔹 Student Form
- Enter student details  
- Store data in database  
- Generate unique enrollment number  

### 🔹 Bonafide Generator
- Input enrollment number  
- Generate Bonafide certificate in PDF format  
- Download or print certificate  

---

## 🛠 Technologies Used

- **Frontend:** HTML, CSS  
- **Backend:** PHP  
- **Database:** MySQL  
- **Library:** Dompdf (for PDF generation)  
- **Server:** XAMPP  

---

## ⚙️ Installation & Setup

1. Clone the repository
   git clone https://github.com/adityaph-17/std_form_bonafide.git
2. Move the project folder to `htdocs` (XAMPP)  
3. Start Apache & MySQL  
4. Create a database named: std_form_bonafide
5. Create table using SQL:
```sql
CREATE TABLE stdform (
    srno INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    dob DATE NOT NULL,
    gender VARCHAR(10) NOT NULL,
    contactno VARCHAR(15) NOT NULL,
    email VARCHAR(100) NOT NULL,
    address TEXT NOT NULL,
    course VARCHAR(50) NOT NULL,
    admissionyear YEAR NOT NULL,
    currentyear VARCHAR(10) NOT NULL
);
6. Download Dompdf from:
    https://github.com/dompdf/dompdf
7. Extract into project folder and ensure:
	require_once 'dompdf/autoload.inc.php';
8. Run in browser:
	http://localhost/std_form_bonafide

---

## 🚀 Usage

1. Open the application in browser
2. Login as Admin
3. Fill Student Registration Form
4. Submit and get Enrollment Number
5. Use Enrollment Number to generate Bonafide Certificate
6. Download the generated PDF

---

## 🧪 Testing

* Login functionality tested
* Database insertion verified
* PDF generation tested
* Form validation checked

---

## ⚠️ Limitations

* Requires local server (XAMPP)
* Basic UI design
* No student login system

---

## 🔮 Future Enhancements

* Improved UI/UX design
* Student login and dashboard
* Email-based certificate delivery
* Record management system

---

## 👨‍💻 Developer

Developed by Aditya Halne | Web Development

---

## 🔒 License

This project is developed for educational purposes only.

---

⭐ If you like this project, consider giving it a star!

---

## 🙏 THANK YOU

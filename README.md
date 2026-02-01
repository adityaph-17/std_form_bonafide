# Student Form & Bonafide Generator

## Requirements

1. **PHP >= 7.4**  
2. **MySQL / MariaDB**  
3. **Dompdf library**  

   This project requires the Dompdf library for generating PDF certificates.  

   ### Installation of Dompdf:
   - Download the latest version from GitHub: [https://github.com/dompdf/dompdf](https://github.com/dompdf/dompdf)
   - Extract the `dompdf` folder into your project root directory:

     ```
     std_form_bonafide/
     ├── dompdf/
     ├── stdform.html
     ├── stdformdb.php
     ├── bonafide.html
     ├── bonafide.php
     ├── index.html
     ├── dashboard.php
     ├── loginpage.php
     ├── css/
     └── ...
     ```

   - Ensure the `require_once 'dompdf/autoload.inc.php';` path in your PHP files points correctly to this folder.

4. Start your XAMPP / PHP server and open `index.html` to use the project.

---

## Database Setup

1. Create a database named `std_form_bonafide`.  
2. Run the following SQL query to create the `stdform` table:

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

Project Structure
std_form_bonafide/
│
├─ css/                # CSS files for styling pages
│  ├─ style.css
│  ├─ stdform.css
│  ├─ dashboard.css
│  └─ bonafide.css
├─ dompdf/             # Required for PDF generation (not included in repo)
├─ Logo.jpg            # Logo used in Bonafide certificate
├─ index.html          # Admin login page
├─ dashboard.php       # Admin dashboard
├─ loginpage.php       # Admin login processing
├─ stdform.html        # Student registration form
├─ stdformdb.php       # Handles student registration insertion
├─ bonafide.html       # Bonafide generation form
├─ bonafide.php        # Handles Bonafide PDF generation
└─ README.md           # Project instructions

Usage
	1.	Start your XAMPP / LAMP / MAMP server.
	2.	Open the project in your browser: http://localhost/std_form_bonafide/index.html
	3.	Admin Login
	•	Enter your credentials (as defined in loginpage.php).
	4.	Admin Dashboard
	•	Click STD Form to access the Student Registration Form.
	•	Click Bonafide to generate a Bonafide Certificate.
	5.	Student Registration Form
	•	Fill in student details and submit.
	•	You will get a Student Enrollment Number.
	6.	Bonafide Certificate
	•	Enter the Enrollment Number to generate the PDF certificate.

  Notes
	•	Keep the dompdf/ folder downloaded separately to reduce repository size.
	•	Logo.jpg should exist in the root directory for certificates.
	•	CSS files are simple and minimal, stored in the css/ folder.

⸻
License

This project is for educational purposes. You may modify and use it freely.
---

If you want, I can also **give the `.gitignore` file content** to make sure `dompdf/` and other unnecessary files are **not pushed to GitHub**, ready to copy-paste.  

Do you want me to provide that too?

  

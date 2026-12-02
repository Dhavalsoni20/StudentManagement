# Student Management System (PHP + MySQL)

A responsive Student Management System built with **PHP**, **MySQL**, **Bootstrap 5**, and **JavaScript validation**.

## Features
- **Home Page (`index.php`)**: Navigation bar (`Home`, `Register`, `View Students`), welcome hero section, feature highlights, and footer.
- **Registration Page (`register.php`)**: Full Name, Email, Password, Mobile Number, Gender, Course, and Address with Submit & Reset buttons.
- **JavaScript Validation (`assets/js/validation.js`)**: Validates non-empty/min-length name, valid email, 6+ char password, 10-digit mobile number, required gender & course, and shows error/success messages.
- **View Students Page (`view_students.php`)**: Displays all registered students (`ID | Name | Email | Mobile | Course | Action`) with a Delete action.
- **Backend (`config/db.php`, `delete.php`)**: MySQLi prepared statements, password hashing (`password_hash`), and automatic database/table initialization (`student_db.students`).

## Setup (XAMPP)
1. Start **Apache** and **MySQL** in the XAMPP Control Panel.
2. (Optional) Import `database.sql` in phpMyAdmin, or simply visit the app—`config/db.php` automatically creates `student_db` and the `students` table.
3. Open `http://localhost/Practical/` in your browser.

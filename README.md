# Login & Register System With PHP and MySQL

A simple and secure PHP-based user authentication system built for **MyApp**, featuring user registration, login, password hashing, and validation. It uses **MySQL** for database management and **XAMPP** for local development.

---

## 🚀 Features
- User registration with form validation
- Secure password hashing (`password_hash`)
- Login authentication with session management
- Role-based redirects (admin / user)
- Inline error messages
- MySQL database connection using `mysqli`
- Clean and responsive form design

---

## 🛠️ Technologies Used
- **PHP 8+**
- **MySQL**
- **HTML5 / CSS3**
- **XAMPP** (Local server)
- **Git & GitHub**

---

## ⚙️ Installation

1. Clone the repository:
   ```bash
   git clone https://github.com/Ennhila/LoginSignupPHP.git

2. Move the project to your XAMPP htdocs folder:
    ```bash
    C:\xampp\htdocs\LoginRegister
3. Create the database in phpMyAdmin:
    ```sql
    CREATE DATABASE users_db;
    USE users_db;

    CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    firstName VARCHAR(50),
    lastName VARCHAR(50),
    email VARCHAR(100) UNIQUE,
    password_hash VARCHAR(255),
    role ENUM('user','admin') DEFAULT 'user'
    );
4. Update database credentials in:
    ```bash
    php/config.php
5. Start Apache and MySQL in XAMPP, then open:
    ```bash
    http://localhost/LoginRegister/register.php
    

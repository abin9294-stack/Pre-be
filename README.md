# Simple Employee Management System using PHP and MySQL (Modular CRUD)

A clean, beginner-friendly **Employee Management System** built with native **PHP** and **MySQL**. This project demonstrates a lightweight architecture by separating concerns into dedicated files for each CRUD (Create, Read, Update, Delete) operation. It is perfect for students, developers, and beginners looking for an easy-to-understand reference for core PHP web development.

---

## 🚀 Features

- **Create:** Add new employee entries (Name, Email, Position) with data escaping.
- **Read:** Display all employee records dynamically in a clean tabular view.
- **Update:** Edit existing employee records smoothly through dedicated forms.
- **Delete:** Remove employee records with built-in JavaScript confirmation alerts.
- **Modular Architecture:** Separate operations (`create.php`, `edit.php`, `database.php`) for better code readability.
- **Clean UI:** Styled using a simple, modern external CSS stylesheet (`style.css`).

---

## 🛠️ Tech Stack & Prerequisites

Before running this project, ensure you have a local web server environment installed:

- **Language:** PHP 7.4 or PHP 8.x
- **Database:** MySQL / MariaDB
- **Local Environment:** XAMPP, WAMP, MAMP, or LAMP stack
- **Frontend:** HTML5, CSS3

---

## 📂 Project Structure

```text
employee_crud/
│
├── database.php         # Database configuration & server connection
├── index.php            # Main dashboard displaying employee records (Read & Delete)
├── create.php           # Form and logic to register a new employee (Create)
├── edit.php             # Form and logic to update existing details (Update)
└── style.css            # Custom styling sheet for the user interface
```

---

## 🔧 Installation & Setup Guide

Follow these sequential steps to set up and run the project locally on your machine:

### 1. Clone or Download the Repository
Clone this repository directly into your local server's root directory (e.g., `htdocs` for XAMPP or `www` for WAMP):
```bash
git clone https://github.com/chiragpatel009/simple-php-mysql-crud-employee-management.git
```

### 2. Configure the MySQL Database
1. Open your web browser and navigate to **phpMyAdmin** (`http://localhost/phpmyadmin`).
2. Create a new database named `employee_db`.
3. Select the created database and execute the following SQL query to build the `employees` table:

```sql
CREATE TABLE IF NOT EXISTS employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    position VARCHAR(100) NOT NULL
);
```

### 3. Update Database Connection Settings
If your local MySQL setup requires a specific password, open `database.php` and update the connection credentials:
```php
$host = "localhost";
$username = "root";
$password = "YOUR_PASSWORD"; // Change if your MySQL configuration requires one
$dbname = "employee_db";
```

### 4. Run the Application
Open your browser and navigate to:
```text
http://localhost/simple-php-mysql-crud-employee-management/index.php
```

---

## 🔒 Security Enhancements (Future Roadmap)
This is an entry-level implementation designed for simplicity. For production environments, it is highly recommended to upgrade this codebase to feature:
- [ ] **PDO Prepared Statements** to eliminate SQL Injection risks completely.
- [ ] **Session Alerts** to show flash messages upon success or failure.
- [ ] **Input Validation** to sanities and strictly validate email structures.

---

## 📄 License
This project is open-source and available under the [MIT License](LICENSE). Feel free to fork, modify, and use it for your academic or personal projects!

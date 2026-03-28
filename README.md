# 🪙 Personal Expense Manager

A simple, clean, and beginner-friendly web application to track your daily income and expenses. This project is built using **HTML, CSS, JavaScript, PHP, and MySQL**, making it a perfect starting point for learning web development or for a college project.

## 🚀 Features

- **User Authentication**: Secure Registration and Login system using PHP sessions.
- **Secure Passwords**: Passwords are hashed using `password_hash()` for security.
- **Dashboard**: View your total balance, total income, and total expenses at a glance.
- **Transaction History**: View all your recent transactions in a neat, responsive table.
- **Manage Transactions**: Add new income or expense entries with descriptions.
- **Delete Entries**: Remove any incorrect or old transactions with a single click.
- **Responsive Design**: Mobile-friendly interface that works on all screen sizes.

---

## 🛠️ Tech Stack

- **Frontend**: HTML5, Vanilla CSS3, JavaScript (ES6)
- **Backend**: PHP (Simple & Procedural)
- **Database**: MySQL

---

## 📋 Setup Instructions

### 1. Prerequisites
Ensure you have a local server environment installed, such as:
- [XAMPP](https://www.apachefriends.org/index.html) (Windows)
- [MAMP](https://www.mamp.info/en/) (Mac)
- [WampServer](https://www.wampserver.com/en/)

### 2. Database Setup
1. Open your MySQL management tool (like **phpMyAdmin**).
2. Create a new database named `expense_tracker`.
3. Open the `database.sql` file from this project.
4. Copy the SQL code and run it in the **SQL** tab of your new database. This will create the `users` and `transactions` tables automatically.

### 3. Connection Configuration
1. Open the `db.php` file in your code editor.
2. Ensure the database credentials match your local setup:
   ```php
   $host = 'localhost';
   $user = 'root'; // Your MySQL username
   $pass = '';     // Your MySQL password
   $dbname = 'expense_tracker';
   ```

### 4. Running the Project
1. Copy the entire project folder into your server's root directory:
   - For XAMPP: `C:\xampp\htdocs\expense-tracker`
   - For WAMP: `C:\wamp64\www\expense-tracker`
2. Open your web browser and go to:
   `http://localhost/expense-tracker/index.html`

---

## 📂 Project Structure

- `index.html` - The modern landing page.
- `login.php` - User login interface and logic.
- `register.php` - User registration interface and logic.
- `dashboard.php` - The main user dashboard showing balance and history.
- `add.php` - Form to add new income/expense entries.
- `delete.php` - Script to remove transactions safely.
- `logout.php` - Safely ends the user session.
- `navbar.php` - Shared navigation component used across all pages.
- `db.php` - Centralized database connection script.
- `style.css` - Single stylesheet for the entire application.
- `script.js` - Centralized JavaScript for interactive elements (like the mobile menu).
- `database.sql` - Database schema for quick setup.

---

## 📝 License
This project was made for a Web Programming Project. Feel free to use and modify it for your own learning!

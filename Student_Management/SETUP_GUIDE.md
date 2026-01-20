# Setup Guide - Student Management System

## Step-by-Step Installation

### 1. Install PHP and MySQL

**On Windows:**
- Download and install XAMPP from https://www.apachefriends.org/
- This includes Apache, PHP, and MySQL

### 2. Start Services

Open XAMPP Control Panel and start:
- Apache
- MySQL

### 3. Create Database

**Option A: Using phpMyAdmin (Recommended)**
1. Open browser: `http://localhost/phpmyadmin/`
2. Click "New" on the left sidebar
3. Create database named `student_management`
4. Select the new database
5. Click "Import" tab
6. Upload the `database.sql` file from this project
7. Click "Go"

**Option B: Using Command Line**
1. Open Command Prompt
2. Run:
   ```
   mysql -u root -p < database.sql
   ```
3. When prompted for password, press Enter (default is no password)

### 4. Place Project Files

1. Copy the entire `Student_Management` folder to: `C:\xampp\htdocs\`
2. Your path should be: `C:\xampp\htdocs\Student_Management\`

### 5. Update Database Configuration (if needed)

Edit `config.php`:
- If MySQL root password is not empty, update: `define('DB_PASS', 'your_password');`
- Default settings should work for XAMPP

### 6. Access the Application

Open browser and go to:
```
http://localhost/Student_Management/public/index.html
```

### 7. Login Credentials

**Default Admin Account:**
- Username: `admin`
- Password: `admin123`

**Or Register a New Account:**
- Click "Register as Student"
- Create a new account
- Login with your credentials

## Troubleshooting

### Error: Connection refused
- Make sure MySQL is running in XAMPP Control Panel
- Check that port 3306 is not blocked

### Error: Database doesn't exist
- Re-import the `database.sql` file using phpMyAdmin
- Verify database name is exactly: `student_management`

### Error: Table not found
- The database tables weren't created properly
- Try importing `database.sql` again

### Blank page after login
- Clear browser cache (Ctrl + Shift + Delete)
- Make sure cookies are enabled
- Check browser console for errors (F12)

### Cannot add student/course
- Verify email is unique (not used by another student)
- Check all required fields are filled
- Look at error messages displayed on page

## File Structure Verification

```
Student_Management/
├── public/
│   └── index.html
├── src/
│   ├── login.php
│   ├── register.php
│   ├── dashboard.php
│   ├── students.php
│   ├── add_student.php
│   ├── view_student.php
│   ├── edit_student.php
│   ├── delete_student.php
│   ├── courses.php
│   ├── add_course.php
│   ├── view_course.php
│   ├── edit_course.php
│   ├── delete_course.php
│   └── logout.php
├── includes/
│   ├── Auth.php
│   ├── Student.php
│   └── Course.php
├── config.php
├── database.sql
├── README.md
└── SETUP_GUIDE.md
```

## Quick Test

1. Login with admin/admin123
2. Go to Dashboard
3. Click "Add Student"
4. Fill in student details and save
5. View students list
6. Edit or delete student
7. Repeat for courses

## System Requirements

- PHP 7.4+
- MySQL 5.7+
- XAMPP/WAMP/MAMP or similar
- Modern browser (Chrome, Firefox, Safari, Edge)

## Port Information

Default ports:
- Apache: 80
- MySQL: 3306
- phpMyAdmin: 80 (http://localhost/phpmyadmin/)

If ports are different in your setup, adjust accordingly.

## Need Help?

1. Check XAMPP Control Panel logs for errors
2. Open browser Developer Tools (F12) and check Console tab
3. Verify database is running: `http://localhost/phpmyadmin/`
4. Check `config.php` settings match your setup

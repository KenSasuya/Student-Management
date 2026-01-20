# Quick Start Guide - 5 Minutes to Running

## The Fastest Way to Get Started

### What You Need to Do:

#### **1. Install XAMPP** (2 minutes)
- Download from: https://www.apachefriends.org/
- Run the installer
- Choose: Apache ✓, MySQL ✓, PHP ✓
- Click Install

#### **2. Copy Project Files** (30 seconds)
- Copy `Student_Management` folder
- Paste into: `C:\xampp\htdocs\`
- Result: `C:\xampp\htdocs\Student_Management\`

#### **3. Create Database** (2 minutes)
- Open XAMPP Control Panel
- Click "Start" for Apache
- Click "Start" for MySQL
- Wait until both say "Running"
- Open: http://localhost/phpmyadmin/
- Create new database named: `student_management`
- Go to Import tab
- Upload: `C:\xampp\htdocs\Student_Management\database.sql`
- Click Import

#### **4. Done!** 
- Go to: http://localhost/Student_Management/public/index.html
- Login with: admin / admin123

---

## Visual Checklist

```
□ Download XAMPP
□ Install XAMPP
□ Copy Project to htdocs
□ Start Apache in XAMPP
□ Start MySQL in XAMPP
□ Create database in phpMyAdmin
□ Import database.sql
□ Go to http://localhost/Student_Management/public/index.html
□ Login successfully
```

---

## Commands Reference (Windows PowerShell)

If you want to use commands instead:

```powershell
# Check if XAMPP is installed
dir C:\xampp\

# Check if files are in right place
dir C:\xampp\htdocs\Student_Management\

# To restart services, use XAMPP Control Panel GUI (easier)
```

---

## Video Steps Explanation

### Step 1: XAMPP Download & Install
- Go to https://www.apachefriends.org/
- Download for Windows
- Run installer
- Check Apache, MySQL, PHP
- Install

### Step 2: Start Services
- Open XAMPP Control Panel from Start Menu
- Click "Start" next to Apache
- Click "Start" next to MySQL
- Both should show green "Running"

### Step 3: Create Database
- Type in browser: http://localhost/phpmyadmin/
- Click "New" on left
- Type: student_management
- Click "Create"

### Step 4: Import Tables
- In phpMyAdmin, select "student_management"
- Click "Import" tab
- Click "Choose File"
- Select: C:\xampp\htdocs\Student_Management\database.sql
- Click "Import"
- Wait for success message

### Step 5: Access App
- Type: http://localhost/Student_Management/public/index.html
- Click Login
- Username: admin
- Password: admin123

---

## If Something Goes Wrong

### Error: Cannot connect to MySQL
**FIX**: Make sure MySQL is running (green in XAMPP Control Panel)

### Error: Table not found
**FIX**: Check that database.sql was imported (6 tables should exist in phpMyAdmin)

### Error: Blank page
**FIX**: Run test.php to see what's wrong:
http://localhost/Student_Management/test.php

### Error: Port already in use
**FIX**: Restart your computer or close conflicting programs

---

## Test Your Setup

After all steps, go to:
**http://localhost/Student_Management/test.php**

You should see:
- ✓ PHP Version
- ✓ MySQL Connection
- ✓ Database Found
- ✓ All 6 Tables

If all green, you're ready!

---

## Default Admin Account

- Username: **admin**
- Password: **admin123**

Or register a new account using the Registration page.

---

## Folder Structure After Setup

```
Your Computer:
C:\xampp\
  └─ htdocs\
      └─ Student_Management\     <-- You copy here
          ├─ public/
          ├─ src/
          ├─ includes/
          ├─ config.php
          └─ database.sql

XAMPP Control Panel:
  Opens automatically
  Shows Apache and MySQL controls
```

---

## Every Time You Use It

1. Open XAMPP Control Panel
2. Start Apache
3. Start MySQL
4. Wait for green lights
5. Go to: http://localhost/Student_Management/public/index.html
6. Have fun!

---

## Support Links

- XAMPP Download: https://www.apachefriends.org/
- phpMyAdmin: http://localhost/phpmyadmin/
- Project Test: http://localhost/Student_Management/test.php

---

That's it! 🎉

You now have a fully functional Student Management System running on your computer!

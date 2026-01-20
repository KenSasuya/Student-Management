# REFERENCE CARD - Print This!

## XAMPP Installation Commands (If You Use Terminal)

```powershell
# Check if XAMPP installed
Test-Path "C:\xampp"

# Check if project files exist
Test-Path "C:\xampp\htdocs\Student_Management"

# List XAMPP folders
Get-ChildItem "C:\xampp\htdocs\"
```

---

## MySQL Database Verification (Using Command Prompt)

```bash
# Login to MySQL (from Command Prompt)
cd C:\xampp\mysql\bin
mysql -u root -p

# If asked for password, just press Enter

# Inside MySQL:
SHOW DATABASES;  # Should see "student_management"
USE student_management;
SHOW TABLES;  # Should see 6 tables
exit;
```

---

## phpMyAdmin Navigation

```
1. URL: http://localhost/phpmyadmin/
2. Left sidebar: Lists all databases
3. Click database name: Shows tables
4. Import tab: Upload SQL files
5. Execute tab: Run SQL commands
6. Export tab: Backup database
```

---

## File Paths Quick Reference

| Item | Path |
|------|------|
| XAMPP Folder | C:\xampp |
| Web Projects | C:\xampp\htdocs |
| Your Project | C:\xampp\htdocs\Student_Management |
| Config File | C:\xampp\htdocs\Student_Management\config.php |
| Database SQL | C:\xampp\htdocs\Student_Management\database.sql |
| Apache Config | C:\xampp\apache\conf\httpd.conf |
| MySQL Data | C:\xampp\mysql\data |
| PHP Config | C:\xampp\php\php.ini |

---

## Web URLs Quick Reference

| What | URL |
|------|-----|
| Home | http://localhost/Student_Management/public/index.html |
| Login | http://localhost/Student_Management/src/login.php |
| Register | http://localhost/Student_Management/src/register.php |
| Dashboard | http://localhost/Student_Management/src/dashboard.php |
| Students | http://localhost/Student_Management/src/students.php |
| Courses | http://localhost/Student_Management/src/courses.php |
| Test | http://localhost/Student_Management/test.php |
| Database | http://localhost/phpmyadmin/ |
| Localhost | http://localhost/ |

---

## Default Ports

```
Apache:    80    (http://localhost)
MySQL:     3306  (used internally)
phpMyAdmin: 80   (http://localhost/phpmyadmin)
```

---

## Credentials

```
Default Admin:
  Username: admin
  Password: admin123

Database:
  User: root
  Password: (leave empty)
  Database: student_management
  Host: localhost
```

---

## Database Tables

```
1. users         - User accounts
2. students      - Student information
3. courses       - Course information
4. enrollments   - Student course enrollments
5. grades        - Student grades
6. attendance    - Attendance records
```

---

## Troubleshooting Checklist

Before asking for help, check:

- [ ] XAMPP is installed
- [ ] Apache is running (green in XAMPP Control Panel)
- [ ] MySQL is running (green in XAMPP Control Panel)
- [ ] Project files are in C:\xampp\htdocs\Student_Management\
- [ ] database.sql is imported (6 tables visible in phpMyAdmin)
- [ ] config.php has correct database settings
- [ ] You can access http://localhost/phpmyadmin/
- [ ] You can run test.php and see checkmarks

---

## Common XAMPP Ports Conflict Solutions

```
If port 80 is already in use:

Option 1: Stop conflicting service
  net stop HTTP
  net stop w3svc

Option 2: Change Apache port
  Edit: C:\xampp\apache\conf\httpd.conf
  Find: Listen 80
  Change to: Listen 8080
  Restart Apache
  Access at: http://localhost:8080

Option 3: Restart computer
```

---

## Database Import Steps (Quick)

```
1. Open http://localhost/phpmyadmin/
2. Create database "student_management"
3. Select it
4. Click Import tab
5. Choose File → database.sql
6. Click Import
7. Done!
```

---

## Useful phpMyAdmin Features

```
Browse Data:
  Click table → shows all rows

Edit Data:
  Click pencil icon → edit record

Delete Data:
  Click X icon → delete record

Run SQL:
  SQL tab → type queries

Backup:
  Export tab → saves database
```

---

## Windows Command Reminders

```
# Open Command Prompt
Win + R → type: cmd → press Enter

# Open File Explorer
Win + E

# Open Settings
Win + I

# Search Windows
Win + S → type your search

# Restart Computer
Open Start menu → click Power → click Restart
```

---

## PHP File Functions Used

```
$_POST[]       - Get form data
$_GET[]        - Get URL parameters
$_SESSION[]    - Store user session
header()       - Redirect pages
exit()         - Stop execution
echo           - Print output
mysqli         - Database operations
password_hash  - Secure passwords
session_start  - Start session
```

---

## SQL Commands Used

```
SELECT         - Get data
INSERT         - Add data
UPDATE         - Change data
DELETE         - Remove data
CREATE TABLE   - Make table
DROP TABLE     - Delete table
ALTER TABLE    - Change table
SHOW TABLES    - List tables
USE database   - Select database
```

---

## Security Notes

```
Current Setup:
  - Development only
  - Not for production
  - Passwords hashed (bcrypt)
  - SQL injection protected

For Production:
  - Add HTTPS/SSL
  - Strengthen passwords
  - Validate all input
  - Regular backups
  - Update PHP/MySQL
  - Remove admin accounts
```

---

## Performance Tips

```
Database:
  - Indexes on key columns
  - Regular backups
  - Clean old data

Server:
  - 2GB+ RAM recommended
  - SSD for better speed
  - Close unused programs

Code:
  - Use prepared statements
  - Cache results
  - Minimize queries
```

---

## Backup and Recovery

```
Backup Database:
  1. phpMyAdmin → database
  2. Click Export
  3. Save as SQL file

Restore Database:
  1. Delete database (optional)
  2. phpMyAdmin → Import
  3. Upload SQL file

Backup Files:
  Copy: C:\xampp\htdocs\Student_Management\
  to: Another folder for safety
```

---

## Common Errors & Fixes

| Error | Fix |
|-------|-----|
| Connection refused | Start MySQL in XAMPP |
| Table not found | Re-import database.sql |
| Access denied | Check config.php credentials |
| Port in use | Restart computer |
| Blank page | Check test.php |
| 404 Not Found | Check file path |
| Parse error | Check PHP syntax |

---

## Learning Resources

```
PHP Documentation:
  https://www.php.net/

MySQL Documentation:
  https://dev.mysql.com/doc/

XAMPP Support:
  https://www.apachefriends.org/

phpMyAdmin:
  https://www.phpmyadmin.net/
```

---

## Next Steps After Installation

1. Login with admin/admin123
2. Explore the dashboard
3. Add a test student
4. Add a test course
5. View the database in phpMyAdmin
6. Read the code comments
7. Try making small changes
8. Learn PHP by doing

---

## Remember

```
✓ Keep XAMPP Control Panel open while developing
✓ Always start Apache AND MySQL
✓ Wait for both to show "Running"
✓ Restart both if you have issues
✓ Never delete database files accidentally
✓ Keep backups of your database
✓ Test after each change
```

---

This reference card covers 90% of what you'll need!

Good luck with your project! 🚀

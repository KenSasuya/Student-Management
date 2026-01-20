# Complete Setup Guide for Beginners
# How to Install and Run Student Management System

## Part 1: Install XAMPP (PHP + Apache + MySQL)

### Step 1: Download XAMPP
1. Go to: https://www.apachefriends.org/
2. Click "Download" for **Windows**
3. Choose the latest version (e.g., 8.2.0 or newer)
4. Save the installer file

### Step 2: Install XAMPP
1. Double-click the installer file
2. Click "Next" to start installation
3. When asked "Select Components":
   - ✓ Apache (for web server) - KEEP CHECKED
   - ✓ MySQL (for database) - KEEP CHECKED
   - ✓ PHP (for programming language) - KEEP CHECKED
   - Other items are optional
4. Click "Next"
5. Choose installation folder (default is fine): `C:\xampp`
6. Click "Install"
7. Wait for installation to complete
8. Click "Finish"

### Step 3: Start XAMPP Services
1. Find and open "XAMPP Control Panel" (search in Windows Start menu)
2. You should see this window:
   ```
   Module          Status      Actions
   Apache          [Stopped]   [Start] [Stop]
   MySQL           [Stopped]   [Start] [Stop]
   ```

3. Click "Start" button next to Apache
4. Click "Start" button next to MySQL
5. Wait a few seconds until they show "Running"

**IMPORTANT**: Keep XAMPP Control Panel open while developing!

---

## Part 2: Copy Project Files

### Step 1: Navigate to htdocs folder
1. Open Windows File Explorer
2. Go to: `C:\xampp\htdocs\`
3. This is where all web projects go

### Step 2: Copy Student Management folder
1. Copy the entire "Student_Management" folder
2. Paste it into `C:\xampp\htdocs\`
3. Your path should now be: `C:\xampp\htdocs\Student_Management\`

**Verify you have:**
- `C:\xampp\htdocs\Student_Management\public\index.html`
- `C:\xampp\htdocs\Student_Management\src\login.php`
- `C:\xampp\htdocs\Student_Management\config.php`
- `C:\xampp\htdocs\Student_Management\database.sql`

---

## Part 3: Create the Database

### Step 1: Open phpMyAdmin
1. Open your web browser (Chrome, Firefox, etc.)
2. Go to: `http://localhost/phpmyadmin/`
3. You should see a colorful interface with "Welcome to phpMyAdmin"

### Step 2: Create New Database
1. Look at the left sidebar
2. Click the "+" icon or "New" button
3. Enter database name: `student_management`
4. Under "Collation", keep the default
5. Click "Create"

You should see: "Database student_management has been created."

### Step 3: Import Database Tables
1. Click on `student_management` database in left sidebar
2. You should see "No tables" message
3. Click the "Import" tab at the top
4. Click "Choose File" button
5. Navigate to: `C:\xampp\htdocs\Student_Management\database.sql`
6. Select it and click "Open"
7. Click the blue "Import" button at bottom
8. Wait for completion

**Success message**: "Import has been successfully finished, ... queries were executed."

### Step 4: Verify Tables
1. Click on `student_management` in left sidebar again
2. You should now see 6 tables:
   - attendance
   - courses
   - enrollments
   - grades
   - students
   - users

If you see these tables, the database is ready! ✓

---

## Part 4: Check Configuration

### Open config.php
1. Open the file: `C:\xampp\htdocs\Student_Management\config.php`
2. You should see:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'student_management');
   ```

**These are the default settings for XAMPP:**
- `DB_HOST = 'localhost'` ✓ Correct
- `DB_USER = 'root'` ✓ Correct (default XAMPP user)
- `DB_PASS = ''` ✓ Correct (no password by default)
- `DB_NAME = 'student_management'` ✓ Correct (we just created it)

**If everything matches, no changes needed!**

---

## Part 5: Test Everything

### Option A: Run Diagnostics (RECOMMENDED)
1. Make sure Apache and MySQL are running in XAMPP Control Panel
2. Open browser and go to: `http://localhost/Student_Management/test.php`
3. Look at the results:
   - ✓ Green checkmarks = Everything is good
   - ✗ Red X marks = Something is wrong (fix it)

### Option B: Manual Verification
1. Open XAMPP Control Panel
2. Verify Apache shows "Running" (green)
3. Verify MySQL shows "Running" (green)
4. Go to `http://localhost/phpmyadmin/`
5. Check that `student_management` database exists

---

## Part 6: Access Your Application

### First Time Setup
1. Open browser
2. Go to: `http://localhost/Student_Management/public/index.html`
3. Click "Login" button
4. Enter credentials:
   - Username: `admin`
   - Password: `admin123`
5. Click "Login"

You should see the Dashboard! 🎉

---

## Part 7: Create Your Own Account (Optional)

### Instead of using admin account
1. Go to: `http://localhost/Student_Management/public/index.html`
2. Click "Register as Student"
3. Fill in:
   - Username: (choose your own)
   - Email: (your email)
   - Password: (choose 6+ characters)
   - Confirm Password: (same password)
4. Click "Register"
5. You should see: "Registration successful! Login here"
6. Click the link or go back to Login page
7. Use your new credentials to login

---

## Troubleshooting

### Problem: "Connection refused" or "Cannot connect to database"
**Solution:**
1. Open XAMPP Control Panel
2. Make sure both Apache and MySQL show "Running"
3. If not running, click "Start"
4. Wait 5-10 seconds
5. Try again

### Problem: "No database selected" or "student_management not found"
**Solution:**
1. Go to `http://localhost/phpmyadmin/`
2. Make sure you see `student_management` in left sidebar
3. If not, follow "Part 3: Create the Database" again
4. Reimport `database.sql`

### Problem: Blank page when accessing the site
**Solution:**
1. Check XAMPP Control Panel - both running?
2. Go to `http://localhost/Student_Management/test.php`
3. Read the error messages
4. Fix the issues shown

### Problem: "Table doesn't exist" error
**Solution:**
1. In phpMyAdmin, click `student_management`
2. Check that you see 6 tables on the left
3. If not, reimport `database.sql`:
   - Select `student_management`
   - Click "Import" tab
   - Choose `database.sql` file
   - Click "Import"

### Problem: "Port 80 already in use" in XAMPP
**Solution:**
1. Close XAMPP Control Panel
2. Find what's using port 80:
   - Open Command Prompt (as Administrator)
   - Type: `netstat -ano | findstr :80`
   - Kill the process or restart computer
3. Try XAMPP again

---

## Daily Usage Checklist

Every time you want to use the application:

1. ✓ Open XAMPP Control Panel
2. ✓ Click "Start" for Apache
3. ✓ Click "Start" for MySQL
4. ✓ Wait for both to show "Running"
5. ✓ Go to: `http://localhost/Student_Management/public/index.html`
6. ✓ Login or register
7. ✓ Use the system
8. ✓ When done, click "Stop" for both services in XAMPP

---

## Next Steps After Setup

### Learn the System:
1. Login to dashboard
2. Explore each section:
   - Students page
   - Courses page
   - Dashboard statistics
3. Try adding a new student
4. Try adding a new course
5. Edit and delete records

### Customize It:
- Edit colors in the CSS (style sections)
- Add your own fields to students/courses
- Modify database schema in `database.sql`
- Learn from the code comments

---

## Quick Reference URLs

| Task | URL |
|------|-----|
| Home Page | http://localhost/Student_Management/public/index.html |
| Login | http://localhost/Student_Management/src/login.php |
| Register | http://localhost/Student_Management/src/register.php |
| phpMyAdmin | http://localhost/phpmyadmin/ |
| Diagnostics | http://localhost/Student_Management/test.php |

---

## File Locations

| File | Location |
|------|----------|
| Config | C:\xampp\htdocs\Student_Management\config.php |
| Database SQL | C:\xampp\htdocs\Student_Management\database.sql |
| XAMPP Folder | C:\xampp |
| htdocs | C:\xampp\htdocs |

---

## Getting Help

If something doesn't work:

1. **Run the diagnostic test:**
   - Go to: `http://localhost/Student_Management/test.php`
   - Read the checkmarks and error messages
   - Fix the red X items

2. **Check XAMPP Control Panel:**
   - Apache running? (should be green)
   - MySQL running? (should be green)

3. **Check phpMyAdmin:**
   - Go to: `http://localhost/phpmyadmin/`
   - Does `student_management` exist?
   - Do the 6 tables exist?

4. **Restart Everything:**
   - Stop Apache in XAMPP
   - Stop MySQL in XAMPP
   - Close XAMPP Control Panel
   - Reopen XAMPP Control Panel
   - Start Apache
   - Start MySQL
   - Try again

---

## You're All Set! 🚀

Once you see the login page, congratulations! Your Student Management System is working!

Now you can:
- ✓ Add students
- ✓ Add courses
- ✓ Manage data
- ✓ Learn PHP
- ✓ Customize the system

Good luck!

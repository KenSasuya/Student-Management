# Student Management System

A comprehensive PHP-based Student Management System with MySQL database for managing students, courses, grades, and attendance.

## Features

### Core Functionality
- **User Authentication**: Login and registration system with role-based access control
- **Student Management**: Add, view, edit, and delete student records
- **Course Management**: Create and manage courses
- **Enrollment Management**: Enroll students in courses
- **Dashboard**: Overview of system statistics and quick actions
- **Search Functionality**: Search students by name or email

### User Roles
- **Admin**: Full access to all features
- **Teacher**: Can manage students and courses
- **Student**: Can view their own information and enrolled courses

## System Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- Modern web browser

## Installation

### 1. Database Setup

1. Create a MySQL database named `student_management`
2. Import the database schema:
   ```sql
   mysql -u root -p < database.sql
   ```
   Or manually execute the SQL statements in `database.sql` through phpMyAdmin

### 2. Configuration

Edit `config.php` and update the database connection details:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'student_management');
```

### 3. Directory Structure

Ensure your web server points to the `public` directory:

```
Student_Management/
├── public/
│   └── index.html          (Home page)
├── src/
│   ├── login.php          (Login page)
│   ├── register.php       (Registration page)
│   ├── dashboard.php      (Dashboard)
│   ├── students.php       (View all students)
│   ├── add_student.php    (Add new student)
│   ├── view_student.php   (View student details)
│   ├── edit_student.php   (Edit student)
│   ├── delete_student.php (Delete student)
│   ├── courses.php        (View all courses)
│   ├── add_course.php     (Add new course)
│   ├── view_course.php    (View course details)
│   ├── edit_course.php    (Edit course)
│   ├── delete_course.php  (Delete course)
│   ├── logout.php         (Logout handler)
├── includes/
│   ├── Auth.php           (Authentication class)
│   ├── Student.php        (Student model)
│   └── Course.php         (Course model)
├── config.php             (Database configuration)
└── database.sql           (Database schema)
```

## Usage

### Accessing the System

1. Open your browser and navigate to: `http://localhost/Student_Management/public/index.html`
2. Click **Login** to log in or **Register** to create a new account

### Default Admin Account

- **Username**: admin
- **Password**: admin123

### Main Features

#### Dashboard
- View system statistics
- Quick access to key features
- Navigate to students and courses

#### Student Management
- **View Students**: List all students with search functionality
- **Add Student**: Create new student records with complete details
- **View Student Details**: See individual student information and enrolled courses
- **Edit Student**: Update student information
- **Delete Student**: Remove student records

#### Course Management
- **View Courses**: List all available courses
- **Add Course**: Create new courses
- **View Course Details**: See course information and enrolled students
- **Edit Course**: Update course information
- **Delete Course**: Remove courses

## Database Schema

### Tables

1. **users** - User authentication and roles
   - id, username, email, password, role, created_at

2. **students** - Student information
   - id, user_id, first_name, last_name, email, phone, date_of_birth, gender, address, city, state, zip_code, enrollment_date, status, created_at, updated_at

3. **courses** - Course information
   - id, course_code, course_name, description, credits, instructor, semester, capacity, enrolled_count, created_at, updated_at

4. **enrollments** - Student course enrollments
   - id, student_id, course_id, enrollment_date, status, created_at

5. **grades** - Student grades
   - id, enrollment_id, assignment_grade, midterm_grade, final_grade, overall_grade, grade_letter, created_at, updated_at

6. **attendance** - Student attendance records
   - id, student_id, course_id, attendance_date, status, created_at

## Security Notes

- All user inputs are escaped using `real_escape_string()` to prevent SQL injection
- Passwords are hashed using bcrypt (PASSWORD_BCRYPT)
- Session-based authentication for secure access
- Role-based access control to restrict unauthorized actions

## Future Enhancements

- Grade management and calculation
- Attendance tracking and reports
- Email notifications
- Advanced reporting and analytics
- Student transcript generation
- Bulk student import/export
- API endpoints for mobile app integration

## Troubleshooting

### Database Connection Error
- Verify MySQL is running
- Check database credentials in `config.php`
- Ensure database and tables exist

### Login Issues
- Confirm user exists in database
- Check password is correct
- Clear browser cache and cookies

### Permission Errors
- Verify user role has appropriate permissions
- Check authentication status in session

## Support

For issues or questions, please review the code structure and comments within each file.

## License

This project is provided as-is for educational purposes.

## Author

Created: January 2024

# AutoAdmission System

A complete web-based admission letter generation system built with pure PHP, MySQL, HTML/CSS/JS, and Dompdf.

## 🎯 Features

- **Admin Authentication** - Secure login system for administrators
- **Student Management** - Add, edit, view, and delete student records
- **PDF Generation** - Automatically generate professional admission letters
- **Responsive Design** - Modern UI based on Akkhor template
- **Dashboard Analytics** - View statistics and recent students
- **Email Integration** - Optional email sending functionality

## 🛠️ Technologies Used

- PHP 8 (Procedural)
- MySQL Database
- HTML5, CSS3, JavaScript
- Dompdf Library
- Font Awesome Icons
- XAMPP

## 📁 Project Structure

```
AutoAdmission/
├── config/
│   └── db.php                 # Database configuration
├── includes/
│   ├── header.php            # Header component
│   ├── footer.php            # Footer component
│   └── auth.php              # Authentication helper
├── assets/
│   ├── css/
│   │   └── style.css         # Main stylesheet
│   └── js/
│       └── script.js         # JavaScript functions
├── templates/
│   └── letter_template.php   # Admission letter template
├── pdf/
│   └── dompdf/               # Dompdf library (to be installed)
├── public/
│   ├── index.php             # Dashboard
│   ├── login.php             # Admin login
│   ├── logout.php            # Logout handler
│   ├── students.php          # Student list
│   ├── add_student.php       # Add student form
│   ├── edit_student.php      # Edit student form
│   ├── view_student.php      # View student details
│   ├── generate_letter.php   # PDF generation
│   └── send_email.php        # Email functionality
├── database.sql              # Database schema
└── README.md                 # This file
```

## 🚀 Installation Steps

### 1. Prerequisites
- XAMPP installed on your system
- PHP 8.0 or higher
- MySQL/MariaDB

### 2. Download & Setup

1. **Copy project to XAMPP**
   ```
   Copy the AutoAdmission folder to: c:\xampp\htdocs\
   ```

2. **Install Dompdf**
   - Download Dompdf from: https://github.com/dompdf/dompdf/releases
   - Extract to: `c:\xampp\htdocs\AutoAdmission\pdf\dompdf\`
   - Or use Composer:
     ```bash
     cd c:\xampp\htdocs\AutoAdmission
     composer require dompdf/dompdf
     ```

### 3. Database Setup

1. **Start XAMPP**
   - Start Apache and MySQL from XAMPP Control Panel

2. **Create Database**
   - Open phpMyAdmin: http://localhost/phpmyadmin
   - Create a new database named `autoadmission_db`
   - Import the `database.sql` file

   Or run this MySQL command:
   ```sql
   CREATE DATABASE autoadmission_db;
   USE autoadmission_db;
   SOURCE c:/xampp/htdocs/AutoAdmission/database.sql;
   ```

### 4. Configure Database Connection

Edit `config/db.php` if needed (default settings work with XAMPP):
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'autoadmission_db');
```

### 5. Access the System

1. **Login Page**: http://localhost/AutoAdmission/public/login.php
2. **Default Credentials**:
   - Username: `admin`
   - Password: `12345`

## 📖 Usage Guide

### Admin Login
1. Navigate to the login page
2. Enter default credentials (admin/12345)
3. Click Login

### Managing Students

**Add Student:**
1. Click "Add Student" from sidebar or dashboard
2. Fill in all required fields
3. Click "Add Student" button

**View Students:**
1. Click "Students" in sidebar
2. View complete list with all details
3. Use action buttons for operations

**Edit Student:**
1. Click edit icon (pencil) on student row
2. Update information
3. Click "Update Student"

**Delete Student:**
1. Click delete icon (trash) on student row
2. Confirm deletion

### Generate Admission Letter

1. Go to Students page
2. Click PDF icon next to student name
3. PDF will download automatically
4. Letter includes:
   - University letterhead
   - Student details
   - Admission information
   - Terms and conditions
   - Signature section

### Email Functionality (Optional)

1. Click email icon next to student
2. Review student details
3. Click "Send Email"
4. Requires server mail configuration

## 🎨 Features Breakdown

### Dashboard
- Total students count
- New students this month
- Total programs
- Recent students table
- Quick action buttons

### Student Management
- Complete CRUD operations
- Form validation
- Email verification
- Duplicate prevention

### PDF Generation
- Professional letterhead
- Dynamic content
- Proper formatting
- Date and reference numbers
- Terms and conditions

### Responsive Design
- Mobile-friendly interface
- Tablet optimization
- Desktop experience
- Touch-friendly buttons

## 🔒 Security Features

- Session-based authentication
- MD5 password hashing
- SQL injection prevention
- XSS protection with htmlspecialchars
- Authentication required for all pages

## 🐛 Troubleshooting

### PDF Generation Issues
- Ensure Dompdf is properly installed
- Check PHP version (8.0+)
- Verify write permissions

### Database Connection Errors
- Check XAMPP MySQL is running
- Verify database credentials
- Confirm database exists

### Email Not Working
- Configure server mail settings
- Consider using PHPMailer
- Check spam folder

## 📝 Database Schema

### admins table
```sql
- id (INT, AUTO_INCREMENT, PRIMARY KEY)
- username (VARCHAR(50), UNIQUE)
- password (VARCHAR(32), MD5 hashed)
- created_at (TIMESTAMP)
```

### students table
```sql
- id (INT, AUTO_INCREMENT, PRIMARY KEY)
- fullname (VARCHAR(100))
- email (VARCHAR(100))
- program (VARCHAR(100))
- admission_year (VARCHAR(10))
- level (VARCHAR(50))
- date_created (TIMESTAMP)
```

## 🔄 Future Enhancements

- Advanced email with PHPMailer
- Bulk PDF generation
- Student portal
- SMS notifications
- File uploads
- Advanced search
- Reporting system
- Multi-admin support

## 📄 License

This project is open-source and available for educational purposes.

## 👨‍💻 Support

For issues or questions:
- Check troubleshooting section
- Review code comments
- Verify XAMPP configuration

## 🎓 Credits

- Design inspired by Akkhor School Management System
- Built with Dompdf library
- Font Awesome icons

---

**Version:** 1.0.0  
**Last Updated:** November 2025  
**Author:** AutoAdmission Development Team

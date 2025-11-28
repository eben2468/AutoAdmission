# AutoAdmission Installation Guide

## 📋 Quick Start (Step-by-Step)

Follow these steps carefully to get AutoAdmission running on your XAMPP server.

---

## Step 1: Start XAMPP

1. Open **XAMPP Control Panel**
2. Start **Apache** module
3. Start **MySQL** module
4. Ensure both show "Running" status (green)

---

## Step 2: Install Dompdf Library & Dependencies

Since Composer is not available, we need to install Dompdf and its dependency (HTML5-PHP) manually.

### 1. Download Dompdf
1. Visit: https://github.com/dompdf/dompdf/releases
2. Download the latest release (v2.0.4 or higher)
3. Extract to: `c:\xampp\htdocs\AutoAdmission\pdf\`
4. Rename folder to `dompdf`

### 2. Download HTML5-PHP (Required Dependency)
1. Visit: https://github.com/Masterminds/html5-php/releases
2. Download version 2.8.1 (zip)
3. Extract to: `c:\xampp\htdocs\AutoAdmission\pdf\`
4. Rename folder to `html5-php-2.8.1`

### 3. Verify Folder Structure
Your pdf folder should look like this:
```
c:\xampp\htdocs\AutoAdmission\pdf\
├── dompdf\
│   ├── src\
│   ├── lib\
│   └── autoload.inc.php (Custom autoloader created for you)
└── html5-php-2.8.1\
    ├── src\
    └── ...
```

**Note:** A custom `autoload.inc.php` has been created in `pdf/dompdf/` to handle these dependencies without Composer.

---

## Step 3: Create Database

### Method 1: Using phpMyAdmin (Recommended)
1. Open browser and go to: http://localhost/phpmyadmin
2. Click **"New"** in the left sidebar
3. Database name: `autoadmission_db`
4. Collation: `utf8_general_ci`
5. Click **"Create"**
6. Click on `autoadmission_db` in the left sidebar
7. Click **"Import"** tab at the top
8. Click **"Choose File"** and select: `c:\xampp\htdocs\AutoAdmission\database.sql`
9. Click **"Go"** at the bottom
10. You should see "Import has been successfully finished"

### Method 2: Using SQL Tab
1. Open: http://localhost/phpmyadmin
2. Click **"SQL"** tab at the top
3. Copy and paste the contents of `database.sql`
4. Click **"Go"**

---

## Step 4: Verify File Structure

Make sure your folder structure looks like this:

```
c:\xampp\htdocs\AutoAdmission\
├── config/
│   └── db.php
├── includes/
│   ├── auth.php
│   ├── header.php
│   └── footer.php
├── assets/
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── script.js
├── templates/
│   └── letter_template.php
├── pdf/
│   └── dompdf/
│       ├── autoload.inc.php
│       └── ... (other dompdf files)
├── public/
│   ├── index.php
│   ├── login.php
│   ├── logout.php
│   ├── students.php
│   ├── add_student.php
│   ├── edit_student.php
│   ├── view_student.php
│   ├── generate_letter.php
│   └── send_email.php
├── database.sql
└── README.md
```

---

## Step 5: Access the System

1. Open your browser
2. Go to: **http://localhost/AutoAdmission/public/login.php**
3. Login with default credentials:
   - **Username:** `admin`
   - **Password:** `12345`
4. You should see the dashboard!

---

## 🎯 First Steps After Login

1. **View Dashboard** - See system statistics
2. **Add Students** - Click "Add Student" in sidebar
3. **Generate PDF** - Go to Students → Click PDF icon
4. **Test PDF Download** - Ensure admission letter downloads

---

## ⚠️ Troubleshooting

### Problem: "Connection failed" error
**Solution:**
- Check MySQL is running in XAMPP
- Verify database name is `autoadmission_db`
- Check `config/db.php` settings

### Problem: PDF generation fails
**Solution:**
- Verify Dompdf is installed correctly
- Check path: `c:\xampp\htdocs\AutoAdmission\pdf\dompdf\autoload.inc.php`
- Ensure PHP version is 8.0 or higher

### Problem: "Page not found" error
**Solution:**
- Check Apache is running
- Verify URL: http://localhost/AutoAdmission/public/login.php
- Check folder name is exactly `AutoAdmission`

### Problem: Blank white page
**Solution:**
- Enable error reporting in PHP
- Check `php.ini`: `display_errors = On`
- Check PHP error logs in XAMPP

### Problem: Cannot login
**Solution:**
- Verify database was imported correctly
- Check `admins` table has data
- Default: username=`admin`, password=`12345` (MD5 hashed)

---

## 🔐 Security Notes

**Important:** This system uses MD5 for password hashing, which is suitable for development but NOT for production. For production:

1. Use `password_hash()` and `password_verify()`
2. Implement HTTPS
3. Add CSRF protection
4. Use prepared statements (PDO)
5. Update password hashing method

---

## 📱 System URLs

| Page | URL |
|------|-----|
| Login | http://localhost/AutoAdmission/public/login.php |
| Dashboard | http://localhost/AutoAdmission/public/index.php |
| Students | http://localhost/AutoAdmission/public/students.php |
| Add Student | http://localhost/AutoAdmission/public/add_student.php |

---

## 🎨 Features to Test

✅ **Admin Login**
- Test login with correct credentials
- Test login with wrong credentials

✅ **Dashboard**
- View statistics cards
- Check recent students table
- Verify navigation links

✅ **Student Management**
- Add new student
- Edit existing student
- View student details
- Delete student

✅ **PDF Generation**
- Generate admission letter
- Verify PDF download
- Check letter formatting
- Verify student data in PDF

✅ **Responsive Design**
- Test on desktop
- Test on tablet
- Test on mobile
- Check sidebar menu toggle

---

## 📞 Support

If you encounter any issues:

1. Check XAMPP status
2. Review error logs
3. Verify database connection
4. Ensure Dompdf is installed
5. Check file permissions

---

## ✨ Default Sample Data

The system comes with 4 sample students:
1. John Doe - Computer Science
2. Jane Smith - Business Administration
3. Michael Johnson - Engineering
4. Sarah Williams - Medicine

You can delete these after testing.

---

## 🚀 Next Steps

After successful installation:

1. **Change Admin Password**
   - Login to phpMyAdmin
   - Go to `admins` table
   - Update password (use MD5 hash)

2. **Add Real Students**
   - Delete sample students
   - Add your actual student data

3. **Customize Letter Template**
   - Edit `templates/letter_template.php`
   - Update university name and details
   - Modify letterhead design

4. **Configure Email** (Optional)
   - Set up PHPMailer
   - Configure SMTP settings
   - Test email delivery

---

**Congratulations! Your AutoAdmission system is ready to use! 🎉**

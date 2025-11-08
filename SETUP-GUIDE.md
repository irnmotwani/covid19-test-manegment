# Quick Setup Guide - COVID-19 Test Management System

## 🎯 Choose Your Setup Method

### Method 1: XAMPP (Recommended for Beginners)

#### Step 1: Install XAMPP
1. Download from: https://www.apachefriends.org/
2. Install XAMPP
3. Start Apache and MySQL from XAMPP Control Panel

#### Step 2: Setup Project
1. Copy all project files to: `C:\xampp\htdocs\covid-test-system\`
2. Open browser: http://localhost/phpmyadmin
3. Create new database: `covid_test_management`
4. Click "Import" tab
5. Choose file: `config/setup.sql`
6. Click "Go"

#### Step 3: Access System
- **Homepage**: http://localhost/covid-test-system/
- **Admin Login**: admin@covidtest.com / password
- **User Registration**: Users can register themselves

---

### Method 2: Online Hosting (Free)

#### Option A: 000webhost.com
1. Sign up at: https://www.000webhost.com/
2. Create new website
3. Upload all files via File Manager
4. Create MySQL database
5. Import `config/setup.sql`
6. Update `config/database.php` with your database details

#### Option B: InfinityFree.net
1. Sign up at: https://infinityfree.net/
2. Create hosting account
3. Upload files via File Manager or FTP
4. Create database and import SQL
5. Update database configuration

---

### Method 3: Local PHP Server (Advanced)

#### Requirements:
- PHP 7.4+ installed
- MySQL running locally

#### Steps:
1. Install PHP and MySQL
2. Create database and import SQL
3. Run: `php -S localhost:8000`
4. Access: http://localhost:8000

---

## 🔧 Configuration

### Database Settings (config/database.php)
```php
private $host = 'localhost';        // Your database host
private $db_name = 'covid_test_management';  // Database name
private $username = 'root';         // Your database username
private $password = '';             // Your database password
```

### Default Admin Account
- **Email**: admin@covidtest.com
- **Password**: password
- **Change this after first login!**

---

## 🌐 Live Demo URLs (After Setup)

### XAMPP Local:
- Homepage: `http://localhost/covid-test-system/`
- Admin: `http://localhost/covid-test-system/auth/login.php`
- User Registration: `http://localhost/covid-test-system/auth/register.php`

### Online Hosting:
- Replace `localhost` with your domain name
- Example: `http://yourdomain.com/`

---

## 🚨 Troubleshooting

### Common Issues:

1. **Database Connection Error**
   - Check database credentials in `config/database.php`
   - Ensure MySQL is running
   - Verify database exists

2. **File Not Found Errors**
   - Check file paths are correct
   - Ensure all files uploaded properly

3. **Permission Errors**
   - Set proper file permissions (755 for folders, 644 for files)
   - Create `uploads/reports/` folder with write permissions

### Quick Fixes:
```bash
# Create uploads directory
mkdir uploads
mkdir uploads/reports
chmod 755 uploads
chmod 755 uploads/reports
```

---

## 📱 Testing the System

### Test User Flow:
1. Go to homepage
2. Click "Register" 
3. Create user account
4. Login and book a test
5. Check dashboard for test status

### Test Admin Flow:
1. Login as admin
2. View dashboard statistics
3. Manage test requests
4. Assign hospitals
5. Add test results

### Test Public Search:
1. Use homepage search
2. Enter test ID (from user's test)
3. View public results

---

## 🎉 You're Ready!

Once setup is complete, you'll have a fully functional COVID-19 Test Management System with:
- ✅ User registration and login
- ✅ Test booking system
- ✅ Admin management dashboard
- ✅ Hospital assignment
- ✅ Result tracking
- ✅ Public search functionality

**Need help?** Check the main README.md for detailed documentation.
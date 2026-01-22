# SUAN Website - Installation & Setup Guide

Welcome to the **SUAN (Somali Unity and Awareness Network)** website project. This is a professional, responsive website built with HTML, Bootstrap 5, PHP, and MySQL.

## 📋 Table of Contents
- [Requirements](#requirements)
- [Installation](#installation)
- [Database Setup](#database-setup)
- [Configuration](#configuration)
- [Usage](#usage)
- [Admin Panel](#admin-panel)
- [Project Structure](#project-structure)
- [Features](#features)

## 🔧 Requirements

- **PHP**: Version 7.4 or higher
- **MySQL**: Version 5.7 or higher (or MariaDB 10.x)
- **Web Server**: Apache, Nginx, or XAMPP/WAMP/MAMP
- **Browser**: Modern browser (Chrome, Firefox, Edge, Safari)

## 📥 Installation

### Option 1: Using XAMPP (Recommended for Windows)

1. **Install XAMPP**
   - Download from [https://www.apachefriends.org](https://www.apachefriends.org)
   - Install and start Apache and MySQL services

2. **Copy Project Files**
   - Copy the `SUAN` folder to `C:\xampp\htdocs\`
   - Your project will be at `C:\xampp\htdocs\SUAN\`

3. **Access Website**
   - Open browser and go to: `http://localhost/SUAN`

### Option 2: Using PHP Built-in Server

1. Open Command Prompt/PowerShell
2. Navigate to project directory:
   ```bash
   cd c:\Users\PC\Desktop\SUAN
   ```
3. Start PHP server:
   ```bash
   php -S localhost:8000
   ```
4. Access website at: `http://localhost:8000`

## 🗄️ Database Setup

### Step 1: Create Database

1. Open **phpMyAdmin** (usually at `http://localhost/phpmyadmin`)
2. Click "**New**" to create a new database
3. Name it: `suan_db`
4. Click "**Create**"

### Step 2: Import Database Schema

**Option A: Using phpMyAdmin**
1. Select the `suan_db` database
2. Click "**Import**" tab
3. Click "**Choose File**"
4. Select `database/suan_database.sql`
5. Click "**Go**" to import

**Option B: Using Command Line**
```bash
mysql -u root -p suan_db < database/suan_database.sql
```

### Step 3: Verify Database

Check that these tables were created:
- `admins`
- `contact_submissions`
- `newsletter_subscribers`
- `programs`
- `site_stats`

## ⚙️ Configuration

### Database Connection

Edit `config/database.php` if your database settings are different:

```php
define('DB_HOST', 'localhost');     // Database host
define('DB_USER', 'root');           // Database username
define('DB_PASS', '');               // Database password
define('DB_NAME', 'suan_db');        // Database name
```

## 🚀 Usage

### Main Website Pages

- **Home**: `index.php` - Main landing page
- **About Us**: `about.php` - Organization information
- **Vision & Mission**: `vision-mission.php` - Detailed vision statement
- **Programs**: `programs.php` - Services and impact pillars
- **Engagement**: `engagement.php` - Get involved information
- **Contact**: `contact.php` - Contact form

### Testing the Website

1. Open `http://localhost/SUAN` (or your configured URL)
2. Navigate through all pages
3. Test the contact form
4. Subscribe to newsletter in footer

## 🔐 Admin Panel

### Accessing Admin Panel

1. Go to: `http://localhost/SUAN/admin/`
2. **Default Login Credentials**:
   - Username: `admin`
   - Password: `admin123`

### Admin Features

- **Dashboard**: Overview statistics
- **View Contacts**: Manage contact form submissions
  - Mark as read/unread
  - Delete messages
  - Filter by status
- **Manage Programs**: View active programs
- **Logout**: Secure logout

### Changing Admin Password

To change the admin password, run this PHP code or use phpMyAdmin:

```php
$new_password = 'your_new_password';
$hashed = password_hash($new_password, PASSWORD_DEFAULT);
echo $hashed; // Copy this hash and update in database
```

Then update the `admins` table in database.

## 📁 Project Structure

```
SUAN/
├── index.php               # Home page
├── about.php              # About page
├── vision-mission.php     # Vision & Mission page
├── programs.php           # Programs page
├── engagement.php         # Engagement page
├── contact.php            # Contact page
├── config/
│   └── database.php       # Database configuration
├── includes/
│   ├── header.php         # Header component
│   ├── footer.php         # Footer component
│   └── db_functions.php   # Database helper functions
├── handlers/
│   ├── contact_handler.php      # Contact form processing
│   └── newsletter_handler.php   # Newsletter subscription
├── admin/
│   ├── index.php          # Admin dashboard
│   ├── login.php          # Admin login
│   ├── view_contacts.php  # Contact management
│   ├── manage_programs.php # Program management
│   └── logout.php         # Admin logout
├── assets/
│   ├── css/
│   │   └── style.css      # Custom styles
│   ├── js/
│   │   └── main.js        # JavaScript functionality
│   └── images/            # Image assets
└── database/
    └── suan_database.sql  # Database schema
```

## ✨ Features

### Public Website
- ✅ Responsive design (mobile, tablet, desktop)
- ✅ Modern UI with Bootstrap 5
- ✅ Custom color scheme (SUAN brand colors)
- ✅ Contact form with validation
- ✅ Newsletter subscription
- ✅ Dynamic statistics display
- ✅ SEO-friendly structure
- ✅ Smooth animations and transitions

### Admin Panel
- ✅ Secure login system
- ✅ Session management
- ✅ Contact form management
- ✅ Newsletter subscriber tracking
- ✅ Program overview
- ✅ Responsive admin interface

### Database Features
- ✅ Contact submissions storage
- ✅ Newsletter subscribers management
- ✅ Dynamic program content
- ✅ Site statistics
- ✅ Admin authentication
- ✅ Data validation and sanitization

## 🔒 Security Notes

1. **Change Default Password**: Always change the default admin password
2. **Database Credentials**: Never commit real database credentials to version control
3. **File Permissions**: Ensure proper file permissions on production server
4. **SQL Injection**: All queries use prepared statements
5. **XSS Protection**: All outputs are escaped with `htmlspecialchars()`
6. **Session Security**: Sessions are used for admin authentication

## 🛠️ Maintenance

### Regular Tasks
- Backup database regularly
- Check contact submissions
- Monitor newsletter subscribers
- Update program content as needed
- Review and respond to messages

### Updating Content

**Programs**: Edit via database `programs` table or through admin panel (when implemented)

**Statistics**: Update in database `site_stats` table

**Pages**: Edit PHP files directly for content changes

## 📞 Support & Documentation

For questions or issues:
- Review this README
- Check database connection in `config/database.php`
- Verify all files are uploaded correctly
- Check PHP error logs for debugging

## 🎨 Customization

### Changing Colors

Edit `assets/css/style.css`:
```css
:root {
    --primary-color: #1DB8E8;  /* Main brand color */
    --dark-color: #1A1F2E;     /* Dark sections */
    --light-blue: #E8F7FC;     /* Light backgrounds */
}
```

### Adding Pages

1. Create new PHP file (e.g., `news.php`)
2. Include header: `<?php include 'includes/header.php'; ?>`
3. Add your content
4. Include footer: `<?php include 'includes/footer.php'; ?>`
5. Add link in header navigation

## 📝 License

© 2026 Somali Unity and Awareness Network (SUAN). All Rights Reserved.

---

**Built with ❤️ for SUAN Community**

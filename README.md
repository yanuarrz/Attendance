# 🎓 Student Attendance Registration System

A modern, responsive web application for student registration and attendance management.

## ✨ Features

- Modern UI with gradient backgrounds and glassmorphism effects
- Responsive design for all devices
- Form validation (client & server-side)
- Secure registration with password hashing
- SQL injection protection

## 🚀 Quick Start

### Prerequisites
- Web server (Apache/Nginx or XAMPP)
- PHP 7.4+
- MySQL 5.7+

### Setup

1. **Clone/Download** the project files

2. **Create Database**:
   ```sql
   CREATE DATABASE attendance_system;
   USE attendance_system;
   ```

3. **Run SQL Setup**:
   ```bash
   mysql -u root -p attendance_system < database_setup.sql
   ```

4. **Start Server**:
   ```bash
   # Using PHP built-in server
   php -S localhost:8000
   
   # Or use XAMPP/WAMP
   # Place files in htdocs folder
   ```

5. **Access**: Open `http://localhost:8000/register.html`

## 📁 Project Structure

```
Attendance/
├── register.html              # Main registration form
├── formregis/
│   ├── register.html          # Duplicate form
│   └── php/regis.php          # Backend processing
├── database_setup.sql        # Database schema
├── config.php                # Configuration
└── README.md                 # This file
```

## 🔧 Configuration

Edit `config.php` to update database settings:
```php
define('DB_HOST', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'attendance_system');
```

## 🎨 Customization

All styles are in the `<style>` section of `register.html`. Key variables:
```css
/* Change colors */
background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
border-color: #667eea;
```

## 🐛 Troubleshooting

- **Database Error**: Check MySQL service and credentials
- **Form Not Working**: Verify PHP server is running
- **Styling Issues**: Clear browser cache

## 📚 Git Commands

```bash
# Basic operations
git init
git add .
git commit -m "Initial commit"
git push origin main

# Branch management
git checkout -b feature/new-feature
git merge feature/new-feature
git branch -d feature/new-feature

# Remote operations
git remote add origin <repository-url>
git push --set-upstream origin main
```

## 🔒 Security Features

- Password hashing with `password_hash()`
- Prepared statements for SQL injection protection
- Input validation and sanitization
- XSS prevention with `htmlspecialchars()`

## 📱 Browser Support

- Chrome 60+, Firefox 55+, Safari 12+, Edge 79+
- Mobile browsers (iOS Safari, Chrome Mobile)

---

**Happy Coding! 🚀**

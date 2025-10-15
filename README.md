# Sanjay Computer Academy - Complete Web Portal

A comprehensive web portal for Sanjay Computer Academy built with PHP, MySQL, and Bootstrap 5.

## 🚀 Features

### 👨‍🎓 Student Panel
- **Dashboard**: Profile overview, fee status, test results
- **Profile Management**: Edit personal details, upload/change photo
- **Test Results**: View results with filtering by course/month
- **Fee Management**: View payment history, download receipts
- **PDF Downloads**: Test results and fee receipts in PDF format
- **Notifications**: Latest notices and announcements

### 👨‍🏫 Teacher Panel
- **Dashboard**: Overview of assigned courses and students
- **Student Management**: View student list with search & filters
- **Marks Management**: Add/update student test marks
- **Fee Management**: Record student fee payments
- **Reports**: Performance and fee collection reports

### 🧑‍💼 Admin Panel
- **Dashboard**: Complete institute statistics and overview
- **Student Management**: Add, edit, delete students with photo upload
- **Teacher Management**: Manage teachers and course assignments
- **Course Management**: Add, edit, delete courses with fee structure
- **Reports & Analytics**: Fee collection and test result summaries
- **Notice Board**: Manage institute notices and announcements
- **Settings**: Institute logo and contact information

## 🛠️ Technical Stack

- **Backend**: PHP 8.0+ (Core PHP with PDO)
- **Database**: MySQL 5.7+
- **Frontend**: Bootstrap 5, jQuery, DataTables
- **PDF Generation**: DOMPDF
- **Icons**: Font Awesome 6
- **Charts**: Chart.js (for reports)

## 📋 Prerequisites

- PHP 8.0 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx)
- Composer (for dependency management)

## 🚀 Installation & Setup

### 1. Download and Extract

Extract the project files to your web server directory (e.g., `htdocs` or `www`).

### 2. Database Setup

1. Create a MySQL database named `sanjay_computer_academy`
2. Import the `database.sql` file:
   ```sql
   mysql -u root -p sanjay_computer_academy < database.sql
   ```

### 3. Install Dependencies

Navigate to the project directory and install PHP dependencies:
```bash
composer install
```

### 4. Configuration

Update database credentials in `config.php` if needed:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'sanjay_computer_academy');
define('DB_USER', 'root');
define('DB_PASS', '');
```

### 5. File Permissions

Ensure proper permissions for:
- `uploads/` directory (writable)
- `logs/` directory (writable)

```bash
chmod -R 755 uploads/
chmod -R 755 logs/
```

## 🔐 Default Login Credentials

### Administrator
- **Email**: admin@sca.com
- **Password**: admin123

### Teacher
- **Email**: teacher@sca.com
- **Password**: teacher123

### Student
- **Email**: student@sca.com
- **Password**: student123

## 📁 Project Structure

```
sanjay-computer-academy/
├── index.php              # Main login page
├── config.php             # Database configuration
├── security.php           # Security functions
├── generate_pdf.php       # PDF generation
├── logout.php             # Logout handler
├── composer.json          # PHP dependencies
├── database.sql           # Database schema
├── DEMO_CREDENTIALS.md    # Demo credentials
├── uploads/               # File uploads directory
├── logs/                  # Application logs
├── admin/                 # Admin panel
│   ├── dashboard.php
│   ├── students.php
│   ├── teachers.php
│   ├── courses.php
│   ├── reports.php
│   ├── notices.php
│   ├── settings.php
│   ├── add_student.php
│   └── edit_student.php
├── teacher/               # Teacher panel
│   ├── dashboard.php
│   ├── students.php
│   ├── add_marks.php
│   ├── add_fee.php
│   └── reports.php
└── student/               # Student panel
    ├── dashboard.php
    ├── profile.php
    ├── test_results.php
    ├── fee_details.php
    └── notices.php
```

## 🔒 Security Features

- **Password Hashing**: bcrypt algorithm for secure password storage
- **Session Management**: Secure session handling with regeneration
- **CSRF Protection**: Token-based CSRF prevention
- **Input Validation**: Comprehensive input sanitization
- **SQL Injection Prevention**: PDO prepared statements
- **File Upload Security**: Restricted file types and size limits
- **Rate Limiting**: Login attempt restrictions
- **Access Control**: Role-based access permissions

## 📊 Database Schema

### Main Tables:
- `admins` - Administrator accounts
- `students` - Student information and records
- `teachers` - Teacher information and assignments
- `courses` - Course details and fee structure
- `tests` - Student test results and marks
- `fee_transactions` - Fee payment records
- `notices` - Institute notices and announcements

## 🎨 Customization

### Color Theme
Update the Bootstrap theme colors in CSS files to match your preferences.

### Logo
Replace `assets/images/logo-placeholder.png` with your institute logo.

### Institute Information
Update institute details in `config.php`:
```php
define('SITE_NAME', 'Sanjay Computer Academy');
define('SITE_URL', 'http://your-domain.com/');
```

## 🚀 Deployment

### Local Development
1. Set up XAMPP/WAMP/MAMP
2. Place project in `htdocs` directory
3. Access via `http://localhost/sanjay-computer-academy/`

### Production Deployment
1. Upload files to web server
2. Create MySQL database
3. Import `database.sql`
4. Update `config.php` with production database credentials
5. Set proper file permissions
6. Configure web server for URL rewriting if needed

### Hosting Recommendations
- **Shared Hosting**: Hostinger, GoDaddy, Bluehost
- **VPS**: DigitalOcean, Linode, AWS
- **Cloud**: Heroku, AWS, Google Cloud

## 🔧 Troubleshooting

### Common Issues:

**Database Connection Error**
- Check database credentials in `config.php`
- Ensure MySQL service is running
- Verify database exists

**File Upload Issues**
- Check `uploads/` directory permissions
- Verify file size limits in PHP configuration

**PDF Generation Issues**
- Ensure DOMPDF is installed via Composer
- Check GD library is enabled in PHP

**Login Issues**
- Clear browser cookies and cache
- Check if JavaScript is enabled
- Verify credentials in database

## 📞 Support

For technical support or questions:
- Email: support@sca.com
- Phone: +91-XXXX-XXXXXX

## 📄 License

This project is developed for Sanjay Computer Academy. All rights reserved.

## 🔄 Updates

For updates and new features, check the project repository or contact the development team.

---

**© 2025 Sanjay Computer Academy. All rights reserved.**

# Business Website with Admin Panel

A modern, responsive business website built with PHP and MySQL. Features a complete content management system with admin panel for easy website management.

## 🚀 Features

### General Features
- Modern and responsive design (Tailwind CSS)
- SEO friendly structure
- Mobile-optimized interface
- Fast loading times
- Cross-browser compatibility

### Frontend Features
- **Home Page**: Hero section and service highlights
- **Services**: Detailed service listings
- **Gallery**: Photo gallery with lightbox
- **About**: Company information page
- **Contact**: Contact form and information

### Admin Panel Features
- Secure admin authentication (password_hash encryption)
- **Page Management**: Edit homepage, about page, and other content
- **Service Management**: Add, edit, delete services
- **Gallery Management**: Upload and manage photos
- **Message Management**: View contact form submissions
- **General Settings**: Site configuration management
- **Password Change**: Update admin credentials

## 🛠️ Technologies

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript
- **CSS Framework**: Tailwind CSS
- **Security**: PDO prepared statements, password_hash
- **Session Management**: PHP Sessions

## 📋 System Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- PDO MySQL extension
- GD extension (for image uploads)

## ⚙️ Installation

### 1. Clone the Repository
```bash
git clone https://github.com/ycagdass/PHP-based-website-project.git
cd PHP-based-website-project
```

### 2. Database Setup
1. Create a new MySQL database
2. Create the following tables:

```sql
-- Admin users table
CREATE TABLE adminler (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kullanici_adi VARCHAR(50) UNIQUE NOT NULL,
    sifre VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    olusturma_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Pages table
CREATE TABLE sayfalar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sayfa_adi VARCHAR(50) UNIQUE NOT NULL,
    baslik VARCHAR(255),
    icerik TEXT,
    gorsel VARCHAR(255),
    guncelleme_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Services table
CREATE TABLE hizmetler (
    id INT AUTO_INCREMENT PRIMARY KEY,
    hizmet_adi VARCHAR(255) NOT NULL,
    aciklama TEXT,
    gorsel VARCHAR(255),
    sira INT DEFAULT 0,
    aktif TINYINT(1) DEFAULT 1,
    olusturma_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Gallery table
CREATE TABLE galeri (
    id INT AUTO_INCREMENT PRIMARY KEY,
    baslik VARCHAR(255),
    aciklama TEXT,
    gorsel VARCHAR(255) NOT NULL,
    sira INT DEFAULT 0,
    aktif TINYINT(1) DEFAULT 1,
    olusturma_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Contact messages table
CREATE TABLE iletisim_mesajlari (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ad_soyad VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    telefon VARCHAR(20),
    konu VARCHAR(255),
    mesaj TEXT NOT NULL,
    okundu TINYINT(1) DEFAULT 0,
    olusturma_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- General settings table
CREATE TABLE genel_ayarlar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ayar_adi VARCHAR(100) UNIQUE NOT NULL,
    ayar_degeri TEXT,
    aciklama VARCHAR(255)
);
```

### 3. Configure Database Connection
Edit the `config.php` file:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'your_database_user');
define('DB_PASS', 'your_database_password');
define('DB_NAME', 'your_database_name');
```

### 4. Create Initial Admin User
```sql
INSERT INTO adminler (kullanici_adi, sifre) 
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
-- Password: password (change this for security!)
```

### 5. Set File Permissions
```bash
chmod 755 uploads/
chmod 755 uploads/gallery/
```

## 🔧 Configuration

### Admin Panel Access
- URL: `[site-url]/admin sayfası/login.php`
- Default username: `admin`
- Default password: `password` (change this!)

### File Upload Settings
- Main directory: `uploads/`
- Gallery images: `uploads/gallery/`
- Supported formats: JPG, JPEG, PNG, GIF
- Maximum file size: 5MB

## 📁 Project Structure

```
project/
├── admin sayfası/          # Admin panel files
│   ├── auth_check.php      # Authorization check
│   ├── config.php          # Admin panel config
│   ├── login.php           # Login page
│   ├── index.php           # Admin dashboard
│   ├── sayfa_yonetimi.php  # Page management
│   ├── hizmet_yonetimi.php # Service management
│   ├── galeri_yonetimi.php # Gallery management
│   ├── mesajlar.php        # Message management
│   └── ...
├── uploads/                # Uploaded files
│   ├── gallery/           # Gallery images
│   └── logo.jpg           # Site logo
├── config.php             # Main configuration
├── header.php             # Site header
├── footer.php             # Site footer
├── index.php              # Homepage
├── hizmetlerimiz.php      # Services page
├── galeri.php             # Gallery page
├── hakkimizda.php         # About page
├── iletisim.php           # Contact page
└── form_handler.php       # Form processor
```

## 🔐 Security Features

- Password hashing for admin credentials
- PDO prepared statements for SQL injection protection
- Session-based authentication
- CSRF protection
- File upload security checks
- XSS protection with output escaping

## 🎨 Design Features

- Modern and clean interface
- Responsive design with Tailwind CSS
- Mobile-first approach
- Optimized for fast loading
- User-friendly navigation

## 📱 Responsive Design

- Optimized for mobile devices
- Tablet and desktop compatibility
- Flexible grid system
- Touch-friendly interface

## 🚀 Deployment

### Production Server Setup
1. Upload all files via FTP
2. Create and import the database
3. Update `config.php` with server credentials
4. Check file permissions
5. Access admin panel and verify settings

## 🐛 Troubleshooting

### Common Issues
- **Database connection error**: Check credentials in `config.php`
- **Image upload problems**: Ensure `uploads/` directory is writable
- **Session issues**: Verify PHP session configuration

### Log Files
- PHP errors: Check `error_log` file
- Server logs: Available in Apache/Nginx logs

## 📞 Support

If you encounter any issues:
1. Check the documentation first
2. Review log files
3. Open an issue on GitHub

## 📄 License

This project is licensed under the MIT License. See the `LICENSE` file for details.

## 🔄 Updates

### Version 1.0.0
- Initial release
- Basic admin panel features
- Responsive design
- Security features

---

**Note**: This project is actively maintained. Follow the repository for new features and updates.

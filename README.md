# � Security Test Web Application

## ⚠️ WARNING: INTENTIONALLY VULNERABLE CODE
**DO NOT DEPLOY TO PRODUCTION SERVERS**

This project contains intentional security vulnerabilities for educational and testing purposes.

## Overview
A deliberately vulnerable PHP web application that demonstrates common security flaws found in web applications. Perfect for testing security scanning tools and practicing vulnerability remediation.

## Vulnerabilities Included

### 🔴 Critical Vulnerabilities
- **SQL Injection** - Direct user input in SQL queries
- **Remote Code Execution** - eval() with user input
- **File Upload Vulnerabilities** - No file type validation
- **Session Hijacking** - Insecure session management

### 🟠 High Severity
- **Cross-Site Scripting (XSS)** - Reflected and stored XSS
- **Cross-Site Request Forgery (CSRF)** - No CSRF protection
- **Authentication Bypass** - Weak password validation
- **Directory Traversal** - Path manipulation vulnerabilities

### 🟡 Medium Severity
- **Information Disclosure** - Error messages leak sensitive data
- **Weak Cryptography** - MD5 password hashing
- **Insecure Direct Object References** - No authorization checks
- **Security Misconfiguration** - Debug mode enabled

### 🟢 Low Severity
- **Missing Security Headers** - No HSTS, CSP, etc.
- **Verbose Error Messages** - Stack traces exposed
- **Weak Session Configuration** - Session fixation possible

## Technology Stack
- **PHP 7.4+** - Server-side scripting
- **MySQL** - Database backend
- **HTML/CSS/JavaScript** - Frontend
- **Bootstrap 4** - UI framework
- **jQuery** - JavaScript library

## Setup Instructions

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- Composer (for dependency management)

### Installation
```bash
# Clone the repository
git clone https://github.com/MythriGangappaTR/hackathon-mcp.git
cd hackathon-mcp/security-test-webapp

# Install dependencies
composer install

# Setup database
mysql -u root -p < database/setup.sql

# Configure database connection
cp config/database.example.php config/database.php
# Edit config/database.php with your database credentials

# Start development server
php -S localhost:8080 -t public/
```

### Access the Application
- **URL**: http://localhost:8080
- **Admin Login**: admin/password123
- **User Login**: user/user123

## Vulnerability Testing

### Automated Scanning
```bash
# Snyk security scan
snyk test

# OWASP ZAP scan
zap-baseline.py -t http://localhost:8080

# Nikto web scanner
nikto -h localhost:8080
```

### Manual Testing
See `docs/vulnerability-guide.md` for detailed exploitation examples.

## File Structure
```
vulnerable-php-project/
├── public/                 # Web root
├── src/                   # Application source
├── config/                # Configuration files
├── database/              # Database schema and seeds
├── docs/                  # Documentation
├── tests/                 # Security tests
└── composer.json          # Dependencies
```

## Contributing
This project is for educational purposes. Please contribute additional vulnerability examples or improvements to the documentation.

## License
MIT License - Use responsibly for educational purposes only.

## Disclaimer
This application contains intentional security vulnerabilities. It should never be deployed in a production environment or accessible from the internet without proper security measures.
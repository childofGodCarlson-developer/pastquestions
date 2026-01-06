# The Guide - Revise

A comprehensive PHP MVC web application for managing and accessing GCE and HND past questions, mock questions, and course notes in Cameroon.

## Features

- **User Management**: Registration, login, and authentication system
- **Content Management**: Admin CRUD operations for past questions, mock questions, and course notes
- **Subscription System**: Yearly subscription (2000 CFA) for download access
- **Screenshot Prevention**: Protection for free users to prevent unauthorized copying
- **Responsive Design**: Bootstrap 5 and Material Design for modern, professional UI
- **File Support**: PDF and image file uploads
- **Category Management**: Organize content by GCE and HND categories

## Installation

1. **Database Setup**:
   - Import the `database/schema.sql` file into your MySQL database using phpMyAdmin
   - Update database credentials in `config/database.php`

2. **Configuration**:
   - Update `config/app.php` with your base URL if needed
   - Ensure the `uploads/` directory exists and is writable

3. **Web Server**:
   - Point your web server (Laragon) to the project root
   - Ensure mod_rewrite is enabled for URL routing

## Default Admin Credentials

- **Email**: admin@theguide.com
- **Password**: admin123

**Important**: Change the admin password after first login!

## Directory Structure

```
pastquestions/
├── assets/          # CSS, JS, and other assets
├── config/          # Configuration files
├── controllers/     # MVC Controllers
├── core/            # Core framework classes
├── database/        # SQL schema file
├── models/          # Data models
├── routes/          # Route definitions
├── uploads/         # Uploaded files (PDFs, images)
└── views/           # View templates
```

## Usage

### Admin Panel

1. Login with admin credentials
2. Navigate to Admin Panel
3. Manage categories, past questions, mock questions, and course notes
4. Manage user subscriptions

### User Features

- Browse all content (free)
- View documents (free, with screenshot protection)
- Download documents (requires active subscription)
- Register and manage account

## Security Features

- Password hashing (bcrypt)
- SQL injection prevention (PDO prepared statements)
- XSS protection (htmlspecialchars)
- Screenshot prevention for free users
- Download restrictions based on subscription status

## Technologies Used

- PHP 7.4+
- MySQL
- Bootstrap 5
- Material Icons
- Custom MVC Framework

## License

All rights reserved.

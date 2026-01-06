# Setup Guide - The Guide - Revise

## Quick Setup Instructions

### 1. Database Setup

1. Open phpMyAdmin in your browser (usually http://localhost/phpmyadmin)
2. Create a new database named `pastquestions_db` (or import the schema file)
3. Import the SQL file: `database/schema.sql`
   - Click on the database you created
   - Go to the "Import" tab
   - Choose the `database/schema.sql` file
   - Click "Go"

### 2. Configuration

1. Open `config/database.php` and verify your database credentials:
   ```php
   'host' => 'localhost',
   'dbname' => 'pastquestions_db',
   'username' => 'root',
   'password' => '',  // Your MySQL password if you have one
   ```

2. Open `config/app.php` and update the base URL if needed:
   ```php
   'base_url' => 'http://localhost/pastquestions',
   ```

### 3. File Permissions

1. Create the `uploads` directory if it doesn't exist:
   ```bash
   mkdir uploads
   ```

2. Make sure the `uploads` directory is writable by the web server

### 4. Access the Application

1. Start Laragon
2. Open your browser and navigate to: `http://localhost/pastquestions`
3. You should see the home page

### 5. Default Admin Login

- **Email**: admin@theguide.com
- **Password**: admin123

**⚠️ IMPORTANT**: Change the admin password immediately after first login!

### 6. First Steps

1. Login as admin
2. Go to Admin Panel
3. Create categories (GCE and HND)
4. Upload past questions, mock questions, and course notes
5. Test user registration and subscription features

## Troubleshooting

### Database Connection Error
- Check your database credentials in `config/database.php`
- Ensure MySQL is running in Laragon
- Verify the database name matches

### File Upload Not Working
- Check that the `uploads` directory exists and is writable
- Check file size limits in PHP configuration
- Verify file types are allowed (PDF, JPG, PNG)

### 404 Errors
- Ensure mod_rewrite is enabled in Apache
- Check that `.htaccess` file exists in the root directory
- Verify your base URL in `config/app.php`

### CSS/JS Not Loading
- Check browser console for errors
- Verify the base URL in `config/app.php` matches your setup
- Clear browser cache

## Features Overview

- ✅ User registration and authentication
- ✅ Admin CRUD for all content types
- ✅ Category management (GCE/HND)
- ✅ File upload (PDF and images)
- ✅ Subscription system (2000 CFA/year)
- ✅ Download restrictions for free users
- ✅ Screenshot prevention for free users
- ✅ Responsive design with Bootstrap 5
- ✅ Material Design icons

## Support

For issues or questions, check the README.md file or contact the administrator.

# SInki Project - Complete Setup Guide

Your SInki project has been organized with proper structure and PHP/MySQL integration.

## 🗂️ Project Structure:
```
SInki/
├── config/           # Configuration files
│   └── database.php  # Database connection
├── includes/         # PHP includes
├── sql/             # Database scripts
│   └── create_contact_table.sql
├── pages/           # Additional pages
├── assets/          # CSS, JS, images
├── node_modules/    # Node dependencies
├── index.php        # Main router
├── index.html       # Homepage
├── contact.html     # Contact page
├── thank-you.html   # Thank you page
├── process_contact.php  # Form handler
├── setup_database.php  # Database setup
└── .htaccess        # URL rewriting

```

## 🚀 Access Your Pages:

### Main URLs (All these work):
- **Homepage**: `http://localhost/SInki/` or `http://localhost/SInki/index.html`
- **Contact Page**: `http://localhost/SInki/contact` or `http://localhost/SInki/contact.html`
- **Thank You**: `http://localhost/SInki/thank-you` or `http://localhost/SInki/thank-you.html`

### Setup URLs:
- **Database Setup**: `http://localhost/SInki/setup_database.php`

## 📋 Setup Steps:

### 1. Create Database Table
Run the setup script:
```
http://localhost/SInki/setup_database.php
```

### 2. Test Contact Form
1. Visit: `http://localhost/SInki/contact`
2. Fill the form and submit
3. Should redirect to thank you page

### 3. Verify in phpMyAdmin
Check: `http://localhost/phpmyadmin` → Sinki_database → contacts table

## Database Table Structure:
- `id` - Auto-increment primary key
- `name` - Contact's name (VARCHAR 100)
- `email` - Contact's email (VARCHAR 150)
- `phone` - Contact's phone number (VARCHAR 20)
- `company` - Company name (VARCHAR 150)
- `services` - Selected service (VARCHAR 100)
- `message` - Contact message (TEXT)
- `created_at` - Timestamp of submission

## Form Validation:
- All fields are required
- Email format validation
- Data sanitization to prevent SQL injection
- Error handling with user-friendly messages

## Next Steps:
1. Run the setup_database.php script first
2. Test the form submission
3. Check database for stored data
4. Customize thank you page if needed

Your dynamic contact form is now ready to use!
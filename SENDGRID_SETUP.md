# SendGrid Email Setup Guide

## Current Issues Found:
1. **Sender Identity Not Verified** - The from email address needs to be verified in SendGrid
2. **API Key Permissions** - The API key might need proper permissions

## Steps to Fix:

### 1. Verify Sender Identity
1. Login to your SendGrid account
2. Go to **Settings > Sender Authentication**
3. Choose one of these options:

**Option A: Single Sender Verification**
- Click "Verify a Single Sender"
- Add `ajay.upadhyay@jellyfishtechnologies.com`
- Verify the email when you receive the confirmation

**Option B: Domain Authentication (Recommended)**
- Click "Authenticate Your Domain"
- Add `jellyfishtechnologies.com`
- Follow the DNS setup instructions

### 2. Check API Key Permissions
1. Go to **Settings > API Keys**
2. Find your API key
3. Ensure it has **"Mail Send"** permissions
4. If needed, create a new API key with proper permissions

### 3. Update Configuration
Once verified, you can use either:
- `ajay.upadhyay@jellyfishtechnologies.com` (if single sender verified)
- `noreply@jellyfishtechnologies.com` (if domain authenticated)

### 4. Test the Setup
Run: `http://localhost/SInki/test_email.php` to test the configuration

## Current Configuration:
- **From Email:** ajay.upadhyay@jellyfishtechnologies.com
- **To Email:** ajay.upadhyay@jellyfishtechnologies.com
- **API Key:** Set in .env file

## Email Template:
The system sends professional HTML emails with:
- Sinki.ai branding
- All form field details
- Proper formatting
- Timestamp

## Error Logging:
All email attempts are logged to `/opt/lampp/logs/php_error_log` for debugging.
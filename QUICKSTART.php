<?php
/**
 * Quick Start Guide for Job Mediation System
 * 
 * Follow these steps to get the system running:
 */

echo "
╔════════════════════════════════════════════════════════════════════════════╗
║                   JOB MEDIATION SYSTEM - QUICK START                       ║
╚════════════════════════════════════════════════════════════════════════════╝

STEP 1: DATABASE SETUP
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

1. Open phpMyAdmin or MySQL command line
2. Import the database_setup.sql file:
   - Via phpMyAdmin: Import tab → Choose file → database_setup.sql
   - Via MySQL CLI: mysql -u root -p < database_setup.sql

This will create:
✓ job_mediation_system database
✓ users table
✓ job_seeker_profiles table
✓ interview_requests table
✓ Demo accounts (admin, employer, job seeker)

STEP 2: VERIFY CONFIGURATION
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

Check config.php:
- DB_HOST: localhost (or your server)
- DB_USER: root (or your MySQL user)
- DB_PASS: '' (or your MySQL password)
- DB_NAME: job_mediation_system

STEP 3: CREATE UPLOAD DIRECTORY
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

Create folder: uploads/cv/
Permissions: 755 (or writable)

Command: mkdir -p uploads/cv && chmod 755 uploads/cv

STEP 4: START THE APPLICATION
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

1. Start XAMPP
   - Start Apache
   - Start MySQL

2. Open browser: http://localhost/JMSPro

STEP 5: TEST WITH DEMO ACCOUNTS
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

ADMIN ACCOUNT:
  Username: admin
  Password: admin123
  URL: http://localhost/JMSPro/login.php
  → Access: admin/dashboard.php

EMPLOYER ACCOUNT:
  Username: employer1
  Password: employer123
  URL: http://localhost/JMSPro/login.php
  → Access: employer/dashboard.php (Search job seekers)

JOB SEEKER ACCOUNT:
  Username: seeker1
  Password: seeker123
  URL: http://localhost/JMSPro/login.php
  → Access: job-seeker/dashboard.php (Receive requests)

WORKFLOW TO TEST:
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

1. Login as employer1
2. Go to Dashboard → Search Job Seekers
3. Click 'Send Request' on a candidate
4. Login as admin
5. Go to admin/requests.php → Review requests
6. Click 'View' → Change status to 'contacted'
7. Login as seeker1
8. Go to Dashboard → See received interview requests

FEATURES INCLUDED:
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

✓ Role-based authentication (3 roles)
✓ Secure session management
✓ Profile management with CV upload
✓ Advanced candidate search with filters
✓ Interview request workflow
✓ Admin oversight and request management
✓ Data protection and contact info masking
✓ Responsive Bootstrap UI
✓ Database-driven system

DIRECTORY STRUCTURE:
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

JMSPro/
├── index.php                 (Home page)
├── login.php                 (Login)
├── register.php              (Register)
├── dashboard.php             (Route to role dashboard)
├── config.php                (Database config)
├── database_setup.sql        (Database schema)
├── README.md                 (Full documentation)
│
├── includes/
│   ├── config.php           (DB connection)
│   ├── auth.php             (Auth functions)
│   └── functions.php        (Helper functions)
│
├── admin/
│   ├── dashboard.php        (Admin stats)
│   ├── users.php            (Manage users)
│   ├── requests.php         (All requests)
│   └── view_request.php     (Request details)
│
├── employer/
│   ├── dashboard.php        (Search candidates)
│   ├── my_requests.php      (Sent requests)
│   └── profile.php          (Employer profile)
│
├── job-seeker/
│   ├── dashboard.php        (Received requests)
│   ├── profile.php          (View profile)
│   └── edit_profile.php     (Edit profile + CV)
│
└── uploads/cv/              (CV storage)

TROUBLESHOOTING:
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

Q: Database connection error
A: Check config.php credentials, ensure MySQL is running

Q: Upload not working
A: Verify uploads/cv/ directory exists and has write permissions

Q: Can't login
A: Clear cookies, check user exists in database

Q: Email showing as masked
A: Non-admin users see masked emails (security feature)

Q: CV upload fails
A: Check file type (PDF, DOC, DOCX, TXT) and size (<5MB)

NEXT STEPS:
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

1. Read README.md for complete documentation
2. Customize colors and branding
3. Create additional demo accounts
4. Test all workflows
5. Deploy to production when ready

╔════════════════════════════════════════════════════════════════════════════╗
║              Ready to start? Visit http://localhost/JMSPro                 ║
╚════════════════════════════════════════════════════════════════════════════╝
";
?>

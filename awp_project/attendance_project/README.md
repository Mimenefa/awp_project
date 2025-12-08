Advanced Web Programming - Attendance Management System
Place this folder inside your WAMP www directory (e.g., C:\wamp64\www\attendance_project)
Import the SQL file into MariaDB/MySQL (phpMyAdmin) and update includes/db.php with your DB credentials.

Quick setup:
1. Copy the folder to your WAMP www directory.
2. Start WAMP and ensure Apache + MySQL are running.
3. Import database.sql using phpMyAdmin.
4. Edit includes/db.php and set DB_USER/DB_PASS if needed.
5. Open in browser: http://localhost/attendance_project/

Default users (from database.sql):
- admin@example.com / Password: Admin123!
- prof@example.com / Password: Prof123!
- student@example.com / Password: Stud123!

Notes:
- This is a minimal educational starter project with jQuery used in frontend.
- Files to check: index.php (login), /professor, /student, /admin.

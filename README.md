# Student Result Management System (SRMS)

A complete Core PHP + MySQL project for managing students, subjects, marks, and results with separate admin and student access.

## Tech Stack

- Frontend: HTML5, CSS3, Bootstrap 5, JavaScript
- Backend: Core PHP (no framework)
- Database: MySQL

## Project Path

- Root: `srms/`

## Features

- Authentication for Admin and Student
- Same login page for:
  - Admin/Student login
  - New Registration (student account creation)
- Admin panel:
  - Dashboard stats
  - Student management (add/edit/delete/search)
  - Subject management
  - Marks entry
  - Result calculation (single + bulk)
  - Results center (filter + CSV export)
  - Report card view + print
- Student panel:
  - Dashboard
  - View own result only
  - Print report
- Security:
  - Prepared statements (PDO)
  - Password hashing (`password_hash`, `password_verify`)
  - Session-based auth
  - CSRF token checks on key forms

## Folder Structure

```text
srms/
├── assets/
│   ├── css/style.css
│   └── js/main.js
├── config/db.php
├── includes/
│   ├── auth.php
│   ├── header.php
│   └── footer.php
├── admin/
│   ├── dashboard.php
│   ├── students.php
│   ├── add_student.php
│   ├── edit_student.php
│   ├── delete_student.php
│   ├── subjects.php
│   ├── add_marks.php
│   ├── calculate_result.php
│   ├── results.php
│   ├── report.php
│   └── sidebar.php
├── student/
│   ├── dashboard.php
│   └── view_result.php
├── change_password.php
├── login.php
├── logout.php
├── index.php
└── database.sql
```

## Database Setup

1. Create/import DB using:
   - `srms/database.sql`
2. Command line import:
   ```bash
   mysql -u root < srms/database.sql
   ```
3. phpMyAdmin import:
   - Open [http://localhost/phpmyadmin](http://localhost/phpmyadmin)
   - Create/select database `srms`
   - Go to **Import**
   - Choose `srms/database.sql`
   - Click **Go**

## Configuration

Edit DB credentials in:

- `srms/config/db.php`

Default values:

- Host: `127.0.0.1`
- DB Name: `srms`
- Username: `root`
- Password: *(empty)*

## Run Locally (PHP Built-in Server)

From workspace root (`/Users/mounika/Downloads/software_srm`):

```bash
php -S localhost:8000
```

Open app:

- [http://localhost:8000/srms/login.php](http://localhost:8000/srms/login.php)

## Default Admin Credentials

- Email: `admin@srms.com`
- Password: `admin123`

## Main URLs

- Login: `/srms/login.php`
- Admin Dashboard: `/srms/admin/dashboard.php`
- Student Dashboard: `/srms/student/dashboard.php`

## Verify Backend in phpMyAdmin

Open [http://localhost/phpmyadmin](http://localhost/phpmyadmin), select `srms`, and check these tables:

- `users`
- `students`
- `subjects`
- `marks`
- `results`

Useful SQL checks:

```sql
SELECT id, name, email, role FROM users;
SELECT id, roll_no, name, class, department FROM students;
SELECT * FROM subjects;
SELECT * FROM marks;
SELECT * FROM results;
```

## Notes

- UI uses **Semester** in forms/tables, while DB column remains `students.class` for compatibility.
- If admin login fails after fresh import, ensure `database.sql` is imported successfully and no old DB data conflicts exist.


# EduMetrics — Student Result Management System

A web portal for managing students' marks and results, with separate **Admin** and **Student** portals. The repository contains two versions:

1. **React app** (`src/`): a modern single-page interface built with React and Vite
2. **PHP + MySQL app** (`legacy_php/`): the original server-side version with a full database

## Features

**Admin portal**
- Dashboard with total students, passing rate and average grade
- Add, view and delete students
- Enter marks subject by subject
- View all results and printable reports

**Student portal**
- Personal dashboard
- View own marks, total, percentage and grade

**Grading**: percentage-based grades from A+ (90%+) down to F (below 40%), calculated automatically.

**Also**: light and dark theme (React version); secure login with hashed passwords and role-based access (PHP version).

## Tech stack

| Version | Technology |
|---|---|
| React app | React 18, Vite, Lucide icons |
| PHP app | PHP, MySQL (PDO), HTML, CSS, JavaScript |

## Run the React app

```bash
npm install
npm run dev
```

It uses sample data from `src/utils/mockData.js`, so no database is needed.

## Run the PHP app

1. Install XAMPP (or any PHP + MySQL server) and copy `legacy_php/` into `htdocs/`.
2. Import `legacy_php/database.sql` in phpMyAdmin. It creates the tables and a default admin account (`admin@admin.com`).
3. `config.php` is currently in **preview mode** with a mock database. To use MySQL, uncomment the PDO block, remove the mock classes, and set your database username and password.
4. Open `http://localhost/legacy_php/`.

## Database design

`users` (login and role) → `students` → `marks` (one row per subject) → `results` (total, percentage, grade)

## Author

**Vishnu Vardhan Darapaneni**: [GitHub](https://github.com/vishnud23) · [LinkedIn](https://www.linkedin.com/in/vishnu-darapaneni)

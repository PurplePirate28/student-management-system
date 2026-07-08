# Student Management System (SMS) v1.0

Production-oriented PHP 8/MySQL 8 student management system for one private secondary school deployment. The application uses object-oriented PHP, PDO prepared statements, PHP sessions, Bootstrap 5, jQuery, soft archiving, audit logs, account locking, CSRF protection, and role based access control.

## Default Login Credentials

Administrator:

- Email: `admin@example-school.test`
- Password: `Password123!`

Teacher:

- Email: `teacher@example-school.test`
- Password: `Password123!`

Change these passwords immediately after installation.

## Requirements

- XAMPP with Apache, PHP 8+, and MySQL 8+
- PDO MySQL extension enabled
- Browser access to Bootstrap and jQuery CDN, or replace CDN links with local assets

## Installation Guide

1. Copy `student-management-system` into your XAMPP `htdocs` directory.
2. Start Apache and MySQL from the XAMPP control panel.
3. Open phpMyAdmin or MySQL CLI.
4. Import `database/schema.sql`.
5. Import `database/seed.sql`.
6. Update `config/database.php` if your MySQL username, password, host, port, or database name differs.
7. Visit `http://localhost/student-management-system/login.php`.

## Database Import Guide

Using MySQL CLI:

```bash
mysql -u root -p < database/schema.sql
mysql -u root -p student_management_system < database/seed.sql
```

Using phpMyAdmin:

1. Select Import.
2. Upload `database/schema.sql`.
3. After it completes, select the `student_management_system` database.
4. Import `database/seed.sql`.

## Folder Structure

```text
app/controllers/      Request controllers and workflow orchestration
app/models/           PDO-backed data access models
app/middleware/       Authentication and role checks
app/helpers/          Escaping, CSRF, flash, upload, and utility helpers
app/services/         Database connection and transaction service
config/               Application and database configuration
database/             MySQL schema and seed files
public/css/           Application stylesheet
public/js/            Application JavaScript
public/uploads/       Uploaded student and teacher photos
views/                Bootstrap PHP templates
routes/               Front controller route map
```

## Feature List

- Administrator and teacher login/logout
- Role based dashboard access
- Account locking after failed login attempts
- Password change and forgot password structure
- Student CRUD with generated IDs like `SCH-2026-0001`
- Teacher CRUD with class and subject assignments
- Class, subject, academic session, and term management
- Attendance sessions with one record per student per class date
- Teacher edit rule until 11:59 PM and admin reopen workflow
- Grade entry using Assignment 10%, CA 30%, Exam 60%
- Automatic totals, letter grades, and competition ranking with ties
- Printable report cards for browser Save as PDF
- Attendance summary on report cards
- Audit logging for key actions
- Backup history records with operator restore instructions

## Developer Guide

The app is intentionally framework-free. `index.php` boots the app through `app/bootstrap.php`, then `routes/web.php` dispatches requests to controller methods. Controllers validate CSRF tokens for state-changing requests, call models for database work, and render PHP views through `BaseController::render()`.

Data access must stay in models and must use PDO prepared statements. Use `Database::transaction()` for multi-table operations such as teacher creation and grade batch saves.

All destructive actions are soft archives. Set `archived_at` rather than deleting rows.

## Deployment Guide

- Keep `config/database.php` outside public write access in production deployments.
- Use HTTPS so session cookies are transmitted securely.
- Set strong MySQL credentials and disable remote root access.
- Make `public/uploads` writable by Apache only.
- Configure regular database backups using `mysqldump`.
- Restrict phpMyAdmin to trusted operators.

Manual backup command:

```bash
mysqldump -u root -p student_management_system > backups/sms-$(date +%Y%m%d-%H%M%S).sql
```

Restore is intentionally not available in the UI. Operators should restore from a maintenance console:

```bash
mysql -u root -p student_management_system < backups/sms-backup.sql
```

## Screenshots

Place screenshots here after deployment:

- `docs/screenshots/admin-dashboard.png`
- `docs/screenshots/student-list.png`
- `docs/screenshots/report-card.png`


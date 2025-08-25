User-based Record Management System (PHP + MySQL)

This mini app lets users register, log in, and manage their own records securely. Each user sees only their records and can add, edit, and delete them. Admin (optional) can view all users and their records.

Features

Secure auth: password_hash, sessions, prepared statements.

CSRF tokens for all mutating forms.

User-scoped CRUD with ownership checks.

Pagination for record list.

Bootstrap UI.

Optional admin view.

Tech

PHP 8+, MySQL 5.7+/8+, PDO

Bootstrap 5 (CDN)

Setup

Create DB & tables: import schema.sql.

Configure app/config.php (DB creds + BASE_URL).

Serve public/ via Apache/Nginx or PHP dev server:

php -S localhost:8000 -t public


Register a user at /register.php, then log in.

(Optional) Set a user’s role to admin in DB to use /admin.php.

Security Notes

All DB calls use prepared statements.

CSRF protection for POST requests.

Session ID regeneration upon login.

Output escaped with htmlspecialchars.

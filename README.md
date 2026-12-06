# J Services — Local PHP Website

Professional marketing site for **J Services** (IT services & outsourcing). Plain HTML + PHP includes. No framework required.

## Requirements

- PHP 8.0+ (tested with 8.2)
- MariaDB/MySQL (XAMPP recommended)

## Database setup

1. Start MySQL/MariaDB from XAMPP.
2. Create the schema and default admin user:

```bash
C:\xampp\mysql\bin\mysql.exe -u root < database/schema.sql
```

Default DB connection (see `config/database.php`):

- Host: `127.0.0.1`
- Database: `jservices`
- User: `root`
- Password: _(empty for default XAMPP)_

## Default login

- Email: `admin@pos.com`
- Password: `admin123`

## Start the local server

From this folder:

```bash
php -S localhost:8080
```

Then open [http://localhost:8080](http://localhost:8080).

Login page: [http://localhost:8080/login.php](http://localhost:8080/login.php)

## Project structure

- `config/config.php` — site settings, helpers, session flash
- `config/database.php` — PDO connection
- `includes/` — shared header, footer, auth helpers
- `database/schema.sql` — database + users table
- `assets/` — CSS, JS, images
- `index.php`, `services.php`, `about.php`, `contact.php` — public pages
- `login.php`, `process-login.php`, `logout.php`, `dashboard.php` — auth flow
- `process-contact.php` — contact form handler
- `storage/contact-submissions.log` — local form log (created on first submit)

# JServices

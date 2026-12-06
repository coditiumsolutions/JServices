# J Services — Local PHP Website

Professional marketing site for **J Services** (IT services & outsourcing). Plain HTML + PHP includes. No framework required.

## Requirements

- PHP 8.0+ (tested with 8.2)

## Start the local server

From this folder:

```bash
php -S localhost:8080
```

Then open [http://localhost:8080](http://localhost:8080).

## Project structure

- `config/config.php` — site settings, helpers, session flash
- `includes/` — shared header and footer
- `assets/` — CSS, JS, images
- `index.php`, `services.php`, `about.php`, `contact.php` — public pages
- `process-contact.php` — contact form handler
- `storage/contact-submissions.log` — local form log (created on first submit)
# JServices

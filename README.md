# School Activity Report System

**Activity Report System** — a bilingual school activity / competition reporting web app built with PHP, MySQL, HTML, CSS, and JavaScript.

**Developer:** [khorenming](https://github.com/khorenming)

---

## Features

- Submit activity reports (BM / Chinese / English)
- Upload evidence files and activity photos
- Admin login, dashboard, calendar, search, edit, delete
- Excel export
- Responsive UI for desktop and mobile
- In-app user manual (`manual.php`)

---

## Tech Stack

| Layer | Technology |
|-------|------------|
| Frontend | HTML, CSS, Bootstrap 5, JavaScript |
| Backend | PHP |
| Database | MySQL (`laporan_db`) |
| Server | XAMPP (Apache + MySQL) |

---

## Requirements

- [XAMPP](https://www.apachefriends.org/) (or Apache + PHP 8+ + MySQL)
- PHP extensions: `mysqli`, `fileinfo`
- Modern browser

---

## Installation

### 1. Clone the repository

```bash
git clone https://github.com/m01157150433-cyber/Activity_Report_System.git
cd Activity_Report_System
```

### 2. Place in web root (XAMPP)

Copy or clone into:

```text
C:\xampp\htdocs\Activity_Report_System
```

### 3. Start services

Open **XAMPP Control Panel** and start:

- Apache
- MySQL

### 4. Import the database

1. Open [phpMyAdmin](http://localhost/phpmyadmin)
2. Click **Import**
3. Choose `database.sql`
4. Click **Go**

Or from command line:

```bash
mysql -u root < database.sql
```

This creates:

- Database: `laporan_db`
- Tables: `admin_user`, `laporan_sekolah`
- Default admin account (see below)

### 5. Database connection

Config file:

```text
includes/db.php
```

Default settings:

```php
DB_HOST = localhost
DB_USER = root
DB_PASS =          // empty for default XAMPP
DB_NAME = laporan_db
```

Change these values if your MySQL credentials are different.

### 6. Open the app

```text
http://localhost/Activity_Report_System/
```

---

## Default Admin Login

| Field | Value |
|-------|--------|
| Username | `admin` |
| Password | `admin123` |

Login page: `http://localhost/Activity_Report_System/login.php`

> For production, change this password immediately.

---

## Project Structure

```text
Activity_Report_System/
├── assets/
│   ├── css/app.css          # Shared UI styles
│   └── js/app.js            # Shared UI helpers
├── includes/
│   ├── db.php               # Database connection
│   └── footer.php           # Shared footer / copyright
├── uploads/                 # Uploaded evidence & photos
├── database.sql             # Full DB import script
├── index.php                # Home page
├── laporan_bilingual.php    # Report submission form
├── submit_laporan.php       # Form handler
├── success.php              # Success page
├── login.php                # Admin login
├── logout.php               # Logout
├── admin_laporan.php        # Admin dashboard
├── edit_laporan.php         # Edit report
├── delete_laporan.php       # Delete report
├── export_excel.php         # Excel export
├── manual.php               # In-app user manual
└── README.md                # This file
```

---

## User Manual (Quick Guide)

### A. Submit a report (teachers / coordinators)

1. Open the home page
2. Click **Submit Report**
3. Fill required fields (date, year, category, objective, content, students)
4. Upload at least **3** activity photos (evidence optional)
5. Click **Submit Report**

### B. Admin: review and manage

1. Open **Admin Login**
2. Sign in with `admin` / `admin123`
3. Use the dashboard:
   - Stat cards
   - Activity calendar
   - Searchable report table
4. **Edit** or **Delete** records as needed
5. Use **Export Excel** to download data

### C. Language

Use **BM / CH / EN** on any page to switch Malay, Chinese, or English.

### D. Full in-app manual

```text
http://localhost/Activity_Report_System/manual.php
```

---

## Security Notes

- Passwords are stored with PHP `password_hash()` (bcrypt)
- SQL uses prepared statements where applicable
- Uploaded files are validated by extension and MIME type
- Keep `uploads/` writable by the web server, but do not commit sensitive files

---

## License / Copyright

© Developed by **khorenming**

---

## Support

For issues or improvements, open a GitHub Issue on this repository or contact the developer **khorenming**.

# Event Planner - Final Project

A professional event management application built with PHP, Bootstrap, and PDO. Visitors can browse upcoming events and register, while admins can manage events and view registrations.

## Features

### Public Features
- Browse all upcoming events in a modern card-based layout
- View detailed event information
- Register for events with email validation
- Responsive design that works on all devices

### Admin Features
- Secure login with password hashing
- Create, edit, and delete events
- View all registrations grouped by event
- Session-based authentication

## Technology Stack

- **Backend:** PHP 7.4+ with PDO
- **Frontend:** Bootstrap 5.3 + Custom CSS
- **Database:** MySQL
- **Security:** Password hashing (bcrypt), Prepared statements, Session management

## Setup Instructions

### 1. Database Setup
Import the database using the included `init.sql` file:

```bash
# Using MySQL CLI
mysql -u root -p < init.sql

# Or import through phpMyAdmin
# 1. Open phpMyAdmin in your browser
# 2. Click "Import" tab
# 3. Select init.sql and click "Go"
```

### 2. File Placement
Place the project in your web root:
- **XAMPP:** `C:\xampp\htdocs\Events_App`
- **WAMP:** `C:\wamp\www\Events_App`
- **LAMP:** `/var/www/html/Events_App`

### 3. Configuration
Update `config.php` if needed:
```php
define('DB_HOST', '127.0.0.1');    // Database host
define('DB_NAME', 'event_planner'); // Database name
define('DB_USER', 'root');         // Database user
define('DB_PASS', '');             // Database password
```

### 4. Access the Application
Open your browser and navigate to:
```
http://localhost/Events_App/
```

## Admin Account

**Default Credentials:**
- **Username:** `admin`
- **Password:** `finalproject`

After logging in, visit `/admin/events` to manage events.

## Project Structure

```
Events_App/
├── config.php              # Database configuration
├── index.php               # Main router
├── init.sql                # Database setup script
├── controllers/
│   ├── AdminController.php # Admin logic
│   └── PublicController.php # Public logic
├── models/
│   ├── Admin.php           # Admin model
│   ├── Event.php           # Event model
│   └── Registration.php    # Registration model
├── views/
│   ├── _header.php         # Header template
│   ├── _footer.php         # Footer template
│   ├── public/             # Public pages
│   │   ├── list.php
│   │   ├── show.php
│   │   ├── register_result.php
│   │   └── register_success.php
│   └── admin/              # Admin pages
│       ├── login.php
│       ├── events.php
│       ├── event_form.php
│       └── registrations.php
└── css/
    └── styles.css          # Custom styles
```

## Architecture Notes

- **MVC Pattern:** Clear separation between controllers (logic), models (data), and views (presentation)
- **PDO with Prepared Statements:** All database queries use parameterized queries to prevent SQL injection
- **Session Management:** Admin pages use PHP sessions with login guards
- **Output Escaping:** All user input and database content is escaped with `htmlspecialchars()` before output
- **Password Security:** Admin password is stored as bcrypt hash and verified with `password_verify()`

## Features Implemented

✅ Clean, responsive UI with Bootstrap 5
✅ Event listing with filtering by date
✅ Event registration with validation
✅ Admin login with secure sessions
✅ Event CRUD operations (Create, Read, Update, Delete)
✅ Registration management by event
✅ Sample events for testing
✅ Form validation on both frontend and backend
✅ Professional styling with custom Bootstrap extensions

## Database Schema

### admins
- `id` - Primary key
- `username` - Unique username (admin)
- `password_hash` - bcrypt hashed password

### events
- `id` - Primary key
- `title` - Event title
- `event_date` - Event date and time
- `location` - Event location
- `description` - Event description

### registrations
- `id` - Primary key
- `event_id` - Foreign key to events
- `name` - Registrant name
- `email` - Registrant email
- `registered_at` - Registration timestamp

## Troubleshooting

**Issue:** Can't connect to database
- Check `config.php` has correct credentials
- Verify MySQL is running
- Check database name is `event_planner`

**Issue:** Styles not loading
- Clear browser cache (Ctrl+F5)
- Verify Bootstrap CDN is accessible
- Check file paths in `_header.php`

**Issue:** Admin login not working
- Verify database was imported correctly
- Check `admin` user exists in admins table
- Clear cookies and try again

## License

This is a student project for educational purposes.


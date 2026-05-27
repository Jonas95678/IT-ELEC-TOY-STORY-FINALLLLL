# Toy Story Fan Site Backend

## Overview
This backend provides CRUD functionality for managing Movies and Characters data for the Toy Story Fan Site website. Built using PHP and MySQL, following the template structure provided.

## Database Setup

1. Import the database structure:
```bash
mysql -u root -p < database.sql
```

Or manually run the SQL in `database.sql` through phpMyAdmin or MySQL CLI.

## Default Admin Credentials
- **Username:** admin
- **Password:** admin123

## File Structure

```
toystory_backend/
├── conn.php              # Database connection configuration
├── css.php               # CSS includes (Bootstrap)
├── js.php                # JavaScript includes (Bootstrap & FontAwesome)
├── database.sql          # Database schema and initial data
├── login.php             # Admin login page
├── register.php          # Admin registration page
├── logout.php            # Session logout handler
├── index.php             # Movies dashboard (main page after login)
├── movies-add.php        # Add new movie
├── movies-edit.php       # Edit existing movie
├── movies-delete.php     # Delete movie
├── movies-search.php     # Search movies
├── characters-index.php  # Characters dashboard
├── characters-add.php    # Add new character
├── characters-edit.php   # Edit existing character
├── characters-delete.php # Delete character
└── characters-search.php # Search characters
```

## Database Tables

### tblusers
Stores admin user accounts for authentication.
- id (PRIMARY KEY)
- username (UNIQUE)
- password (SHA256 hashed)
- email
- created_at

### tblmovies
Stores movie information (CRUD Required).
- id (PRIMARY KEY)
- title
- tagline
- year
- duration
- rating
- image_path
- description
- created_at
- updated_at

### tblcharacters
Stores character information (CRUD Required).
- id (PRIMARY KEY)
- name
- role
- quote
- description
- image_path
- card_class
- created_at
- updated_at

## Features

### Movies Management
- View all movies in a table format
- Add new movies with title, tagline, year, duration, rating, image path, and description
- Edit existing movie details
- Delete movies with confirmation
- Search movies by title, tagline, or description

### Characters Management
- View all characters in a table format
- Add new characters with name, role, quote, description, image path, and card class
- Edit existing character details
- Delete characters with confirmation
- Search characters by name, role, or quote

### Authentication
- Secure login with SHA256 password hashing
- Session-based authentication
- Registration page for creating new admin accounts
- Logout functionality

## Usage

1. Start your local server (XAMPP, WAMP, or similar)
2. Ensure MySQL is running
3. Import the database using `database.sql`
4. Access the admin panel at `http://localhost/toystory_backend/login.php`
5. Login with default credentials (admin/admin123)
6. Manage movies and characters through the dashboard

## Template Compliance

This backend strictly follows the provided template structure from `template backend.zip`:
- Same file organization pattern
- Consistent coding style
- Bootstrap 5 styling
- Font Awesome icons
- Session management approach
- CRUD operation patterns

## Notes

- Passwords are hashed using SHA256 for security
- All inputs are sanitized using `mysqli_real_escape_string()` to prevent SQL injection
- Outputs are escaped using `htmlspecialchars()` to prevent XSS attacks
- Confirmation dialogs are shown before deleting records

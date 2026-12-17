# FoundIt – Campus Lost & Found
## 1. Project Overview

FoundIt is a campus lost-and-found web application developed using PHP and MySQL. It allows users to publish found-item reports, search for items and manage their own posts.

## 2. Main Features

- User registration, login and logout.
- Search by item title and location.
- Filter by category and status.
- Pagination (8 items per page).
- View item details and contact information.
- Create, edit and delete found-item posts.
- Change item status between Open and Returned.
- Secure image upload.
- Ownership-based authorization.
- Admin user and role management.

## 3. Technologies

- PHP 8
- MySQL / MariaDB
- PDO
- HTML and CSS
- XAMPP

## 4. Project Structure

- `database/`: Database schema.
- `lib/`: Database, authentication, validation and upload functions.
- `partials/`: Shared page components and forms.
- `assets/`: CSS files.
- `uploads/items/`: Found-item images.
- `uploads/avatars/`: User avatars.

## 5. Installation

1. Clone or download the repository.
2. Copy the project folder into XAMPP `htdocs`.
3. Start Apache and MySQL.
4. Import `database/schema.sql` using phpMyAdmin.
5. Copy `config.example.php` to `config.php`.
6. Configure the MySQL connection.
7. Open `http://localhost/foundit/`.

## 6. Default Administrator

- Username: `admin`
- Password: `Admin@123`

Change the default password after installation.

## 7. Security

The application uses PDO prepared statements, password hashing, session regeneration, CSRF protection, HTML output escaping, server-side ownership checks and MIME-based image validation.

## 8. Project Context

PHPLab03 – PDO, CRUD, Authentication, Authorization and File Upload.
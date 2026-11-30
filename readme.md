# Learn PHP

A PHP and SQLite blog with article management and authenticated user CRUD at /admin/users.

## Requirements

- PHP 8.2 or newer with PDO and pdo_sqlite enabled
- Composer 2
- Git

## Installation

```sh
git clone https://github.com/T0caz/learnphp.git
cd learnphp
composer install
php -S 127.0.0.1:8080 -t public public/index.php
```

Open http://127.0.0.1:8080. The learning database is included. Register a local account at /register, log in, then open Users in the navigation.

## User management

The Users page supports listing, viewing, creating, editing and deleting users. Names and email addresses are required; email addresses must be unique. New passwords require at least eight characters and matching confirmation. Leave the password empty when editing to preserve it. Passwords are hashed and are never displayed. Mutations require a POST request and a session CSRF token; all user management pages require login. This classroom project has no separate administrator role, so every logged-in user can manage users.

To update an existing checkout:

```sh
git pull --ff-only
composer install
```

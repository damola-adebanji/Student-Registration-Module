# Student Registration Module

A simple PHP and MySQL module for registering and managing students.

## Features
- Register a student
- List students and view their details
- Update student details (admission number cannot be changed)
- Validate mandatory fields, date of birth and email
- Prevent duplicate admission numbers
- Automated tests for the business rules

## Requirements
- XAMPP (PHP 8.4 or newer, and MySQL)
- Git

## Setup
1. Clone the repository into `C:\xampp\htdocs`:

   ```
   git clone https://github.com/damola-adebanji/Student-Registration-Module.git student-registration-module
   ```

2. Start Apache and MySQL in the XAMPP Control Panel.
3. Open http://localhost/phpmyadmin and import `database/schema.sql`.
4. Visit http://localhost/student-registration-module/students.php

The database settings are in `config/database.php`.

## Running the tests
Run these in Git Bash, from the project folder, with MySQL running:

```
curl -L -o phpunit.phar https://phar.phpunit.de/phpunit-13.phar
/c/xampp/php/php.exe phpunit.phar tests
```

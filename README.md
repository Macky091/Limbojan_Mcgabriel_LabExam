# DarkAuth — Login & Registration System

A responsive PHP/MySQL login and registration system created for a UI/UX and PHP laboratory examination.

## Features
- Login and registration pages with matching responsive dark UI
- Required-field and email validation
- Password policy: at least 8 characters, one letter, and one number
- Password confirmation and duplicate-email checks
- Password hashing with PHP `password_hash()` / `password_verify()`
- PDO prepared statements
- Session-based login and logout
- Escaped output on the dashboard

## Requirements
- PHP 8.0+
- MySQL or MariaDB
- XAMPP, WAMP, MAMP, or another PHP development environment

## Setup using XAMPP
1. Copy the `DarkAuth_LabExam` folder into `C:\xampp\htdocs\`.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`.
4. Import `database.sql` (or paste its SQL into the SQL tab).
5. Check `config.php`. The default XAMPP credentials are usually username `root` and an empty password.
6. Visit `http://localhost/DarkAuth_LabExam/`.

## Demo flow
1. Open the Login page.
2. Try submitting empty fields to demonstrate required-field validation.
3. Click **Create one** to open Registration.
4. Try a short password or mismatched confirmation to show validation.
5. Register with a new name, email, and valid password.
6. Return to Login and sign in with the registered account.
7. Show the dashboard, then log out.

## Figma design
Add your public Figma design URL here once the Login and Registration frames are completed:

`[Paste your Figma link here]`

## Screen recording
Save your short demonstration video in this repository, for example:

`recording/DarkAuth_Demo.mp4`

## Repository name
`Lastname_Firstname_LabExam`

Before submitting, replace the repository name with your actual surname and first name, add your Figma link, and include your screen recording.

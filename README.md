# Login and Registration System

Lab exam project: Figma design implemented in PHP, HTML, CSS and JavaScript.

- **Figma design:** PASTE_YOUR_PUBLIC_FIGMA_LINK_HERE
- **Screen recording:** `screen-recording.mp4` (add this file to the repo)

## Features
- Login page and Registration page with links between them
- Required-field, Gmail-format email, password length (8+), and password confirmation validation
- Server-side validation in PHP plus instant client-side validation in JavaScript
- Duplicate username and email checks
- Passwords stored hashed with `password_hash()`
- Error and success messages; simple dashboard after login with log out

## Run locally
1. Install XAMPP (or any PHP 7.4+ setup).
2. Copy this folder into `htdocs`.
3. Start Apache and open `http://localhost/Lastname_Firstname_LabExam/`.

Or with PHP's built-in server: `php -S localhost:8000` in this folder.

## Structure
```
index.php        Login page
register.php     Registration page
dashboard.php    Page shown after successful login
logout.php       Ends the session
includes/        Shared functions and the avatar icon
assets/css/      Styles
assets/js/       Client-side validation
data/users.json  Stored accounts (created automatically)
```

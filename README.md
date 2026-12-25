# Student Online Registration Form

A simple college Web Technology assignment using HTML5, CSS3, JavaScript, jQuery and PHP.

## Features
- Student registration form
- Client-side validation using jQuery
- Server-side validation using PHP
- Displays the submitted details after successful validation
- Responsive layout

## Run locally
Use XAMPP: copy this folder into `htdocs`, start Apache, then open `http://localhost/Student-Registration/`.

Or use PHP's built-in server from this folder:
```bash
php -S localhost:8000
```
Then open `http://localhost:8000`.

## Deploy to Render
1. Create a new **Web Service** in Render and connect this GitHub repository.
2. Select **Docker** as the runtime.
3. Set the Dockerfile path to `./Dockerfile`.
4. Deploy. Render will build the PHP/Apache container.

## Important note
This classroom demo validates and displays submitted information; it does **not** save records permanently to a database. Do not use it to collect real student personal information without adding database storage, privacy safeguards, CSRF protection and access controls.
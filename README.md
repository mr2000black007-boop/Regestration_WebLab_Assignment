# Assignment-2: Online Registration Web Application

## Project Structure
```
Assignment2/
├── index.php           # Registration form (HTML + PHP for input preservation)
├── process.php         # Server-side validation, sanitization, session storage
├── display.php         # Formatted confirmation / result display
├── css/
│   └── style.css       # Styling for form + result pages, print support
├── js/
│   └── script.js       # jQuery client-side validation + AJAX submission
├── uploads/            # Resume file uploads (created at runtime)
├── README.md
├── Dockerfile
├── docker-compose.yml
├── .dockerignore
└── DOCKER.md
```

## Features
- HTML5 registration form with semantic fieldsets, validation attributes
- CSS styling: responsive layout, form cards, result table, print styles
- JavaScript/jQuery: client-side validation, AJAX submission, dynamic status messages
- PHP backend: input sanitization (`htmlspecialchars`, `filter_var`), server-side validation, optional file upload, session-based data hand-off to display page
- Formatted display of submitted data on `display.php` with print button
- XSS protection on all echoed user data

## How to Run Locally (PHP server)

```bash
cd "C:\Users\moses\Downloads\Assignment2"

# Using PHP's built-in server
php -S localhost:8000
# then visit http://localhost:8000/index.php
```

## How to Host with Docker

```bash
cd "C:\Users\moses\Downloads\Assignment2"

# Build and start
docker-compose up --build

# Visit http://localhost:8080/index.php
```

## Cloud Hosting (PHP)
Deploy to any free PHP hosting that supports PHP + Apache (e.g., InfinityFree, 000webhost, x10hosting):
1. Upload all files via FTP/cPanel File Manager to `public_html/` or `htdocs/`.
2. Ensure `process.php` and `display.php` are executable by the server.
3. Test: fill the form → submit → confirm the formatted result page loads.

## Mark Distribution Alignment
- HTML form with relevant input types and attributes
- CSS styling for presentation (form + result pages)
- JavaScript/jQuery interactivity (validation + AJAX)
- PHP server-side processing and formatted display
- Live hosted URL (cloud platform)

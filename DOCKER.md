# Docker Setup — Assignment-2 (Online Registration Web Application)

## Run with Docker Compose (recommended)

```bash
cd "C:\Users\moses\Downloads\Assignment2"

# Build and start the container
docker-compose up --build

# Visit the application
# http://localhost:8080/index.php
```

Stop with `docker-compose down`.

## Run with plain Docker

```bash
cd "C:\Users\moses\Downloads\Assignment2"

# Build the image
docker build -t assignment2-registration .

# Run the container
docker run -d -p 8080:80 --name assignment2-registration assignment2-registration

# Visit http://localhost:8080/index.php
```

## What it does

- Uses the official `php:8.2-apache` image (Apache + PHP 8.2).
- Copies all PHP, HTML, CSS, JS, and assets into `/var/www/html/`.
- Creates a writable `uploads/` directory for resume file uploads.
- Exposes port `80` inside the container, mapped to `8080` on your machine.

## Files

| File | Purpose |
|------|---------|
| `Dockerfile` | Builds the PHP + Apache image with the web app |
| `docker-compose.yml` | Defines the service, port mapping, and volume for uploads |
| `.dockerignore` | Keeps build context small |
| `DOCKER.md` | These instructions |

## Application Flow

1. Open `http://localhost:8080/index.php`
2. Fill in the registration form (all fields except qualifications/resume are required)
3. Click Submit → client-side jQuery validation runs
4. Data is sent via AJAX to `process.php` for server-side validation & sanitization
5. On success, you are redirected to `display.php` which shows your formatted data
6. Print button available on the confirmation page

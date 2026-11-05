# IT Asset Management

A Laravel web application for our group assignment.

## Requirements

- PHP 8.3 or later
- Composer
- Node.js and npm

## Setup (Windows PowerShell)

Run these commands from the project folder:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
if (-not (Test-Path database/database.sqlite)) { New-Item -ItemType File database/database.sqlite }
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Open the URL shown by `php artisan serve` in your browser.

## Demo login

- Username: `admin`
- Password: `hema88`

This account is for the assignment demo only.

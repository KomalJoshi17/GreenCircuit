# GreenCircuit - E-Waste Management System

A React frontend with a Laravel MVC backend for managing e-waste collection, bookings, agencies, businesses, and admin workflows.

## Project Overview

- Frontend: React with Vite
- Backend: Laravel 11 MVC
- Auth: JWT-based API authentication
- Database: SQLite by default, MySQL/MariaDB optional

## Features

- 👤 Role-based access for Residents, Agencies, Businesses, and Admins
- 📅 Pickup booking and slot scheduling
- 🏢 Agency management and analytics
- 🏭 Business inventory and certificate tracking
- 🎟️ Rewards and redemptions
- 🔒 Secure authentication with JWT and protected routes
- 📱 Responsive React UI

## Tech Stack

**Frontend**
- React
- Vite
- JavaScript
- CSS

**Backend**
- Laravel 11
- PHP 8+
- SQLite (default)
- MySQL/MariaDB supported via `.env`
- PHPOpenSourceSaver JWT Auth

## Local Development

### 1. Backend setup

```powershell
cd "C:\Users\komal\OneDrive\Desktop\GreenCircuit-main\GreenCircuit-main\backend"
composer install
copy .env.example .env
php artisan key:generate
```

If you want to use SQLite (default):

```powershell
php artisan migrate
```

If you want to use MySQL/MariaDB with phpMyAdmin:

1. Create a database in phpMyAdmin, for example `greencircuit`.
2. Update `backend/.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=greencircuit
DB_USERNAME=your_mysql_user
DB_PASSWORD=your_mysql_password
```
3. Run:
```powershell
php artisan migrate
```

### 2. Frontend setup

```powershell
cd "C:\Users\komal\OneDrive\Desktop\GreenCircuit-main\GreenCircuit-main"
npm install
npm run dev
```

### 3. Access the app

- Frontend: `http://localhost:5173`
- Backend API: `http://127.0.0.1:3001`

## Database Location

- SQLite file: `backend/database/database.sqlite`
- MySQL/MariaDB uses the database configured in `backend/.env`

## Notes

- Keep the backend server running before using the frontend.
- If you switch to MySQL, make sure `pdo_mysql` is enabled in PHP.
- The frontend API URL should match the backend address in your environment.

## Project Structure

```
GreenCircuit-main/
├── backend/          # Laravel backend MVC app
│   ├── app/
│   ├── config/
│   ├── database/
│   ├── public/
│   ├── routes/
│   └── vendor/
├── components/       # React UI components
├── pages/            # React page views
├── services/         # API client and helpers
├── styles.css
├── index.jsx
└── package.json
```

## API Endpoints

### Authentication
- `POST /api/auth/register`
- `POST /api/auth/login`
- `GET /api/auth/me`

### Protected routes
- `GET /api/bookings`
- `POST /api/bookings`
- `GET /api/agency/*`
- `GET /api/business/*`

## Cleanup Note

This project now uses the Laravel MVC backend in `backend/` and the React/Vite frontend in the repository root.

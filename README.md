# Academic Management & Performance Analytics Platform

A web-based academic management system built with Laravel (MVC) and MySQL, designed to streamline student information management, course administration, and performance tracking within a single centralized platform.

---

## Features

- **Role-Based Access Control** — Separate dashboards and permissions for Admin, Teacher, and Student
- **Student Management** — CRUD operations, CSV import/export, unique ID validation
- **Course Management** — Course creation, teacher assignment, and student enrollment
- **Performance Analytics** — Grade tracking, result management, and data visualization via Chart.js
- **Admin Dashboard** — System-wide overview with key metrics and recent activity feed
- **Secure Authentication** — Bcrypt password hashing, CSRF protection, session management

---

## Tech Stack

| Layer | Technology |
|-------|-----------|
| Backend Framework | Laravel (MVC Architecture) |
| Database | MySQL |
| Frontend | Bootstrap, Blade Templates |
| Data Visualization | Chart.js |
| Authentication | Laravel Middleware & Policy Classes |

---

## Installation & Setup

### Requirements
- PHP >= 8.0
- Composer
- MySQL
- Node.js & NPM

### Steps

```bash
# 1. Clone the repository
git clone https://github.com/sudeepggg/academic-management-system.git
cd academic-management-system

# 2. Install PHP dependencies
composer install

# 3. Install Node dependencies
npm install && npm run dev

# 4. Copy environment file
cp .env.example .env

# 5. Generate application key
php artisan key:generate

# 6. Configure your database in .env
DB_DATABASE=your_database_name
DB_USERNAME=your_db_username
DB_PASSWORD=your_db_password

# 7. Run migrations
php artisan migrate

# 8. (Optional) Seed the database
php artisan db:seed

# 9. Start the development server
php artisan serve
```

Visit `http://localhost:8000` in your browser.

---

## Database

The SQL file is included in the repository as `database/academic_management.sql`.

To import manually:
```bash
mysql -u root -p your_database_name < database/academic_management.sql
```

---

## User Roles

| Role | Access |
|------|--------|
| Admin | Full system control — manage users, courses, students, and reports |
| Teacher | Manage assigned courses, record and update student marks |
| Student | View personal info, enrolled courses, and academic results |

---

## Project Structure

```
academic-management-system/
├── app/
│   ├── Http/Controllers/
│   ├── Models/
│   └── Policies/
├── database/
│   ├── migrations/
│   └── academic_management.sql
├── resources/
│   └── views/          # Blade templates
├── routes/
│   └── web.php
└── public/
```

---

## Screenshots

> Screenshots of key modules are included in the `/screenshots` folder.

---

## Contributors

| Name | Role |
|------|------|
| [Your Name] | Development, Project Management |
| [Member 2] | Development, Data Analysis |
| [Member 3] | Development, Data Engineering |

---

## Submitted To

**Ms. Sneha Shrestha**  
Department of Computer Science  
Submission Date: April 10, 2026

---

## License

This project was developed for academic purposes.

# CampusRide

**University Campus Ride-Sharing Platform**

CampusRide is an academic final-year project developed as part of the **Master of Computer Applications (MCA)** program. It is designed to provide a dedicated ride-sharing platform for eligible university students.

The platform enables students to publish rides, find suitable travel options, and coordinate shared journeys. It aims to make commuting more convenient through route-based ride matching, cost sharing, and student verification.

## Project Objectives

- Develop a ride-sharing platform for a university community.
- Restrict platform access to eligible students.
- Allow students to publish and discover available rides.
- Support route-based ride matching.
- Provide a structured booking and approval workflow.
- Calculate and allocate shared ride costs.
- Include administrative tools for student and platform management.

## Key Features

### Student Features
- Student registration using university eligibility details.
- Email verification and password reset.
- Student profile and verification workflow.
- Vehicle registration and management.
- Publish and search for rides.
- View suitable ride matches.
- Submit and manage ride bookings.
- Route selection using interactive maps.

### Ride Management
- Route-based ride matching.
- Direct and nearby-route matching.
- Maximum additional route detour of 3 km.
- Pickup must be ahead on the driver's route.
- Ride status management.
- Cost-sharing calculations.

### Administration
- Admin dashboard.
- Student verification and management.
- Vehicle management.
- Ride management.
- Booking management.
- Administrative intervention for exceptional complaints and safety cases.

## Technology Stack

| Component | Technology |
|---|---|
| Backend | PHP, Laravel |
| Frontend | HTML5, CSS, JavaScript, Blade |
| Styling | Tailwind CSS, Bootstrap |
| Database | PostgreSQL |
| Maps | Leaflet.js, OpenStreetMap |
| Routing | OSRM |
| Development Tools | Visual Studio Code, Composer, Git, GitHub |

## Installation and Setup

### 1. Prerequisites

- PHP 8.3 or compatible version
- Composer
- Node.js and npm
- PostgreSQL
- Git

### 2. Clone the Repository

```bash
git clone https://github.com/Juhiiee/campusride.git
cd campusride
```

### 3. Install Dependencies

```bash
composer install
npm install
```

### 4. Configure Environment

Create your local environment file:

```bash
cp .env.example .env
```

On Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

### 5. Configure PostgreSQL

Create a PostgreSQL database named `campusride`.

Update the database configuration in `.env` with your local PostgreSQL credentials:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=campusride
DB_USERNAME=your_postgresql_username
DB_PASSWORD=your_postgresql_password
```

### 6. Run Database Migrations

```bash
php artisan migrate
```

### 7. Seed Eligible Student Records

```bash
php artisan db:seed --class=EligibleStudentsSeeder
```

Eligible student records are used during registration to validate student eligibility.

### 8. Create an Administrator Account

```bash
php artisan db:seed --class=AdminUserSeeder
```

The command prompts for an administrator email address and password.

### 9. Build Frontend Assets

```bash
npm run build
```

### 10. Start the Development Server

```bash
php artisan serve
```

Open the application at:

`http://localhost:8000`

## Environment and Security Notes

- Never commit your `.env` file or real credentials.
- Configure your own PostgreSQL credentials locally.
- Configure SMTP settings if email verification and password reset emails are required.
- Do not use production credentials in a public repository.
- Keep student verification documents and private user data out of GitHub.
- Use only authorized student eligibility data.

## Academic Project

**Degree:** Master of Computer Applications (MCA)
**Project:** CampusRide – University Campus Ride-Sharing Platform

---

*Developed as an academic final-year project.*
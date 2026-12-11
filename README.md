
# Development of an Online Ticketing and Seat Reservation System for Passenger Transactions on Cat Island

## Project Description

The ticketing and seat reservation process in Virac, Catanduanes, can be time-consuming due to delays, limited seat availability, and difficulties in coordinating transportation operations. To address these problems, the proposed Online Ticketing and Seat Reservation System for Faster Passenger Transactions on Cat Island will allow passengers to check trip schedules, select seats, enter their information, and receive reservation confirmations online. It will also help the manager, conductor, driver, and staff manage trips, monitor bus availability, and organize passenger boarding. Overall, the system aims to reduce waiting time, improve communication, and provide a faster, more convenient, and organized travel experience.

## Developers

- Reynalyn A. Del Valle — Developer
- Aleah E. Palmes — UI Design
- Jusmin I. Celestino — Frontend Developer
- Kimbeerly T. Obal — Backend Developer

Course: CC106 | Program/Year/Block: BSIS/3/E

## Features

- Search available bus trips by origin, destination, and travel date
- Manage trip records (create, read, update, and delete)
- Manage passenger bookings and reservations
- Validate passenger and trip information

## Requirements

- PHP 8.4.27 or newer, subject to composer.json requirements
- Composer 2
- MySQL or compatible database supported by the project
- Node.js and npm compatible with package.json (if frontend assets require them)
- Git
- Laravel Herd (optional) or another compatible PHP environment

## Local Installation

### 1. Clone the repository

```bash
git clone https://github.com/aleahpalmes62-lab/CC106-BSIS-3E-Developing-of-an-Online-Ticketing-and-Seat-Reservation.git
cd CC106-BSIS-3E-Developing-of-an-Online-Ticketing-and-Seat-Reservation
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Create the environment configuration

Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Windows Command Prompt:

```cmd
copy .env.example .env
```

macOS/Linux:

```bash
cp .env.example .env
```

### 4. Generate the application key

```bash
php artisan key:generate
```

### 5. Configure the database

Start MySQL using your local database service. Create an empty database and configure the database credentials in `.env`.

Example:

```dotenv
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cat_island
DB_USERNAME=root
DB_PASSWORD=
```

Use your actual local credentials and port.

### 6. Initialize the database

```bash
php artisan migrate
```

If the project includes working seeders, run:

```bash
php artisan db:seed
```

### 7. Run the application

```bash
php artisan serve
```

Open http://127.0.0.1:8000 in your browser.

Alternatively, use Laravel Herd and open the assigned `.test` URL.

## Screenshots

The project screenshots are included in the repository.

## Known Limitations

- Online payment functionality is not yet implemented.
- Real-time seat availability updates may not be available.
- Some booking and seat reservation features may still be under development.
- Trip schedules and fares depend on the information entered by the administrator.
- The system currently requires a local development environment to run.

## Acknowledgments

- Laravel — PHP framework used for developing the web application.
- MySQL — Used for database management and data storage.
- PHP — Server-side programming language used in developing the system.

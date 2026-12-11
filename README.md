#[Development of an Online Ticketing and Seat Reservation System for Passengeer Transactions on Cat Isaland]

## Project Description

[The ticketing and seat reservation process in Virac, Catanduanes, can be time-consuming due to delays, limited seat availability, and difficulties in coordinating transportation operations. To address these problems, the proposed Online Ticketing and Seat Reservation System for Faster Passenger Transactions on Cat Island will allow passengers to check trip schedules, select seats, enter their information, and receive reservation confirmations online. It will also help the manager, conductor, driver, and staff manage trips, monitor bus availability, and organize passenger boarding. Overall, the system aims to reduce waiting time, improve communication, and provide a faster, more convenient, and organized travel experience.]

## Developers

- [ Reynalyn A. Del Valle — Developer]
- [ Aleah E. Palmes — UI Design]
- [Jusmin I. Celestino — Frontend Developer]
- [Kimbeerly T. Obal — Backend Developer]
Course: CC106 | Program/Year/Block: [BSIS/3/E]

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

git clone https://github.com/USERNAME/REPOSITORY-NAME.git
cd REPOSITORY-NAME

Replace the placeholders with the actual repository details.

### 2. Install PHP dependencies

composer install

### 3. Create the environment configuration

Windows PowerShell:

Copy-Item .env.example .env

Windows Command Prompt:

cmd
copy .env.example .env

macOS/Linux:

cp .env.example .env

### 4. Generate the application key

php artisan key:generate

### 5. Configure the database

Start MySQL using your local database service (for example, XAMPP). Create an empty database named project_db using phpMyAdmin or another MySQL client. Edit .env:

dotenv
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=leave_management
DB_USERNAME=root
DB_PASSWORD=

Use your actual local credentials and port. The blank password is only an example for a local development environment. Set APP_URL to your Herd site URL if using Herd.

### 6. Initialize the database

For projects using complete migrations:

php artisan migrate

If the project includes working seeders, run:

php artisan db:seed

For projects using an SQL dump instead, import the documented sanitized SQL file into the empty database using phpMyAdmin. Do not also run migrations that create the same tables. Developers must specify the actual supported method and remove the unused alternative.

### 7. Install frontend dependencies and build assets

If the project uses npm and Vite:

npm install
npm run build

If a committed package-lock.json is available, npm ci may be used instead of npm install. For live frontend development, run npm run dev in a separate terminal instead of building assets.

### 8. Create the storage link (if required)

php artisan storage:link

Required only if the application serves files from the public storage disk.

### 9. Run the application

php artisan serve

Open http://127.0.0.1:8000 in your browser. Keep the terminal running.

Alternatively, if using Laravel Herd, park or link the project in Herd and open the assigned .test URL. Running php artisan serve is not necessary when Herd is serving the application.

## Test Accounts

- Employee: Open the Register page to create a local test account, or sign in using an existing employee account.
- Admin: Sign in using an administrator account created locally through the database seeder or assigned by the developer.

## Screenshots

[Replace these paths with actual screenshots committed to the repository.]

![Login page](docs/screenshots/login.png)
![Dashboard](docs/screenshots/dashboard.png)
![Record listing](docs/screenshots/records.png)  

## Troubleshooting

| Problem                           | Solution                                                                         |
| --------------------------------- | -------------------------------------------------------------------------------- |
| Missing vendor/autoload.php       | Run composer install.                                                            |
| No application encryption key     | Create .env and run php artisan key:generate.                                    |
| Database connection refused       | Start MySQL and verify host and port.                                            |
| Access denied for database user   | Check local database credentials.                                                |
| Unknown database                  | Create the database named in .env.                                               |
| Table not found                   | Complete the documented database initialization.                                 |
| Vite manifest not found           | Run npm install and npm run build, if using Vite.                                |
| Configuration changes not applied | Run php artisan config:clear.                                                    |
| Internal server error             | Inspect storage/logs/laravel.log locally; do not publish sensitive log contents. |

## Verification

After installation, verify login (if implemented), create a sample record, view it, update it, delete it, and confirm that validation and access restrictions work.

## Known Limitations

Online payment functionality is not yet implemented.
- Real-time seat availability updates may not be available.
- Some booking and seat reservation features may still be under development.
- Trip schedules and fares depend on the information entered by the administrator.
- The system currently requires a local development environment to run.
## Acknowledgments

Laravel – PHP framework used for developing the web application.
MySQL – Used for database management and data storage.
PHP – Server-side programming language used in developing the system.
Other libraries and external assets – Credits and licenses should be provided according to their respective sources.

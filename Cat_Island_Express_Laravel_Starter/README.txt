CAT ISLAND EXPRESS - LARAVEL STARTER

This is a starter implementation based on the supplied prototype screenshots.
It includes passenger trip search, schedules, seat selection, booking confirmation,
printing the ticket, and a basic administrator dashboard.

REQUIREMENTS
- Existing Laravel project (the user's setup previously used Laravel 13)
- PHP 8.3+ (PHP 8.4 is suitable)
- MySQL or SQLite

INSTALL
1. Extract this ZIP.
2. Copy the folders/files into the matching folders of your Laravel project.
   Do not replace your entire Laravel project. Merge the files.
3. Configure your database in the project's .env file.

Example MySQL settings:
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cat_island
DB_USERNAME=root
DB_PASSWORD=

4. Create the database named cat_island in phpMyAdmin or MySQL.
5. Run:
   php artisan migrate
6. Start the project:
   php artisan serve
7. Open:
   http://127.0.0.1:8000
8. Admin prototype:
   http://127.0.0.1:8000/admin

IMPORTANT
- Add sample trips through the Admin Dashboard before searching for trips.
- This is a functional starter/prototype, not a production-ready booking platform.
- Login/registration, role-based access, payment processing, real QR generation,
  email notifications, and production security still need to be implemented.
- Protect /admin with Laravel authentication and authorization before deployment.
- For actual bus boarding, use a scanner and verify the booking reference against
  the database. A printed reference is not itself proof of identity.

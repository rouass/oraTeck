Oratech Laravel API Backend
This repository contains a Laravel API backend with Docker support.

. Environment Setup
Copy the .env.example file to create a .env file:

.Start Docker Containers
docker-compose up -d

.Access the PHP Container
docker exec -it ora-teck-api-php-fpm-1 bash

.Install Dependencies
composer install

.Generate Application Key
php artisan key:generate

.Run Migrations and Seeders
php artisan migrate
php artisan db:seed --class=AdminSeeder

.Install Passport
If Passport is not yet installed:
php artisan passport:install

If it's already installed, you just need to run:
php artisan passport:client --password

Once you get the PASSPORT_PASSWORD_GRANT_CLIENT_SECRET & PASSPORT_PASSWORD_SECRET, copy them to your .env file.

php artisan import:medications 63385 --start=0 --batch-size=50

.Access Your Application

Main application: [server_ip_address]:8000
phpMyAdmin: [server_ip_address]:8080

Container Services
nginx: Web server
php-fpm
mysql
phpmyadmin
laravel-horizon

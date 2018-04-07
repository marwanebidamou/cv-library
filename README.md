# CV Library

A small web app for creating and managing CVs, "CVthèque" in French. I built it while learning Laravel in February 2018. The interface is in French.

## Features

- Sign up and login
- Create, edit and delete CVs, with a photo
- Users see their own CVs, and administrators see all of them
- Access rules written as a Laravel policy
- Form validation

The CV details page is a mock-up: the list of experiences is sample text and is not connected to the database.

## Built with

- PHP 7.1 and Laravel 5.6
- MySQL
- Blade, Bootstrap and a little Vue.js

## Running it

```
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan storage:link
php artisan serve
```

Set the database details in `.env` before running the migrations. To make a user an administrator, set `is_admin` to 1 in the `users` table.

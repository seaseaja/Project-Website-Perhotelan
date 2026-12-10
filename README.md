# Grand Horrizon Hotel

A hotel reservation website built with native PHP (OOP) and MySQL/MariaDB, styled with Tailwind CSS.

## Features

- Register / login with hashed passwords and session regeneration
- Dashboard with rooms & suites, ballrooms, dining, facilities, tour guides, map and contact form
- Room booking with date picker, live price summary, double-booking protection and payment method
- Ballroom and dining reservations
- Favourite rooms (AJAX toggle) and a favourites page
- Notifications (booking confirmations, promos), voucher claiming
- Guest list and a daily report (occupancy chart, today's revenue)
- Profile page with photo upload

## Tech

PHP 8 · MySQLi prepared statements · MySQL / MariaDB · Tailwind CSS · flatpickr · Chart.js

## Getting started

1. Install [XAMPP](https://www.apachefriends.org/) and start Apache + MySQL.
2. Copy this folder into `htdocs/`.
3. Create a database named `hotel` and import `reservasi_hotel.sql`.
4. Open http://localhost/Project-Website-Perhotelan/register.php and create an account.

Database settings default to XAMPP (`root`, no password, database `hotel`). Override them with
environment variables `DB_HOST`, `DB_PORT`, `DB_USER`, `DB_PASS`, `DB_NAME`.

Room, dining and facility photos are loaded from `images/` using the file names in the database;
missing photos fall back to `images/placeholder.svg`.

## Project structure

```
classes/      domain classes (Booking, Voucher, Report, Guests, LoginPage, ...)
*.php         pages and form handlers (auth.php handles login/register)
koneksi.php   mysqli connection used by pages
database.php  singleton connection used by classes
script.js     dashboard interactions (mobile menu, favourites)
```

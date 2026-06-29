# Telephone Exchange Management System (TEMS)

A web-based system built with Laravel 12 for managing telephone exchange complaints and operations.

## Features

- Role-based Authentication
- Admin Dashboard
- Engineer Dashboard
- Technician Dashboard
- Exchange Management
- Complaint Management
- Complaint Assignment System
- Status Tracking
- User Management

## Tech Stack

- Laravel 12
- PHP
- MySQL
- Tailwind CSS
- JavaScript
- Laravel Breeze

## User Roles

### Admin
- Manage users
- Manage exchanges
- View complaints
- Assign tasks

### Engineer
- Monitor complaints
- Manage technical workflow

### Technician
- View assigned complaints
- Update complaint status

## Database Tables

- users
- exchanges
- complaints

## Installation

```bash
git clone https://github.com/zubair-ahmed89/tems.git
cd tems
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

## Project Status

Current Phase: Complaint Management System Development

## Developer

Zubair Ahmed

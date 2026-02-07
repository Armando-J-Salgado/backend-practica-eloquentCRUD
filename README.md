# Basic API RESTFUL

This project consist of a simple API with complete implementation of a basic CRUD for the user's table. Eloquent is used as ORM to manipulate the data coming from the database. Implemented Form Request, a resource class and Soft Delete.

# Instructions to use

## Install Laravel Herd

Download and install Laravel Herd from:

https://herd.laravel.com

After installation, Herd provides the following global commands:

php --version
composer --version
laravel --version
node --version

## Add or Create Your Project

### Create a new Laravel project

Navigate to your Herd projects folder:

macOS:
cd ~/Herd

Windows:
cd C:\Users\<YourUser>\Herd

Create a project:

laravel new my-app

Your project will be available at:
http://my-app.test

### Use an existing project

1. Move your existing project folder into the Herd directory.  
2. Open Herd and click “Add Site” or wait for auto‑detection.  
3. Herd will assign a domain like:
http://your-project.test

## Install Dependencies

Inside the project folder run:

composer install
npm install
npm run dev

## Environment Setup

Copy the `.env` file:

cp .env.example .env

Generate the application key:

php artisan key:generate

Configure database credentials inside `.env`.

## Run Migrations

php artisan migrate

## Start Development

Herd automatically serves your project at:

http://your-project.test

You do NOT need `php artisan serve`.

If you prefer manual mode:

php artisan serve
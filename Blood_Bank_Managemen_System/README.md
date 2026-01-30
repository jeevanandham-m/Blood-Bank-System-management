# Blood Bank Management System

A web-based Blood Bank Management System built using Laravel 12 and Laravel UI.
This application simplifies blood donation, inventory management, and blood request workflows with role-based access control for users and administrators

## Requirements

- XAMPP (includes PHP >= 8.2 and MySQL)
- Composer
- Node.js & NPM

## Installation

### 1. Clone the Repository

```bash
git clone <repository-url>
cd project-folder
```
### 2. Install PHP dependencies

```bash
composer install
```

### 3. Start XAMPP services

1. **Open XAMPP Control Panel**
2. **Start Apache** (click the "Start" button)
3. **Start MySQL** (click the "Start" button)

### 4. Environment setup

Copy the `.env.example` file to `.env`:

```bash
cp .env.example .env
```

Update the `.env` file with your MySQL database credentials. For XAMPP, use these default settings:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_app
DB_USERNAME=root
DB_PASSWORD=
```

**Note:** XAMPP's default MySQL username is `root` with no password. If you've set a password, update `DB_PASSWORD` accordingly.

```env
MAIL_MAILER=log
MAIL_SCHEME=null
MAIL_HOST=127.0.0.1
MAIL_PORT=2525
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_FROM_ADDRESS="bloodBank@gmail.com"
MAIL_FROM_NAME="Blood Bank Admin"
```

**Note:** Replace with valid SMTP credentials to enable email sending.

### 5. Generate application key

```bash
php artisan key:generate
```

### 6. Install Frontend (Vite) Dependencies and Build Assets

```bash
npm install
```
This installs everything from package.json.

```bash
npm run build
```
This generates the public/build/manifest.json file.

### 7. Database setup

Create a MySQL database using phpMyAdmin:

1. **Open phpMyAdmin** in your browser: `http://localhost/phpmyadmin`
2. **Click on "New"** in the left sidebar
3. **Enter database name**: `laravel_app` (or the name you used in `.env`)
4. **Click "Create"**

Alternatively, you can create the database using SQL:

1. Go to the **SQL** tab in phpMyAdmin
2. Run this command:
   ```sql
   CREATE DATABASE laravel_app;
   ```

Make sure the database name matches the `DB_DATABASE` value in your `.env` file (see step 3).

### 8. Run migrations

```bash
php artisan migrate
```

### 9. Seed the database (recommended)

This will create roles, permissions, a super admin user:

```bash
php artisan db:seed
```

Or run migrations and seed together:

```bash
php artisan migrate:fresh --seed
```

*Note:** After seeding, you can login with the super admin account:
- **Email**: `superadmin@example.com`
- **Password**: `superadmin@123`

The seeder creates:
- **Roles**: SuperAdmin with all permissions to create Admin

## Running the Application

### Start the development server

```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

## Features and Role-Based Access Control

**User Role**
- Register and login
- Apply as a blood donor
- Request blood
- View donation History, Donor application status and Blood request status

**Admin Role**
- Approve or reject donor applications
- Approve or reject blood requests
- Manage blood inventory
- Send email notifications automatically

**Super Admin Role**
- Create Admin Accounts

**Email Notifications**
- Donor approval / rejection emails
- Blood request approval / rejection emails
- Donor Alerts based on Urgent Blood request with Blood Type and location (Emails are queued for better performance.)

## Planned Pending Features
- Customize the default Laravel UI for Login and Registration.
- Allow the Super Admin to assign the Admin role to registered users.

## Testing & Code Coverage

### Unit Tests written for the models:
- Users
- Donors
- Donation History
- Blood Requests
- Blood Inventory

### Feature tests written for the Controllers:
- Login
- Register
- Donor
- Donation History
- Blood Inventory
- Blood Requests

### Code Coverage generated using Xdebug

Achieved over 70% code coverage for core business logic

Run Test

```bash
php artisan test
```

or generate coverage report

```bash
php artisan test --coverage-html=coverage
```

- Open coverage/index.html

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

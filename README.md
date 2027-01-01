# Personal Portfolio with Admin Dashboard

A personal portfolio website developed for the IT 110 Final Project using Laravel, Vue.js, Inertia.js, and SQLite. The application showcases personal information, technical skills, and projects while providing a private dashboard for managing portfolio projects.

## Features

### Public Portfolio

- Displays personal profile and introduction.
- Showcases technical skills.
- Displays saved portfolio projects.
- Automatically reflects project changes after refreshing the page.
- Responsive layout for desktop and mobile devices.

### Admin Dashboard

- Secure sign-in using Laravel authentication.
- Dashboard displaying project statistics and recent projects.
- Manage Projects page accessible through the sidebar.
- Add, edit, and delete portfolio projects.
- Upload and manage project images.

### Owner Access Control

- Only the designated portfolio owner can manage projects.
- Non-owner accounts are denied access to project management.
- Signed-out visitors are redirected to the login page.
- Laravel middleware and Form Request authorization protect project operations.

## Technologies Used

- Laravel
- Vue.js
- Inertia.js
- FormKit
- TypeScript
- Tailwind CSS
- SQLite
- Vite
- Laravel Herd

## System Requirements

- PHP 8.2 or later
- Composer
- Node.js and npm
- Laravel Herd or another compatible local PHP environment
- SQLite
- Git

## Installation and Setup

### 1. Clone the Repository

```bash
git clone [YOUR-GITHUB-REPOSITORY-URL]
cd IT110-Portfolio
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Install JavaScript Dependencies

```bash
npm install
```

### 4. Configure the Environment

Create your environment file:

```bash
copy .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

### 5. Configure SQLite

In the `.env` file, configure the database connection:

```env
DB_CONNECTION=sqlite
```

Create the SQLite database file if it does not already exist:

```powershell
New-Item database/database.sqlite -ItemType File
```

If the file already exists, do not create another one.

### 6. Run Database Migrations

```bash
php artisan migrate
```

This creates the required database tables, including the users and projects tables.

### 7. Configure Project Image Storage

Run:

```bash
php artisan storage:link
```

This creates the symbolic link used to display uploaded project images.

### 8. Build Frontend Assets

```bash
npm run build
```

### 9. Run the Application

When using Laravel Herd, open:

```text
http://it110-portfolio.test
```

Alternatively, run the Laravel development server:

```bash
php artisan serve
```

In another terminal, start the Vite development server:

```bash
npm run dev
```

Then open the local URL displayed by Laravel.

## Demo Owner Account Setup

1. Open the application and navigate to the registration page.
2. Register the account that will serve as the portfolio owner.
3. Verify the owner's email address.
4. Open the terminal in the project directory and run:

```bash
php artisan tinker
```

5. Assign owner privileges using the registered owner's email address:

```php
App\Models\User::where('email', 'OWNER_EMAIL_HERE')
    ->update(['is_owner' => true]);
```

Replace `OWNER_EMAIL_HERE` with the email address of the registered owner.

6. Confirm the owner setting:

```php
App\Models\User::select('id', 'email', 'is_owner')->get();
```

The designated owner should have `is_owner` set to `1`. Other accounts should have `is_owner` set to `0`.

7. Exit Tinker:

```php
exit
```

**Important:** Keep account passwords and other real credentials private. Do not upload your local `.env` file to the repository.

## Browser Testing Summary

The following browser checks were performed:

| Test                       | Expected Result                                                        | Status |
| -------------------------- | ---------------------------------------------------------------------- | ------ |
| Add Project                | New project appears in Manage Projects                                 | Passed |
| View Projects              | Saved projects are displayed                                           | Passed |
| Edit Project               | Project information is updated                                         | Passed |
| Delete Project             | Selected project is removed                                            | Passed |
| Public Portfolio Refresh   | Project changes appear after refreshing                                | Passed |
| Invalid Project Submission | Missing title displays a validation message and does not save a record | Passed |
| Signed-out Access          | Visitor is redirected to the login page                                | Passed |
| Non-owner Access           | Non-owner receives a 403 Forbidden response                            | Passed |
| Owner Access               | Portfolio owner can access project management                          | Passed |
| Responsive Layout          | Portfolio and dashboard are usable on desktop and mobile               | Passed |

## Screenshots

### Public Portfolio

![Public Portfolio](docs/screenshots/public-portfolio.png)

### Admin Dashboard

![Admin Dashboard](docs/screenshots/admin-dashboard.png)

### Manage Projects

![Manage Projects](docs/screenshots/manage-projects.png)

### Add Project

![Add Project](docs/screenshots/add-project.png)

### Edit Project

![Edit Project](docs/screenshots/edit-project.png)

## Project Structure

Important application directories:

```text
IT110-Portfolio/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   ├── Middleware/
│   │   └── Requests/
│   └── Models/
├── database/
│   └── migrations/
├── resources/
│   └── js/
│       ├── pages/
│       ├── components/
│       └── layouts/
├── routes/
│   └── web.php
├── public/
├── storage/
├── .env.example
├── composer.json
├── package.json
└── README.md
```

## Video Demonstration

**Video Link:** [INSERT VIDEO LINK HERE]

The video demonstration includes:

- Part 1: Feature implementation, showing the backend route, validation, database operation, Vue form, and browser testing.
- Part 2: System walkthrough, including the public portfolio, owner sign-in, project management, and project CRUD operations.

## Developer

**Hazel Katherine B. Paldo**

Bachelor of Science in Computer Science  
Caraga State University

**Course:** IT 110 – Web Systems and Technologies

**Project:** Personal Portfolio with an Admin Dashboard

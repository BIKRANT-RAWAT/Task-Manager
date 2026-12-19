# Laravel Task Manager

A simple and responsive Task Management application built using **Laravel, PHP, MySQL, and Tailwind CSS**. The application allows users to create, view, edit, and delete tasks while keeping task information stored in a database.

## Features

- **Create Tasks:** Add new tasks with a title, short description, and additional details.
- **View Tasks:** Display tasks and their descriptions.
- **Edit Tasks:** Update existing task information.
- **Delete Tasks:** Remove tasks from the database.
- **Task Completion:** Mark tasks as completed or pending.
- **Validation:** Form validation with appropriate error messages.
- **Success Notifications:** Flash messages after successful operations.
- **Responsive UI:** Clean and modern interface built with Tailwind CSS.

## Screenshots

### 1. Main Task List

Displays the available tasks and provides options to manage them.

![Main Task List](images/mainpg.png)

### 2. Create Task

Allows users to create a new task by entering its title and description.

![Create Task](images/create.png)

### 3. Edit Task

Allows users to modify the details of an existing task.

![Edit Task](images/edit.png)

### 4. View Task

Displays the complete details of an individual task, including its description, status, and timestamps.

![View Task](images/show.png)

## Tech Stack

| Technology | Purpose |
|---|---|
| PHP | Backend programming |
| Laravel | Web application framework |
| MySQL | Database management |
| Blade | Templating engine |
| Tailwind CSS | UI styling |
| Alpine.js | Lightweight frontend interactions |
| HTML | Application structure |

## Installation and Setup

Follow these steps to run the project locally.

### Prerequisites

- PHP
- Composer
- MySQL
- Node.js (if required by your Laravel setup)

### 1. Clone the Repository

```bash
git clone <your-repository-url>
```

### 2. Navigate to the Project Directory

```bash
cd <project-folder>
```

### 3. Install Dependencies

```bash
composer install
```

### 4. Configure Environment Variables

Create your environment file:

```bash
cp .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

### 5. Configure Database

Open the `.env` file and update your database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_manager
DB_USERNAME=root
DB_PASSWORD=your_password
```

Create the corresponding database in MySQL.

### 6. Run Database Migrations

```bash
php artisan migrate
```

### 7. Start the Development Server

```bash
php artisan serve
```

Open the application in your browser:

```text
http://127.0.0.1:8000
```

## Project Structure

```text
project-folder/
│
├── app/
│   └── Models/
│       └── Task.php
│
├── database/
│   └── migrations/
│
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       ├── show.blade.php
│       └── form.blade.php
│
├── routes/
│   └── web.php
│
├── images/
│   ├── create.png
│   ├── edit.png
│   ├── mainpg.png
│   └── show.png
│
├── .env.example
├── artisan
└── composer.json
```

## Learning Objectives

This project was developed to gain practical experience with:

- Laravel fundamentals and MVC architecture.
- CRUD (Create, Read, Update, Delete) operations.
- Database connectivity and migrations.
- Handling HTTP requests and routes.
- Blade templating and form validation.
- Styling web applications using Tailwind CSS.

## Future Improvements

- User authentication and registration.
- Task search and filtering.
- Task deadlines and priority levels.
- Pagination for large task lists.
- Dashboard with task statistics.

---

**Developed as a hands-on project to strengthen Laravel and PHP development skills.**
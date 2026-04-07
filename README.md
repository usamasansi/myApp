# MyApp - Content Management & User Portal

A modern Laravel-based content management and user portal application built with role-based access control (RBAC), user management, and post publishing capabilities.

## Project Overview

MyApp is a full-featured web application designed to manage user accounts, content publishing, and role-based permissions. The application provides administrators and content creators with tools to manage users, create and publish posts, and control access through a comprehensive permission system.

### Key Features

- **User Management**: Create, update, and manage user profiles with role assignment
- **Post Management**: Create, edit, and publish content posts with permission-based access control
- **Role-Based Access Control (RBAC)**: Fine-grained permission system for role and policy management
- **Authentication System**: Secure user authentication and session management
- **Admin Dashboard**: Comprehensive admin interface for system management
- **Responsive Design**: Built with Bootstrap 5 and Tailwind CSS for modern UI/UX

## Technology Stack

- **Framework**: Laravel 11.x
- **Database**: MySQL/MariaDB
- **Frontend**: Blade Templates, Bootstrap 5, Tailwind CSS, Vite
- **Build Tools**: Vite, PostCSS
- **Testing**: Pest PHP
- **Package Manager**: Composer, NPM

## Project Structure

```
app/
├── Http/
│   ├── Controllers/     # Application controllers
│   └── Requests/        # Form request validation
├── Models/
│   ├── User.php         # User model
│   └── Post.php         # Post model
├── Policies/
│   ├── UserPolicy.php   # User authorization policies
│   └── PostPolicy.php   # Post authorization policies
├── Repositories/
│   ├── UserRepository.php # User data access layer
│   └── Contracts/       # Repository interfaces
├── Services/
│   └── UserService.php  # User business logic
└── Providers/
    ├── AppServiceProvider.php
    └── AuthServiceProvider.php

resources/
├── views/               # Blade templates
├── css/                 # Stylesheets
└── js/                  # JavaScript files

database/
├── migrations/          # Database schema files
├── factories/           # Model factories for testing
└── seeders/             # Database seeders

config/
├── auth.php             # Authentication configuration
├── permission.php       # Permission/Role configuration
└── [other configs]
```

## Getting Started

### Prerequisites

- PHP 8.2 or higher
- Composer
- Node.js & NPM
- MySQL/MariaDB

### Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd myApp
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install JavaScript dependencies**
   ```bash
   npm install
   ```

4. **Create environment configuration**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configure database**
   - Update `.env` with your database credentials
   - Run migrations:
     ```bash
     php artisan migrate
     ```

6. **Seed initial data** (optional)
   ```bash
   php artisan db:seed
   ```

7. **Build assets**
   ```bash
   npm run dev     # Development
   npm run build   # Production
   ```

8. **Start development server**
   ```bash
   php artisan serve
   ```

## Database Schema

### Users Table
- ID, Email, Name, Password
- Email verification
- Timestamps

### Posts Table
- ID, User ID (author), Title, Content
- Published status
- Timestamps

### Permissions & Roles
- Spatie Permission system for RBAC
- Role-based access control for users and posts
- Policy-based authorization

## Development Workflow

### Running Tests
```bash
./vendor/bin/pest          # Run all tests
./vendor/bin/pest --filter=TestName  # Run specific test
```

### Database Commands
```bash
php artisan migrate        # Run migrations
php artisan migrate:fresh  # Reset database
php artisan db:seed        # Seed database
```

### Asset Building
```bash
npm run dev                # Development mode with HMR
npm run build              # Production build
npm run watch              # Watch for changes
```

## API & Routes

### Web Routes
- `/` - Welcome page
- `/dashboard` - Admin dashboard
- `/admin/*` - Admin panel
- `/auth/*` - Authentication routes
- `/profile/*` - User profile management

See [resources/views/](resources/views/) for route configurations in [routes/web.php](routes/web.php).

## Stripe Sandbox Test Cards
Use these cards with Stripe in test mode when validating checkout flows.

- `4242 4242 4242 4242` — Payment succeeds ✅
- `4000 0000 0000 0002` — Card declined ❌
- `4000 0025 0000 3155` — Requires 3D Secure 🔐

## Code Standards

- Follow PSR-12 PHP coding standards
- Use camelCase for variables and methods
- Use snake_case for database columns
- Implement repository pattern for data access
- Use service classes for business logic
- Write descriptive commit messages

## Troubleshooting

### Common Issues

**Queue jobs not working**
- Check `config/queue.php` configuration
- Ensure queue driver is set correctly in `.env`

**Permission denied errors**
- Verify file permissions: `chmod -R 775 storage bootstrap/cache`

**Database connection errors**
- Check `.env` database credentials
- Ensure MySQL service is running

## Contributing Guidelines

1. Create a feature branch from `main`
2. Make your changes following code standards
3. Write/update tests for new features
4. Submit a pull request with detailed description

## Support & Documentation

- [Laravel Documentation](https://laravel.com/docs)
- [Spatie Permission Package](https://spatie.be/docs/laravel-permission)
- [Tailwind CSS Documentation](https://tailwindcss.com/docs)

## License

This project is proprietary and confidential.

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

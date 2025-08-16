# Laravel Admin Dashboard Template

A modern, responsive admin dashboard template built with Laravel 12 and Bootstrap 5. This project provides a solid foundation for building admin panels with reusable components and clean architecture.

## About This Project

This Laravel Admin Dashboard Template is designed to help developers quickly bootstrap admin interfaces for their applications. It includes:

- **Modern UI/UX**: Clean and responsive design using Bootstrap 5
- **Reusable Components**: Blade components for common admin functionality
- **User Management**: Built-in user CRUD operations
- **Authentication**: Laravel's built-in authentication system
- **Modular Structure**: Well-organized code structure for easy maintenance
- **UUID Support**: Automatic UUID generation for models

## Features

- 📊 **Dashboard Overview**: Statistics and data visualization
- 👥 **User Management**: Complete CRUD operations for users
- 🎨 **Modern Design**: Bootstrap 5 with custom styling
- 📱 **Responsive Layout**: Works perfectly on all devices
- 🔧 **Reusable Components**: Data tables, forms, and UI elements
- 🔒 **Authentication**: Secure login and user management
- 🆔 **UUID Support**: Automatic UUID generation with HasUuid trait

## Installation

### Prerequisites

- PHP 8.2 or higher
- Composer
- Node.js & NPM
- MySQL or any Laravel-supported database

### Clone & Setup

1. **Clone the repository**
   ```bash
   git clone https://github.com/MahmulP/admin-laravel-12.git
   cd <project-folder>
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install and build frontend assets**
   ```bash
   npm install
   npm run build
   ```

4. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Database configuration**
   - Update your `.env` file with database credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=your_database_name
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

6. **Run database migrations**
   ```bash
   php artisan migrate:fresh
   ```

7. **Serve the application**
   ```bash
   php artisan serve
   ```

Visit `http://localhost:8000` to access the application.

## Usage

### Reusable Components

This template includes several reusable Blade components:

#### Data Table Component
```blade
<x-index 
    :title="'Users Data'" 
    :headers="['Name', 'Email', 'Role']" 
    :fields="['name', 'email', 'role']"
    :data="$users"
    :create-route="route('user.create')"
    :edit-route="'user.edit'"
    :delete-route="'user.destroy'"
/>
```

#### Form Component
```blade
<x-create 
    :title="'Add User'" 
    :fields="$formFields"
    :action="route('user.store')" 
    :method="'POST'" 
    :back-route="route('user.index')" 
/>
```

### UUID Trait

Use the `HasUuid` trait in your models to automatically generate UUIDs:

```php
use App\HasUuid;

class YourModel extends Model
{
    use HasUuid;
    // Your model code...
}
```

## Project Structure

```
app/
├── HasUuid.php                 # UUID trait for models
├── Http/Controllers/Admin/     # Admin controllers
├── Models/                     # Eloquent models
resources/views/
├── admin/                      # Admin panel views
├── components/                 # Reusable Blade components
├── layouts/                    # Layout templates
routes/
├── admin.php                   # Admin routes
├── auth.php                    # Authentication routes
├── web.php                     # Web routes
```

## Contributing

1. Fork the project
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

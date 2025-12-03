# Library Management API

A comprehensive RESTful API for managing library books and borrowings, built with Laravel 10. This API provides secure authentication, role-based access control, event-driven architecture, caching, and comprehensive testing.

## Features

- **User Authentication & Authorization**: JWT-based authentication using Laravel Sanctum
- **Role-Based Access Control**: Admin and Regular User roles with different permissions
- **Books Management**: CRUD operations for books with caching
- **Borrowing System**: Book borrowing and returning functionality
- **Event-Driven Architecture**: Asynchronous notifications using events and listeners
- **API Documentation**: Comprehensive Swagger/OpenAPI documentation
- **Comprehensive Testing**: Unit, integration, and feature tests
- **Security**: Input validation, SQL injection protection, and secure endpoints

## Requirements

- PHP 8.1+
- MySQL 5.7+
- Composer
- Laravel 10

## Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd library-management-api
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Environment setup**
   ```bash
   cp .env.example .env
   ```
   
   Update the `.env` file with your database credentials:
   ```
   DB_DATABASE=library-management
   DB_USERNAME=root
   DB_PASSWORD=password
   ```

4. **Generate application key**
   ```bash
   php artisan key:generate
   ```

5. **Run migrations and seeders**
   ```bash
   php artisan migrate --seed
   ```

6. **Generate Swagger documentation**
   ```bash
   php artisan l5-swagger:generate
   ```

7. **Start the development server**
   ```bash
   php artisan serve
   ```

## API Endpoints

### Authentication
- `POST /api/register` - Register a new user
- `POST /api/login` - Login user
- `POST /api/logout` - Logout user (requires authentication)

### Books
- `GET /api/books` - List all books (paginated, cached)
- `GET /api/books/{id}` - Get book details
- `POST /api/books` - Create a new book (Admin only)
- `PUT /api/books/{id}` - Update a book (Admin only)
- `DELETE /api/books/{id}` - Delete a book (Admin only)

### Borrowings
- `POST /api/books/{id}/borrow` - Borrow a book
- `POST /api/borrowings/{id}/return` - Return a borrowed book
- `GET /api/my-borrowings` - Get user's borrowing history

## Default Users

After running the seeders, you can use these default accounts:

**Admin User:**
- Email: `admin@library.com`
- Password: `password`

**Regular User:**
- Email: `user@library.com`
- Password: `password`

## API Documentation

Access the interactive API documentation at:
```
http://localhost:8000/api/documentation
```

## Testing

Run the test suite:

```bash
# Run all tests
php artisan test

# Run specific test file
php artisan test tests/Feature/AuthTest.php

# Run tests with coverage (requires Xdebug)
php artisan test --coverage
```

## Architecture Decisions

### 1. Authentication
- **Laravel Sanctum**: Chosen for its simplicity and built-in support for API tokens
- **Role-based access**: Simple role system with admin and user roles

### 2. Database Design
- **Normalized structure**: Separate tables for users, roles, books, and borrowings
- **Foreign key constraints**: Ensures data integrity
- **Soft deletes**: Could be implemented for audit trails

### 3. Caching Strategy
- **Query caching**: Books listing is cached for 1 hour
- **Cache invalidation**: Cache is cleared when books are modified
- **File-based caching**: Uses Laravel's default file cache driver

### 4. Event-Driven Architecture
- **BookBorrowed event**: Triggered when a book is borrowed
- **Asynchronous processing**: Notifications are queued for background processing
- **Extensible**: Easy to add more listeners for additional functionality

### 5. Security Measures
- **Input validation**: All requests are validated using Laravel's validation
- **SQL injection protection**: Eloquent ORM prevents SQL injection
- **Authentication middleware**: Protects sensitive endpoints
- **Role-based authorization**: Ensures users can only access appropriate resources

### 6. Performance Optimizations
- **Pagination**: Large datasets are paginated
- **Eager loading**: Relationships are loaded efficiently
- **Database indexing**: Foreign keys and unique constraints improve query performance
- **Caching**: Frequently accessed data is cached

## Queue Configuration

The application uses database queues for asynchronous processing. To process queued jobs:

```bash
php artisan queue:work
```

For production, consider using Redis or other queue drivers for better performance.

## Docker Support (Optional)

Create a `docker-compose.yml` file for containerized development:

```yaml
version: '3.8'
services:
  app:
    build: .
    ports:
      - "8000:8000"
    volumes:
      - .:/var/www/html
    depends_on:
      - mysql
  
  mysql:
    image: mysql:8.0
    environment:
      MYSQL_DATABASE: library-management
      MYSQL_ROOT_PASSWORD: password
    ports:
      - "3306:3306"
```

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests for new functionality
5. Ensure all tests pass
6. Submit a pull request

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Support

For support or questions, please create an issue in the repository.
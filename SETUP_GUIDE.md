# Library Management API - Quick Setup Guide

## ✅ Credentials That Work

After running the seeders, use these credentials to test the API:

### Admin User
- **Email:** `admin@library.com`
- **Password:** `password`
- **Permissions:** Can create, update, delete books

### Regular User  
- **Email:** `user@library.com`
- **Password:** `password`
- **Permissions:** Can view books, borrow/return books

## 🚀 Quick Start

1. **Navigate to project directory:**
   ```bash
   cd /var/www/html/practical-test/library-management-api
   ```

2. **Run the setup script:**
   ```bash
   bash deploy.sh
   ```

3. **Start the server:**
   ```bash
   php artisan serve --host=0.0.0.0 --port=8000
   ```

4. **Test the credentials:**
   ```bash
   bash test-credentials.sh
   ```

## 📋 API Endpoints

### Authentication
```bash
# Login as Admin
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email": "admin@library.com", "password": "password"}'

# Login as User
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email": "user@library.com", "password": "password"}'
```

### Books (Public)
```bash
# List all books
curl -X GET http://localhost:8000/api/books

# Get book details
curl -X GET http://localhost:8000/api/books/1
```

### Books Management (Admin Only)
```bash
# Create a book (replace TOKEN with actual token from login)
curl -X POST http://localhost:8000/api/books \
  -H "Authorization: Bearer TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "title": "New Book",
    "author": "Author Name", 
    "isbn": "978-0-123456-78-9",
    "description": "Book description",
    "total_copies": 5
  }'
```

### Borrowing (Authenticated Users)
```bash
# Borrow a book
curl -X POST http://localhost:8000/api/books/1/borrow \
  -H "Authorization: Bearer TOKEN"

# Return a book  
curl -X POST http://localhost:8000/api/borrowings/1/return \
  -H "Authorization: Bearer TOKEN"

# View my borrowings
curl -X GET http://localhost:8000/api/my-borrowings \
  -H "Authorization: Bearer TOKEN"
```

## 🌐 API Documentation

Interactive Swagger documentation is available at:
**http://localhost:8000/api/documentation**

## 🧪 Testing

Run the test suite:
```bash
php artisan test
```

## 📦 Postman Collection

Import the `postman_collection.json` file into Postman for easy API testing.

## 🐳 Docker Deployment

```bash
docker-compose up -d
```

## 🔧 Troubleshooting

If you get "Invalid credentials" error:

1. **Check if seeders ran:**
   ```bash
   php artisan users:list
   ```

2. **Re-run seeders if needed:**
   ```bash
   php artisan db:seed
   ```

3. **Test credentials:**
   ```bash
   bash test-credentials.sh
   ```
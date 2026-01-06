# TapHotel Backend API

A RESTful API backend for a hotel booking system built with Laravel 11, implementing enterprise-level best practices including SOLID principles, clean architecture, and comprehensive security features.

## 🏗️ Architecture

The project follows **Clean Architecture** principles with a structured layered approach:

### Core Principles
- **SOLID Principles**: Single Responsibility, Open/Closed, Liskov Substitution, Interface Segregation, Dependency Inversion
- **KISS (Keep It Simple, Stupid)**: Simple, readable, maintainable code
- **SOC (Separation of Concerns)**: Clear separation between layers
- **Loose Coupling**: Independent, testable components
- **Action Pattern**: Business logic extracted into dedicated Action classes

### Project Structure
```
app/
├── Actions/              # Business logic operations (single responsibility)
│   ├── Auth/            # Authentication-related actions
│   └── Admin/           # Admin-related actions
├── Services/            # Orchestration layer (coordinates actions)
├── Http/
│   ├── Controllers/     # HTTP request handlers (thin layer)
│   ├── Requests/        # Form request validators
│   ├── Middleware/      # Request/response interceptors
│   └── Resources/       # API resource transformers
├── Models/              # Eloquent models with relationships
├── Traits/              # Reusable model traits
├── Exceptions/          # Custom exception classes
├── Constants/           # Application constants
├── Enums/              # Enumeration classes
└── Rules/              # Custom validation rules

database/
├── migrations/         # Database schema definitions
└── seeders/           # Database seeders

config/                # Configuration files
routes/                # Route definitions
storage/logs/          # Application logs
```

## 🚀 Features

### Authentication Module (Complete)
- ✅ User Registration with email verification
- ✅ Login with credential validation
- ✅ Logout with token revocation
- ✅ Password Reset Flow (forgot password, reset)
- ✅ Email Verification
- ✅ Change Password
- ✅ Update Profile
- ✅ Refresh Token
- ✅ Multi-role Authorization (guest, staff, administrator)

### Best Practices Implemented
1. **Rate Limiting**: 10 req/min (public), 60 req/min (authenticated)
2. **API Versioning**: `/api/v1` prefix for version management
3. **Standardized Responses**: Consistent JSON structure with success/error format
4. **Request Logging**: All API requests logged with duration tracking
5. **Input Sanitization**: XSS protection on all inputs
6. **Security Headers**: X-Content-Type-Options, X-Frame-Options, X-XSS-Protection, etc.
7. **UUID Primary Keys**: String-based UUIDs instead of auto-increment integers
8. **Soft Deletes**: User records preserved with deletion timestamps
9. **CORS Configuration**: Controlled cross-origin resource sharing
10. **Validation**: Custom rules for phone numbers and strong passwords
11. **Exception Handling**: Centralized API exception handling with detailed errors
12. **Resource Transformers**: Consistent data formatting with metadata
13. **Email Verification**: Secure token-based email confirmation
14. **Password Security**: Bcrypt hashing with strong password requirements
15. **Admin Controls**: User status and role management

## 🛠️ Technology Stack

- **Framework**: Laravel 11 (PHP 8.2+)
- **Database**: SQL Server (named instance support)
- **Authentication**: Laravel Sanctum (token-based API authentication)
- **Validation**: Custom form request validators
- **Architecture**: Action-Service-Controller pattern

## 📋 Requirements

- PHP >= 8.2
- SQL Server (Microsoft SQL Server)
- Composer
- ODBC Driver 17 for SQL Server

## ⚙️ Installation

### 1. Clone the Repository
```bash
git clone <repository-url>
cd taphotel_bknd
```

### 2. Install Dependencies
```bash
composer install
```

### 3. Environment Configuration
Copy `.env.example` to `.env` and configure:

```env
# Application
APP_NAME=TapHotel
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

# Database (SQL Server Named Instance)
DB_CONNECTION=sqlsrv
DB_HOST=YOUR_SERVER\INSTANCE_NAME
DB_PORT=
DB_DATABASE=tapHotel
DB_USERNAME=
DB_PASSWORD=
DB_ENCRYPT=no
DB_TRUST_SERVER_CERTIFICATE=true

# Sanctum
SANCTUM_EXPIRATION=525600
SANCTUM_STATEFUL_DOMAINS=localhost,127.0.0.1

# API Configuration
API_VERSION=v1
CORS_ALLOWED_ORIGINS=http://localhost:3000,http://localhost:5173

# Rate Limiting
API_RATE_LIMIT_PUBLIC=10
API_RATE_LIMIT_AUTHENTICATED=60

# Email Verification
EMAIL_VERIFICATION_EXPIRATION=60

# Mail (use 'log' for development)
MAIL_MAILER=log
MAIL_FROM_ADDRESS=hello@taphotel.com
MAIL_FROM_NAME="${APP_NAME}"
```

### 4. Generate Application Key
```bash
php artisan key:generate
```

### 5. Run Migrations and Seeders
```bash
php artisan migrate:fresh --seed
```

This will:
- Create all database tables with UUID primary keys
- Seed the roles table with: guest, staff, administrator

### 6. Start Development Server
```bash
php artisan serve
```

The API will be available at: `http://127.0.0.1:8000/api/v1`

## 📚 API Documentation

Comprehensive API documentation is available in [`API_DOCUMENTATION.md`](API_DOCUMENTATION.md).

### Quick Test

**Health Check**:
```powershell
Invoke-RestMethod -Uri "http://127.0.0.1:8000/api/v1/health" -Method GET
```

**Register User**:
```powershell
$body = @{
    first_name = "John"
    last_name = "Doe"
    email = "john.doe@example.com"
    password = "SecurePass123!"
    password_confirmation = "SecurePass123!"
    phone = "+1234567890"
} | ConvertTo-Json

Invoke-RestMethod -Uri "http://127.0.0.1:8000/api/v1/auth/register" `
    -Method POST `
    -Body $body `
    -ContentType "application/json"
```

**Login**:
```powershell
$body = @{
    email = "john.doe@example.com"
    password = "SecurePass123!"
} | ConvertTo-Json

$response = Invoke-RestMethod -Uri "http://127.0.0.1:8000/api/v1/auth/login" `
    -Method POST `
    -Body $body `
    -ContentType "application/json"

$token = $response.data.access_token
```

**Get Current User**:
```powershell
$headers = @{ Authorization = "Bearer $token" }
Invoke-RestMethod -Uri "http://127.0.0.1:8000/api/v1/auth/user" `
    -Method GET `
    -Headers $headers
```

## 🔐 User Roles

### Guest (Default)
- Regular hotel guest
- Can make bookings
- Access to user-level features

### Staff
- Hotel staff member
- Operational access
- Manage bookings and guests

### Administrator
- System administrator
- Full access to all features
- User management capabilities
  - View all users
  - Update user status (activate/deactivate)
  - Change user roles
  - Delete users

## 📊 Database Schema

### Tables
1. **roles**: User role definitions (UUID primary key)
2. **users**: User accounts with role relationships (UUID primary key)
3. **personal_access_tokens**: Sanctum authentication tokens (UUID morph)
4. **email_verifications**: Email verification tokens (UUID)
5. **cache**: Cache storage
6. **jobs**: Queue jobs
7. **migrations**: Migration tracking

### Key Features
- UUID primary keys across all tables
- Foreign key constraints with cascade deletes
- Soft deletes on users table
- Timestamps on all records

## 🧪 Testing

Run the comprehensive test script:
```powershell
.\test-api.ps1
```

This script tests:
- ✅ Health check
- ✅ User registration
- ✅ Login
- ✅ Get current user
- ✅ Update profile
- ✅ Change password
- ✅ Refresh token
- ✅ Logout
- ✅ Invalid credentials handling

## 📝 Response Format

### Success Response
```json
{
  "success": true,
  "message": "Operation completed successfully.",
  "data": {
    "user": { /* user object */ }
  },
  "meta": {
    "timestamp": "2026-01-06T14:51:00+00:00"
  }
}
```

### Error Response
```json
{
  "success": false,
  "error": {
    "code": "ERROR_CODE",
    "message": "Human-readable error message",
    "details": { /* optional error details */ }
  },
  "meta": {
    "timestamp": "2026-01-06T14:51:00+00:00"
  }
}
```

## 🔒 Security Features

1. **HTTPS Ready**: Configured for SSL/TLS
2. **Input Sanitization**: XSS protection middleware
3. **Security Headers**: Comprehensive security headers
4. **CORS Protection**: Configurable allowed origins
5. **Rate Limiting**: Request throttling per endpoint
6. **Token Expiration**: Configurable Sanctum token expiration
7. **Password Hashing**: Bcrypt with configurable rounds
8. **SQL Injection Protection**: Eloquent ORM with parameter binding
9. **Mass Assignment Protection**: Fillable/guarded properties on models
10. **Email Verification**: Mandatory email confirmation for new accounts

## 🚧 Future Modules

The authentication module is complete. Planned modules include:

- [ ] Hotel Management (rooms, facilities, amenities)
- [ ] Booking System (reservations, availability, pricing)
- [ ] Payment Integration (payment processing, invoicing)
- [ ] Guest Services (room service, requests, feedback)
- [ ] Staff Management (scheduling, tasks, performance)
- [ ] Reporting & Analytics (occupancy, revenue, guest insights)
- [ ] Notifications (email, SMS, push notifications)

## 🤝 Contributing

1. Follow SOLID principles
2. Maintain separation of concerns
3. Write clean, readable code
4. Add appropriate comments
5. Test thoroughly before committing

## 📄 License

[Your License Here]

## 👨‍💻 Author

[Your Name]

## 🔗 Related Documentation

- [API Documentation](API_DOCUMENTATION.md)
- [Laravel Documentation](https://laravel.com/docs/11.x)
- [Sanctum Documentation](https://laravel.com/docs/11.x/sanctum)

---

**Built with ❤️ using Laravel 11 and enterprise best practices**

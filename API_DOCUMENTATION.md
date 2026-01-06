# TapHotel API Documentation

## Base URL
```
http://127.0.0.1:8000/api/v1
```

## Authentication
The API uses Laravel Sanctum for authentication. After login, include the bearer token in the Authorization header:
```
Authorization: Bearer {your-token}
```

## Rate Limiting
- **Public endpoints**: 10 requests per minute
- **Authenticated endpoints**: 60 requests per minute

---

## Testing the API

### 1. Health Check
**Endpoint**: `GET /health`  
**Rate Limit**: None  
**Authentication**: Not required

**PowerShell Command**:
```powershell
Invoke-RestMethod -Uri "http://127.0.0.1:8000/api/v1/health" -Method GET
```

**Expected Response**:
```json
{
  "status": "healthy",
  "timestamp": "2026-01-06T14:50:49+00:00",
  "checks": {
    "database": "ok"
  }
}
```

---

### 2. Register User
**Endpoint**: `POST /auth/register`  
**Rate Limit**: 10/min  
**Authentication**: Not required

**PowerShell Command**:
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

**Expected Response** (201 Created):
```json
{
  "success": true,
  "message": "Account created successfully. Please verify your email.",
  "data": {
    "user": {
      "id": "uuid-here",
      "first_name": "John",
      "last_name": "Doe",
      "full_name": "John Doe",
      "email": "john.doe@example.com",
      "phone": "+1234567890",
      "is_active": true,
      "role": {
        "id": "uuid-here",
        "name": "guest",
        "description": "Regular hotel guest with booking privileges"
      },
      "created_at": "2026-01-06T14:51:00+00:00"
    },
    "token": "your-access-token-here"
  },
  "meta": {
    "timestamp": "2026-01-06T14:51:00+00:00"
  }
}
```

---

### 3. Login User
**Endpoint**: `POST /auth/login`  
**Rate Limit**: 10/min  
**Authentication**: Not required

**PowerShell Command**:
```powershell
$body = @{
    email = "john.doe@example.com"
    password = "SecurePass123!"
} | ConvertTo-Json

$response = Invoke-RestMethod -Uri "http://127.0.0.1:8000/api/v1/auth/login" `
    -Method POST `
    -Body $body `
    -ContentType "application/json"

# Store token for later use
$token = $response.data.token
Write-Host "Token: $token"
```

**Expected Response** (200 OK):
```json
{
  "success": true,
  "message": "Logged in successfully.",
  "data": {
    "user": {
      "id": "uuid-here",
      "first_name": "John",
      "last_name": "Doe",
      "full_name": "John Doe",
      "email": "john.doe@example.com",
      "phone": "+1234567890",
      "is_active": true,
      "role": {
        "id": "uuid-here",
        "name": "guest",
        "description": "Regular hotel guest with booking privileges"
      },
      "created_at": "2026-01-06T14:51:00+00:00"
    },
    "token": "your-access-token-here"
  },
  "meta": {
    "timestamp": "2026-01-06T14:51:00+00:00"
  }
}
```

---

### 4. Get Current User
**Endpoint**: `GET /auth/user`  
**Rate Limit**: 60/min  
**Authentication**: Required

**PowerShell Command**:
```powershell
$headers = @{
    Authorization = "Bearer $token"
}

Invoke-RestMethod -Uri "http://127.0.0.1:8000/api/v1/auth/user" `
    -Method GET `
    -Headers $headers
```

**Expected Response** (200 OK):
```json
{
  "success": true,
  "message": "User retrieved successfully.",
  "data": {
    "user": {
      "id": "uuid-here",
      "first_name": "John",
      "last_name": "Doe",
      "full_name": "John Doe",
      "email": "john.doe@example.com",
      "phone": "+1234567890",
      "is_active": true,
      "role": {
        "id": "uuid-here",
        "name": "guest",
        "description": "Regular hotel guest with booking privileges"
      },
      "created_at": "2026-01-06T14:51:00+00:00"
    }
  },
  "meta": {
    "timestamp": "2026-01-06T14:51:00+00:00"
  }
}
```

---

### 5. Update Profile
**Endpoint**: `PUT /auth/profile`  
**Rate Limit**: 60/min  
**Authentication**: Required

**PowerShell Command**:
```powershell
$headers = @{
    Authorization = "Bearer $token"
}

$body = @{
    first_name = "John"
    last_name = "Smith"
    phone = "+1987654321"
} | ConvertTo-Json

Invoke-RestMethod -Uri "http://127.0.0.1:8000/api/v1/auth/profile" `
    -Method PUT `
    -Headers $headers `
    -Body $body `
    -ContentType "application/json"
```

**Expected Response** (200 OK):
```json
{
  "success": true,
  "message": "Profile updated successfully.",
  "data": {
    "user": {
      "id": "uuid-here",
      "first_name": "John",
      "last_name": "Smith",
      "full_name": "John Smith",
      "email": "john.doe@example.com",
      "phone": "+1987654321",
      "is_active": true,
      "role": {
        "id": "uuid-here",
        "name": "guest",
        "description": "Regular hotel guest with booking privileges"
      },
      "created_at": "2026-01-06T14:51:00+00:00"
    }
  },
  "meta": {
    "timestamp": "2026-01-06T14:51:00+00:00"
  }
}
```

---

### 6. Change Password
**Endpoint**: `POST /auth/change-password`  
**Rate Limit**: 60/min  
**Authentication**: Required

**PowerShell Command**:
```powershell
$headers = @{
    Authorization = "Bearer $token"
}

$body = @{
    current_password = "SecurePass123!"
    new_password = "NewSecurePass456!"
    new_password_confirmation = "NewSecurePass456!"
} | ConvertTo-Json

Invoke-RestMethod -Uri "http://127.0.0.1:8000/api/v1/auth/change-password" `
    -Method POST `
    -Headers $headers `
    -Body $body `
    -ContentType "application/json"
```

**Expected Response** (200 OK):
```json
{
  "success": true,
  "message": "Password changed successfully.",
  "data": null,
  "meta": {
    "timestamp": "2026-01-06T14:51:00+00:00"
  }
}
```

---

### 7. Forgot Password
**Endpoint**: `POST /auth/forgot-password`  
**Rate Limit**: 10/min  
**Authentication**: Not required

**PowerShell Command**:
```powershell
$body = @{
    email = "john.doe@example.com"
} | ConvertTo-Json

Invoke-RestMethod -Uri "http://127.0.0.1:8000/api/v1/auth/forgot-password" `
    -Method POST `
    -Body $body `
    -ContentType "application/json"
```

**Expected Response** (200 OK):
```json
{
  "success": true,
  "message": "Password reset link sent to your email.",
  "data": null,
  "meta": {
    "timestamp": "2026-01-06T14:51:00+00:00"
  }
}
```

---

### 8. Reset Password
**Endpoint**: `POST /auth/reset-password`  
**Rate Limit**: 10/min  
**Authentication**: Not required

**PowerShell Command**:
```powershell
$body = @{
    email = "john.doe@example.com"
    token = "reset-token-from-email"
    password = "NewSecurePass789!"
    password_confirmation = "NewSecurePass789!"
} | ConvertTo-Json

Invoke-RestMethod -Uri "http://127.0.0.1:8000/api/v1/auth/reset-password" `
    -Method POST `
    -Body $body `
    -ContentType "application/json"
```

**Expected Response** (200 OK):
```json
{
  "success": true,
  "message": "Password reset successfully.",
  "data": null,
  "meta": {
    "timestamp": "2026-01-06T14:51:00+00:00"
  }
}
```

---

### 9. Verify Email
**Endpoint**: `GET /auth/verify-email/{token}`  
**Rate Limit**: 10/min  
**Authentication**: Not required

**PowerShell Command**:
```powershell
Invoke-RestMethod -Uri "http://127.0.0.1:8000/api/v1/auth/verify-email/verification-token-here" `
    -Method GET
```

**Expected Response** (200 OK):
```json
{
  "success": true,
  "message": "Email verified successfully.",
  "data": null,
  "meta": {
    "timestamp": "2026-01-06T14:51:00+00:00"
  }
}
```

---

### 10. Resend Verification Email
**Endpoint**: `POST /auth/resend-verification`  
**Rate Limit**: 60/min  
**Authentication**: Required

**PowerShell Command**:
```powershell
$headers = @{
    Authorization = "Bearer $token"
}

Invoke-RestMethod -Uri "http://127.0.0.1:8000/api/v1/auth/resend-verification" `
    -Method POST `
    -Headers $headers
```

**Expected Response** (200 OK):
```json
{
  "success": true,
  "message": "Verification email sent successfully.",
  "data": null,
  "meta": {
    "timestamp": "2026-01-06T14:51:00+00:00"
  }
}
```

---

### 11. Refresh Token
**Endpoint**: `POST /auth/refresh-token`  
**Rate Limit**: 60/min  
**Authentication**: Required

**PowerShell Command**:
```powershell
$headers = @{
    Authorization = "Bearer $token"
}

$response = Invoke-RestMethod -Uri "http://127.0.0.1:8000/api/v1/auth/refresh-token" `
    -Method POST `
    -Headers $headers

# Update token
$token = $response.data.token
Write-Host "New Token: $token"
```

**Expected Response** (200 OK):
```json
{
  "success": true,
  "message": "Token refreshed successfully.",
  "data": {
    "token": "new-access-token-here"
  },
  "meta": {
    "timestamp": "2026-01-06T14:51:00+00:00"
  }
}
```

---

### 12. Logout
**Endpoint**: `POST /auth/logout`  
**Rate Limit**: 60/min  
**Authentication**: Required

**PowerShell Command**:
```powershell
$headers = @{
    Authorization = "Bearer $token"
}

Invoke-RestMethod -Uri "http://127.0.0.1:8000/api/v1/auth/logout" `
    -Method POST `
    -Headers $headers
```

**Expected Response** (200 OK):
```json
{
  "success": true,
  "message": "Logged out successfully.",
  "data": null,
  "meta": {
    "timestamp": "2026-01-06T14:51:00+00:00"
  }
}
```

---

## Admin Endpoints

### 13. List All Users (Admin Only)
**Endpoint**: `GET /admin/users`  
**Rate Limit**: 60/min  
**Authentication**: Required (Administrator role)

**PowerShell Command**:
```powershell
$headers = @{
    Authorization = "Bearer $adminToken"
}

Invoke-RestMethod -Uri "http://127.0.0.1:8000/api/v1/admin/users?page=1&per_page=10" `
    -Method GET `
    -Headers $headers
```

**Expected Response** (200 OK):
```json
{
  "success": true,
  "message": "Users retrieved successfully.",
  "data": [
    {
      "id": "uuid-here",
      "first_name": "John",
      "last_name": "Doe",
      "full_name": "John Doe",
      "email": "john.doe@example.com",
      "phone": "+1234567890",
      "is_active": true,
      "role": {
        "id": "uuid-here",
        "name": "guest",
        "description": "Regular hotel guest with booking privileges"
      },
      "created_at": "2026-01-06T14:51:00+00:00"
    }
  ],
  "meta": {
    "timestamp": "2026-01-06T14:51:00+00:00",
    "pagination": {
      "total": 50,
      "count": 10,
      "per_page": 10,
      "current_page": 1,
      "total_pages": 5
    }
  }
}
```

---

### 14. Get User by ID (Admin Only)
**Endpoint**: `GET /admin/users/{id}`  
**Rate Limit**: 60/min  
**Authentication**: Required (Administrator role)

**PowerShell Command**:
```powershell
$headers = @{
    Authorization = "Bearer $adminToken"
}

Invoke-RestMethod -Uri "http://127.0.0.1:8000/api/v1/admin/users/{user-id}" `
    -Method GET `
    -Headers $headers
```

**Expected Response** (200 OK):
```json
{
  "success": true,
  "message": "User retrieved successfully.",
  "data": {
    "user": {
      "id": "uuid-here",
      "first_name": "John",
      "last_name": "Doe",
      "full_name": "John Doe",
      "email": "john.doe@example.com",
      "phone": "+1234567890",
      "is_active": true,
      "role": {
        "id": "uuid-here",
        "name": "guest",
        "description": "Regular hotel guest with booking privileges"
      },
      "created_at": "2026-01-06T14:51:00+00:00"
    }
  },
  "meta": {
    "timestamp": "2026-01-06T14:51:00+00:00"
  }
}
```

---

### 15. Update User Status (Admin Only)
**Endpoint**: `PUT /admin/users/{id}/status`  
**Rate Limit**: 60/min  
**Authentication**: Required (Administrator role)

**PowerShell Command**:
```powershell
$headers = @{
    Authorization = "Bearer $adminToken"
}

$body = @{
    is_active = $false
} | ConvertTo-Json

Invoke-RestMethod -Uri "http://127.0.0.1:8000/api/v1/admin/users/{user-id}/status" `
    -Method PUT `
    -Headers $headers `
    -Body $body `
    -ContentType "application/json"
```

**Expected Response** (200 OK):
```json
{
  "success": true,
  "message": "User status updated successfully.",
  "data": {
    "user": {
      "id": "uuid-here",
      "first_name": "John",
      "last_name": "Doe",
      "full_name": "John Doe",
      "email": "john.doe@example.com",
      "phone": "+1234567890",
      "is_active": false,
      "role": {
        "id": "uuid-here",
        "name": "guest",
        "description": "Regular hotel guest with booking privileges"
      },
      "created_at": "2026-01-06T14:51:00+00:00"
    }
  },
  "meta": {
    "timestamp": "2026-01-06T14:51:00+00:00"
  }
}
```

---

### 16. Update User Role (Admin Only)
**Endpoint**: `PUT /admin/users/{id}/role`  
**Rate Limit**: 60/min  
**Authentication**: Required (Administrator role)

**PowerShell Command**:
```powershell
$headers = @{
    Authorization = "Bearer $adminToken"
}

$body = @{
    role_name = "staff"
} | ConvertTo-Json

Invoke-RestMethod -Uri "http://127.0.0.1:8000/api/v1/admin/users/{user-id}/role" `
    -Method PUT `
    -Headers $headers `
    -Body $body `
    -ContentType "application/json"
```

**Expected Response** (200 OK):
```json
{
  "success": true,
  "message": "User role updated successfully.",
  "data": {
    "user": {
      "id": "uuid-here",
      "first_name": "John",
      "last_name": "Doe",
      "full_name": "John Doe",
      "email": "john.doe@example.com",
      "phone": "+1234567890",
      "is_active": true,
      "role": {
        "id": "uuid-here",
        "name": "staff",
        "description": "Hotel staff member with operational access"
      },
      "created_at": "2026-01-06T14:51:00+00:00"
    }
  },
  "meta": {
    "timestamp": "2026-01-06T14:51:00+00:00"
  }
}
```

---

### 17. Delete User (Admin Only)
**Endpoint**: `DELETE /admin/users/{id}`  
**Rate Limit**: 60/min  
**Authentication**: Required (Administrator role)

**PowerShell Command**:
```powershell
$headers = @{
    Authorization = "Bearer $adminToken"
}

Invoke-RestMethod -Uri "http://127.0.0.1:8000/api/v1/admin/users/{user-id}" `
    -Method DELETE `
    -Headers $headers
```

**Expected Response** (200 OK):
```json
{
  "success": true,
  "message": "User deleted successfully.",
  "data": null,
  "meta": {
    "timestamp": "2026-01-06T14:51:00+00:00"
  }
}
```

---

## Error Responses

### Validation Error (422)
```json
{
  "success": false,
  "error": {
    "code": "VALIDATION_ERROR",
    "message": "The given data was invalid",
    "details": {
      "email": ["The email field is required."],
      "password": ["The password field must be at least 8 characters."]
    }
  },
  "meta": {
    "timestamp": "2026-01-06T14:51:00+00:00"
  }
}
```

### Unauthenticated Error (401)
```json
{
  "success": false,
  "error": {
    "code": "UNAUTHENTICATED",
    "message": "Unauthenticated. Please login to continue.",
    "details": null
  },
  "meta": {
    "timestamp": "2026-01-06T14:51:00+00:00"
  }
}
```

### Unauthorized Error (403)
```json
{
  "success": false,
  "error": {
    "code": "UNAUTHORIZED",
    "message": "You do not have permission to perform this action.",
    "details": null
  },
  "meta": {
    "timestamp": "2026-01-06T14:51:00+00:00"
  }
}
```

### Not Found Error (404)
```json
{
  "success": false,
  "error": {
    "code": "RESOURCE_NOT_FOUND",
    "message": "User not found",
    "details": null
  },
  "meta": {
    "timestamp": "2026-01-06T14:51:00+00:00"
  }
}
```

### Rate Limit Error (429)
```json
{
  "success": false,
  "error": {
    "code": "RATE_LIMIT_EXCEEDED",
    "message": "Too many requests. Please try again later.",
    "details": null
  },
  "meta": {
    "timestamp": "2026-01-06T14:51:00+00:00"
  }
}
```

### Server Error (500)
```json
{
  "success": false,
  "error": {
    "code": "INTERNAL_SERVER_ERROR",
    "message": "An unexpected error occurred. Please try again later.",
    "details": null
  },
  "meta": {
    "timestamp": "2026-01-06T14:51:00+00:00"
  }
}
```

---

## Complete Testing Script

Save this as `test-api.ps1` and run with PowerShell:

```powershell
# TapHotel API Testing Script
$baseUrl = "http://127.0.0.1:8000/api/v1"

Write-Host "=== TapHotel API Testing ===" -ForegroundColor Cyan

# 1. Health Check
Write-Host "`n1. Testing Health Check..." -ForegroundColor Yellow
try {
    $health = Invoke-RestMethod -Uri "$baseUrl/health" -Method GET
    Write-Host "✓ Health Check: $($health.status)" -ForegroundColor Green
} catch {
    Write-Host "✗ Health Check Failed: $_" -ForegroundColor Red
}

# 2. Register User
Write-Host "`n2. Testing User Registration..." -ForegroundColor Yellow
$registerBody = @{
    first_name = "Test"
    last_name = "User"
    email = "test$(Get-Random -Maximum 10000)@example.com"
    password = "SecurePass123!"
    password_confirmation = "SecurePass123!"
    phone = "+1234567890"
} | ConvertTo-Json

try {
    $registerResponse = Invoke-RestMethod -Uri "$baseUrl/auth/register" `
        -Method POST `
        -Body $registerBody `
        -ContentType "application/json"
    
    $token = $registerResponse.data.token
    $userId = $registerResponse.data.user.id
    $userEmail = $registerResponse.data.user.email
    
    Write-Host "✓ Registration Successful" -ForegroundColor Green
    Write-Host "  User ID: $userId" -ForegroundColor Gray
    Write-Host "  Email: $userEmail" -ForegroundColor Gray
    Write-Host "  Token: $($token.Substring(0, 20))..." -ForegroundColor Gray
} catch {
    Write-Host "✗ Registration Failed: $_" -ForegroundColor Red
    exit
}

# 3. Login
Write-Host "`n3. Testing Login..." -ForegroundColor Yellow
$loginBody = @{
    email = $userEmail
    password = "SecurePass123!"
} | ConvertTo-Json

try {
    $loginResponse = Invoke-RestMethod -Uri "$baseUrl/auth/login" `
        -Method POST `
        -Body $loginBody `
        -ContentType "application/json"
    
    $token = $loginResponse.data.token
    Write-Host "✓ Login Successful" -ForegroundColor Green
} catch {
    Write-Host "✗ Login Failed: $_" -ForegroundColor Red
}

# 4. Get Current User
Write-Host "`n4. Testing Get Current User..." -ForegroundColor Yellow
$headers = @{
    Authorization = "Bearer $token"
}

try {
    $userResponse = Invoke-RestMethod -Uri "$baseUrl/auth/user" `
        -Method GET `
        -Headers $headers
    
    Write-Host "✓ User Retrieved: $($userResponse.data.user.full_name)" -ForegroundColor Green
} catch {
    Write-Host "✗ Get User Failed: $_" -ForegroundColor Red
}

# 5. Update Profile
Write-Host "`n5. Testing Update Profile..." -ForegroundColor Yellow
$updateBody = @{
    first_name = "Updated"
    last_name = "Name"
    phone = "+1987654321"
} | ConvertTo-Json

try {
    $updateResponse = Invoke-RestMethod -Uri "$baseUrl/auth/profile" `
        -Method PUT `
        -Headers $headers `
        -Body $updateBody `
        -ContentType "application/json"
    
    Write-Host "✓ Profile Updated: $($updateResponse.data.user.full_name)" -ForegroundColor Green
} catch {
    Write-Host "✗ Profile Update Failed: $_" -ForegroundColor Red
}

# 6. Change Password
Write-Host "`n6. Testing Change Password..." -ForegroundColor Yellow
$passwordBody = @{
    current_password = "SecurePass123!"
    new_password = "NewSecurePass456!"
    new_password_confirmation = "NewSecurePass456!"
} | ConvertTo-Json

try {
    Invoke-RestMethod -Uri "$baseUrl/auth/change-password" `
        -Method POST `
        -Headers $headers `
        -Body $passwordBody `
        -ContentType "application/json" | Out-Null
    
    Write-Host "✓ Password Changed Successfully" -ForegroundColor Green
} catch {
    Write-Host "✗ Password Change Failed: $_" -ForegroundColor Red
}

# 7. Refresh Token
Write-Host "`n7. Testing Refresh Token..." -ForegroundColor Yellow
try {
    $refreshResponse = Invoke-RestMethod -Uri "$baseUrl/auth/refresh-token" `
        -Method POST `
        -Headers $headers
    
    $newToken = $refreshResponse.data.token
    Write-Host "✓ Token Refreshed" -ForegroundColor Green
    Write-Host "  New Token: $($newToken.Substring(0, 20))..." -ForegroundColor Gray
    
    # Update headers with new token
    $headers.Authorization = "Bearer $newToken"
} catch {
    Write-Host "✗ Token Refresh Failed: $_" -ForegroundColor Red
}

# 8. Logout
Write-Host "`n8. Testing Logout..." -ForegroundColor Yellow
try {
    Invoke-RestMethod -Uri "$baseUrl/auth/logout" `
        -Method POST `
        -Headers $headers | Out-Null
    
    Write-Host "✓ Logout Successful" -ForegroundColor Green
} catch {
    Write-Host "✗ Logout Failed: $_" -ForegroundColor Red
}

# 9. Test Invalid Login
Write-Host "`n9. Testing Invalid Credentials..." -ForegroundColor Yellow
$invalidBody = @{
    email = $userEmail
    password = "WrongPassword!"
} | ConvertTo-Json

try {
    Invoke-RestMethod -Uri "$baseUrl/auth/login" `
        -Method POST `
        -Body $invalidBody `
        -ContentType "application/json" | Out-Null
    
    Write-Host "✗ Should have failed with invalid credentials" -ForegroundColor Red
} catch {
    Write-Host "✓ Invalid credentials rejected correctly" -ForegroundColor Green
}

Write-Host "`n=== Testing Complete ===" -ForegroundColor Cyan
```

---

## Notes

1. **Email Verification**: In local development, emails are logged to `storage/logs/laravel.log` since `MAIL_MAILER=log`

2. **Admin Access**: To create an admin user, manually update a user's role_id in the database to the administrator role UUID

3. **Token Storage**: Store the access token securely in your frontend application (e.g., HttpOnly cookies or secure storage)

4. **CORS**: Update `CORS_ALLOWED_ORIGINS` in `.env` with your frontend URL

5. **Production**: Before deploying to production:
   - Set `APP_DEBUG=false`
   - Configure proper mail driver
   - Update `CORS_ALLOWED_ORIGINS` with production domain
   - Enable HTTPS
   - Review rate limiting settings

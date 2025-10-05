# SpotNet API Authentication System

## Overview
The SpotNet API uses Laravel Sanctum for token-based authentication with phone + PIN authentication for operators.

## Authentication Flow

### 1. Login
**Endpoint:** `POST /api/v1/auth/login`

**Request Body:**
```json
{
    "phone": "admin",
    "pin": "1234"
}
```

**Response:**
```json
{
    "success": true,
    "message": "Login successful",
    "data": {
        "operator": {
            "id": "uuid",
            "name": "System Administrator",
            "phone": "admin",
            "email": "admin@spotnet.local",
            "circle_id": "uuid",
            "circle_name": "INNER",
            "premium": true,
            "verified_key": "approved",
            "roles": ["ADMIN"]
        },
        "token": "1|token...",
        "token_type": "Bearer"
    }
}
```

### 2. Get Current User
**Endpoint:** `GET /api/v1/auth/me`
**Headers:** `Authorization: Bearer {token}`

### 3. Logout
**Endpoint:** `POST /api/v1/auth/logout`
**Headers:** `Authorization: Bearer {token}`

### 4. Logout All Devices
**Endpoint:** `POST /api/v1/auth/logout-all`
**Headers:** `Authorization: Bearer {token}`

### 5. Change PIN
**Endpoint:** `POST /api/v1/auth/change-pin`
**Headers:** `Authorization: Bearer {token}`

**Request Body:**
```json
{
    "current_pin": "1234",
    "new_pin": "5678",
    "new_pin_confirmation": "5678"
}
```

### 6. Refresh Token
**Endpoint:** `POST /api/v1/auth/refresh`
**Headers:** `Authorization: Bearer {token}`

## Roles and Permissions

### Roles
- **ADMIN**: Full system access
- **INNER_OPERATOR**: Inner circle operators (employees)
- **OUTER_OPERATOR**: Outer circle operators (partners)
- **AUDITOR**: Read-only access for auditing

### Permissions
The system includes granular permissions for:
- Device management
- Operator management
- Voucher management
- Session management
- Payment management
- Circle management
- Settings management
- Reports and auditing

## Route Protection

### Admin Routes
```php
Route::middleware(['auth:sanctum', 'role:ADMIN'])->prefix('admin')->group(function () {
    // Admin-only routes
});
```

### Operator Routes
```php
Route::middleware(['auth:sanctum', 'role:INNER_OPERATOR|OUTER_OPERATOR'])->prefix('operator')->group(function () {
    // Operator routes (both inner and outer)
});
```

### Auditor Routes
```php
Route::middleware(['auth:sanctum', 'role:AUDITOR'])->prefix('audit')->group(function () {
    // Auditor routes
});
```

## Rate Limiting

- **Login endpoint**: 5 attempts per minute
- **Change PIN endpoint**: 3 attempts per minute
- **Other auth endpoints**: Standard API rate limiting

## Security Features

1. **PIN Hashing**: PINs are stored as bcrypt hashes
2. **Token Expiration**: Tokens can be configured to expire
3. **Rate Limiting**: Prevents brute force attacks
4. **Role-based Access**: Granular permission system
5. **Account Verification**: Operators must be approved to access system

## Default Admin Account

**Phone:** `admin`
**PIN:** `1234`
**Role:** `ADMIN`
**Circle:** `INNER`

⚠️ **Important:** Change the default PIN immediately after setup!

## Database Changes

The system modifies the following tables to support UUIDs:
- `personal_access_tokens` - for Sanctum token storage
- `model_has_roles` - for Spatie role assignments
- `model_has_permissions` - for Spatie permission assignments

## Testing

Use the following to test the authentication system:

```bash
# Login
curl -X POST http://localhost:8000/api/v1/auth/login \
  -H "Content-Type: application/json" \
  -d '{"phone": "admin", "pin": "1234"}'

# Get current user (replace {token} with actual token)
curl -X GET http://localhost:8000/api/v1/auth/me \
  -H "Authorization: Bearer {token}"

# Logout
curl -X POST http://localhost:8000/api/v1/auth/logout \
  -H "Authorization: Bearer {token}"
```

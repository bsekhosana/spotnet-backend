# SpotNet API Endpoints Documentation

## Base URL
```
http://localhost:8000/api/v1
```

## Authentication
All protected endpoints require a Bearer token in the Authorization header:
```
Authorization: Bearer {token}
```

## Endpoints Overview

### 🔐 Authentication Endpoints

#### Login
- **POST** `/auth/login`
- **Rate Limit:** 5 attempts per minute
- **Body:**
  ```json
  {
    "phone": "admin",
    "pin": "1234"
  }
  ```
- **Response:** Returns operator profile, assigned devices, and auth token

#### Get Current User
- **GET** `/auth/me`
- **Auth Required:** Yes
- **Response:** Current operator details with permissions

#### Logout
- **POST** `/auth/logout`
- **Auth Required:** Yes

#### Logout All Devices
- **POST** `/auth/logout-all`
- **Auth Required:** Yes

#### Change PIN
- **POST** `/auth/change-pin`
- **Auth Required:** Yes
- **Rate Limit:** 3 attempts per minute

#### Refresh Token
- **POST** `/auth/refresh`
- **Auth Required:** Yes

### 📱 Device Management (Operator Routes)

#### Register Device
- **POST** `/operator/devices/register`
- **Auth Required:** Yes (Operator)
- **Body:**
  ```json
  {
    "imei": "123456789012345",
    "device_type_code": "PHONE",
    "make": "Samsung",
    "model": "Galaxy S21",
    "android_version": "11",
    "sim_carrier": "MTN",
    "iccid": "12345678901234567890",
    "msisdn": "1234567890",
    "app_version": "1.0.0",
    "circle_id": "uuid",
    "operator_id": "uuid"
  }
  ```
- **Response:** Device details, policy, and device token

#### Device Handshake
- **POST** `/operator/devices/handshake`
- **Auth Required:** Yes (Operator)
- **Body:**
  ```json
  {
    "device_id": "uuid",
    "capabilities": {
      "wifi": true,
      "bluetooth": true,
      "gps": true,
      "camera": true,
      "storage_gb": 128,
      "ram_gb": 8
    },
    "health": {
      "battery_percent": 85,
      "temperature_c": 25,
      "storage_free_mb": 50000,
      "net_type": "4G",
      "signal_dbm": -80
    }
  }
  ```

### 💓 Device Heartbeat
- **POST** `/device/heartbeat`
- **Auth Required:** Yes (Device Token)
- **Body:**
  ```json
  {
    "battery_percent": 85,
    "temperature_c": 25,
    "net_type": "4G",
    "signal_dbm": -80,
    "storage_free_mb": 50000,
    "lat": -26.2041,
    "lng": 28.0473,
    "app_version": "1.0.0"
  }
  ```

### 📋 Plans & Vouchers (Operator Routes)

#### Get Available Plans
- **GET** `/operator/plans`
- **Auth Required:** Yes (Operator)
- **Response:** Plans filtered by operator's circle scope with premium overrides

#### Issue Voucher
- **POST** `/operator/vouchers/issue`
- **Auth Required:** Yes (Operator)
- **Body:**
  ```json
  {
    "plan_id": "uuid",
    "payment_method_key": "CASH",
    "amount_cents": 1000,
    "device_id": "uuid"
  }
  ```

#### Activate Voucher
- **POST** `/operator/vouchers/activate`
- **Auth Required:** Yes (Operator)
- **Body:**
  ```json
  {
    "code": "ABC12345",
    "device_id": "uuid",
    "client_mac_suffix": "A1B2C3",
    "client_name": "John Doe"
  }
  ```

#### End Voucher Session
- **POST** `/operator/vouchers/end`
- **Auth Required:** Yes (Operator)
- **Body:**
  ```json
  {
    "code": "ABC12345",
    "end_reason_key": "operator"
  }
  ```

### 📊 Sessions (Operator Routes)

#### Get Active Sessions
- **GET** `/operator/sessions/active`
- **Auth Required:** Yes (Device Token)
- **Response:** List of active sessions for the device

#### Get Session History
- **GET** `/operator/sessions/history`
- **Auth Required:** Yes (Device Token)
- **Response:** Paginated session history

#### Get Session Details
- **GET** `/operator/sessions/{id}`
- **Auth Required:** Yes (Device Token)
- **Response:** Detailed session information with feedback

### 💰 Payments (OUTER Operators Only)

#### Create Deposit
- **POST** `/operator/payments/deposit`
- **Auth Required:** Yes (OUTER_OPERATOR)
- **Body:**
  ```json
  {
    "method_key": "SENDCASH",
    "amount_cents": 10000,
    "ref": "PAY123456",
    "receipt": "file_upload"
  }
  ```

#### Payment History
- **GET** `/operator/payments/history`
- **Auth Required:** Yes (OUTER_OPERATOR)
- **Response:** Paginated payment history

#### Payment Balance
- **GET** `/operator/payments/balance`
- **Auth Required:** Yes (OUTER_OPERATOR)
- **Response:** Available balance, pending amounts, usage stats

### 📝 Feedback (Public Routes)

#### Get Feedback Categories
- **GET** `/public/feedback/categories`
- **Auth Required:** No
- **Response:** Available feedback categories

#### Submit Feedback
- **POST** `/public/feedback`
- **Auth Required:** No
- **Body:**
  ```json
  {
    "session_id": "uuid",
    "rating": 5,
    "category_id": 1,
    "message": "Great service!",
    "contact_phone": "1234567890",
    "private_to_admin": false
  }
  ```

### ⭐ Reviews (Public Routes)

#### Get Operator Reviews
- **GET** `/public/reviews/operator/{operatorId}`
- **Auth Required:** No (if public reviews enabled)
- **Response:** Paginated reviews with average rating

### 🚀 Onboarding (Public Routes)

#### Start Onboarding
- **POST** `/public/onboarding/start`
- **Auth Required:** No
- **Body:**
  ```json
  {
    "name": "John Doe",
    "phone": "1234567890",
    "email": "john@example.com",
    "circle": "OUTER"
  }
  ```

#### Upload Proof Documents
- **POST** `/public/onboarding/upload-proofs`
- **Auth Required:** No
- **Body:** Multipart form with files
  - `selfie`: Image file (JPEG/PNG, max 5MB)
  - `sim_proof`: Document file (JPEG/PNG/PDF, max 5MB)
  - `data_contract`: Document file (JPEG/PNG/PDF, max 5MB)

#### Check Onboarding Status
- **GET** `/public/onboarding/status?phone=1234567890`
- **Auth Required:** No
- **Response:** Current onboarding status and next steps

### 🔧 Admin Routes (ADMIN Role Required)

#### System Settings Management
- **GET** `/admin/system-settings` - List all settings
- **POST** `/admin/system-settings` - Create new setting
- **GET** `/admin/system-settings/{id}` - Get specific setting
- **PUT** `/admin/system-settings/{id}` - Update setting
- **DELETE** `/admin/system-settings/{id}` - Delete setting

#### Lookup Values Management
- **GET** `/admin/lookup-values` - List lookup values
- **POST** `/admin/lookup-values` - Create lookup value
- **GET** `/admin/lookup-values/{id}` - Get specific lookup value
- **PUT** `/admin/lookup-values/{id}` - Update lookup value
- **DELETE** `/admin/lookup-values/{id}` - Delete lookup value

#### Circles Management
- **GET** `/admin/circles` - List circles
- **POST** `/admin/circles` - Create circle
- **GET** `/admin/circles/{id}` - Get specific circle
- **PUT** `/admin/circles/{id}` - Update circle
- **DELETE** `/admin/circles/{id}` - Delete circle

#### Device Types Management
- **GET** `/admin/device-types` - List device types
- **POST** `/admin/device-types` - Create device type
- **GET** `/admin/device-types/{id}` - Get specific device type
- **PUT** `/admin/device-types/{id}` - Update device type
- **DELETE** `/admin/device-types/{id}` - Delete device type

#### Feedback Categories Management
- **GET** `/admin/feedback-categories` - List feedback categories
- **POST** `/admin/feedback-categories` - Create feedback category
- **GET** `/admin/feedback-categories/{id}` - Get specific feedback category
- **PUT** `/admin/feedback-categories/{id}` - Update feedback category
- **DELETE** `/admin/feedback-categories/{id}` - Delete feedback category

#### Revenue Profiles Management
- **GET** `/admin/revenue-profiles` - List revenue profiles
- **POST** `/admin/revenue-profiles` - Create revenue profile
- **GET** `/admin/revenue-profiles/{id}` - Get specific revenue profile
- **PUT** `/admin/revenue-profiles/{id}` - Update revenue profile
- **DELETE** `/admin/revenue-profiles/{id}` - Delete revenue profile

#### Payment Approvals
- **GET** `/admin/payments` - List pending payments
- **GET** `/admin/payments/{id}` - Get payment details
- **PUT** `/admin/payments/{id}` - Approve/reject payment

#### Onboarding Approvals
- **GET** `/admin/onboarding` - List pending onboarding submissions
- **GET** `/admin/onboarding/{id}` - Get onboarding submission details
- **PUT** `/admin/onboarding/{id}` - Approve/reject onboarding

## Error Responses

All endpoints return consistent error responses:

```json
{
  "success": false,
  "message": "Error description",
  "errors": {
    "field": ["Validation error message"]
  }
}
```

## Success Responses

All endpoints return consistent success responses:

```json
{
  "success": true,
  "message": "Success message",
  "data": {
    // Response data
  }
}
```

## Rate Limiting

- Login: 5 attempts per minute
- PIN Change: 3 attempts per minute
- Other endpoints: Standard API rate limiting

## File Uploads

File uploads are supported for:
- Onboarding documents (max 5MB each)
- Payment receipts (max 5MB)
- Supported formats: JPEG, PNG, PDF

## Authentication Tokens

- **Operator Tokens**: For API access by operators
- **Device Tokens**: For device-specific operations (heartbeat, sessions)
- **Admin Tokens**: For administrative operations

All tokens are managed through Laravel Sanctum and can be revoked individually or all at once.

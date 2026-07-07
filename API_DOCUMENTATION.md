# EX-SGHS API Documentation (v1)

**Base URL:** `https://ex-students-sghs.org/api/v1`

**Authentication:** Bearer Token (Sanctum) — Login/OTP verify করার পর যে token পাবে সেটি `Authorization: Bearer {token}` header এ পাঠাতে হবে।

---

## Authentication

### 1. Send OTP
Phone নম্বর দিলে 6-digit OTP SMS এ যাবে।

```
POST /send-otp
```

**Body:**
```json
{
  "PhoneNumber": "01XXXXXXXXX"
}
```

**Response (200):**
```json
{
  "success": true,
  "message": "OTP sent to your phone number.",
  "expires_in": 300
}
```

**Errors:**
- `404` — Phone number not found
- `403` — Registration not complete (status != 1)
- `503` — SMS service disabled

---

### 2. Verify OTP & Login
OTP দিয়ে verify করলে login হয়ে যাবে এবং token পাবে।

```
POST /verify-otp
```

**Body:**
```json
{
  "PhoneNumber": "01XXXXXXXXX",
  "otp": "123456"
}
```

**Response (200):**
```json
{
  "success": true,
  "message": "Login successful",
  "token": "1|abcdef123456...",
  "user": {
    "id": 1,
    "UserId": "EXSGHS2023101",
    "FullName": "John Doe",
    "Batch": 2023,
    "shift": "Morning",
    "PhoneNumber": "01XXXXXXXXX",
    "Email": "john@example.com",
    "Profession": "Engineer",
    "ProfessionDetails": "Software Engineer",
    "BloodGroup": "O+",
    "DoB": "1990-01-01",
    "PresentAddress": "Dhaka",
    "ParmanentAddress": "Khulna",
    "Product": "ID Card",
    "Size": "n/a",
    "Amount": 100,
    "AmountExt": 0,
    "br_status": 0,
    "status": 1,
    "photo_url": "https://ex-students-sghs.org/Uploads/01XXXXXXXXX.jpg",
    "created_at": "2023-01-01T00:00:00.000000Z"
  }
}
```

**Errors:**
- `401` — Invalid or expired OTP
- `404` — Account not found

---

### 3. Login with Password
Password দিয়ে সরাসরি login।

```
POST /login
```

**Body:**
```json
{
  "PhoneNumber": "01XXXXXXXXX",
  "password": "yourpassword"
}
```

**Response:** Same as verify-otp (200) with token + user.

**Errors:**
- `404` — Phone not found
- `401` — Incorrect password
- `403` — Registration not complete

---

### 4. Register (New Member)
নতুন সদস্য রেজিস্ট্রেশন (payment এর আগে)।

```
POST /register
```

**Body (multipart/form-data):**
| Field | Type | Required | Description |
|-------|------|----------|-------------|
| FullName | string | Yes | Full name (min 2, max 200) |
| Batch | integer | Yes | Batch year |
| shift | string | Yes | Shift (Morning/Day/Evening) |
| PhoneNumber | string | Yes | 11-digit phone (min 11) |
| Email | email | Yes | Email address |
| Profession | string | Yes | Profession |
| ProfessionDetails | string | Yes | Max 250 |
| BloodGroup | string | Yes | Blood group |
| DoB | date | Yes | Date of birth (YYYY-MM-DD) |
| PresentAddress | string | Yes | Present address |
| ParmanentAddress | string | Yes | Permanent address |
| Amount | numeric | Yes | Registration fee amount |
| photo | file | No | Profile photo (jpg/jpeg/png, max 4MB) |

**Response (200):**
```json
{
  "success": true,
  "message": "Registration submitted. Please complete the payment to activate your membership.",
  "student_id": 123,
  "amount": 100,
  "payment_required": true
}
```

---

### 5. Forgot Password
Password SMS এ পাঠায়।

```
POST /forgot-password
```

**Body:**
```json
{
  "PhoneNumber": "01XXXXXXXXX"
}
```

**Response (200):**
```json
{
  "success": true,
  "message": "Password sent to your phone via SMS!"
}
```

---

### 6. Logout
Current token revoke করে।

```
POST /logout
Headers: Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "success": true,
  "message": "Logged out successfully"
}
```

---

### 7. Get Current User

```
GET /me
Headers: Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "success": true,
  "user": { ... }
}
```

---

## Profile

### 8. View Profile

```
GET /profile
Headers: Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "success": true,
  "user": { ... }
}
```

---

### 9. Update Profile

```
POST /profile/update
Headers: Authorization: Bearer {token}
Content-Type: multipart/form-data
```

**Body (all fields optional — send only what you want to update):**
| Field | Type | Required |
|-------|------|----------|
| FullName | string | No |
| Profession | string | No |
| ProfessionDetails | string | No |
| BloodGroup | string | No |
| DoB | date | No |
| PresentAddress | string | No |
| ParmanentAddress | string | No |
| Email | email | No |
| photo | file | No |

**Response (200):**
```json
{
  "success": true,
  "message": "Profile updated successfully",
  "user": { ... }
}
```

---

### 10. Dashboard
Stats, payment history, ID card URL একসাথে।

```
GET /dashboard
Headers: Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "success": true,
  "stats": {
    "total_donations": 5000,
    "total_events": 3,
    "total_payments": 5,
    "member_id": "EXSGHS2023101",
    "batch": 2023,
    "br_status": 0
  },
  "payment_history": [
    {
      "type": "registration",
      "title": "Registration Fee",
      "amount": 100,
      "date": "2023-01-01T00:00:00.000000Z",
      "status": "paid"
    },
    {
      "type": "event",
      "title": "Iftar Party 2026",
      "amount": 500,
      "date": "2026-03-01T00:00:00.000000Z",
      "status": "paid",
      "donation_amount": 200,
      "token": "IFTAR-ABC123"
    }
  ],
  "id_card_url": "https://ex-students-sghs.org/idcard/2023/EXSGHS2023101.jpg"
}
```

---

### 11. Get ID Card

```
GET /id-card
Headers: Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "success": true,
  "id_card_url": "https://ex-students-sghs.org/idcard/2023/EXSGHS2023101.jpg"
}
```

**Errors:**
- `404` — ID card not found

---

## Events

### 12. List Events

```
GET /events?category=1&page=1
Headers: Authorization: Bearer {token}
```

**Query Params:**
| Param | Type | Default | Description |
|-------|------|---------|-------------|
| category | int | - | 1=Event, 2=General |
| page | int | 1 | Pagination page |

**Response (200):**
```json
{
  "success": true,
  "events": {
    "data": [
      {
        "id": 1,
        "title": "Iftar Party 2026",
        "category": 1,
        "place": "Dhaka",
        "from_date": "2026-03-15",
        "from_time": "18:00",
        "to_date": "2026-03-15",
        "to_time": "20:00",
        "image_url": "https://ex-students-sghs.org/storage/event/abc.jpg",
        "registration_fee": 500,
        "is_payment_required": true,
        "guest_enabled": true,
        "guest_fee": 300,
        "max_guests": 5,
        "donation_enabled": true,
        "donation_title": "Donation for Iftar",
        "total_view": 150,
        "total_like": 30,
        "is_active": true
      }
    ],
    "current_page": 1,
    "last_page": 3,
    "per_page": 10,
    "total": 25
  }
}
```

---

### 13. Event Details

```
GET /events/{id}
Headers: Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "success": true,
  "event": {
    "id": 1,
    "title": "Iftar Party 2026",
    "description": "Join us for...",
    "guest_label": "Family Members",
    "fields": [
      {
        "id": 1,
        "label": "T-Shirt Size",
        "type": "select",
        "options": ["M", "L", "XL", "XXL"],
        "placeholder": "Select size",
        "is_required": true,
        "sort_order": 0
      }
    ]
  }
}
```

---

### 14. Register for Event

```
POST /events/{id}/register
Headers: Authorization: Bearer {token}
```

**Body:**
```json
{
  "guest_count": 2,
  "donation_amount": 500,
  "remark": "Looking forward to it",
  "custom_fields": {
    "1": "XL",
    "2": "Vegetarian"
  }
}
```

**Response — Free Event (200):**
```json
{
  "success": true,
  "message": "Registration successful!",
  "registration": {
    "id": 45,
    "token": "IFTAR-ABC123",
    "payment_status": "free"
  }
}
```

**Response — Paid Event (200):**
```json
{
  "success": true,
  "message": "Registration created. Please complete the payment.",
  "registration": {
    "id": 45,
    "token": "IFTAR-ABC123",
    "payment_status": "pending",
    "total_amount": 1300
  },
  "payment_required": true,
  "payment_info": {
    "amount": 1300,
    "customer_name": "John Doe",
    "customer_phone": "01XXXXXXXXX",
    "customer_email": "john@example.com",
    "order_id": "EXSGHS2023101",
    "event_id": 1,
    "event_title": "Iftar Party 2026"
  }
}
```

**Errors:**
- `409` — Already registered

---

### 15. Add Guests to Existing Registration

```
POST /events/{id}/add-guests
Headers: Authorization: Bearer {token}
```

**Body:**
```json
{
  "additional_guests": 2
}
```

**Response (200):**
```json
{
  "success": true,
  "message": "Added 2 guest(s). Please complete payment.",
  "registration": {
    "id": 45,
    "token": "IFTAR-ABC123",
    "guest_count": 4,
    "total_amount": 1900,
    "additional_amount": 600
  },
  "payment_required": true,
  "payment_info": { ... }
}
```

---

### 16. My Event Registrations

```
GET /my-registrations
Headers: Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "success": true,
  "registrations": [
    {
      "id": 45,
      "event_id": 1,
      "event_title": "Iftar Party 2026",
      "event_image": "https://...",
      "token": "IFTAR-ABC123",
      "guest_count": 2,
      "teacher_count": 0,
      "total_amount": 1300,
      "donation_amount": 500,
      "payment_status": "paid",
      "remark": "Looking forward",
      "created_at": "2026-03-01T..."
    }
  ]
}
```

---

## Batchmates

### 17. Search Members

```
GET /batchmates/search?batch=2023&name=John&phone=01&page=1
Headers: Authorization: Bearer {token}
```

**Query Params (all optional):**
| Param | Type | Description |
|-------|------|-------------|
| batch | int | Batch year |
| name | string | Name search (LIKE) |
| phone | string | Phone search (LIKE) |
| per_page | int | Items per page (default 20, max 100) |

**Response (200):**
```json
{
  "success": true,
  "members": {
    "data": [
      {
        "id": 1,
        "UserId": "EXSGHS2023101",
        "FullName": "John Doe",
        "Batch": 2023,
        "shift": "Morning",
        "photo_url": "https://...",
        "is_me": false
      }
    ],
    "current_page": 1,
    "last_page": 5,
    "per_page": 20,
    "total": 100
  }
}
```

---

### 18. My Batch Members

```
GET /batchmates/my-batch
Headers: Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "success": true,
  "batch": 2023,
  "members": [ { ... }, { ... } ]
}
```

---

### 19. List All Batches

```
GET /batchmates/batches
Headers: Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "success": true,
  "batches": [1995, 1996, 1997, ...]
}
```

---

### 20. Member Detail

```
GET /batchmates/{id}
Headers: Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "success": true,
  "member": {
    "id": 1,
    "UserId": "EXSGHS2023101",
    "FullName": "John Doe",
    "Batch": 2023,
    "shift": "Morning",
    "photo_url": "https://...",
    "is_me": false,
    "Profession": "Engineer",
    "ProfessionDetails": "Software Engineer",
    "BloodGroup": "O+",
    "DoB": "1990-01-01",
    "PresentAddress": "Dhaka",
    "ParmanentAddress": "Khulna",
    "PhoneNumber": "01XXXXXXXXX",
    "Email": "john@example.com"
  }
}
```

---

## Donations

### 21. Donation History

```
GET /donations?page=1
Headers: Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "success": true,
  "donations": {
    "data": [
      {
        "id": 1,
        "name": "John Doe",
        "category": "General",
        "purpose": "Reunion Fund",
        "donation_amount": 5000,
        "payment_status": 1,
        "payment_method": "bKash",
        "remarks": "Happy to contribute",
        "created_at": "2026-01-01T..."
      }
    ],
    "current_page": 1,
    "last_page": 2,
    "per_page": 15,
    "total": 20
  }
}
```

---

### 22. Create Donation

```
POST /donations
Headers: Authorization: Bearer {token}
```

**Body:**
```json
{
  "category": "General",
  "purpose": "Reunion Fund",
  "donation_amount": 1000,
  "remarks": "Optional note"
}
```

**Response (200):**
```json
{
  "success": true,
  "message": "Donation request created. Please complete the payment.",
  "donation": {
    "id": 21,
    "amount": 1000
  },
  "payment_required": true,
  "payment_info": {
    "amount": 1000,
    "customer_name": "John Doe",
    "customer_phone": "01XXXXXXXXX",
    "customer_email": "john@example.com",
    "order_id": "EXSGHS2023101"
  }
}
```

---

## Chat (Member Messaging)

### 23. Conversations List

```
GET /chat/conversations
Headers: Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "success": true,
  "conversations": [
    {
      "user": {
        "id": 5,
        "FullName": "Jane Doe",
        "Batch": 2023,
        "photo_url": "https://..."
      },
      "last_message": {
        "message": "Hello!",
        "created_at": "2026-07-07T...",
        "sender_id": 5
      },
      "unread_count": 2
    }
  ]
}
```

---

### 24. Messages with a User

```
GET /chat/messages/{userId}
Headers: Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "success": true,
  "other_user": {
    "id": 5,
    "FullName": "Jane Doe",
    "Batch": 2023,
    "photo_url": "https://..."
  },
  "messages": [
    {
      "id": 1,
      "sender_id": 1,
      "receiver_id": 5,
      "message": "Hello!",
      "is_read": true,
      "read_at": "2026-07-07T...",
      "created_at": "2026-07-07T...",
      "updated_at": "2026-07-07T..."
    }
  ]
}
```

> **Note:** এই endpoint টা call করলে সব unread messages স্বয়ংক্রিয়ভাবে read হয়ে যায়।

---

### 25. Send Message

```
POST /chat/send
Headers: Authorization: Bearer {token}
```

**Body:**
```json
{
  "receiver_id": 5,
  "message": "Hi, how are you?"
}
```

**Response (200):**
```json
{
  "success": true,
  "message": "Message sent",
  "data": {
    "id": 10,
    "sender_id": 1,
    "receiver_id": 5,
    "message": "Hi, how are you?",
    "is_read": false,
    "read_at": null,
    "created_at": "2026-07-07T...",
    "updated_at": "2026-07-07T..."
  }
}
```

**Errors:**
- `404` — Receiver not found
- `400` — Cannot send to yourself

---

### 26. Unread Count

```
GET /chat/unread-count
Headers: Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "success": true,
  "unread_count": 5
}
```

---

## Misc (Public, No Auth Required)

### 27. App Settings

```
GET /settings
```

**Response (200):**
```json
{
  "success": true,
  "settings": {
    "registration_enabled": true,
    "registration_amount": 100,
    "registration_product": "ID Card",
    "gateway_charge": 2.5,
    "payment_enabled": true,
    "sms_enabled": true
  }
}
```

---

### 28. Active Advertisements

```
GET /advertisements
```

**Response (200):**
```json
{
  "success": true,
  "advertisements": [
    {
      "id": 1,
      "title": "Reunion 2026",
      "description": "Join us...",
      "image_url": "https://...",
      "link_url": "https://..."
    }
  ]
}
```

---

### 29. BR / Admin List

```
GET /br-list
```

**Response (200):**
```json
{
  "success": true,
  "br_list": [
    {
      "id": 1,
      "FullName": "Admin User",
      "Batch": 2000,
      "PhoneNumber": "01XXXXXXXXX",
      "br_status": 2,
      "br_status_label": "Admin",
      "photo_url": "https://..."
    }
  ]
}
```

---

### 30. Batchwise Chart Data

```
GET /batchwise-chart
```

**Response (200):**
```json
{
  "success": true,
  "chart_data": [
    { "Batch": 1995, "total": 50 },
    { "Batch": 1996, "total": 45 }
  ]
}
```

---

## Error Format

সব error response এই format এ আসবে:

```json
{
  "success": false,
  "message": "Error description here"
}
```

**Common HTTP Status Codes:**
- `200` — Success
- `401` — Unauthenticated / Invalid OTP / Wrong password
- `403` — Forbidden (registration not complete, service disabled)
- `404` — Not found
- `409` — Conflict (already registered)
- `422` — Validation error (field errors in `errors` key)
- `500` — Server error

---

## Flutter Integration Notes

### Base URL
```dart
const String baseUrl = 'https://ex-students-sghs.org/api/v1';
```

### Auth Header
```dart
Map<String, String> headers = {
  'Authorization': 'Bearer $token',
  'Content-Type': 'application/json',
  'Accept': 'application/json',
};
```

### OTP Login Flow
1. User enters phone → `POST /send-otp`
2. User receives SMS with 6-digit OTP
3. User enters OTP → `POST /verify-otp` → Get token + user data
4. Save token (SharedPreferences/SecureStorage)
5. Use token for all authenticated requests

### Password Login Flow
1. User enters phone + password → `POST /login` → Get token + user data
2. Save token

### Photo Upload
Use `multipart/form-data` for `POST /register` and `POST /profile/update` when sending photo.

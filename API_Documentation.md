# Healthcare Appointment Booking API Documentation

## Base URL
```
http://localhost:8000/api
```

## Authentication
All protected endpoints require a Bearer token in the Authorization header:
```
Authorization: Bearer your-access-token-here
```

---

## 🔐 Authentication Endpoints

### 1. Register User
**POST** `/api/register`

**Request Body:**
```json
{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123"
}
```

**Response (201):**
```json
{
    "success": true,
    "message": "User registered successfully",
    "data": {
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com"
        },
        "access_token": "1|abc123...",
        "token_type": "Bearer"
    }
}
```

### 2. Login User
**POST** `/api/login`

**Request Body:**
```json
{
    "email": "john@example.com",
    "password": "password123"
}
```

**Response (200):**
```json
{
    "success": true,
    "message": "Login successful",
    "data": {
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com"
        },
        "access_token": "1|abc123...",
        "token_type": "Bearer"
    }
}
```

### 3. Get Current User
**GET** `/api/me`

**Headers:**
```
Authorization: Bearer your-access-token
```

**Response (200):**
```json
{
    "success": true,
    "data": {
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com"
        }
    }
}
```

### 4. Logout User
**POST** `/api/logout`

**Headers:**
```
Authorization: Bearer your-access-token
```

**Response (200):**
```json
{
    "success": true,
    "message": "Logout successful"
}
```

---

## 👩‍⚕️ Healthcare Professionals Endpoints

### 1. List All Professionals
**GET** `/api/healthcare-professionals`

**Query Parameters:**
- `specialty` (optional): Filter by specialty (e.g., "Cardiology")
- `search` (optional): Search by name (e.g., "Dr. Sarah")

**Response (200):**
```json
{
    "success": true,
    "data": {
        "healthcare_professionals": [
            {
                "id": 1,
                "name": "Dr. Sarah Johnson",
                "specialty": "Cardiology",
                "email": "sarah.johnson@healthcare.com",
                "phone": "+1-555-0101"
            }
        ]
    }
}
```

### 2. Get Specific Professional
**GET** `/api/healthcare-professionals/{id}`

**Response (200):**
```json
{
    "success": true,
    "data": {
        "healthcare_professional": {
            "id": 1,
            "name": "Dr. Sarah Johnson",
            "specialty": "Cardiology",
            "email": "sarah.johnson@healthcare.com",
            "phone": "+1-555-0101"
        }
    }
}
```

### 3. Get Available Time Slots
**GET** `/api/healthcare-professionals/{id}/available-slots`

**Query Parameters:**
- `date` (required): Date in YYYY-MM-DD format (e.g., "2024-01-15")

**Response (200):**
```json
{
    "success": true,
    "data": {
        "healthcare_professional": {
            "id": 1,
            "name": "Dr. Sarah Johnson",
            "specialty": "Cardiology"
        },
        "date": "2024-01-15",
        "available_slots": [
            {
                "start_time": "2024-01-15 09:00:00",
                "end_time": "2024-01-15 10:00:00",
                "formatted_time": "9:00 AM - 10:00 AM"
            },
            {
                "start_time": "2024-01-15 10:00:00",
                "end_time": "2024-01-15 11:00:00",
                "formatted_time": "10:00 AM - 11:00 AM"
            }
        ]
    }
}
```

---

## 📅 Appointments Endpoints

### 1. List User Appointments
**GET** `/api/appointments`

**Headers:**
```
Authorization: Bearer your-access-token
```

**Query Parameters:**
- `status` (optional): Filter by status ("booked", "completed", "cancelled")
- `start_date` (optional): Filter from date (YYYY-MM-DD)
- `end_date` (optional): Filter to date (YYYY-MM-DD)

**Response (200):**
```json
{
    "success": true,
    "data": {
        "appointments": [
            {
                "id": 1,
                "healthcare_professional": {
                    "id": 1,
                    "name": "Dr. Sarah Johnson",
                    "specialty": "Cardiology"
                },
                "appointment_start_time": "2024-01-15 10:00:00",
                "appointment_end_time": "2024-01-15 11:00:00",
                "status": "booked",
                "notes": "Regular checkup",
                "can_be_cancelled": true,
                "created_at": "2024-01-10 14:30:00"
            }
        ]
    }
}
```

### 2. Book Appointment
**POST** `/api/appointments`

**Headers:**
```
Authorization: Bearer your-access-token
Content-Type: application/json
```

**Request Body:**
```json
{
    "healthcare_professional_id": 1,
    "appointment_start_time": "2024-01-15 10:00:00",
    "notes": "Regular checkup"
}
```

**Response (201):**
```json
{
    "success": true,
    "message": "Appointment booked successfully",
    "data": {
        "appointment": {
            "id": 1,
            "healthcare_professional": {
                "id": 1,
                "name": "Dr. Sarah Johnson",
                "specialty": "Cardiology"
            },
            "appointment_start_time": "2024-01-15 10:00:00",
            "appointment_end_time": "2024-01-15 11:00:00",
            "status": "booked",
            "notes": "Regular checkup",
            "can_be_cancelled": true
        }
    }
}
```

### 3. Get Specific Appointment
**GET** `/api/appointments/{id}`

**Headers:**
```
Authorization: Bearer your-access-token
```

**Response (200):**
```json
{
    "success": true,
    "data": {
        "appointment": {
            "id": 1,
            "healthcare_professional": {
                "id": 1,
                "name": "Dr. Sarah Johnson",
                "specialty": "Cardiology"
            },
            "appointment_start_time": "2024-01-15 10:00:00",
            "appointment_end_time": "2024-01-15 11:00:00",
            "status": "booked",
            "notes": "Regular checkup",
            "can_be_cancelled": true,
            "created_at": "2024-01-10 14:30:00"
        }
    }
}
```

### 4. Cancel Appointment
**PATCH** `/api/appointments/{id}/cancel`

**Headers:**
```
Authorization: Bearer your-access-token
```

**Response (200):**
```json
{
    "success": true,
    "message": "Appointment cancelled successfully",
    "data": {
        "appointment": {
            "id": 1,
            "status": "cancelled",
            "cancelled_at": "2024-01-12 10:30:00"
        }
    }
}
```

### 5. Mark Appointment as Completed
**PATCH** `/api/appointments/{id}/complete`

**Headers:**
```
Authorization: Bearer your-access-token
```

**Response (200):**
```json
{
    "success": true,
    "message": "Appointment marked as completed",
    "data": {
        "appointment": {
            "id": 1,
            "status": "completed",
            "completed_at": "2024-01-15 11:00:00"
        }
    }
}
```

---

## ❌ Error Responses

### Validation Error (422)
```json
{
    "success": false,
    "message": "Validation errors",
    "errors": {
        "email": ["The email field is required."],
        "password": ["The password must be at least 8 characters."]
    }
}
```

### Not Found Error (404)
```json
{
    "success": false,
    "message": "Appointment not found"
}
```

### Unauthorized Error (401)
```json
{
    "success": false,
    "message": "Invalid credentials"
}
```

### Business Logic Error (422)
```json
{
    "success": false,
    "message": "Appointment cannot be cancelled within 24 hours of the appointment time"
}
```

---

## 🔒 Business Rules

### Appointment Booking Rules
1. **Future Dates Only**: Appointments can only be booked for future dates
2. **Business Hours**: Appointments only available between 9 AM - 5 PM
3. **No Double Booking**: Healthcare professionals cannot have overlapping appointments
4. **One Hour Slots**: All appointments are exactly 1 hour long

### Cancellation Rules
1. **24-Hour Rule**: Appointments cannot be cancelled within 24 hours of the appointment time
2. **Status Validation**: Only 'booked' appointments can be cancelled
3. **User Authorization**: Users can only cancel their own appointments

### Data Validation
- Email uniqueness for users and healthcare professionals
- Required field validation
- Date format validation (YYYY-MM-DD HH:MM:SS)
- Password confirmation matching

---

## 📝 Sample Workflow

1. **Register/Login** to get access token
2. **List healthcare professionals** to find a doctor
3. **Get available slots** for a specific date
4. **Book appointment** with preferred time slot
5. **View appointments** to see all bookings
6. **Cancel appointment** (if more than 24 hours away)
7. **Mark as completed** after the appointment

---

## 🚀 Quick Start

1. Import the Postman collection
2. Set the `base_url` variable to `http://localhost:8000`
3. Register a new user or login with existing credentials
4. Copy the `access_token` from the response
5. Set the `access_token` variable in Postman
6. Start testing the API endpoints!

---

## 📊 Status Codes

- **200**: Success
- **201**: Created
- **401**: Unauthorized
- **404**: Not Found
- **422**: Validation Error / Business Logic Error
- **500**: Server Error

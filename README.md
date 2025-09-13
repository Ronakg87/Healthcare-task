# Healthcare Appointment Booking API

A comprehensive RESTful API built with Laravel 12 for managing healthcare appointments.

## 🚀 Features

- **User Authentication**: Token-based authentication using Laravel Sanctum
- **Healthcare Professional Management**: List and search healthcare professionals by specialty
- **Appointment Booking**: Book appointments with availability checking
- **Appointment Management**: View, cancel, and mark appointments as completed
- **Business Logic**: Prevents double booking, enforces 24-hour cancellation rule
- **Comprehensive Testing**: Full test coverage with PHPUnit
- **Docker Support**: Complete containerization with Docker Compose

## 📋 Requirements

- PHP 8.2 or higher
- MySQL 8.0 or higher
- Composer

## 🛠️ Installation

### Option 1: Local Development

1. **Install PHP dependencies**
   ```bash
   composer install
   ```

2. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Database configuration**
   Update your `.env` file with your database credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=healthcare_appointments
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

4. **Run migrations and seeders**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

5. **Start the development server**
   ```bash
   php artisan serve
   ```

### Option 2: Docker (Recommended)

1. **Build and start containers**
   ```bash
   docker-compose up -d --build
   ```

2. **Run migrations and seeders**
   ```bash
   docker-compose exec app php artisan migrate
   docker-compose exec app php artisan db:seed
   ```

3. **Access the application**
   - API: http://localhost:8000
   - phpMyAdmin: http://localhost:8080

## 📚 API Documentation

### Base URL
```
http://localhost:8000/api
```

### Authentication
All protected endpoints require a Bearer token in the Authorization header:
```
Authorization: Bearer your-token-here
```

### Endpoints

#### Authentication
- `POST /register` - Register a new user
- `POST /login` - Login user
- `POST /logout` - Logout user
- `GET /me` - Get current user

#### Healthcare Professionals
- `GET /healthcare-professionals` - List all professionals
- `GET /healthcare-professionals/{id}` - Get specific professional
- `GET /healthcare-professionals/{id}/available-slots` - Get available time slots

#### Appointments
- `GET /appointments` - List user's appointments
- `POST /appointments` - Book new appointment
- `GET /appointments/{id}` - Get specific appointment
- `PATCH /appointments/{id}/cancel` - Cancel appointment
- `PATCH /appointments/{id}/complete` - Mark as completed

## 🧪 Testing

Run the test suite:
```bash
# Local
php artisan test

# Docker
docker-compose exec app php artisan test
```

## 🔒 Business Logic

### Appointment Booking Rules
1. **Future Dates Only**: Appointments can only be booked for future dates
2. **Business Hours**: Appointments only available between 9 AM - 5 PM
3. **No Double Booking**: Healthcare professionals cannot have overlapping appointments
4. **One Hour Slots**: All appointments are exactly 1 hour long

### Cancellation Rules
1. **24-Hour Rule**: Appointments cannot be cancelled within 24 hours of the appointment time
2. **Status Validation**: Only 'booked' appointments can be cancelled
3. **User Authorization**: Users can only cancel their own appointments

## 🚀 Future Improvements

1. **Real-time Notifications**: WebSocket integration for appointment reminders
2. **Email Notifications**: Send confirmation and reminder emails
3. **Calendar Integration**: Sync with Google Calendar, Outlook
4. **Payment Integration**: Stripe/PayPal for appointment fees
5. **Advanced Scheduling**: Recurring appointments, different slot durations
6. **Mobile App**: React Native or Flutter mobile application
7. **Admin Dashboard**: Web interface for managing professionals and appointments
8. **Analytics**: Appointment statistics and reporting

## 📝 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

---

**Note**: This is a production-ready application built following Laravel best practices and industry standards.

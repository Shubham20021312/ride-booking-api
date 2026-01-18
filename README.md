# Laravel Ride Booking System

A Laravel application that provides APIs for a ride-booking flow with separate interfaces for passengers and drivers, plus an admin panel for viewing rides.

## Features

### Passenger APIs
- Create ride requests with pickup and destination coordinates
- Approve drivers who request their rides
- Mark rides as completed

### Driver APIs
- Update current location (latitude/longitude)
- Fetch nearby pending ride requests within a specified radius
- Request/claim rides
- Mark rides as completed

### Admin Panel
- View all rides
- View detailed ride information (passenger, driver, coordinates, status, timestamps)

## Requirements

- PHP >= 8.1
- Composer
- MySQL/PostgreSQL
- Laravel 10.x

## Installation

1. **Clone the repository**
```bash
git clone <repository-url>
cd ride-booking-app
```

2. **Install dependencies**
```bash
composer install
```

3. **Environment setup**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Configure database**
Edit `.env` file with your database credentials:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ride_booking
DB_USERNAME=root
DB_PASSWORD=
```

5. **Run migrations**
```bash
php artisan migrate
```

6. **Seed sample data (optional)**
```bash
php artisan db:seed
```

7. **Start the development server**
```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

## API Documentation

### Base URL
```
http://localhost:8000/api
```

### Passenger Endpoints

#### 1. Create Ride Request
```
POST /api/passenger/rides
```

**Headers:**
```
Content-Type: application/json
X-User-Type: passenger
X-User-Id: {passenger_id}
```

**Request Body:**
```json
{
    "pickup_latitude": 40.7128,
    "pickup_longitude": -74.0060,
    "destination_latitude": 40.7580,
    "destination_longitude": -73.9855
}
```

**Response:**
```json
{
    "success": true,
    "data": {
        "id": 1,
        "passenger_id": 1,
        "pickup_latitude": 40.7128,
        "pickup_longitude": -74.0060,
        "destination_latitude": 40.7580,
        "destination_longitude": -73.9855,
        "status": "pending",
        "created_at": "2026-01-18T10:00:00.000000Z"
    }
}
```

#### 2. Approve Driver
```
POST /api/passenger/rides/{ride_id}/approve-driver
```

**Headers:**
```
X-User-Type: passenger
X-User-Id: {passenger_id}
```

**Request Body:**
```json
{
    "driver_id": 1
}
```

#### 3. Mark Ride Completed (Passenger)
```
POST /api/passenger/rides/{ride_id}/complete
```

**Headers:**
```
X-User-Type: passenger
X-User-Id: {passenger_id}
```

### Driver Endpoints

#### 1. Update Location
```
POST /api/driver/location
```

**Headers:**
```
X-User-Type: driver
X-User-Id: {driver_id}
```

**Request Body:**
```json
{
    "latitude": 40.7128,
    "longitude": -74.0060
}
```

#### 2. Get Nearby Rides
```
GET /api/driver/rides/nearby?radius=5
```

**Headers:**
```
X-User-Type: driver
X-User-Id: {driver_id}
```

**Query Parameters:**
- `radius` (optional): Search radius in kilometers (default: 5)

**Response:**
```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "passenger_id": 1,
            "pickup_latitude": 40.7128,
            "pickup_longitude": -74.0060,
            "destination_latitude": 40.7580,
            "destination_longitude": -73.9855,
            "distance_km": 2.5,
            "status": "pending"
        }
    ]
}
```

#### 3. Request/Claim Ride
```
POST /api/driver/rides/{ride_id}/request
```

**Headers:**
```
X-User-Type: driver
X-User-Id: {driver_id}
```

#### 4. Mark Ride Completed (Driver)
```
POST /api/driver/rides/{ride_id}/complete
```

**Headers:**
```
X-User-Type: driver
X-User-Id: {driver_id}
```

### Ride Statuses
- `pending`: Ride created, waiting for driver
- `requested`: Driver has requested the ride
- `in_progress`: Passenger approved driver
- `passenger_completed`: Passenger marked as complete
- `driver_completed`: Driver marked as complete
- `completed`: Both parties marked as complete

## Admin Panel

Access the admin panel at:
```
http://localhost:8000/admin/rides
```

Features:
- List all rides with filtering
- View detailed ride information
- Real-time status updates

## Authentication Approach

This application uses a simple header-based authentication system for demonstration purposes:

- **X-User-Type**: Identifies user type (`passenger` or `driver`)
- **X-User-Id**: Identifies the specific user

### Security Considerations

The middleware (`CheckUserType`) enforces these rules:
- Passenger endpoints only accept requests with `X-User-Type: passenger`
- Driver endpoints only accept requests with `X-User-Type: driver`
- Both headers are required for all API requests
- The middleware validates that the user type matches the endpoint type

### Production Recommendations

For production use, replace this with proper authentication:
- Implement JWT (JSON Web Tokens) or OAuth 2.0
- Use Laravel Sanctum or Passport for API authentication
- Add proper user authentication and authorization
- Implement rate limiting and request throttling
- Add CORS configuration for frontend applications

The current approach is suitable for development and testing but should **NOT** be used in production environments without proper authentication.

## Database Schema

### Users Table
- id
- name
- email
- type (passenger/driver)
- timestamps

### Driver Locations Table
- id
- driver_id
- latitude
- longitude
- updated_at

### Rides Table
- id
- passenger_id
- driver_id (nullable)
- pickup_latitude
- pickup_longitude
- destination_latitude
- destination_longitude
- status
- passenger_completed_at
- driver_completed_at
- timestamps

### Ride Requests Table
- id
- ride_id
- driver_id
- status (pending/approved/rejected)
- timestamps

## Testing

### Import Postman Collection
A Postman collection file (`postman_collection.json`) is included in the project root. Import it into Postman to test all API endpoints quickly.

### Testing Flow

1. **Setup**: Run the seeder to create sample data
```bash
php artisan db:seed
```

2. **Test Passenger Flow**:
   - Create a new ride request
   - Wait for drivers to request the ride
   - Approve a driver
   - Mark the ride as completed

3. **Test Driver Flow**:
   - Update driver location
   - Get nearby pending rides
   - Request a ride
   - Mark the ride as completed

4. **View Results**: Access the admin panel at `http://localhost:8000/admin/rides` to see all rides and their statuses

### Sample cURL Commands

**Create Ride (Passenger)**:
```bash
curl -X POST http://localhost:8000/api/passenger/rides \
  -H "Content-Type: application/json" \
  -H "X-User-Type: passenger" \
  -H "X-User-Id: 1" \
  -d '{
    "pickup_latitude": 40.7128,
    "pickup_longitude": -74.0060,
    "destination_latitude": 40.7580,
    "destination_longitude": -73.9855
  }'
```

**Update Driver Location**:
```bash
curl -X POST http://localhost:8000/api/driver/location \
  -H "Content-Type: application/json" \
  -H "X-User-Type: driver" \
  -H "X-User-Id: 3" \
  -d '{
    "latitude": 40.7128,
    "longitude": -74.0060
  }'
```

**Get Nearby Rides**:
```bash
curl -X GET "http://localhost:8000/api/driver/rides/nearby?radius=5" \
  -H "X-User-Type: driver" \
  -H "X-User-Id: 3"
```

## License

This project is open-sourced software licensed under the MIT license.

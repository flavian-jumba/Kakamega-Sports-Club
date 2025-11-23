# SportsClub API Documentation

## Overview
This API provides comprehensive endpoints for managing a sports club system including memberships, facilities, events, tournaments, training sessions, bookings, e-commerce, and content management.

## Base URL
```
/api/v1
```

## Authentication
Most endpoints require authentication using Laravel Sanctum. Include the bearer token in the Authorization header:
```
Authorization: Bearer {token}
```

## API Structure

### Public Endpoints (No Authentication Required)

#### Memberships
- `GET /api/v1/memberships` - List all active memberships
- `GET /api/v1/memberships/{id}` - Get membership details

#### Facilities
- `GET /api/v1/facilities` - List all facilities
- `GET /api/v1/facilities/{id}` - Get facility details

#### Events
- `GET /api/v1/events` - List events (filter: ?type=, ?upcoming=true)
- `GET /api/v1/events/{id}` - Get event details with registrations

#### Tournaments
- `GET /api/v1/tournaments` - List tournaments (filter: ?sport_type=, ?upcoming=true)
- `GET /api/v1/tournaments/{id}` - Get tournament details

#### Trainers
- `GET /api/v1/trainers` - List trainers (filter: ?sport_type=)
- `GET /api/v1/trainers/{id}` - Get trainer details with sessions

#### Training Sessions
- `GET /api/v1/training-sessions` - List sessions (filter: ?sport_type=, ?trainer_id=, ?status=)
- `GET /api/v1/training-sessions/{id}` - Get session details

#### Posts
- `GET /api/v1/posts` - List posts (filter: ?published=true, ?author_id=)
- `GET /api/v1/posts/{id}` - Get post details

#### Gallery
- `GET /api/v1/gallery` - List gallery items (filter: ?category=, ?facility_id=)
- `GET /api/v1/gallery/{id}` - Get gallery item details

#### Pages
- `GET /api/v1/pages` - List pages (filter: ?status=)
- `GET /api/v1/pages/{slug}` - Get page by slug or ID

#### Products
- `GET /api/v1/product-categories` - List product categories
- `GET /api/v1/product-categories/{id}` - Get category with products
- `GET /api/v1/products` - List products (filter: ?category_id=, ?in_stock=true)
- `GET /api/v1/products/{id}` - Get product details

#### Settings
- `GET /api/v1/settings` - Get all settings
- `GET /api/v1/settings/{key}` - Get specific setting

### Authenticated User Endpoints

#### User Info
- `GET /api/v1/user` - Get authenticated user info with membership

#### Bookings
- `GET /api/v1/bookings` - List user's bookings (filter: ?status=)
- `POST /api/v1/bookings` - Create new booking
- `GET /api/v1/bookings/{id}` - Get booking details
- `PUT /api/v1/bookings/{id}` - Update booking
- `DELETE /api/v1/bookings/{id}` - Delete booking
- `POST /api/v1/bookings/{id}/cancel` - Cancel booking

#### Orders
- `GET /api/v1/orders` - List user's orders
- `POST /api/v1/orders` - Create new order
- `GET /api/v1/orders/{id}` - Get order details
- `POST /api/v1/orders/{id}/cancel` - Cancel order

#### Transactions
- `GET /api/v1/transactions` - List user's transactions
- `GET /api/v1/transactions/{id}` - Get transaction details

### Admin Endpoints (Requires Authentication + Admin Role)

All admin routes are prefixed with `/api/v1/admin`

#### Memberships Management
- `POST /admin/memberships` - Create membership
- `PUT /admin/memberships/{id}` - Update membership
- `DELETE /admin/memberships/{id}` - Delete membership

#### Facilities Management
- `POST /admin/facilities` - Create facility
- `PUT /admin/facilities/{id}` - Update facility
- `DELETE /admin/facilities/{id}` - Delete facility

#### Events Management
- `POST /admin/events` - Create event
- `PUT /admin/events/{id}` - Update event
- `DELETE /admin/events/{id}` - Delete event

#### Tournaments Management
- `POST /admin/tournaments` - Create tournament
- `PUT /admin/tournaments/{id}` - Update tournament
- `DELETE /admin/tournaments/{id}` - Delete tournament

#### Trainers Management
- `POST /admin/trainers` - Create trainer
- `PUT /admin/trainers/{id}` - Update trainer
- `DELETE /admin/trainers/{id}` - Delete trainer

#### Training Sessions Management
- `POST /admin/training-sessions` - Create session
- `PUT /admin/training-sessions/{id}` - Update session
- `DELETE /admin/training-sessions/{id}` - Delete session

#### Bookings Management
- `GET /admin/bookings` - List all bookings
- `GET /admin/bookings/{id}` - Get booking details
- `POST /admin/bookings` - Create booking
- `PUT /admin/bookings/{id}` - Update booking
- `DELETE /admin/bookings/{id}` - Delete booking

#### Posts Management
- `POST /admin/posts` - Create post
- `PUT /admin/posts/{id}` - Update post
- `DELETE /admin/posts/{id}` - Delete post
- `POST /admin/posts/{id}/publish` - Publish post

#### Gallery Management
- `POST /admin/gallery` - Create gallery item
- `PUT /admin/gallery/{id}` - Update gallery item
- `DELETE /admin/gallery/{id}` - Delete gallery item

#### Pages Management
- `POST /admin/pages` - Create page
- `PUT /admin/pages/{id}` - Update page
- `DELETE /admin/pages/{id}` - Delete page

#### Products Management
- `POST /admin/product-categories` - Create category
- `PUT /admin/product-categories/{id}` - Update category
- `DELETE /admin/product-categories/{id}` - Delete category
- `POST /admin/products` - Create product
- `PUT /admin/products/{id}` - Update product
- `DELETE /admin/products/{id}` - Delete product

#### Orders Management
- `GET /admin/orders` - List all orders
- `GET /admin/orders/{id}` - Get order details
- `PUT /admin/orders/{id}` - Update order status
- `DELETE /admin/orders/{id}` - Delete order

#### Transactions Management
- `POST /admin/transactions` - Create transaction
- `PUT /admin/transactions/{id}` - Update transaction
- `DELETE /admin/transactions/{id}` - Delete transaction

#### Settings Management
- `POST /admin/settings` - Create setting
- `PUT /admin/settings/{id}` - Update setting
- `DELETE /admin/settings/{id}` - Delete setting
- `POST /admin/settings/batch` - Batch update settings

## Response Format

### Success Response
```json
{
    "success": true,
    "data": {},
    "message": "Operation successful" // Optional
}
```

### Error Response
```json
{
    "success": false,
    "message": "Error message",
    "errors": {} // Validation errors
}
```

## Key Features Implemented

### Security
- Input validation on all endpoints
- Authentication using Sanctum
- Protected routes for sensitive operations
- Business logic validation (stock checks, capacity checks, etc.)

### Business Logic
- **Bookings**: Only one type per booking (training/event/tournament)
- **Events**: Capacity validation
- **Tournaments**: Slot validation
- **Orders**: Stock management, automatic stock reduction/restoration
- **Products**: Cannot delete if ordered
- **Transactions**: Cannot delete completed transactions

### Data Relationships
All controllers properly load related models:
- Events with registrations and users
- Tournaments with registrations
- Training sessions with trainers and bookings
- Orders with products and pivot data
- Products with categories

## Next Steps

1. **Add Admin Middleware**: Create middleware to check if user is admin
2. **Add Role Field to Users**: Update users table and model with role field
3. **Implement File Upload**: Handle image uploads for products, events, etc.
4. **Add Pagination**: Implement pagination for list endpoints
5. **Add Search**: Implement search functionality
6. **Add Filters**: Enhanced filtering capabilities
7. **Rate Limiting**: Add rate limiting to prevent abuse
8. **API Documentation**: Consider using Swagger/OpenAPI for interactive docs

## Example Requests

### Create Booking
```bash
POST /api/v1/bookings
Content-Type: application/json
Authorization: Bearer {token}

{
    "user_id": 1,
    "training_session_id": 5,
    "date": "2025-12-01",
    "time": "14:00"
}
```

### Create Order
```bash
POST /api/v1/orders
Content-Type: application/json
Authorization: Bearer {token}

{
    "user_id": 1,
    "payment_method": "card",
    "address": "123 Main St, City",
    "products": [
        {
            "product_id": 1,
            "quantity": 2
        },
        {
            "product_id": 3,
            "quantity": 1
        }
    ]
}
```

### Filter Events
```bash
GET /api/v1/events?type=tournament&upcoming=true
```

# Restaurant Order Management System

A full-stack restaurant order management system built with PHP CodeIgniter 4, featuring a RESTful API for order management and an interactive cart frontend.

## Tech Stack

- **Backend**: PHP 8.1+, CodeIgniter 4
- **Database**: MySQL 8+
- **API**: RESTful JSON API (CI4 ResourceController)
- **Frontend**: Bootstrap 5, Vanilla JavaScript

## Features

- REST API for order management with full CRUD support
- Order listing with item details, payment info, and balance calculation
- Interactive cart with real-time tax calculation
- Rate limiting (60 req/min per IP)
- Response caching (60s TTL)
- Input validation and security best practices

## Setup Instructions

### Prerequisites
- PHP 8.1 or higher
- Composer
- MySQL 8.0 or higher
- PHP extensions: intl, mbstring, json, mysqlnd

### Installation

1. **Create the project**:
   ```bash
   composer create-project codeigniter4/appstarter restaurant-api
   ```

2. **Copy project files**:
   Copy all files from this repository into the `restaurant-api` directory, replacing existing files where needed.

3. **Configure environment**:
   Copy `.env.example` to `.env` (or rename the existing `.env`) and update the database settings:
   ```
   database.default.hostname = localhost
   database.default.database = restaurant_db
   database.default.username = your_username
   database.default.password = your_password
   database.default.DBDriver = MySQLi
   database.default.port = 3306
   ```

4. **Create the database**:
   ```sql
   CREATE DATABASE restaurant_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
   ```

5. **Run migrations**:
   ```bash
   php spark migrate
   ```

6. **Seed the database**:
   ```bash
   php spark db:seed MainSeeder
   ```

7. **Start the development server**:
   ```bash
   php spark serve
   ```

### Access Points

| Endpoint | Description |
|----------|-------------|
| `GET http://localhost:8080/api/orders` | List all orders |
| `GET http://localhost:8080/api/orders?order_id=10` | Get specific order by query param |
| `GET http://localhost:8080/api/orders/10` | Get specific order by URL param |
| `GET http://localhost:8080/cart` | Interactive cart frontend |

## API Documentation

### GET /api/orders

Returns all orders with items, payments, and balance information.

**Response**:
```json
{
  "status": "success",
  "data": [
    {
      "order_id": 10,
      "order_date": "2025-10-01",
      "order_status": "Completed",
      "items": [...],
      "order_total": 9.25,
      "payments": [...],
      "total_paid": 9.25,
      "balance_due": 0.00
    }
  ]
}
```

### GET /api/orders?order_id=X

Returns a single order filtered by order_id.

**Error Responses**:
- `400` - Invalid order_id (non-numeric)
- `404` - Order not found
- `429` - Rate limit exceeded
- `500` - Internal server error

## Cart Frontend

The cart page (`/cart`) provides an interactive ordering interface with:
- 5 menu items with tax-inclusive pricing
- Real-time quantity management (+/− controls)
- Automatic tax calculation (12.5% inclusive)
- Live subtotal, tax, and total display

### Tax Calculation
Prices are inclusive of 12.5% tax:
```
tax_amount = cart_total × (12.5 / 112.5)
subtotal_excl_tax = cart_total − tax_amount
```

## Project Structure

```
app/
├── Config/
│   └── Routes.php
├── Controllers/
│   ├── Api/
│   │   └── OrderController.php
│   └── CartController.php
├── Database/
│   ├── Migrations/
│   │   ├── 2025-01-01-000001_CreateMenusTable.php
│   │   ├── 2025-01-01-000002_CreateCategoriesTable.php
│   │   ├── 2025-01-01-000003_CreateMenuItemsTable.php
│   │   ├── 2025-01-01-000004_CreateItemSizesTable.php
│   │   ├── 2025-01-01-000005_CreateOrdersTable.php
│   │   ├── 2025-01-01-000006_CreateOrderItemsTable.php
│   │   └── 2025-01-01-000007_CreatePaymentsTable.php
│   └── Seeds/
│       ├── MainSeeder.php
│       ├── MenuSeeder.php
│       ├── OrderSeeder.php
│       └── PaymentSeeder.php
├── Models/
│   ├── MenuItemModel.php
│   ├── OrderItemModel.php
│   ├── OrderModel.php
│   └── PaymentModel.php
└── Views/
    └── cart/
        └── index.php
```

## Security Features

- Input validation and type casting
- CI4 Query Builder (no raw SQL interpolation)
- Rate limiting via CI4 Throttler
- Environment-based configuration (no hardcoded credentials)
- Proper HTTP status codes and error handling

## Performance Features

- Optimized JOIN queries (no N+1)
- Database indexes on foreign keys
- File-based response caching (60s TTL)
- Cache invalidation on write operations

## License

This project is for assessment purposes.

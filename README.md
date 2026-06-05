# Restaurant Order Management System — PHP (CodeIgniter 4)

## Assessment Task Answers

### Task 1: Data Analysis & Findings

**Order & Payment Findings:**
- 11 orders total (Order IDs 10–20), all dated Oct 2025
- Orders 11, 14, 16, 18, 19, 20 use split payments (Cash + Card combined)
- Order 15 is fully Refunded — payment status = Refunded, balance remains outstanding
- Order 19 is the highest value order (£72.13), paid via cash + card split
- Order 14 is the most complex order — 8 line items, 2 payments, total £42.82

**Data Quality Findings:**
- Row 40 is missing from order_items data (sequence jumps 39 → 41)
- Several prices have 4–5 decimal places (e.g. 2.75655, 5.63982) — indicates floating point rounding issue in the source system, prices should be stored as DECIMAL(10,2)
- Same item ordered twice in same order with different prices (Order 14: Item 1 at 2.75655 and 2.7556) — suggests dynamic pricing or a data entry error
- Order_items prices do not always match menu item_sizes prices — actual charged price differs from menu price, system likely allows price overrides at point of sale
- Tips and discounts only appear on some orders (Orders 12, 13, 18) — not consistently applied

**Menu Structure Findings:**
- 10 menu items across 2 menus (Food and Drinks) and 5 categories
- Items 1, 6, 8 have size variants (Small/Large) with different prices
- Items without size variants have a single fixed price
- Menu structure is normalised across 3 tables: menus → categories → menu_items → item_sizes

### Task 2: PHP API — Setup & Run

**Requirements:**
- PHP 8.1+
- MySQL 8+
- Composer

**Installation:**
```bash
git clone https://github.com/littlenewprogrammer123/restaurant-order-php.git
cd restaurant-order-php
composer install
cp .env.example .env
# Edit .env with your MySQL credentials
php spark migrate
php spark db:seed MainSeeder
php spark serve
```

**API Endpoints:**
- `GET http://localhost:8080/api/orders` — All orders with items and payments
- `GET http://localhost:8080/api/orders?order_id=10` — Single order by ID

**Sample Response:**
```json
{
  "status": "success",
  "data": [
    {
      "order_id": 10,
      "order_date": "2025-10-01",
      "order_status": "Completed",
      "items": [
        {
          "order_item_id": 1,
          "item_id": 2,
          "item_name": "Item2",
          "category": "Starters",
          "menu": "Food",
          "size": null,
          "unit_price": 2.50,
          "qty": 1,
          "line_total": 2.50
        }
      ],
      "order_total": 9.25,
      "payments": [
        {
          "payment_ref": "100",
          "payment_date": "2025-10-01",
          "amount_due": 9.25,
          "tips": 0,
          "discount": 0,
          "total_paid": 9.25,
          "payment_type": "Card",
          "payment_status": "Completed"
        }
      ],
      "total_paid": 9.25,
      "balance_due": 0.00
    }
  ]
}
```

### Task 3: Cart — Setup & Run

After running the server (`php spark serve`):
- Open: `http://localhost:8080/cart`
- Click any item card to add to cart
- Use +/− buttons to change quantity
- Totals update live with 12.5% tax shown separately

**Cart UI Screenshot:**
![Cart UI Mockup](cart_screenshot.png)

**Tax Calculation:**
Prices are tax-inclusive. Tax is extracted using:
`tax = total × (12.5 / 112.5)`

**Security implemented:**
- Query builder only (no raw SQL)
- Input validation and type casting
- Rate limiting (60 req/min per IP)
- Try/catch with proper HTTP status codes
- No credentials in codebase (.env only)

**AI Assistance Used:**
AI coding assistance was used for boilerplate generation (migrations, seeders, model scaffolding). All business logic (split payment handling, balance calculation, tax extraction, refund exclusion) was written and verified manually. The DB schema design and data analysis findings are original work.

---
**GitHub:** https://github.com/littlenewprogrammer123/restaurant-order-php

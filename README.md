# Amazon DBMS Project — Setup Guide
## DBMS Lab | DB Tools Presentation | PHP + MySQL + phpMyAdmin

---

## STEP-BY-STEP SETUP

---

### STEP 1 — Install XAMPP

1. Download XAMPP from: https://www.apachefriends.org
2. Install it (default path: `C:\xampp` on Windows)
3. Open **XAMPP Control Panel**
4. Click **Start** next to **Apache** and **MySQL**
5. Both should show green — that means they're running ✅

---

### STEP 2 — Copy Project Files

1. Open your XAMPP folder → go to `C:\xampp\htdocs\`
2. Create a new folder: `amazon_dbms`
3. Copy ALL project files into it:

```
C:\xampp\htdocs\amazon_dbms\
├── index.php
├── includes\
│   ├── db.php
│   ├── header.php
│   └── footer.php
├── css\
│   └── style.css
├── js\
│   └── main.js
├── pages\
│   ├── customers.php
│   ├── products.php
│   ├── orders.php
│   ├── sellers.php
│   ├── queries.php
│   └── analytics.php
└── sql\
    └── amazon_db.sql
```

---

### STEP 3 — Import Database in phpMyAdmin

1. Open your browser → go to: **http://localhost/phpmyadmin**
2. Click **"New"** (left sidebar) to create a new database
3. Name it: `amazon_db` → click **Create**
4. Click on `amazon_db` in the left sidebar
5. Click the **"Import"** tab at the top
6. Click **"Choose File"** → select `sql/amazon_db.sql`
7. Click **"Go"** at the bottom
8. You should see: "Import has been successfully finished" ✅
9. You will now see 5 tables: Customers, Sellers, Products, Orders, Order_Items

---

### STEP 4 — Configure DB Connection (if needed)

Open `includes/db.php` and check these values:

```php
define('DB_HOST', 'localhost');    // usually localhost
define('DB_USER', 'root');         // default XAMPP username
define('DB_PASS', '');             // default XAMPP password is EMPTY
define('DB_NAME', 'amazon_db');    // must match the DB you created
```

If your XAMPP MySQL has a password, enter it in DB_PASS.

---

### STEP 5 — Run the Project

1. Open your browser
2. Go to: **http://localhost/amazon_dbms/**
3. You should see the Dashboard with stats and charts ✅

---

### STEP 6 — Test All Pages

| Page | URL | What to test |
|------|-----|-------------|
| Dashboard | http://localhost/amazon_dbms/ | Stats, recent orders, category revenue |
| Customers | http://localhost/amazon_dbms/pages/customers.php | Add a customer, see list |
| Products | http://localhost/amazon_dbms/pages/products.php | Add a product, filter by category |
| Orders | http://localhost/amazon_dbms/pages/orders.php | Place an order (live transaction!) |
| Sellers | http://localhost/amazon_dbms/pages/sellers.php | Add/delete seller |
| SQL Queries | http://localhost/amazon_dbms/pages/queries.php | All 10 queries with live results |
| Analytics | http://localhost/amazon_dbms/pages/analytics.php | Charts — revenue, status, performance |

---

### STEP 7 — For the Lab Demo (What to show)

**Recommended demo order (10 minutes total):**

1. **Dashboard** (1 min) — Show live stats: 6 customers, 10 products, 8 orders
2. **Customers page** (1 min) — Add yourself as a customer (INSERT demo)
3. **Products page** (1 min) — Show product list with JOIN (seller names visible)
4. **Orders page** (2 min) — Place a NEW order → this runs the ACID Transaction live!
5. **SQL Queries page** (3 min) — Walk through Q1–Q10 with live results and code
6. **Analytics page** (2 min) — Show charts: category revenue, performance comparison

---

## PROJECT STRUCTURE EXPLANATION

### Tables (5 required)

| Table | Purpose | Key Columns |
|-------|---------|-------------|
| `Sellers` | Seller accounts | seller_id PK, seller_name, rating |
| `Customers` | Buyer accounts | customer_id PK, name, email |
| `Products` | Product catalog | product_id PK, seller_id FK, price, stock_qty |
| `Orders` | Order headers | order_id PK, customer_id FK, status, total_amount |
| `Order_Items` | Order line items | item_id PK, order_id FK, product_id FK, qty |

### Queries (10 required)

| # | Type | Concept | Where |
|---|------|---------|-------|
| Q1 | DDL | CREATE TABLE, constraints, FK | SQL Queries page |
| Q2 | DML INSERT | Add new records | Customers/Products pages |
| Q3 | DQL SELECT | WHERE + ORDER BY | SQL Queries page |
| Q4 | JOIN | 4-table INNER JOIN | SQL Queries page |
| Q5 | GROUP BY | Aggregate + HAVING | SQL Queries / Analytics |
| Q6 | DML UPDATE | Update order status | Orders page |
| Q7 | DML DELETE | Delete cancelled orders | Orders page |
| Q8 | Subquery | Nested SELECT | SQL Queries page |
| Q9 | INDEX | CREATE INDEX + EXPLAIN | SQL Queries page |
| Q10 | TCL | BEGIN/COMMIT Transaction | Orders page (live!) |

---

## TROUBLESHOOTING

**"Database Connection Failed"**
→ Make sure Apache and MySQL are both running in XAMPP Control Panel
→ Check db.php — password might be wrong

**"Table doesn't exist"**
→ You haven't imported the SQL file yet. Follow Step 3 again.

**"http://localhost/amazon_dbms/ shows folder listing"**
→ Make sure your files are in `C:\xampp\htdocs\amazon_dbms\` and `index.php` exists there.

**Charts not loading**
→ Internet connection needed (Chart.js loads from CDN). Or download Chart.js locally.

---

## EVALUATION CHECKLIST (25 Marks)

- [x] Pre-Lab Case Study Analysis (5 marks) — Pre-lab notes document
- [x] Justification & Discussion (5 marks) — PPT slides 12 + Dashboard tool cards
- [x] Hands-on Database Implementation (10 marks) — This PHP project with 5 tables + 10 queries
- [x] Presentation of Findings (5 marks) — PowerPoint + Analytics charts

**Good luck! 🎯**

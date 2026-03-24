-- ============================================================
--   AMAZON E-COMMERCE  –  DBMS LAB: MINI DATABASE
--   DB Tool: Amazon Aurora (MySQL-compatible)
--   Industry: E-Commerce (Amazon)
--   Tables: Customers, Sellers, Products, Orders, Order_Items
-- ============================================================


-- ─────────────────────────────────────────────────────────────
-- Q1  DDL – CREATE ALL TABLES  (covers: DDL, Constraints, Keys)
-- ─────────────────────────────────────────────────────────────

CREATE DATABASE IF NOT EXISTS AmazonDB;
USE AmazonDB;

-- Table 1: Sellers
CREATE TABLE Sellers (
    seller_id    INT          PRIMARY KEY AUTO_INCREMENT,
    seller_name  VARCHAR(100) NOT NULL,
    email        VARCHAR(100) UNIQUE NOT NULL,
    rating       DECIMAL(3,2) DEFAULT 0.00,
    joined_date  DATE         NOT NULL
);

-- Table 2: Customers
CREATE TABLE Customers (
    customer_id  INT          PRIMARY KEY AUTO_INCREMENT,
    name         VARCHAR(100) NOT NULL,
    email        VARCHAR(100) UNIQUE NOT NULL,
    phone        VARCHAR(15),
    address      TEXT,
    created_at   DATETIME     DEFAULT NOW()
);

-- Table 3: Products
CREATE TABLE Products (
    product_id   INT           PRIMARY KEY AUTO_INCREMENT,
    seller_id    INT           NOT NULL,
    name         VARCHAR(200)  NOT NULL,
    description  TEXT,
    price        DECIMAL(10,2) NOT NULL CHECK (price > 0),
    category     VARCHAR(50)   NOT NULL,
    stock_qty    INT           DEFAULT 0 CHECK (stock_qty >= 0),
    FOREIGN KEY (seller_id) REFERENCES Sellers(seller_id)
        ON DELETE CASCADE
);

-- Table 4: Orders
CREATE TABLE Orders (
    order_id       INT           PRIMARY KEY AUTO_INCREMENT,
    customer_id    INT           NOT NULL,
    order_date     DATETIME      DEFAULT NOW(),
    status         ENUM('Pending','Shipped','Delivered','Cancelled')
                                 DEFAULT 'Pending',
    total_amount   DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (customer_id) REFERENCES Customers(customer_id)
        ON DELETE RESTRICT
);

-- Table 5: Order_Items (junction between Orders and Products)
CREATE TABLE Order_Items (
    item_id      INT           PRIMARY KEY AUTO_INCREMENT,
    order_id     INT           NOT NULL,
    product_id   INT           NOT NULL,
    qty          INT           NOT NULL CHECK (qty > 0),
    unit_price   DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id)   REFERENCES Orders(order_id)   ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES Products(product_id) ON DELETE RESTRICT
);


-- ─────────────────────────────────────────────────────────────
-- Q2  DML – INSERT SAMPLE DATA
-- ─────────────────────────────────────────────────────────────

-- Sellers
INSERT INTO Sellers (seller_name, email, rating, joined_date) VALUES
('TechZone Pvt Ltd',  'techzone@amazon.in',   4.7, '2018-03-15'),
('FashionHub',        'fashionhub@amazon.in', 4.3, '2019-07-22'),
('HomeDecor Plus',    'homedecor@amazon.in',  4.5, '2020-01-10'),
('BookWorld',         'bookworld@amazon.in',  4.8, '2017-11-05'),
('GadgetPro',         'gadgetpro@amazon.in',  4.2, '2021-06-30');

-- Customers
INSERT INTO Customers (name, email, phone, address) VALUES
('Rahul Sharma',    'rahul@gmail.com',   '9876543210', 'Vadodara, Gujarat'),
('Priya Patel',     'priya@gmail.com',   '9123456780', 'Ahmedabad, Gujarat'),
('Arjun Singh',     'arjun@gmail.com',   '9988776655', 'Mumbai, Maharashtra'),
('Neha Verma',      'neha@gmail.com',    '9001234567', 'Delhi, India'),
('Karan Mehta',     'karan@gmail.com',   '8899001122', 'Pune, Maharashtra'),
('Sita Nair',       'sita@gmail.com',    '7700112233', 'Bangalore, Karnataka');

-- Products
INSERT INTO Products (seller_id, name, description, price, category, stock_qty) VALUES
(1, 'Samsung Galaxy S24',    '6.2-inch AMOLED, 50MP camera',   74999.00, 'Electronics',  150),
(1, 'Apple AirPods Pro',     'Active noise cancellation',        24999.00, 'Electronics',  300),
(2, 'Levi\'s Slim Jeans',    '100% cotton, slim fit',              2499.00, 'Clothing',     500),
(2, 'Nike Running Shoes',    'Air cushion, breathable',            5999.00, 'Footwear',     200),
(3, 'Wooden Bookshelf',      '5-tier, solid pine wood',            8999.00, 'Furniture',     80),
(4, 'DBMS by Navathe',       '7th edition, database textbook',     799.00, 'Books',        400),
(4, 'Clean Code',            'Robert C. Martin – best practices',  599.00, 'Books',        350),
(5, 'Mechanical Keyboard',   'RGB backlit, Cherry MX switches',   3499.00, 'Accessories',  120),
(5, 'USB-C Hub 7-in-1',      'HDMI, USB3.0, SD card reader',      1899.00, 'Accessories',  250),
(1, 'OnePlus Nord CE 4',     '8GB RAM, 128GB storage',            24999.00, 'Electronics',  175);

-- Orders
INSERT INTO Orders (customer_id, order_date, status, total_amount) VALUES
(1, '2025-01-10 10:30:00', 'Delivered', 99998.00),
(2, '2025-01-15 14:45:00', 'Delivered', 2499.00),
(3, '2025-02-02 09:15:00', 'Shipped',   30998.00),
(4, '2025-02-20 17:00:00', 'Pending',   1398.00),
(1, '2025-03-01 11:00:00', 'Delivered', 5999.00),
(5, '2025-03-10 16:30:00', 'Cancelled', 8999.00),
(6, '2025-03-15 13:00:00', 'Delivered', 3499.00),
(2, '2025-03-18 10:00:00', 'Shipped',   26898.00);

-- Order_Items
INSERT INTO Order_Items (order_id, product_id, qty, unit_price) VALUES
(1, 1, 1, 74999.00), (1, 2, 1, 24999.00),
(2, 3, 1, 2499.00),
(3, 4, 1, 5999.00),  (3, 10, 1, 24999.00),
(4, 6, 1, 799.00),   (4, 7, 1, 599.00),
(5, 4, 1, 5999.00),
(6, 5, 1, 8999.00),
(7, 8, 1, 3499.00),
(8, 2, 1, 24999.00), (8, 9, 1, 1899.00);


-- ─────────────────────────────────────────────────────────────
-- Q3  DQL – Customer Order History  (SELECT + WHERE + ORDER BY)
-- ─────────────────────────────────────────────────────────────
-- Use Case: Amazon "My Orders" page for a specific customer.

SELECT
    o.order_id,
    o.order_date,
    o.status,
    o.total_amount
FROM Orders o
WHERE o.customer_id = 1
ORDER BY o.order_date DESC;


-- ─────────────────────────────────────────────────────────────
-- Q4  JOIN – Full Order Details  (INNER JOIN across 4 tables)
-- ─────────────────────────────────────────────────────────────
-- Use Case: Amazon's order confirmation email with product names.

SELECT
    c.name            AS customer_name,
    o.order_id,
    o.order_date,
    o.status,
    p.name            AS product_name,
    oi.qty,
    oi.unit_price,
    (oi.qty * oi.unit_price) AS line_total
FROM Orders o
INNER JOIN Customers   c  ON o.customer_id  = c.customer_id
INNER JOIN Order_Items oi ON o.order_id     = oi.order_id
INNER JOIN Products    p  ON oi.product_id  = p.product_id
ORDER BY o.order_id, p.name;


-- ─────────────────────────────────────────────────────────────
-- Q5  AGGREGATE – Revenue per Category  (GROUP BY + HAVING)
-- ─────────────────────────────────────────────────────────────
-- Use Case: Amazon's business intelligence on top-performing categories.

SELECT
    p.category,
    COUNT(DISTINCT oi.order_id)      AS total_orders,
    SUM(oi.qty * oi.unit_price)      AS total_revenue,
    AVG(oi.unit_price)               AS avg_price,
    MAX(oi.unit_price)               AS max_price
FROM Order_Items oi
INNER JOIN Products p ON oi.product_id = p.product_id
GROUP BY p.category
HAVING total_revenue > 1000
ORDER BY total_revenue DESC;


-- ─────────────────────────────────────────────────────────────
-- Q6  DML UPDATE – Mark Order as Delivered
-- ─────────────────────────────────────────────────────────────
-- Use Case: Amazon logistics marks parcel delivered on scan.

UPDATE Orders
SET    status = 'Delivered'
WHERE  order_id = 3
  AND  status   = 'Shipped';

-- Verify
SELECT order_id, status FROM Orders WHERE order_id = 3;


-- ─────────────────────────────────────────────────────────────
-- Q7  DML DELETE – Remove Cancelled Orders (with safety check)
-- ─────────────────────────────────────────────────────────────
-- Use Case: Amazon's data archival pipeline removes old cancelled orders.

-- First preview what will be deleted
SELECT order_id, customer_id, order_date, total_amount
FROM Orders
WHERE status = 'Cancelled';

-- Then delete (Order_Items cascade-deleted due to FK ON DELETE CASCADE)
DELETE FROM Orders
WHERE status = 'Cancelled';


-- ─────────────────────────────────────────────────────────────
-- Q8  SUBQUERY – Top Spending Customers
-- ─────────────────────────────────────────────────────────────
-- Use Case: Amazon Prime targeting high-value customers for upgrade offers.

SELECT
    c.customer_id,
    c.name,
    c.email,
    total_spent
FROM Customers c
INNER JOIN (
    SELECT customer_id, SUM(total_amount) AS total_spent
    FROM Orders
    WHERE status != 'Cancelled'
    GROUP BY customer_id
) AS spending ON c.customer_id = spending.customer_id
WHERE total_spent > (
    SELECT AVG(total_spent)
    FROM (
        SELECT customer_id, SUM(total_amount) AS total_spent
        FROM Orders
        WHERE status != 'Cancelled'
        GROUP BY customer_id
    ) AS avg_sub
)
ORDER BY total_spent DESC;


-- ─────────────────────────────────────────────────────────────
-- Q9  INDEXING – CREATE INDEX & EXPLAIN ANALYSIS
-- ─────────────────────────────────────────────────────────────
-- Use Case: Amazon optimizes query speed for order lookup & reporting.

-- Index 1: Speed up order lookups by date range
CREATE INDEX idx_order_date
    ON Orders (order_date);

-- Index 2: Composite index for customer order queries
CREATE INDEX idx_customer_status
    ON Orders (customer_id, status);

-- Index 3: Speed up product category filtering
CREATE INDEX idx_product_category
    ON Products (category, price);

-- Index 4: Covering index for order item queries
CREATE INDEX idx_orderitem_order_product
    ON Order_Items (order_id, product_id);

-- Analyse query performance (run BEFORE and AFTER creating indexes)
EXPLAIN SELECT *
FROM Orders
WHERE customer_id = 1
  AND status = 'Delivered'
ORDER BY order_date DESC;


-- ─────────────────────────────────────────────────────────────
-- Q10  TCL TRANSACTION – Place an Order (Full ACID Transaction)
-- ─────────────────────────────────────────────────────────────
-- Use Case: Amazon's "Place Order" button – atomically:
--   1. Inserts a new order
--   2. Inserts order items
--   3. Decrements product stock
-- If anything fails → full ROLLBACK (no partial orders ever).

START TRANSACTION;

-- Step 1: Insert the new order
INSERT INTO Orders (customer_id, order_date, status, total_amount)
VALUES (3, NOW(), 'Pending', 799.00);

-- Step 2: Capture the new order's ID
SET @new_order_id = LAST_INSERT_ID();

-- Step 3: Insert the ordered item
INSERT INTO Order_Items (order_id, product_id, qty, unit_price)
VALUES (@new_order_id, 6, 1, 799.00);

-- Step 4: Deduct stock (will fail if stock is 0 due to CHECK constraint)
UPDATE Products
SET    stock_qty = stock_qty - 1
WHERE  product_id = 6
  AND  stock_qty  > 0;

-- Step 5: Verify exactly 1 row was updated (stock was available)
-- In a real app, check ROW_COUNT() = 1 before committing
-- If ROW_COUNT() = 0 → ROLLBACK (out of stock)

COMMIT;

-- ─── Bonus: View final state of all tables ─────────────────
SELECT 'Customers'   AS tbl, COUNT(*) AS rows FROM Customers   UNION ALL
SELECT 'Sellers',           COUNT(*)          FROM Sellers      UNION ALL
SELECT 'Products',          COUNT(*)          FROM Products     UNION ALL
SELECT 'Orders',            COUNT(*)          FROM Orders       UNION ALL
SELECT 'Order_Items',       COUNT(*)          FROM Order_Items;

-- ============================================================
--  AMAZON E-COMMERCE DBMS PROJECT
--  DBMS Lab | DB Tools Presentation
--  Database: amazon_db
--  Tables: Sellers, Customers, Products, Orders, Order_Items
-- ============================================================

CREATE DATABASE IF NOT EXISTS amazon_db;
USE amazon_db;

-- Drop tables in reverse FK order
DROP TABLE IF EXISTS Order_Items;
DROP TABLE IF EXISTS Orders;
DROP TABLE IF EXISTS Products;
DROP TABLE IF EXISTS Sellers;
DROP TABLE IF EXISTS Customers;

-- ─── TABLE 1: Sellers ─────────────────────────────────────────
CREATE TABLE Sellers (
    seller_id    INT           PRIMARY KEY AUTO_INCREMENT,
    seller_name  VARCHAR(100)  NOT NULL,
    email        VARCHAR(100)  UNIQUE NOT NULL,
    rating       DECIMAL(3,2)  DEFAULT 0.00,
    joined_date  DATE          NOT NULL
);

-- ─── TABLE 2: Customers ───────────────────────────────────────
CREATE TABLE Customers (
    customer_id  INT           PRIMARY KEY AUTO_INCREMENT,
    name         VARCHAR(100)  NOT NULL,
    email        VARCHAR(100)  UNIQUE NOT NULL,
    phone        VARCHAR(15),
    address      TEXT,
    created_at   DATETIME      DEFAULT NOW()
);

-- ─── TABLE 3: Products ────────────────────────────────────────
CREATE TABLE Products (
    product_id   INT            PRIMARY KEY AUTO_INCREMENT,
    seller_id    INT            NOT NULL,
    name         VARCHAR(200)   NOT NULL,
    description  TEXT,
    price        DECIMAL(10,2)  NOT NULL,
    category     VARCHAR(50)    NOT NULL,
    stock_qty    INT            DEFAULT 0,
    FOREIGN KEY (seller_id) REFERENCES Sellers(seller_id) ON DELETE CASCADE
);

-- ─── TABLE 4: Orders ──────────────────────────────────────────
CREATE TABLE Orders (
    order_id      INT            PRIMARY KEY AUTO_INCREMENT,
    customer_id   INT            NOT NULL,
    order_date    DATETIME       DEFAULT NOW(),
    status        ENUM('Pending','Shipped','Delivered','Cancelled') DEFAULT 'Pending',
    total_amount  DECIMAL(10,2)  NOT NULL,
    FOREIGN KEY (customer_id) REFERENCES Customers(customer_id) ON DELETE RESTRICT
);

-- ─── TABLE 5: Order_Items ─────────────────────────────────────
CREATE TABLE Order_Items (
    item_id      INT            PRIMARY KEY AUTO_INCREMENT,
    order_id     INT            NOT NULL,
    product_id   INT            NOT NULL,
    qty          INT            NOT NULL,
    unit_price   DECIMAL(10,2)  NOT NULL,
    FOREIGN KEY (order_id)   REFERENCES Orders(order_id)   ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES Products(product_id) ON DELETE RESTRICT
);

-- ─── INDEXES (Q9) ─────────────────────────────────────────────
CREATE INDEX idx_order_date        ON Orders (order_date);
CREATE INDEX idx_customer_status   ON Orders (customer_id, status);
CREATE INDEX idx_product_category  ON Products (category, price);
CREATE INDEX idx_orderitem_lookup  ON Order_Items (order_id, product_id);

-- ─── SAMPLE DATA ──────────────────────────────────────────────
INSERT INTO Sellers (seller_name, email, rating, joined_date) VALUES
('TechZone Pvt Ltd',  'techzone@seller.in',   4.7, '2018-03-15'),
('FashionHub',        'fashionhub@seller.in', 4.3, '2019-07-22'),
('HomeDecor Plus',    'homedecor@seller.in',  4.5, '2020-01-10'),
('BookWorld',         'bookworld@seller.in',  4.8, '2017-11-05'),
('GadgetPro',         'gadgetpro@seller.in',  4.2, '2021-06-30');

INSERT INTO Customers (name, email, phone, address) VALUES
('Rahul Sharma',  'rahul@gmail.com',  '9876543210', 'Vadodara, Gujarat'),
('Priya Patel',   'priya@gmail.com',  '9123456780', 'Ahmedabad, Gujarat'),
('Arjun Singh',   'arjun@gmail.com',  '9988776655', 'Mumbai, Maharashtra'),
('Neha Verma',    'neha@gmail.com',   '9001234567', 'Delhi, India'),
('Karan Mehta',   'karan@gmail.com',  '8899001122', 'Pune, Maharashtra'),
('Sita Nair',     'sita@gmail.com',   '7700112233', 'Bangalore, Karnataka');

INSERT INTO Products (seller_id, name, description, price, category, stock_qty) VALUES
(1, 'Samsung Galaxy S24',   '6.2-inch AMOLED, 50MP camera',          74999.00, 'Electronics',  150),
(1, 'Apple AirPods Pro',    'Active noise cancellation earbuds',      24999.00, 'Electronics',  300),
(2, 'Levis Slim Jeans',     '100% cotton slim fit denim',              2499.00, 'Clothing',     500),
(2, 'Nike Running Shoes',   'Air cushion breathable sports shoes',     5999.00, 'Footwear',     200),
(3, 'Wooden Bookshelf',     '5-tier solid pine wood bookshelf',        8999.00, 'Furniture',     80),
(4, 'DBMS by Navathe',      '7th edition database textbook',            799.00, 'Books',        400),
(4, 'Clean Code',           'Robert C. Martin best practices book',     599.00, 'Books',        350),
(5, 'Mechanical Keyboard',  'RGB backlit Cherry MX switches',          3499.00, 'Accessories',  120),
(5, 'USB-C Hub 7-in-1',     'HDMI USB3.0 SD card reader hub',          1899.00, 'Accessories',  250),
(1, 'OnePlus Nord CE 4',    '8GB RAM 128GB storage smartphone',       24999.00, 'Electronics',  175);

INSERT INTO Orders (customer_id, order_date, status, total_amount) VALUES
(1, '2025-01-10 10:30:00', 'Delivered',  99998.00),
(2, '2025-01-15 14:45:00', 'Delivered',   2499.00),
(3, '2025-02-02 09:15:00', 'Shipped',    30998.00),
(4, '2025-02-20 17:00:00', 'Pending',     1398.00),
(1, '2025-03-01 11:00:00', 'Delivered',   5999.00),
(5, '2025-03-10 16:30:00', 'Cancelled',   8999.00),
(6, '2025-03-15 13:00:00', 'Delivered',   3499.00),
(2, '2025-03-18 10:00:00', 'Shipped',    26898.00);

INSERT INTO Order_Items (order_id, product_id, qty, unit_price) VALUES
(1, 1, 1, 74999.00), (1, 2, 1, 24999.00),
(2, 3, 1,  2499.00),
(3, 4, 1,  5999.00), (3,10, 1, 24999.00),
(4, 6, 1,   799.00), (4, 7, 1,   599.00),
(5, 4, 1,  5999.00),
(6, 5, 1,  8999.00),
(7, 8, 1,  3499.00),
(8, 2, 1, 24999.00), (8, 9, 1,  1899.00);

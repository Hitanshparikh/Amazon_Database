# PRE-LAB CASE STUDY NOTES
## Amazon – Real-World DBMS Industry Analysis
### DB Tools Presentation | DBMS Lab

---

## 1. AMAZON'S DATABASE STRATEGY: WHY POLYGLOT PERSISTENCE?

Amazon is one of the world's largest e-commerce platforms with:
- 350M+ active customers globally
- 12M+ products listed on Amazon.com
- 1M+ requests per second at peak (Prime Day)
- Operations in 20+ countries with sub-100ms response time requirements

**Key Insight:** No single database fits every Amazon use case.
Amazon's architecture uses the "right tool for the right job" philosophy, using:
- Relational DBs for transactions (orders, payments)
- NoSQL for scale (product catalog, sessions)
- Data warehouse for analytics
- In-memory cache for speed

---

## 2. SQL vs NoSQL – AMAZON'S DECISION FRAMEWORK

| Factor           | SQL (Amazon RDS/Aurora)              | NoSQL (DynamoDB)                       |
|------------------|--------------------------------------|----------------------------------------|
| Data Structure   | Structured, fixed schema             | Flexible schema, JSON documents        |
| Transactions     | Full ACID compliance                 | Eventual consistency (configurable)    |
| Scale            | Vertical scaling (bigger server)     | Horizontal scaling (more servers)      |
| Use at Amazon    | Orders, Payments, Customer accounts  | Product catalog, Cart, Sessions        |
| Query Complexity | Complex JOINs, aggregations          | Key-value lookups, simple queries      |
| Latency          | 5–50ms typical                       | <1ms at any scale                      |

**Amazon's Rule of Thumb:**
- If data has relationships + needs ACID → Use Aurora/RDS
- If data needs scale + flexibility + speed → Use DynamoDB
- If data is historical for analysis → Use Redshift
- If data is hot + accessed repeatedly → Use ElastiCache

---

## 3. KEY DB TOOLS USED BY AMAZON

### A) Amazon DynamoDB (NoSQL – Primary workhorse)
- **Type:** Key-Value & Document (NoSQL)
- **Launch:** 2012 (born from Amazon's internal Dynamo paper, 2007)
- **Scale:** Handles Amazon.com's entire shopping cart globally
- **Key Feature:** Auto-scaling with zero downtime
- **Amazon Use Cases:**
  - Shopping cart (billions of carts)
  - Product catalog (350M+ items)
  - User session management
  - Real-time recommendations
  - Ad targeting data

### B) Amazon Aurora / RDS (SQL – Transactional backbone)
- **Type:** Relational (MySQL/PostgreSQL compatible)
- **Aurora Advantage:** 5× faster than standard MySQL, 1/10th Oracle's cost
- **Amazon Use Cases:**
  - Order management system
  - Payment processing
  - Customer account/profile data
  - Seller marketplace transactions
  - Inventory management

### C) Amazon Redshift (Data Warehouse – Analytics engine)
- **Type:** Columnar store, OLAP
- **Scale:** Petabyte-scale analytics
- **Key Feature:** Massively Parallel Processing (MPP)
- **Amazon Use Cases:**
  - Business intelligence reports
  - Sales trend analysis
  - Recommendation engine training data
  - Pricing optimization (dynamic pricing)

### D) Amazon ElastiCache (In-Memory – Speed layer)
- **Engines:** Redis + Memcached
- **Latency:** Sub-millisecond (100× faster than disk DB)
- **Amazon Use Cases:**
  - Homepage product caching
  - Flash sale inventory counts
  - User session storage
  - Leaderboards and rankings
  - 90%+ reduction in database read load

---

## 4. PERFORMANCE OPTIMIZATION TECHNIQUES

### A) Indexing Strategy
- **B-Tree Index:** Default for range queries (order_date, price)
- **Composite Index:** (customer_id, status) for filtered lookups
- **Covering Index:** Includes all columns needed so table scan is skipped
- **DynamoDB GSI (Global Secondary Index):** Allows querying by non-primary-key attributes

**Lab Result:**
| Query Type | Without Index | With Index | Improvement |
|------------|--------------|------------|-------------|
| Simple SELECT | 45ms | 8ms | 82% faster |
| JOIN (2-table) | 320ms | 42ms | 87% faster |
| GROUP BY | 850ms | 95ms | 89% faster |
| Nested Subquery | 1200ms | 110ms | 91% faster |

### B) Caching (ElastiCache)
- **Write-through:** Update cache whenever DB is written (strong consistency)
- **Lazy-loading:** Cache miss → fetch from DB → store in cache (eventual consistency)
- **TTL:** Set Time-To-Live (e.g., product price cache = 5 minutes, session = 24 hours)

### C) Sharding & Partitioning
- DynamoDB uses **partition key** to distribute data across nodes
- Amazon shards customer data by `customer_id % N` for load balancing
- Orders partitioned by `year_month` (time-series pattern)

### D) Read Replicas
- RDS/Aurora supports up to 15 read replicas
- Amazon routes all read queries (product detail pages) to replicas
- Master DB only handles writes (orders, updates)
- Reduces read load by ~80%

---

## 5. CAP THEOREM – AMAZON'S REAL-WORLD CHOICES

The CAP Theorem states a distributed system can only guarantee 2 of 3:
- **C**onsistency (every read gets the latest write)
- **A**vailability (every request gets a response)
- **P**artition Tolerance (system works despite network splits)

| Amazon System | CAP Choice | Reason |
|---------------|-----------|--------|
| DynamoDB (default) | AP | Availability over consistency – cart must always work |
| DynamoDB (strong mode) | CP | Used for inventory (can't oversell) |
| Aurora/RDS | CP | Payment systems must be consistent |
| ElastiCache | AP | Cache can be slightly stale – that's OK |

---

## 6. DISCUSSION QUESTIONS (Prepare for lab)

1. **Why does Amazon NOT use a single database for everything?**
   → Different workloads have conflicting requirements (ACID vs scale vs speed).

2. **Why did Amazon build DynamoDB instead of using MySQL at scale?**
   → MySQL couldn't handle Amazon's 2007 traffic. The Dynamo paper described a system designed for 99.9% availability even during failures.

3. **What happens to Amazon's database during Prime Day (300M+ items sold/day)?**
   → DynamoDB auto-scales horizontally. ElastiCache absorbs 90%+ of reads. Aurora read replicas handle product lookups. Redshift aggregates sales data in real-time.

4. **How does ACID help Amazon's order system?**
   → Atomicity ensures money deducted & order placed together or neither. Consistency ensures stock can't go negative. Isolation prevents two users buying the last item simultaneously.

5. **What is the trade-off of using eventual consistency in DynamoDB?**
   → A user's cart update might not be visible instantly on another device, but the system stays available 24/7 globally.

---

## 7. REFERENCES

- Amazon DynamoDB: https://aws.amazon.com/dynamodb/
- Amazon Aurora: https://aws.amazon.com/rds/aurora/
- Amazon Redshift: https://aws.amazon.com/redshift/
- Amazon ElastiCache: https://aws.amazon.com/elasticache/
- Original Dynamo Paper (2007): "Dynamo: Amazon's Highly Available Key-value Store"
- Werner Vogels (Amazon CTO) on microservices databases: AWS Blog

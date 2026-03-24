<?php
$page_title = 'Dashboard';
require_once 'includes/db.php';
require_once 'includes/header.php';

// Counts
$customers  = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM Customers"))[0];
$products   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM Products"))[0];
$orders     = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM Orders"))[0];
$sellers    = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM Sellers"))[0];
$revenue    = mysqli_fetch_row(mysqli_query($conn, "SELECT SUM(total_amount) FROM Orders WHERE status != 'Cancelled'"))[0];
$pending    = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM Orders WHERE status='Pending'"))[0];

// Recent orders
$recent_orders = mysqli_query($conn,
  "SELECT o.order_id, c.name, o.order_date, o.status, o.total_amount
   FROM Orders o JOIN Customers c ON o.customer_id = c.customer_id
   ORDER BY o.order_date DESC LIMIT 5");

// Category revenue
$cat_rev = mysqli_query($conn,
  "SELECT p.category, SUM(oi.qty * oi.unit_price) AS revenue
   FROM Order_Items oi JOIN Products p ON oi.product_id = p.product_id
   GROUP BY p.category ORDER BY revenue DESC");
?>

<div class="page-wrap">

  <!-- Hero -->
  <div class="hero">
    <h1>Amazon<span>DB</span> — DBMS Lab Project</h1>
    <p>A full-stack PHP + MySQL implementation of Amazon's e-commerce database. Covers 5 tables, 10 queries, and real industry use cases.</p>
    <div class="hero-tags">
      <span class="hero-tag"><strong>Tool:</strong> Amazon Aurora / MySQL</span>
      <span class="hero-tag"><strong>Industry:</strong> E-Commerce</span>
      <span class="hero-tag"><strong>Tables:</strong> 5</span>
      <span class="hero-tag"><strong>Queries:</strong> 10+</span>
      <span class="hero-tag"><strong>Stack:</strong> PHP · HTML · CSS · JS · phpMyAdmin</span>
    </div>
  </div>

  <!-- Stats -->
  <div class="stat-grid">
    <div class="stat-card" style="--accent-color:var(--orange)">
      <div class="stat-val" data-target="<?= $customers ?>"><?= $customers ?></div>
      <div class="stat-label">Customers</div>
      <div class="stat-icon">👤</div>
    </div>
    <div class="stat-card" style="--accent-color:var(--blue)">
      <div class="stat-val" data-target="<?= $products ?>"><?= $products ?></div>
      <div class="stat-label">Products</div>
      <div class="stat-icon">📦</div>
    </div>
    <div class="stat-card" style="--accent-color:var(--green)">
      <div class="stat-val" data-target="<?= $orders ?>"><?= $orders ?></div>
      <div class="stat-label">Orders</div>
      <div class="stat-icon">🛒</div>
    </div>
    <div class="stat-card" style="--accent-color:var(--purple)">
      <div class="stat-val" data-target="<?= $sellers ?>"><?= $sellers ?></div>
      <div class="stat-label">Sellers</div>
      <div class="stat-icon">🏪</div>
    </div>
    <div class="stat-card" style="--accent-color:var(--teal)">
      <div class="stat-val">₹<?= number_format($revenue/1000, 0) ?>K</div>
      <div class="stat-label">Total Revenue</div>
      <div class="stat-icon">💰</div>
    </div>
    <div class="stat-card" style="--accent-color:var(--red)">
      <div class="stat-val" data-target="<?= $pending ?>"><?= $pending ?></div>
      <div class="stat-label">Pending Orders</div>
      <div class="stat-icon">⏳</div>
    </div>
  </div>

  <div class="grid-2">

    <!-- Recent Orders -->
    <div class="card">
      <div class="card-title"><span class="dot"></span> Recent Orders</div>
      <div class="table-wrap">
        <table>
          <thead>
            <tr><th>#</th><th>Customer</th><th>Date</th><th>Status</th><th>Amount</th></tr>
          </thead>
          <tbody>
            <?php while ($row = mysqli_fetch_assoc($recent_orders)): ?>
            <tr>
              <td class="mono">#<?= $row['order_id'] ?></td>
              <td><?= htmlspecialchars($row['name']) ?></td>
              <td class="muted"><?= date('d M Y', strtotime($row['order_date'])) ?></td>
              <td>
                <?php
                $cls = ['Delivered'=>'green','Shipped'=>'blue','Pending'=>'orange','Cancelled'=>'red'];
                $c = $cls[$row['status']] ?? 'muted';
                ?>
                <span class="badge badge-<?= $c ?>"><?= $row['status'] ?></span>
              </td>
              <td>₹<?= number_format($row['total_amount'], 2) ?></td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
      <div class="mt-1">
        <a href="pages/orders.php" class="btn btn-outline btn-sm">View All Orders →</a>
      </div>
    </div>

    <!-- Category Revenue -->
    <div class="card">
      <div class="card-title"><span class="dot"></span> Revenue by Category</div>
      <div class="table-wrap">
        <table>
          <thead>
            <tr><th>Category</th><th>Revenue</th><th>Share</th></tr>
          </thead>
          <tbody>
            <?php
            $rows = [];
            $total_cat = 0;
            while ($r = mysqli_fetch_assoc($cat_rev)) { $rows[] = $r; $total_cat += $r['revenue']; }
            foreach ($rows as $r):
              $pct = $total_cat > 0 ? round(($r['revenue'] / $total_cat) * 100) : 0;
            ?>
            <tr>
              <td><?= htmlspecialchars($r['category']) ?></td>
              <td>₹<?= number_format($r['revenue'], 0) ?></td>
              <td>
                <div style="display:flex;align-items:center;gap:.5rem;">
                  <div style="flex:1;height:6px;background:var(--surface3);border-radius:3px;">
                    <div style="width:<?= $pct ?>%;height:6px;background:var(--orange);border-radius:3px;"></div>
                  </div>
                  <span class="muted" style="font-size:.78rem;white-space:nowrap"><?= $pct ?>%</span>
                </div>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

  </div><!-- /grid-2 -->

  <!-- DB Tools Info Card -->
  <div class="section-title"><span>⬡</span> DB Tools Used — Amazon's Real-World Stack</div>
  <div class="grid-3" style="margin-top:1rem;">
    <?php
    $tools = [
      ['DynamoDB',   'var(--orange)', 'NoSQL key-value store. Powers Amazon\'s shopping cart and product catalog at 350M+ item scale with single-digit ms latency.'],
      ['Aurora/RDS', 'var(--blue)',   'MySQL-compatible relational DB. Handles orders, payments, and customer accounts with full ACID compliance. 5× faster than standard MySQL.'],
      ['Redshift',   'var(--purple)', 'Data warehouse for petabyte-scale analytics. Powers Amazon\'s recommendation engine and dynamic pricing decisions.'],
      ['ElastiCache','var(--teal)',   'In-memory Redis/Memcached cache. Absorbs 90%+ of reads on Prime Day (1M+ req/sec). Sub-millisecond response time.'],
      ['S3',         'var(--green)',  'Object storage for product images, invoices, and data lake. Integrates with Redshift Spectrum for direct queries.'],
      ['RDS Proxy',  'var(--red)',    'Connection pooler that sits between application and RDS. Prevents connection exhaustion during traffic spikes.'],
    ];
    foreach ($tools as $t): ?>
    <div class="card" style="border-top: 3px solid <?= $t[1] ?>;">
      <div style="font-family:var(--font-display);font-weight:700;font-size:.95rem;color:<?= $t[1] ?>;margin-bottom:.5rem;"><?= $t[0] ?></div>
      <p style="font-size:.85rem;color:var(--text-muted);line-height:1.6;"><?= $t[2] ?></p>
    </div>
    <?php endforeach; ?>
  </div>

</div>

<?php require_once 'includes/footer.php'; ?>

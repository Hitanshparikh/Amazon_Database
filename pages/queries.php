<?php
$page_title = 'SQL Queries';
$base_path  = '../';
require_once '../includes/db.php';
require_once '../includes/header.php';

// Run all 10 queries
$q = [];

// Q1 - DDL (show table structure)
$q[1] = ['label'=>'Q1 — DDL','title'=>'CREATE TABLE Structure','type'=>'DDL',
  'color'=>'purple',
  'sql'=>"SHOW CREATE TABLE Orders",
  'desc'=>'DDL command showing the Orders table definition with all constraints, foreign keys, and indexes.',
  'result'=> mysqli_query($conn, "DESCRIBE Orders")];

// Q2 - INSERT (already done via forms — show last 3 inserts)
$q[2] = ['label'=>'Q2 — DML INSERT','title'=>'Recently Added Customers','type'=>'DML',
  'color'=>'green',
  'sql'=>"SELECT customer_id, name, email, created_at FROM Customers ORDER BY created_at DESC LIMIT 3",
  'desc'=>'DML INSERT — new records are added via the Customers page. This SELECT confirms recent inserts.',
  'result'=> mysqli_query($conn, "SELECT customer_id, name, email, created_at FROM Customers ORDER BY created_at DESC LIMIT 3")];

// Q3 - SELECT with WHERE + ORDER BY
$q[3] = ['label'=>'Q3 — SELECT','title'=>"Customer's Order History (customer_id = 1)",'type'=>'DQL',
  'color'=>'blue',
  'sql'=>"SELECT order_id, order_date, status, total_amount\nFROM Orders\nWHERE customer_id = 1\nORDER BY order_date DESC",
  'desc'=>'DQL SELECT with WHERE filter and ORDER BY — replicates Amazon\'s "My Orders" page.',
  'result'=> mysqli_query($conn, "SELECT order_id, order_date, status, total_amount FROM Orders WHERE customer_id = 1 ORDER BY order_date DESC")];

// Q4 - JOIN (4 tables)
$q[4] = ['label'=>'Q4 — JOIN','title'=>'Full Order Details (4-table JOIN)','type'=>'JOIN',
  'color'=>'orange',
  'sql'=>"SELECT c.name, o.order_id, o.status, p.name AS product,\n       oi.qty, oi.unit_price, (oi.qty*oi.unit_price) AS line_total\nFROM Orders o\nJOIN Customers c   ON o.customer_id  = c.customer_id\nJOIN Order_Items oi ON o.order_id    = oi.order_id\nJOIN Products p    ON oi.product_id = p.product_id\nORDER BY o.order_id",
  'desc'=>'INNER JOIN across 4 tables — mimics Amazon\'s order confirmation email with all item details.',
  'result'=> mysqli_query($conn, "SELECT c.name, o.order_id, o.status, p.name AS product, oi.qty, oi.unit_price, (oi.qty*oi.unit_price) AS line_total FROM Orders o JOIN Customers c ON o.customer_id=c.customer_id JOIN Order_Items oi ON o.order_id=oi.order_id JOIN Products p ON oi.product_id=p.product_id ORDER BY o.order_id")];

// Q5 - GROUP BY + HAVING + Aggregate
$q[5] = ['label'=>'Q5 — GROUP BY','title'=>'Revenue per Category (GROUP BY + HAVING)','type'=>'AGG',
  'color'=>'teal',
  'sql'=>"SELECT p.category, COUNT(DISTINCT oi.order_id) AS orders,\n       SUM(oi.qty * oi.unit_price) AS revenue,\n       ROUND(AVG(oi.unit_price),2) AS avg_price\nFROM Order_Items oi\nJOIN Products p ON oi.product_id = p.product_id\nGROUP BY p.category\nHAVING revenue > 1000\nORDER BY revenue DESC",
  'desc'=>'GROUP BY + HAVING + aggregate functions — powers Amazon\'s BI dashboard and category performance reports.',
  'result'=> mysqli_query($conn, "SELECT p.category, COUNT(DISTINCT oi.order_id) AS orders, SUM(oi.qty*oi.unit_price) AS revenue, ROUND(AVG(oi.unit_price),2) AS avg_price FROM Order_Items oi JOIN Products p ON oi.product_id=p.product_id GROUP BY p.category HAVING revenue>1000 ORDER BY revenue DESC")];

// Q6 - UPDATE
$q[6] = ['label'=>'Q6 — UPDATE','title'=>'Update Order Status (Mark as Delivered)','type'=>'DML',
  'color'=>'green',
  'sql'=>"UPDATE Orders SET status = 'Delivered'\nWHERE order_id = 3 AND status = 'Shipped';\n\n-- Verify:\nSELECT order_id, status FROM Orders WHERE order_id = 3",
  'desc'=>'DML UPDATE — Amazon logistics marks parcel as delivered when scanned at destination.',
  'result'=> mysqli_query($conn, "SELECT order_id, customer_id, status, total_amount FROM Orders WHERE order_id = 3")];

// Q7 - DELETE
$q[7] = ['label'=>'Q7 — DELETE','title'=>'Orders Table After Delete','type'=>'DML',
  'color'=>'red',
  'sql'=>"-- Q7: Delete cancelled orders\nDELETE FROM Orders WHERE status = 'Cancelled';\n\n-- Remaining orders:\nSELECT order_id, status FROM Orders ORDER BY order_id",
  'desc'=>'DML DELETE — removes cancelled orders. Order_Items are cascade-deleted via FOREIGN KEY constraint.',
  'result'=> mysqli_query($conn, "SELECT order_id, customer_id, status, total_amount FROM Orders ORDER BY order_id")];

// Q8 - Subquery
$q[8] = ['label'=>'Q8 — Subquery','title'=>'Top Spending Customers (above average)','type'=>'SUB',
  'color'=>'orange',
  'sql'=>"SELECT c.name, c.email, spending.total_spent\nFROM Customers c\nJOIN (\n  SELECT customer_id, SUM(total_amount) AS total_spent\n  FROM Orders WHERE status != 'Cancelled'\n  GROUP BY customer_id\n) AS spending ON c.customer_id = spending.customer_id\nWHERE spending.total_spent > (\n  SELECT AVG(s) FROM (\n    SELECT SUM(total_amount) AS s FROM Orders\n    WHERE status != 'Cancelled'\n    GROUP BY customer_id\n  ) t\n)\nORDER BY spending.total_spent DESC",
  'desc'=>'Nested subquery — identifies VIP customers for Amazon Prime upgrade targeting.',
  'result'=> mysqli_query($conn, "SELECT c.name, c.email, spending.total_spent FROM Customers c JOIN (SELECT customer_id, SUM(total_amount) AS total_spent FROM Orders WHERE status != 'Cancelled' GROUP BY customer_id) AS spending ON c.customer_id = spending.customer_id WHERE spending.total_spent > (SELECT AVG(s) FROM (SELECT SUM(total_amount) AS s FROM Orders WHERE status != 'Cancelled' GROUP BY customer_id) t) ORDER BY spending.total_spent DESC")];

// Q9 - INDEX + EXPLAIN
$q[9] = ['label'=>'Q9 — INDEX','title'=>'EXPLAIN with Index (Performance Analysis)','type'=>'IDX',
  'color'=>'blue',
  'sql'=>"-- Indexes created on import:\nCREATE INDEX idx_customer_status\n  ON Orders (customer_id, status);\n\n-- EXPLAIN shows index usage:\nEXPLAIN SELECT * FROM Orders\nWHERE customer_id = 1 AND status = 'Delivered'",
  'desc'=>'Index creation + EXPLAIN — demonstrates how indexing eliminates full table scans for faster queries.',
  'result'=> mysqli_query($conn, "EXPLAIN SELECT * FROM Orders WHERE customer_id = 1 AND status = 'Delivered'")];

// Q10 - TCL Transaction (show recent result)
$q[10] = ['label'=>'Q10 — TRANSACTION','title'=>'ACID Transaction Log (Recent Orders)','type'=>'TCL',
  'color'=>'purple',
  'sql'=>"START TRANSACTION;\n  INSERT INTO Orders (customer_id, status, total_amount)\n  VALUES (?, 'Pending', ?);\n  INSERT INTO Order_Items (order_id, product_id, qty, unit_price)\n  VALUES (LAST_INSERT_ID(), ?, ?, ?);\n  UPDATE Products SET stock_qty = stock_qty - ?\n  WHERE product_id = ?;\nCOMMIT;",
  'desc'=>'TCL Transaction — all 3 operations (INSERT order, INSERT items, UPDATE stock) succeed or all rollback. Use the Orders page to place a live order.',
  'result'=> mysqli_query($conn, "SELECT o.order_id, c.name, o.status, o.total_amount, o.order_date FROM Orders o JOIN Customers c ON o.customer_id=c.customer_id ORDER BY o.order_id DESC LIMIT 5")];
?>

<div class="page-wrap">
  <div class="page-header">
    <h1>SQL Queries</h1>
    <p>All 10 required queries — DDL, DML, DQL, JOIN, GROUP BY, Subquery, Index, Transaction</p>
  </div>

  <?php foreach ($q as $num => $query): ?>
  <div class="section-title">
    <span class="badge badge-<?= $query['color'] ?>" style="font-size:.78rem"><?= $query['label'] ?></span>
    <?= htmlspecialchars($query['title']) ?>
  </div>

  <p style="color:var(--text-muted);font-size:.88rem;margin-bottom:.7rem"><?= htmlspecialchars($query['desc']) ?></p>

  <div class="query-block">
    <pre><?php
      // Simple keyword highlighting
      $sql = htmlspecialchars($query['sql']);
      $keywords = ['SELECT','FROM','WHERE','JOIN','LEFT JOIN','INNER JOIN','INSERT INTO','UPDATE','DELETE FROM',
                   'GROUP BY','ORDER BY','HAVING','VALUES','SET','ON','AS','AND','OR','NOT','IN','LIMIT',
                   'START TRANSACTION','COMMIT','ROLLBACK','EXPLAIN','CREATE INDEX','DESCRIBE','COUNT','SUM','AVG','MAX','MIN'];
      foreach ($keywords as $kw) {
          $sql = preg_replace('/\b('.preg_quote($kw,'/').')\b/i', '<span class="kw">$1</span>', $sql);
      }
      // String literals
      $sql = preg_replace("/&#039;([^&#]*)&#039;/", "<span class='str'>'$1'</span>", $sql);
      // Numbers
      $sql = preg_replace('/\b(\d+(\.\d+)?)\b/', "<span class='num'>$1</span>", $sql);
      // Comments
      $sql = preg_replace('/(--.*)/', "<span class='cmt'>$1</span>", $sql);
      echo $sql;
    ?></pre>
  </div>

  <?php if ($query['result']): ?>
  <div class="card mb-2">
    <div class="card-title" style="font-size:.82rem;color:var(--text-muted);margin-bottom:.7rem">
      <span class="dot"></span> Live Query Result
    </div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <?php
            $fields = mysqli_fetch_fields($query['result']);
            foreach ($fields as $f) echo "<th>" . htmlspecialchars($f->name) . "</th>";
            ?>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = mysqli_fetch_row($query['result'])): ?>
          <tr>
            <?php foreach ($row as $cell): ?>
            <td><?= htmlspecialchars((string)$cell) ?></td>
            <?php endforeach; ?>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
  <?php endif; ?>

  <?php endforeach; ?>
</div>
<?php require_once '../includes/footer.php'; ?>

<?php
$page_title = 'Orders';
$base_path  = '../';
require_once '../includes/db.php';

$msg = $err = '';

// ── Q6: UPDATE status ─────────────────────────────────────────
if (isset($_POST['action']) && $_POST['action'] === 'update_status') {
    $id     = (int)$_POST['order_id'];
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $allowed = ['Pending','Shipped','Delivered','Cancelled'];
    if (in_array($status, $allowed)) {
        mysqli_query($conn, "UPDATE Orders SET status='$status' WHERE order_id=$id");
        $msg = "Order #$id status updated to $status.";
    }
}

// ── Q7: DELETE cancelled orders ───────────────────────────────
if (isset($_POST['action']) && $_POST['action'] === 'delete_cancelled') {
    $res = mysqli_query($conn, "DELETE FROM Orders WHERE status='Cancelled'");
    $affected = mysqli_affected_rows($conn);
    $msg = "Deleted $affected cancelled order(s).";
}

// ── Q10: ACID Transaction — Place a new order ──────────────────
if (isset($_POST['action']) && $_POST['action'] === 'place_order') {
    $customer_id = (int)$_POST['customer_id'];
    $product_id  = (int)$_POST['product_id'];
    $qty         = (int)$_POST['qty'];

    // Get product price and stock
    $prod = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT price, stock_qty, name FROM Products WHERE product_id = $product_id"));

    if (!$prod) {
        $err = "Product not found.";
    } elseif ($prod['stock_qty'] < $qty) {
        $err = "Insufficient stock. Available: {$prod['stock_qty']}";
    } else {
        $total = $prod['price'] * $qty;

        // BEGIN TRANSACTION
        mysqli_begin_transaction($conn);
        try {
            // Insert order
            mysqli_query($conn,
                "INSERT INTO Orders (customer_id, order_date, status, total_amount)
                 VALUES ($customer_id, NOW(), 'Pending', $total)");
            $order_id = mysqli_insert_id($conn);

            // Insert order item
            mysqli_query($conn,
                "INSERT INTO Order_Items (order_id, product_id, qty, unit_price)
                 VALUES ($order_id, $product_id, $qty, {$prod['price']})");

            // Deduct stock
            mysqli_query($conn,
                "UPDATE Products SET stock_qty = stock_qty - $qty WHERE product_id = $product_id");

            mysqli_commit($conn);
            $msg = "✅ Order #$order_id placed! {$prod['name']} × $qty = ₹" . number_format($total, 2) . " (ACID Transaction committed)";
        } catch (Exception $e) {
            mysqli_rollback($conn);
            $err = "Transaction rolled back: " . $e->getMessage();
        }
    }
}

require_once '../includes/header.php';

$customers = mysqli_query($conn, "SELECT customer_id, name FROM Customers ORDER BY name");
$products  = mysqli_query($conn, "SELECT product_id, name, price, stock_qty FROM Products WHERE stock_qty > 0 ORDER BY name");
$orders    = mysqli_query($conn,
  "SELECT o.order_id, c.name AS customer_name, o.order_date, o.status, o.total_amount,
          COUNT(oi.item_id) AS items
   FROM Orders o
   JOIN Customers c ON o.customer_id = c.customer_id
   LEFT JOIN Order_Items oi ON o.order_id = oi.order_id
   GROUP BY o.order_id
   ORDER BY o.order_date DESC");
?>
<div class="page-wrap">
  <div class="page-header">
    <h1>Orders</h1>
    <p>Place orders (ACID Transaction Q10), update status (Q6), delete cancelled (Q7)</p>
  </div>

  <?php if ($msg): ?><div class="alert alert-success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
  <?php if ($err): ?><div class="alert alert-error">❌ <?= htmlspecialchars($err) ?></div><?php endif; ?>

  <div class="grid-2 mb-2">
    <!-- Place Order -->
    <div class="card">
      <div class="card-title"><span class="dot"></span> Place New Order <span class="badge badge-purple" style="font-size:.7rem">Q10 — ACID Transaction</span></div>
      <form method="POST">
        <input type="hidden" name="action" value="place_order">
        <div class="form-group" style="margin-bottom:.8rem">
          <label>Customer</label>
          <select name="customer_id" required>
            <option value="">— Select Customer —</option>
            <?php while ($c = mysqli_fetch_assoc($customers)): ?>
            <option value="<?= $c['customer_id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="form-group" style="margin-bottom:.8rem">
          <label>Product</label>
          <select name="product_id" required>
            <option value="">— Select Product —</option>
            <?php while ($p = mysqli_fetch_assoc($products)): ?>
            <option value="<?= $p['product_id'] ?>">
              <?= htmlspecialchars($p['name']) ?> — ₹<?= number_format($p['price'],0) ?> (<?= $p['stock_qty'] ?> left)
            </option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="form-group" style="margin-bottom:.8rem">
          <label>Quantity</label>
          <input type="number" name="qty" min="1" value="1" required>
        </div>
        <div class="form-actions">
          <button type="submit" class="btn btn-primary">🛒 Place Order</button>
        </div>
      </form>
    </div>

    <!-- SQL: Transaction -->
    <div class="card">
      <div class="card-title"><span class="dot"></span> Q10 — ACID Transaction Code</div>
      <div class="query-block" style="margin:0">
        <pre style="font-size:.78rem"><span class="kw">START TRANSACTION</span>;

<span class="cmt">-- Insert order record</span>
<span class="kw">INSERT INTO</span> Orders (customer_id, status, total_amount)
<span class="kw">VALUES</span> (?, <span class="str">'Pending'</span>, ?);

<span class="cmt">-- Insert order items</span>
<span class="kw">INSERT INTO</span> Order_Items
  (order_id, product_id, qty, unit_price)
<span class="kw">VALUES</span> (LAST_INSERT_ID(), ?, ?, ?);

<span class="cmt">-- Deduct stock atomically</span>
<span class="kw">UPDATE</span> Products
<span class="kw">SET</span> stock_qty = stock_qty - ?
<span class="kw">WHERE</span> product_id = ?;

<span class="kw">COMMIT</span>; <span class="cmt">-- or ROLLBACK on error</span></pre>
      </div>
    </div>
  </div>

  <!-- Update / Delete Actions -->
  <div class="grid-2 mb-2">
    <div class="card">
      <div class="card-title"><span class="dot"></span> Q6 — UPDATE Order Status</div>
      <form method="POST" style="display:flex;gap:.75rem;align-items:flex-end;flex-wrap:wrap">
        <input type="hidden" name="action" value="update_status">
        <div class="form-group" style="flex:1;min-width:120px">
          <label>Order ID</label>
          <input type="number" name="order_id" min="1" placeholder="3" required>
        </div>
        <div class="form-group" style="flex:1;min-width:140px">
          <label>New Status</label>
          <select name="status" required>
            <option>Pending</option><option>Shipped</option>
            <option>Delivered</option><option>Cancelled</option>
          </select>
        </div>
        <button type="submit" class="btn btn-outline" style="margin-bottom:.05rem">Update</button>
      </form>
    </div>
    <div class="card">
      <div class="card-title"><span class="dot"></span> Q7 — DELETE Cancelled Orders</div>
      <p style="color:var(--text-muted);font-size:.88rem;margin-bottom:1rem">
        Remove all orders with status = 'Cancelled'. Order_Items are cascade-deleted via FK constraint.
      </p>
      <form method="POST">
        <input type="hidden" name="action" value="delete_cancelled">
        <button type="submit" class="btn btn-danger"
          data-confirm="Delete ALL cancelled orders permanently?">🗑 Delete All Cancelled</button>
      </form>
    </div>
  </div>

  <!-- Orders Table -->
  <div class="card">
    <div class="card-title flex-between">
      <span><span class="dot"></span> All Orders</span>
      <input id="tableSearch" type="text" placeholder="Search..." style="background:var(--surface2);border:1px solid var(--border);border-radius:7px;padding:.35rem .75rem;color:var(--text);font-size:.85rem;outline:none;width:200px;">
    </div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr><th>#</th><th>Customer</th><th>Date</th><th>Items</th><th>Total</th><th>Status</th></tr>
        </thead>
        <tbody>
          <?php while ($r = mysqli_fetch_assoc($orders)): ?>
          <?php
          $cls = ['Delivered'=>'green','Shipped'=>'blue','Pending'=>'orange','Cancelled'=>'red'];
          $c = $cls[$r['status']] ?? 'muted';
          ?>
          <tr>
            <td class="mono">#<?= $r['order_id'] ?></td>
            <td><strong><?= htmlspecialchars($r['customer_name']) ?></strong></td>
            <td class="muted"><?= date('d M Y, H:i', strtotime($r['order_date'])) ?></td>
            <td class="muted"><?= $r['items'] ?> item(s)</td>
            <td><strong>₹<?= number_format($r['total_amount'], 2) ?></strong></td>
            <td><span class="badge badge-<?= $c ?>"><?= $r['status'] ?></span></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php require_once '../includes/footer.php'; ?>

<?php
$page_title = 'Customers';
$base_path  = '../';
require_once '../includes/db.php';

$msg = $err = '';

// ── INSERT ────────────────────────────────────────────────────
if (isset($_POST['action']) && $_POST['action'] === 'add') {
    $name    = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email   = mysqli_real_escape_string($conn, trim($_POST['email']));
    $phone   = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $address = mysqli_real_escape_string($conn, trim($_POST['address']));
    if ($name && $email) {
        $sql = "INSERT INTO Customers (name, email, phone, address) VALUES ('$name','$email','$phone','$address')";
        mysqli_query($conn, $sql) ? $msg = "Customer added successfully!" : $err = mysqli_error($conn);
    } else { $err = "Name and email are required."; }
}

// ── DELETE ────────────────────────────────────────────────────
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM Customers WHERE customer_id = $id")
        ? $msg = "Customer deleted." : $err = mysqli_error($conn);
}

require_once '../includes/header.php';

$customers = mysqli_query($conn,
  "SELECT c.*, COUNT(o.order_id) AS order_count
   FROM Customers c LEFT JOIN Orders o ON c.customer_id = o.customer_id
   GROUP BY c.customer_id ORDER BY c.created_at DESC");
?>
<div class="page-wrap">
  <div class="page-header flex-between">
    <div>
      <h1>Customers</h1>
      <p>Manage customer records — INSERT, SELECT, DELETE (Q1, Q2, Q3)</p>
    </div>
  </div>

  <?php if ($msg): ?><div class="alert alert-success">✅ <?= htmlspecialchars($msg) ?></div><?php endif; ?>
  <?php if ($err): ?><div class="alert alert-error">❌ <?= htmlspecialchars($err) ?></div><?php endif; ?>

  <!-- ADD FORM -->
  <div class="card mb-2">
    <div class="card-title"><span class="dot"></span> Add New Customer</div>
    <form method="POST">
      <input type="hidden" name="action" value="add">
      <div class="form-grid">
        <div class="form-group">
          <label>Full Name *</label>
          <input type="text" name="name" placeholder="Rahul Sharma" required>
        </div>
        <div class="form-group">
          <label>Email *</label>
          <input type="email" name="email" placeholder="rahul@gmail.com" required>
        </div>
        <div class="form-group">
          <label>Phone</label>
          <input type="text" name="phone" placeholder="9876543210">
        </div>
        <div class="form-group">
          <label>Address</label>
          <input type="text" name="address" placeholder="City, State">
        </div>
      </div>
      <div class="form-actions">
        <button type="submit" class="btn btn-primary">+ Add Customer</button>
      </div>
    </form>
  </div>

  <!-- SQL BLOCK -->
  <div class="query-block">
    <div class="query-meta">
      <span class="query-label">Q2 — INSERT &nbsp;|&nbsp; Q3 — SELECT with ORDER BY</span>
    </div>
    <pre><span class="cmt">-- Q2: Insert a new customer (DML)</span>
<span class="kw">INSERT INTO</span> Customers (name, email, phone, address)
<span class="kw">VALUES</span> (<span class="str">'Rahul Sharma'</span>, <span class="str">'rahul@gmail.com'</span>, <span class="str">'9876543210'</span>, <span class="str">'Vadodara'</span>);

<span class="cmt">-- Q3: Select all customers with their order count (DQL)</span>
<span class="kw">SELECT</span> c.*, <span class="kw">COUNT</span>(o.order_id) <span class="kw">AS</span> order_count
<span class="kw">FROM</span> Customers c
<span class="kw">LEFT JOIN</span> Orders o <span class="kw">ON</span> c.customer_id = o.customer_id
<span class="kw">GROUP BY</span> c.customer_id
<span class="kw">ORDER BY</span> c.created_at <span class="kw">DESC</span>;</pre>
  </div>

  <!-- TABLE -->
  <div class="card">
    <div class="card-title flex-between">
      <span><span class="dot"></span> All Customers</span>
      <input id="tableSearch" type="text" placeholder="Search..." style="background:var(--surface2);border:1px solid var(--border);border-radius:7px;padding:.35rem .75rem;color:var(--text);font-size:.85rem;outline:none;width:200px;">
    </div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Address</th><th>Orders</th><th>Joined</th><th>Action</th></tr>
        </thead>
        <tbody>
          <?php while ($r = mysqli_fetch_assoc($customers)): ?>
          <tr>
            <td class="mono"><?= $r['customer_id'] ?></td>
            <td><strong><?= htmlspecialchars($r['name']) ?></strong></td>
            <td class="muted"><?= htmlspecialchars($r['email']) ?></td>
            <td class="muted"><?= htmlspecialchars($r['phone']) ?></td>
            <td class="muted"><?= htmlspecialchars($r['address']) ?></td>
            <td><span class="badge badge-orange"><?= $r['order_count'] ?> orders</span></td>
            <td class="muted"><?= date('d M Y', strtotime($r['created_at'])) ?></td>
            <td>
              <a href="?delete=<?= $r['customer_id'] ?>"
                 class="btn btn-danger btn-sm"
                 data-confirm="Delete <?= htmlspecialchars($r['name']) ?>? This cannot be undone.">Delete</a>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php require_once '../includes/footer.php'; ?>

<?php
$page_title = 'Sellers';
$base_path  = '../';
require_once '../includes/db.php';

$msg = $err = '';

if (isset($_POST['action']) && $_POST['action'] === 'add') {
    $name  = mysqli_real_escape_string($conn, trim($_POST['seller_name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $rating= (float)$_POST['rating'];
    $date  = mysqli_real_escape_string($conn, $_POST['joined_date']);
    if ($name && $email) {
        mysqli_query($conn,
            "INSERT INTO Sellers (seller_name, email, rating, joined_date)
             VALUES ('$name','$email',$rating,'$date')")
            ? $msg = "Seller added!" : $err = mysqli_error($conn);
    } else { $err = "Name and email are required."; }
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM Sellers WHERE seller_id = $id")
        ? $msg = "Seller deleted." : $err = mysqli_error($conn);
}

require_once '../includes/header.php';

$sellers = mysqli_query($conn,
    "SELECT s.*, COUNT(p.product_id) AS product_count
     FROM Sellers s LEFT JOIN Products p ON s.seller_id = p.seller_id
     GROUP BY s.seller_id ORDER BY s.rating DESC");
?>
<div class="page-wrap">
  <div class="page-header">
    <h1>Sellers</h1>
    <p>Manage seller accounts — part of the 5-table schema (Table 1)</p>
  </div>

  <?php if ($msg): ?><div class="alert alert-success">✅ <?= htmlspecialchars($msg) ?></div><?php endif; ?>
  <?php if ($err): ?><div class="alert alert-error">❌ <?= htmlspecialchars($err) ?></div><?php endif; ?>

  <div class="card mb-2">
    <div class="card-title"><span class="dot"></span> Add New Seller</div>
    <form method="POST">
      <input type="hidden" name="action" value="add">
      <div class="form-grid">
        <div class="form-group">
          <label>Seller Name *</label>
          <input type="text" name="seller_name" placeholder="TechZone Pvt Ltd" required>
        </div>
        <div class="form-group">
          <label>Email *</label>
          <input type="email" name="email" placeholder="seller@amazon.in" required>
        </div>
        <div class="form-group">
          <label>Rating (0–5)</label>
          <input type="number" name="rating" step="0.1" min="0" max="5" value="4.0">
        </div>
        <div class="form-group">
          <label>Joined Date</label>
          <input type="date" name="joined_date" value="<?= date('Y-m-d') ?>">
        </div>
      </div>
      <div class="form-actions">
        <button type="submit" class="btn btn-primary">+ Add Seller</button>
      </div>
    </form>
  </div>

  <div class="card">
    <div class="card-title"><span class="dot"></span> All Sellers</div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr><th>ID</th><th>Name</th><th>Email</th><th>Rating</th><th>Products</th><th>Joined</th><th>Action</th></tr>
        </thead>
        <tbody>
          <?php while ($r = mysqli_fetch_assoc($sellers)): ?>
          <tr>
            <td class="mono"><?= $r['seller_id'] ?></td>
            <td><strong><?= htmlspecialchars($r['seller_name']) ?></strong></td>
            <td class="muted"><?= htmlspecialchars($r['email']) ?></td>
            <td>
              <span style="color:var(--orange)">★</span>
              <strong><?= number_format($r['rating'],1) ?></strong>
            </td>
            <td><span class="badge badge-blue"><?= $r['product_count'] ?> products</span></td>
            <td class="muted"><?= date('d M Y', strtotime($r['joined_date'])) ?></td>
            <td>
              <a href="?delete=<?= $r['seller_id'] ?>" class="btn btn-danger btn-sm"
                 data-confirm="Delete seller <?= htmlspecialchars($r['seller_name']) ?>?">Delete</a>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php require_once '../includes/footer.php'; ?>

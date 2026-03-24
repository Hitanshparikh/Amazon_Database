<?php
$page_title = 'Products';
$base_path  = '../';
require_once '../includes/db.php';

$msg = $err = '';

if (isset($_POST['action']) && $_POST['action'] === 'add') {
    $seller_id   = (int)$_POST['seller_id'];
    $name        = mysqli_real_escape_string($conn, trim($_POST['name']));
    $description = mysqli_real_escape_string($conn, trim($_POST['description']));
    $price       = (float)$_POST['price'];
    $category    = mysqli_real_escape_string($conn, trim($_POST['category']));
    $stock_qty   = (int)$_POST['stock_qty'];
    if ($name && $price > 0 && $seller_id) {
        $sql = "INSERT INTO Products (seller_id,name,description,price,category,stock_qty)
                VALUES ($seller_id,'$name','$description',$price,'$category',$stock_qty)";
        mysqli_query($conn, $sql) ? $msg = "Product added!" : $err = mysqli_error($conn);
    } else { $err = "Name, price and seller are required."; }
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM Products WHERE product_id = $id")
        ? $msg = "Product deleted." : $err = mysqli_error($conn);
}

require_once '../includes/header.php';

$sellers  = mysqli_query($conn, "SELECT seller_id, seller_name FROM Sellers ORDER BY seller_name");
$products = mysqli_query($conn,
  "SELECT p.*, s.seller_name FROM Products p
   JOIN Sellers s ON p.seller_id = s.seller_id
   ORDER BY p.category, p.name");
?>
<div class="page-wrap">
  <div class="page-header">
    <h1>Products</h1>
    <p>Manage product inventory — INSERT, SELECT with JOIN, UPDATE stock (Q2, Q4)</p>
  </div>

  <?php if ($msg): ?><div class="alert alert-success">✅ <?= htmlspecialchars($msg) ?></div><?php endif; ?>
  <?php if ($err): ?><div class="alert alert-error">❌ <?= htmlspecialchars($err) ?></div><?php endif; ?>

  <div class="card mb-2">
    <div class="card-title"><span class="dot"></span> Add New Product</div>
    <form method="POST">
      <input type="hidden" name="action" value="add">
      <div class="form-grid">
        <div class="form-group">
          <label>Product Name *</label>
          <input type="text" name="name" placeholder="Samsung Galaxy S24" required>
        </div>
        <div class="form-group">
          <label>Seller *</label>
          <select name="seller_id" required>
            <option value="">— Select Seller —</option>
            <?php
            $sellers_arr = [];
            while ($s = mysqli_fetch_assoc($sellers)) {
                $sellers_arr[] = $s;
                echo "<option value='{$s['seller_id']}'>{$s['seller_name']}</option>";
            }
            ?>
          </select>
        </div>
        <div class="form-group">
          <label>Category *</label>
          <select name="category" required>
            <?php foreach (['Electronics','Clothing','Footwear','Books','Furniture','Accessories'] as $c): ?>
            <option><?= $c ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label>Price (₹) *</label>
          <input type="number" name="price" step="0.01" min="1" placeholder="1999.00" required>
        </div>
        <div class="form-group">
          <label>Stock Qty</label>
          <input type="number" name="stock_qty" min="0" placeholder="100">
        </div>
        <div class="form-group">
          <label>Description</label>
          <input type="text" name="description" placeholder="Short description">
        </div>
      </div>
      <div class="form-actions">
        <button type="submit" class="btn btn-primary">+ Add Product</button>
      </div>
    </form>
  </div>

  <div class="query-block">
    <div class="query-meta">
      <span class="query-label">Q4 — SELECT with JOIN (Products + Sellers)</span>
    </div>
    <pre><span class="kw">SELECT</span> p.*, s.seller_name
<span class="kw">FROM</span> Products p
<span class="kw">JOIN</span> Sellers s <span class="kw">ON</span> p.seller_id = s.seller_id
<span class="kw">ORDER BY</span> p.category, p.name;</pre>
  </div>

  <div class="card">
    <div class="card-title flex-between">
      <span><span class="dot"></span> All Products</span>
      <input id="tableSearch" type="text" placeholder="Search..." style="background:var(--surface2);border:1px solid var(--border);border-radius:7px;padding:.35rem .75rem;color:var(--text);font-size:.85rem;outline:none;width:200px;">
    </div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr><th>ID</th><th>Name</th><th>Category</th><th>Seller</th><th>Price</th><th>Stock</th><th>Action</th></tr>
        </thead>
        <tbody>
          <?php while ($r = mysqli_fetch_assoc($products)): ?>
          <?php
          $cats = ['Electronics'=>'orange','Clothing'=>'blue','Footwear'=>'teal',
                   'Books'=>'green','Furniture'=>'purple','Accessories'=>'red'];
          $cc = $cats[$r['category']] ?? 'muted';
          $low = $r['stock_qty'] < 20;
          ?>
          <tr>
            <td class="mono"><?= $r['product_id'] ?></td>
            <td><strong><?= htmlspecialchars($r['name']) ?></strong><br><span class="muted" style="font-size:.78rem"><?= htmlspecialchars(substr($r['description'],0,50)) ?></span></td>
            <td><span class="badge badge-<?= $cc ?>"><?= $r['category'] ?></span></td>
            <td class="muted"><?= htmlspecialchars($r['seller_name']) ?></td>
            <td><strong>₹<?= number_format($r['price'], 2) ?></strong></td>
            <td>
              <span class="badge badge-<?= $low ? 'red' : 'green' ?>"><?= $r['stock_qty'] ?> units</span>
            </td>
            <td>
              <a href="?delete=<?= $r['product_id'] ?>"
                 class="btn btn-danger btn-sm"
                 data-confirm="Delete <?= htmlspecialchars($r['name']) ?>?">Delete</a>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php require_once '../includes/footer.php'; ?>

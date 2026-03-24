<?php
$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? htmlspecialchars($page_title) . ' — ' : '' ?>Amazon DBMS Project</title>
    <link rel="stylesheet" href="<?= $base_path ?? '' ?>css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
</head>
<body>

<nav class="navbar">
    <a class="nav-brand" href="<?= $base_path ?? '' ?>index.php">
        <span class="brand-icon">⬡</span>
        <span>Amazon<strong>DB</strong></span>
    </a>
    <ul class="nav-links">
        <li><a href="<?= $base_path ?? '' ?>index.php"         class="<?= $current_page==='index'       ?'active':'' ?>">Dashboard</a></li>
        <li><a href="<?= $base_path ?? '' ?>pages/customers.php" class="<?= $current_page==='customers'  ?'active':'' ?>">Customers</a></li>
        <li><a href="<?= $base_path ?? '' ?>pages/products.php"  class="<?= $current_page==='products'   ?'active':'' ?>">Products</a></li>
        <li><a href="<?= $base_path ?? '' ?>pages/orders.php"    class="<?= $current_page==='orders'     ?'active':'' ?>">Orders</a></li>
        <li><a href="<?= $base_path ?? '' ?>pages/sellers.php"   class="<?= $current_page==='sellers'    ?'active':'' ?>">Sellers</a></li>
        <li><a href="<?= $base_path ?? '' ?>pages/queries.php"   class="<?= $current_page==='queries'    ?'active':'' ?>">SQL Queries</a></li>
        <li><a href="<?= $base_path ?? '' ?>pages/analytics.php" class="<?= $current_page==='analytics'  ?'active':'' ?>">Analytics</a></li>
    </ul>
</nav>

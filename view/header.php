<?php
// VIEW: shared page header. The controller sets $page_title, $active_page, and $cart_count.
$page_title  = $page_title  ?? 'Summit Trail Outfitters';
$active_page = $active_page ?? '';
$cart_count  = $cart_count  ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($page_title); ?> | Summit Trail Outfitters</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="logo" href="index.php">&#9650; Summit Trail <span>Outfitters</span></a>
        <nav class="main-nav">
            <a href="index.php" class="<?php echo $active_page === 'home' ? 'active' : ''; ?>">Home</a>
            <a href="index.php?action=list_products" class="<?php echo $active_page === 'catalog' ? 'active' : ''; ?>">Catalog</a>
            <a href="index.php?action=view_cart" class="<?php echo $active_page === 'cart' ? 'active' : ''; ?>">&#128722; Cart
                <span class="cart-badge" title="Items in cart"><?php echo (int)$cart_count; ?></span></a>
        </nav>
    </div>
</header>
<main class="container">

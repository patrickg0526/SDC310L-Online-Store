<?php
// VIEW: shopping cart. Expects $items and $totals (both from the model) and $flash (message + type).
// The totals are calculated in the model; this view only displays them.
include 'view/header.php';
?>
<div class="page-heading">
    <h1>Shopping Cart</h1>
    <span class="item-count"><?php echo (int)$cart_count; ?> item<?php echo $cart_count === 1 ? '' : 's'; ?></span>
</div>

<?php if ($flash['message'] !== '') : ?>
    <div class="notice notice-<?php echo $flash['type'] === 'error' ? 'error' : 'success'; ?>"><?php echo e($flash['message']); ?></div>
<?php endif; ?>

<table class="data-table">
    <thead>
        <tr>
            <th>Product ID</th>
            <th>Product Name</th>
            <th class="num">Quantity</th>
            <th class="num">Product Cost</th>
            <th class="num">Product Total</th>
        </tr>
    </thead>
    <tbody>
    <?php if (count($items) === 0) : ?>
        <tr>
            <td colspan="5" class="empty">Your cart is empty. <a href="index.php?action=list_products">Browse the catalog</a> to add products.</td>
        </tr>
    <?php else : ?>
        <?php foreach ($items as $item) : ?>
            <tr>
                <td><?php echo (int)$item['product_id']; ?></td>
                <td class="name"><?php echo e($item['product_name']); ?></td>
                <td class="num"><?php echo (int)$item['quantity']; ?></td>
                <td class="num"><?php echo format_money($item['product_cost']); ?></td>
                <td class="num"><?php echo format_money($item['product_total']); ?></td>
            </tr>
        <?php endforeach; ?>
    <?php endif; ?>
    </tbody>
</table>

<div class="cart-bottom">
    <table class="totals">
        <tr><th>Total of Items Ordered</th><td><?php echo format_money($totals['subtotal']); ?></td></tr>
        <tr><th>Tax (5%)</th><td><?php echo format_money($totals['tax']); ?></td></tr>
        <tr><th>Shipping &amp; Handling (10%)</th><td><?php echo format_money($totals['shipping']); ?></td></tr>
        <tr class="grand"><th>Order Total</th><td><?php echo format_money($totals['total']); ?></td></tr>
    </table>
    <div class="cart-buttons">
        <a class="btn btn-secondary" href="index.php?action=list_products">&larr; Continue Shopping</a>
        <form method="post" action="index.php" class="inline-form">
            <button class="btn btn-primary" name="action" value="checkout"
                <?php echo count($items) === 0 ? 'disabled' : ''; ?>>Check Out</button>
        </form>
    </div>
</div>
<?php include 'view/footer.php'; ?>

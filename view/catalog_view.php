<?php
// VIEW: product catalog. Expects $products (from the model) and $flash (status message + type).
include 'view/header.php';
?>
<div class="page-heading">
    <h1>Product Catalog</h1>
    <a class="btn btn-secondary" href="index.php?action=view_cart">View Cart &rarr;</a>
</div>

<?php if ($flash['message'] !== '') : ?>
    <div class="notice notice-<?php echo $flash['type'] === 'error' ? 'error' : 'success'; ?>"><?php echo e($flash['message']); ?></div>
<?php endif; ?>

<table class="data-table">
    <thead>
        <tr>
            <th>Product ID</th>
            <th>Product Name</th>
            <th>Product Description</th>
            <th class="num">Product Cost</th>
            <th class="num">Quantity in Cart</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($products as $product) : ?>
        <?php $id = (int)$product['product_id']; $qty = (int)$product['quantity']; ?>
        <tr>
            <td><?php echo $id; ?></td>
            <td class="name"><?php echo e($product['product_name']); ?></td>
            <td class="desc"><?php echo e($product['product_description']); ?></td>
            <td class="num"><?php echo format_money($product['product_cost']); ?></td>
            <td class="num qty"><?php echo $qty; ?></td>
            <td class="actions">
                <form method="post" action="index.php" class="inline-form">
                    <input type="hidden" name="product_id" value="<?php echo $id; ?>">
                    <button class="btn btn-small" name="action" value="decrease" title="Decrease quantity"
                        <?php echo $qty === 0 ? 'disabled' : ''; ?>>&minus;</button>
                    <button class="btn btn-small" name="action" value="increase" title="Increase quantity">+</button>
                    <button class="btn btn-small btn-primary" name="action" value="add_to_cart">Add to Cart</button>
                    <button class="btn btn-small btn-danger" name="action" value="remove"
                        <?php echo $qty === 0 ? 'disabled' : ''; ?>>Remove</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php include 'view/footer.php'; ?>

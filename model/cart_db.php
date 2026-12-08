<?php
// MODEL: queries for the cart table and the order-total business rules.
// Every query that uses a value from the user is a prepared statement.

const TAX_RATE      = 0.05;  // 5% tax on items ordered
const SHIPPING_RATE = 0.10;  // 10% shipping & handling on the pre-tax total

// CREATE / UPDATE: add one of the product to the cart.
// Inserts a new cart row if the product is not in the cart yet, otherwise adds 1 to the quantity.
function add_to_cart($product_id)
{
    $stmt = get_db()->prepare('INSERT INTO cart (product_id, quantity) VALUES (?, 1)
                               ON DUPLICATE KEY UPDATE quantity = quantity + 1');
    $stmt->execute([$product_id]);
}

// UPDATE: increase the quantity by 1 (same as adding one more to the cart).
function increase_quantity($product_id)
{
    add_to_cart($product_id);
}

// UPDATE: decrease the quantity by 1. The quantity can never go below 0;
// when it reaches 0 the product's row is removed from the cart.
function decrease_quantity($product_id)
{
    $db = get_db();
    $stmt = $db->prepare('UPDATE cart SET quantity = quantity - 1
                          WHERE product_id = ? AND quantity > 0');
    $stmt->execute([$product_id]);

    $stmt = $db->prepare('DELETE FROM cart WHERE product_id = ? AND quantity <= 0');
    $stmt->execute([$product_id]);
}

// DELETE: remove the product from the cart completely (quantity back to 0).
function remove_from_cart($product_id)
{
    $stmt = get_db()->prepare('DELETE FROM cart WHERE product_id = ?');
    $stmt->execute([$product_id]);
}

// READ: products in the cart with a quantity of at least 1, plus each product total.
function get_cart_items()
{
    $sql = 'SELECT p.product_id, p.product_name, c.quantity, p.product_cost,
                   (c.quantity * p.product_cost) AS product_total
            FROM cart c
            JOIN products p ON p.product_id = c.product_id
            WHERE c.quantity >= 1
            ORDER BY p.product_id';
    return get_db()->query($sql)->fetchAll();
}

// BUSINESS LOGIC: calculate the order totals from the cart items.
// Tax is 5% of the items ordered; shipping & handling is 10% of the pre-tax total.
function calculate_totals(array $items)
{
    $subtotal = 0.0;
    foreach ($items as $item) {
        $subtotal += $item['quantity'] * $item['product_cost'];
    }
    $subtotal = round($subtotal, 2);
    $tax      = round($subtotal * TAX_RATE, 2);
    $shipping = round($subtotal * SHIPPING_RATE, 2);

    return [
        'subtotal' => $subtotal,
        'tax'      => $tax,
        'shipping' => $shipping,
        'total'    => round($subtotal + $tax + $shipping, 2),
    ];
}

// READ: total number of items in the cart (used for the cart badge in the header).
function get_cart_count()
{
    return (int)get_db()->query('SELECT COALESCE(SUM(quantity), 0) FROM cart')->fetchColumn();
}

// DELETE: check out - clear every product from the cart.
function clear_cart()
{
    get_db()->exec('DELETE FROM cart');
}

<?php
// MODEL: queries for the products table.

// READ: every product with its current quantity in the cart (0 if not in the cart).
function get_products()
{
    $sql = 'SELECT p.product_id, p.product_name, p.product_description, p.product_cost,
                   COALESCE(c.quantity, 0) AS quantity
            FROM products p
            LEFT JOIN cart c ON c.product_id = p.product_id
            ORDER BY p.product_id';
    return get_db()->query($sql)->fetchAll();
}

// READ: one product's name, or an empty string if the product ID does not exist.
function get_product_name($product_id)
{
    $stmt = get_db()->prepare('SELECT product_name FROM products WHERE product_id = ?');
    $stmt->execute([$product_id]);
    $name = $stmt->fetchColumn();
    return $name === false ? '' : (string)$name;
}

// READ: true if the product ID exists in the catalog.
function product_exists($product_id)
{
    return get_product_name($product_id) !== '';
}

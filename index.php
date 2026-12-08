<?php
// CONTROLLER: the single entry point for the store.
// Reads the action from the request, validates input, calls the model,
// and loads the matching view. The views never run SQL, and the model never prints HTML.
session_start();

require 'model/database.php';
require 'model/product_db.php';
require 'model/cart_db.php';
require 'view/helpers.php';

// Actions that change the cart. These are only accepted from a POST form.
$cart_actions = ['add_to_cart', 'increase', 'decrease', 'remove'];

// Actions that only display a page.
$page_actions = ['home', 'list_products', 'view_cart'];

// Store a one-time status message to show on the next page load.
// $type is 'success' (green) or 'error' (red).
function set_flash($message, $type = 'success')
{
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

// Get (and clear) the one-time status message. Returns ['message' => '', ...] if there is none.
function get_flash()
{
    $flash = $_SESSION['flash'] ?? ['message' => '', 'type' => 'success'];
    unset($_SESSION['flash']);
    if (!is_array($flash)) {
        $flash = ['message' => (string)$flash, 'type' => 'success'];
    }
    return $flash;
}

// Send the browser to another action (Post/Redirect/Get, so a refresh never repeats a change).
function redirect_to($action)
{
    header('Location: index.php?action=' . $action);
    exit();
}

// Read the action: POST first (forms), then GET (links). Default is the home page.
$is_post = $_SERVER['REQUEST_METHOD'] === 'POST';
$action  = $is_post ? ($_POST['action'] ?? '') : ($_GET['action'] ?? 'home');

try {
    // ---------- Actions that change data (POST only) ----------
    if ($is_post) {
        if ($action === 'checkout') {
            $had_items = count(get_cart_items()) > 0;
            clear_cart();
            set_flash($had_items ? 'Thank you for your order! Your cart has been cleared.' : 'Your cart was already empty.',
                $had_items ? 'success' : 'error');
            redirect_to('list_products');
        }

        if (!in_array($action, $cart_actions, true)) {
            set_flash('That action is not allowed.', 'error');
            redirect_to('list_products');
        }

        $product_id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $name       = ($product_id === false || $product_id === null) ? '' : get_product_name($product_id);
        if ($name === '') {
            set_flash('That product could not be found.', 'error');
            redirect_to('list_products');
        }

        switch ($action) {
            case 'add_to_cart':
                add_to_cart($product_id);
                set_flash("Added 1 $name to your cart.");
                break;
            case 'increase':
                increase_quantity($product_id);
                set_flash("Increased the quantity of $name.");
                break;
            case 'decrease':
                decrease_quantity($product_id);
                set_flash("Decreased the quantity of $name.");
                break;
            case 'remove':
                remove_from_cart($product_id);
                set_flash("Removed $name from your cart.");
                break;
        }
        redirect_to('list_products');
    }

    // ---------- Actions that display a page (GET) ----------
    if (!in_array($action, $page_actions, true)) {
        $action = 'list_products';   // unknown action (or a cart change sent by GET): just show the catalog
    }

    $flash      = get_flash();
    $cart_count = get_cart_count();   // shown in the header's cart badge

    switch ($action) {
        case 'home':
            $page_title  = 'Home';
            $active_page = 'home';
            include 'view/home_view.php';
            break;

        case 'list_products':
            $products    = get_products();
            $page_title  = 'Catalog';
            $active_page = 'catalog';
            include 'view/catalog_view.php';
            break;

        case 'view_cart':
            $items       = get_cart_items();
            $totals      = calculate_totals($items);
            $page_title  = 'Shopping Cart';
            $active_page = 'cart';
            include 'view/cart_view.php';
            break;
    }
} catch (PDOException $e) {
    $error_message = 'We are unable to reach the store database right now. Please try again later.';
    include 'view/database_error.php';
}

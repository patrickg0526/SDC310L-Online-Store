# Summit Trail Outfitters - SDC310L Online Store

PHP / MySQL course project for SDC310L Server-Side Scripting with PHP Lab.
A simplified online store with a product catalog and a shopping cart.

## Project structure (MVC - Week 4)
```
index.php              Controller - the single entry point. Reads the action, validates input,
                       calls the model, and loads the view.
model/
  database.php         PDO connection (least-privilege store_user account)
  product_db.php       product queries (get_products, get_product_name, product_exists)
  cart_db.php          cart queries (add, increase, decrease, remove, get items, clear)
                       and the order-total business rules (5% tax, 10% shipping & handling)
view/
  header.php, footer.php   shared layout
  home_view.php            home page
  catalog_view.php         product catalog with Add to Cart, +, -, and Remove
  cart_view.php            cart items, totals, Continue Shopping, and Check Out
  database_error.php       friendly database error page
  helpers.php              display helpers (currency formatting, HTML escaping)
css/styles.css         shared store styling
db/create_db.sql       database, tables, seed products, and application user
```

Controller actions (`index.php?action=...`):

| Action | Method | What it does |
|---|---|---|
| `home` (default) | GET | Home page |
| `list_products` | GET | Product catalog with quantity in cart |
| `view_cart` | GET | Shopping cart and order totals |
| `add_to_cart` | POST | Add one of the product to the cart |
| `increase` / `decrease` | POST | Change the quantity by 1 (never below 0) |
| `remove` | POST | Remove the product from the cart |
| `checkout` | POST | Clear the cart and return to the catalog |

## Week 4 - Architecture: Applying MVC
- Re-architected the Week 3 code into Model, View, and Controller on the `mvc-refactor` branch,
  then merged it into `main` with a pull request.
- `catalog.php`, `cart.php`, `database.php`, `database_error.php`, and `includes/` were replaced by
  `index.php` (controller), `model/`, and `view/`. All links and forms now go through `index.php`.
- No database structure changes this week (`db/create_db.sql` is unchanged).

## Week 2 - Database and Application Framework
- `db/create_db.sql` - creates the `online_store` database, the `products` and `cart` tables,
  six starting products, and a least-privilege application user.
- `index.php` - home page / entry point
- `catalog.php` - catalog page shell (product table, cart controls)
- `cart.php` - shopping cart page shell (cart table, totals, Continue Shopping / Check Out)
- `includes/` - shared `header.php` and `footer.php`
- `css/styles.css` - shared store styling

## Week 3 - Adding Database Support
- `database.php` - PDO connection using the least-privilege `store_user` account, with a friendly
  error page (`database_error.php`) if the connection or a query fails
- `includes/cart_functions.php` - CRUD functions: get products, add to cart, increase/decrease
  quantity (never below 0), remove from cart, get cart items, calculate totals, clear cart
- `catalog.php` - catalog loaded from the database with working Add to Cart, +, -, and Remove buttons
- `cart.php` - cart items (quantity of at least 1), product totals, 5% tax, 10% shipping & handling,
  order total, Continue Shopping, and Check Out (clears the cart and returns to the catalog)

## Setup (XAMPP 7.4)
1. Start Apache and MySQL in the XAMPP Control Panel.
2. In phpMyAdmin, open the **SQL** tab, paste the contents of `db/create_db.sql`, and click **Go**
   (or run `mysql -u root < db/create_db.sql`).
3. Place this folder at `C:\xampp\htdocs\SDC310L-Online-Store`.
4. Browse to http://localhost/SDC310L-Online-Store/

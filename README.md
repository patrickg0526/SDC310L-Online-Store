# Summit Trail Outfitters - SDC310L Online Store

PHP / MySQL course project for SDC310L Server-Side Scripting with PHP Lab.
A simplified online store with a product catalog and a shopping cart.

## Project structure (MVC)
```
index.php              Controller - the single entry point. Reads the action, validates input,
                       calls the model, and loads the view.
model/
  database.php         PDO connection (least-privilege store_user account)
  product_db.php       product queries (get_products, get_product_name)
  cart_db.php          cart queries (add, increase, decrease, remove, get items, item count, clear)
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

## Week 5 - Finalizing the Application
- Added a cart item-count badge to the navigation on every page and an item count on the cart page.
- Status messages are now styled by type: green for successful cart changes, red for errors
  (invalid product, action not allowed, checking out an empty cart).
- Button hover and keyboard focus styles, and a better layout on small screens.
- Removed the unused `product_exists()` function and updated the comments in the model, view, and controller files.
- Tested every catalog and cart requirement plus invalid input and a database connection failure
  (see the Test Description document submitted with Week 5).
- No database structure changes this week (`db/create_db.sql` is unchanged).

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

---

# Project Summary

## Project Name: Summit Trail Outfitters Online Store

## Project Description
Summit Trail Outfitters is a simplified online store for hiking gear, built as a PHP and MySQL web
application for SDC310L. Shoppers can browse a catalog of six products, add products to their cart,
adjust quantities up or down (never below 0), remove products, review their cart with product totals,
5% tax, 10% shipping & handling, and an order total, and check out to clear the cart. The application
uses the Model-View-Controller (MVC) pattern with `index.php` as the controller.

## Project Tasks
- **Task 1: Plan the project (Week 1)**
  - Wrote the requirements and broke each week's work into tasks in the project plan
- **Task 2: Create the database and application framework (Week 2)**
  - Created the GitHub repository and the `online_store` database (products and cart tables, seed data)
  - Built the page layout, shared header/footer, and store styling
- **Task 3: Add database support (Week 3)**
  - Connected to MySQL with PDO and a least-privilege database user
  - Added the CRUD operations for the catalog and cart, and the order-total calculations
- **Task 4: Re-architect with MVC (Week 4)**
  - Moved the code into a model, views, and a single controller on a separate branch
  - Merged the branch into `main` with a pull request after regression testing
- **Task 5: Finalize and test the application (Week 5)**
  - Finished the styling and error handling, tested every requirement, and fixed defects
  - Wrote the test description and retrospective documents and tagged the final release

## Project Skills Learned
- Server-side scripting with PHP (forms, sessions, redirects, input validation)
- Database design and SQL with MySQL/MariaDB
- Secure database access with PDO prepared statements
- The Model-View-Controller (MVC) architecture
- Version control with Git and GitHub (branches, pull requests, tags, and releases)
- Project planning, status reporting, and testing

## Language Used
- **PHP 7.4**: server-side logic, controller, and model
- **SQL (MySQL/MariaDB)**: database, tables, and queries
- **HTML and CSS**: page layout and store styling

## Development Process Used
- **Iterative weekly development**: each week had a planned set of tasks, a status update in the
  project plan, and a tagged release on GitHub (Phase-2 through Phase-5).

## Notes
- Requires XAMPP (Apache, PHP 7.4, MySQL/MariaDB). See the Setup section above.
- Run `db/create_db.sql` before opening the site; it creates the database, tables, products,
  and the `store_user` account the application uses.
- The database password in `model/database.php` is a local development value only.

## Link to Project
[SDC310L-Online-Store Repository](https://github.com/patrickg0526/SDC310L-Online-Store)

<?php
// VIEW: friendly error page shown when the database cannot be reached or a query fails.
// The raw database error is never shown to the user.
$page_title    = 'Database Error';
$active_page   = '';
$error_message = $error_message ?? 'Something went wrong while talking to the store database.';
include 'view/header.php';
?>
<div class="page-heading">
    <h1>Sorry, something went wrong</h1>
</div>
<div class="notice notice-error">
    <?php echo e($error_message); ?>
</div>
<p><a class="btn btn-secondary" href="index.php?action=list_products">&larr; Back to the Catalog</a></p>
<?php include 'view/footer.php'; ?>

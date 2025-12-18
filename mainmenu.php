<?php
/*
 * File: Provides the main navigation interface for the application.
 * Programmer Name: 87
 */
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Main Menu</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="main-wrapper">
    <div class="card menu-card">
        <div class="page-header">
            <h1>Main Menu</h1>
            <p class="subtitle">Choose an action to perform.</p>
        </div>

        <div class="button-container">
            <form action="customers.php" method="get">
                <input type="submit" value="List Customers">
            </form>

            <form action="products.php" method="get">
                <input type="submit" value="List Products">
            </form>

            <form action="insert_purchase.php" method="get">
                <input type="submit" value="Insert New Purchase">
            </form>

            <form action="insert_customer.php" method="get">
                <input type="submit" value="Insert New Customer">
            </form>

            <form action="delete_customer.php" method="get">
                <input type="submit" value="Delete Customer">
            </form>

            <form action="customer_quantity.php" method="get">
                <input type="submit" value="List Customers Purchase Quantity">
            </form>

            <form action="unpurchased_products.php" method="get">
                <input type="submit" value="List Un-Purchased Products">
            </form>
        </div>
    </div>
</div>
</body>
</html>

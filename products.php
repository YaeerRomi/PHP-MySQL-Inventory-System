<?php
/*
 * File: Displays a list of all products with dynamic sorting capability.
 * Programmer Name: 87
 */

require_once __DIR__ . '/db.php'; // Include database connection file

$previous = "javascript:history.go(-1)"; // Default back link
if (isset($_SERVER['HTTP_REFERER'])) {
    $previous = $_SERVER['HTTP_REFERER']; // Set back link to the previous page
}

$field     = 'description'; // Default sort field
$direction = 'ASC'; // Default sort direction

if ($_SERVER['REQUEST_METHOD'] === 'POST') { // Check if form was submitted for sorting
    if (!empty($_POST['order_field'])) {
        $field = $_POST['order_field']; // Update sort field from form data
    }
    if (!empty($_POST['order_direction'])) {
        $direction = $_POST['order_direction']; // Update sort direction from form data
    }
}

$query = " 
    SELECT * FROM product
    ORDER BY $field $direction
    "; // Query to fetch all products with the selected sort order

$result = mysqli_query($connection, $query); // Execute the query
if (!$result) {
    die("Query failed: " . mysqli_error($connection)); // Handle query failure
}
?>


<!DOCTYPE html>
<html>
    <head>
        <title>Assignment 3</title>
        <link rel="stylesheet" href="styles.css">
    </head>
    <body>
    <div class="main-wrapper">
        <div class="card">
            <div class="page-header">
                <h1>Products</h1>
                <p class="subtitle">View all products and sort by description or price.</p>
            </div>
           <form action="" method="post">
            <label for="order-direction"><strong>
                    Choose table order (Ascending/Descending and Description/Price):
                </strong>
            </label>
            <br>


            <select id="order-direction" name="order_direction">
                <option value="ASC" <?= ($direction == 'ASC') ? 'selected' : '' ?>>Ascending</option>
                <option value="DESC" <?= ($direction == 'DESC') ? 'selected' : '' ?>>Descending</option>
            </select>

            <br><br>

            <select id="order-field" name="order_field">
                <option value="cost" <?= ($field == 'cost') ? 'selected' : '' ?>>Price</option>
                <option value="description" <?= ($field == 'description') ? 'selected' : '' ?>>Description</option>
            </select>

            <input type="submit" value="Apply Sort" class="btn">
            </form>


            <h2>Product List</h2>
            <table>
                <caption>All Products (Ordered by <?= htmlspecialchars($field) . '/' . htmlspecialchars($direction) ?>)</caption>
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Description</th>
                    <th class="num">Price</th>
                    <th class="num">Quantity</th>
                </tr>
                </thead>
                <tbody>
                <?php if (mysqli_num_rows($result) === 0): ?>
                    <tr>
                        <td colspan="3">No products found.</td>
                    </tr>
                <?php else: ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['prodID']) ?></td>
                            <td><?= htmlspecialchars($row['description']) ?></td>
                            <td class="num">$<?= number_format((float)$row['cost'], 2) ?></td>
                            <td class="num"><?= htmlspecialchars($row['quantityonhand']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php endif; ?>
                </tbody>
            </table>

            <div class="page-footer">
                <a href="mainmenu.php" class="btn">Back to Main Menu</a>
            </div>
        </div>
    </div>
    </body>
</html>

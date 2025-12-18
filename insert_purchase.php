<?php
/*
 * File: Handles the insertion or update of a customer's product purchase quantity.
 * Programmer Name: 87
 */

require_once __DIR__ . '/db.php'; // Include database connection file

/** @var mysqli $connection */

$cquery = "
    SELECT cusID, firstname, lastname, city, phonenumber, agentID
    FROM customer
    ORDER BY lastname, firstname
"; // Query to fetch all customers for the dropdown
$pquery = "
    SELECT prodID, description, cost, quantityonhand
    FROM product
    ORDER BY description
"; // Query to fetch all products for the dropdown

$cresult = mysqli_query($connection, $cquery); // Execute customer query
if (!$cresult) {
    die("Customer query failed: " . mysqli_error($connection)); // Handle customer query failure
}

$presult = mysqli_query($connection, $pquery); // Execute product query
if (!$presult) {
    die("Product query failed: " . mysqli_error($connection)); // Handle product query failure
}

$customers = []; // Initialize array to hold customer data
while ($row = mysqli_fetch_assoc($cresult)) {
    $customers[] = $row; // Fetch all customer records
}

$products = []; // Initialize array to hold product data
while ($product = mysqli_fetch_assoc($presult)) {
    $products[] = $product; // Fetch all product records
}

mysqli_free_result($presult); // Free product result set memory
mysqli_free_result($cresult); // Free customer result set memory

// If no customers/products, we can't insert purchases
if (empty($customers) || empty($products)) {
    die("No customers or products available to create purchases."); // Check if customers or products exist
}

// Defaults: first customer/product in the list
$currentCus  = $customers[0]['cusID']  ?? null; // Set default selected customer ID
$currentProd = $products[0]['prodID'] ?? null; // Set default selected product ID

$successMessage = null; // Initialize success message variable
$errorMessage   = null; // Initialize error message variable

if ($_SERVER['REQUEST_METHOD'] === 'POST') { // Check if form was submitted
    $selectedCus   = $_POST['customer-selected'] ?? null; // Get selected customer ID
    $selectedProd  = $_POST['product-selected'] ?? null; // Get selected product ID
    $quantityInput = $_POST['quantity'] ?? null; // Get quantity input

    if (!empty($selectedCus)) {
        $currentCus = $selectedCus; // Keep selected customer in dropdown
    }
    if (!empty($selectedProd)) {
        $currentProd = $selectedProd; // Keep selected product in dropdown
    }

    if (!is_numeric($quantityInput) || (int)$quantityInput <= 0) {
        $errorMessage = "Quantity must be a positive number."; // Validate quantity input
    } else {
        $quantity = (int)$quantityInput;

        $validCusIds  = array_column($customers, 'cusID'); // Get array of all valid customer IDs
        $validProdIds = array_column($products, 'prodID'); // Get array of all valid product IDs

        if (!in_array($selectedCus, $validCusIds, true)) {
            $errorMessage = "Invalid customer ID."; // Validate customer ID
        } elseif (!in_array($selectedProd, $validProdIds, true)) {
            $errorMessage = "Invalid product ID."; // Validate product ID
        } else {
            $cusID  = mysqli_real_escape_string($connection, $selectedCus); // Sanitize customer ID
            $prodID = mysqli_real_escape_string($connection, $selectedProd); // Sanitize product ID

            $checkQuery = "
                SELECT quantity
                FROM purchases
                WHERE cusID = '$cusID'
                  AND prodID = '$prodID'
            "; // Query to check for existing purchase record
            $checkResult = mysqli_query($connection, $checkQuery);
            if (!$checkResult) {
                die("Purchase lookup failed: " . mysqli_error($connection)); // Handle lookup query failure
            }

            if (mysqli_num_rows($checkResult) === 0) { // If purchase record does not exist
                mysqli_free_result($checkResult);

                $insertQuery = "
                    INSERT INTO purchases (cusID, prodID, quantity)
                    VALUES ('$cusID', '$prodID', $quantity)
                "; // SQL to insert a new purchase
                $insertResult = mysqli_query($connection, $insertQuery);
                if (!$insertResult) {
                    $errorMessage = "Failed to insert new purchase: " . mysqli_error($connection); // Handle insert failure
                } else {
                    $successMessage = "New purchase inserted successfully."; // Set success message for insertion
                }
            } else { // If purchase record exists
                $existing = mysqli_fetch_assoc($checkResult);
                mysqli_free_result($checkResult);

                $oldQty    = (int)$existing['quantity'];
                $newQty    = $oldQty + $quantity; // Calculate new total quantity
                $updateQuery = "
                    UPDATE purchases
                    SET quantity = $newQty
                    WHERE cusID = '$cusID'
                      AND prodID = '$prodID'
                "; // SQL to update existing quantity
                $updateResult = mysqli_query($connection, $updateQuery);
                if (!$updateResult) {
                    $errorMessage = "Failed to update existing purchase: " . mysqli_error($connection); // Handle update failure
                } else {
                    $successMessage = "Existing purchase updated from $oldQty to $newQty."; // Set success message for update
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Insert Purchase</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="main-wrapper">
    <div class="card">
        <div class="page-header">
            <h1>Purchase a New Item</h1>
            <p class="subtitle">
                Select the customer, product, and quantity to record a new purchase.
                If the purchase already exists, the quantity will be increased.
            </p>
        </div>

        <?php if ($errorMessage): ?>
            <div class="notice" style="background-color:#fee2e2;color:#991b1b;border-color:#fecaca;">
                <?= htmlspecialchars($errorMessage) ?>
            </div>
        <?php elseif ($successMessage): ?>
            <div class="notice" style="background-color:#dcfce7;color:#166534;border-color:#bbf7d0;">
                <?= htmlspecialchars($successMessage) ?>
            </div>
        <?php endif; ?>

        <form action="" method="post">
            <div class="detail-grid">
                <div class="detail-item">
                    <label for="customer-selected"><strong>Choose a customer</strong></label>
                    <select id="customer-selected" name="customer-selected">
                        <?php foreach ($customers as $row): ?>
                            <option
                                    value="<?= htmlspecialchars($row['cusID']) ?>"
                                    <?= ($currentCus === $row['cusID']) ? 'selected' : '' ?>
                            >
                                <?= htmlspecialchars($row['lastname'] . ', ' . $row['firstname']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="detail-item">
                    <label for="product-selected"><strong>Choose a product</strong></label>
                    <select id="product-selected" name="product-selected">
                        <?php foreach ($products as $row): ?>
                            <option
                                    value="<?= htmlspecialchars($row['prodID']) ?>"
                                    <?= ($currentProd === $row['prodID']) ? 'selected' : '' ?>
                            >
                                <?= htmlspecialchars($row['description']) ?>
                                (<?= '$' . number_format((float)$row['cost'], 2) ?>,
                                Qty on hand: <?= htmlspecialchars($row['quantityonhand']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="detail-item">
                    <label for="quantity"><strong>Quantity to purchase</strong></label>
                    <input
                            type="number"
                            id="quantity"
                            name="quantity"
                            min="1"
                            step="1"
                            required
                    >
                </div>
            </div>

            <input type="submit" value="Submit Purchase" class="btn">
        </form>

        <h2>Customer List</h2>
        <table>
            <caption>All Customers (Alphabetical by last name)</caption>
            <thead>
            <tr>
                <th>ID</th>
                <th>Last</th>
                <th>First</th>
                <th>City</th>
                <th>Phone</th>
                <th>Agent</th>
                <th>Details</th>
            </tr>
            </thead>
            <tbody>
            <?php if (empty($customers)): ?>
                <tr>
                    <td colspan="7">No customers found.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($customers as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['cusID']) ?></td>
                        <td><?= htmlspecialchars($row['lastname']) ?></td>
                        <td><?= htmlspecialchars($row['firstname']) ?></td>
                        <td><?= htmlspecialchars($row['city']) ?></td>
                        <td><?= htmlspecialchars($row['phonenumber']) ?></td>
                        <td><?= htmlspecialchars($row['agentID']) ?></td>
                        <td>
                            <a href="customer.php?id=<?= urlencode($row['cusID']) ?>">
                                View
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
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

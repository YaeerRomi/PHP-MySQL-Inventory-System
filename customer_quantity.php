<?php
/*
 * File: Shows purchase quantity of specific product and quantity of > N + 1
 * Programmer Name: 87
 */

require_once __DIR__ . '/db.php'; // Include database connection file

/** @var mysqli $connection */

$rows = []; // Initialize array for query results
$products = []; // Initialize array for product dropdown
$selectedProdID = ''; // Store selected product ID
$quantityThreshold = ''; // Store entered threshold N
$searchAttempted = false; // Flag to track if the search button was pressed

// Load all products for the dropdown
$pquery = "SELECT prodID, description FROM product ORDER BY description"; // Query to fetch all product descriptions
$presult = mysqli_query($connection, $pquery);
if ($presult) { // Check if product query succeeded
    while ($product = mysqli_fetch_assoc($presult)) {
        $products[] = $product; // Store products
    }
    mysqli_free_result($presult); // Free memory
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') { // Process form submission
    $searchAttempted = true;
    $selectedProdID = $_POST['prodID'] ?? ''; // Get selected product ID
    $quantityThreshold = $_POST['quantity_threshold'] ?? ''; // Get quantity threshold

    $isValid = true;
    // Check if a product was selected
    if (empty($selectedProdID)) {
        $isValid = false;
    }
    // Check if quantity is a valid non-negative number
    if (!is_numeric($quantityThreshold) || (int)$quantityThreshold < 0) {
        $isValid = false;
    }

    if ($isValid) { // Proceed only if validation passed
        // Calculate minimum quantity: N + 1
        $minQuantity = intval($quantityThreshold) + 1;

        // Formulate and execute the query, hardcoding 'purchases' table name
        $sql = "
            SELECT 
                c.firstname, 
                c.lastname, 
                p.description, 
                pu.quantity
            FROM customer c
            JOIN purchases pu ON c.cusID = pu.cusID
            JOIN product p ON pu.prodID = p.prodID
            WHERE pu.prodID = ? AND pu.quantity >= ?
            ORDER BY c.lastname, c.firstname
        ";

        if ($stmt = $connection->prepare($sql)) {
            $stmt->bind_param('si', $selectedProdID, $minQuantity); // Bind parameters
            $stmt->execute();
            $result = $stmt->get_result(); // Get result set

            while ($row = $result->fetch_assoc()) {
                $rows[] = $row; // Fetch results
            }
            $stmt->close(); // Close prepared statement
        }
    }
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Customer Purchase Threshold</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="main-wrapper">
    <div class="card">
        <div class="page-header">
            <h1>Customer Purchase Threshold</h1>
            <p class="muted">Find customers who bought more than a specified quantity of a specific product.</p>
        </div>

        <?php if (empty($products)): ?>
            <div class="error">
                Error: The list of products could not be loaded from the database.
            </div>
        <?php endif; ?>

        <form method="post" action="">
            <div class="detail-grid">
                <div class="detail-item">
                    <label for="prodID">Select Product *</label>
                    <select id="prodID" name="prodID" required>
                        <option value="">-- choose product --</option>
                        <?php foreach ($products as $p): ?>
                            <option
                                    value="<?= htmlspecialchars($p['prodID']) ?>"
                                    <?= ($selectedProdID === $p['prodID']) ? 'selected' : '' ?>
                            >
                                <?= htmlspecialchars($p['description']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="detail-item">
                    <label for="quantity_threshold">Quantity Threshold (N)</label>
                    <input
                            type="number"
                            id="quantity_threshold"
                            name="quantity_threshold"
                            min="0"
                            step="1"
                            value="<?= htmlspecialchars($quantityThreshold) ?>"
                            placeholder="e.g., enter 8"
                            required
                    >
                    <small class="muted">Customers who bought N+1 or more items will be listed.</small>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn">Search Customers</button>
            </div>
        </form>

        <h2>Results (Quantity > N)</h2>
        <?php if ($searchAttempted): ?>
            <?php if (!$isValid): ?>
                <p class="notice error">
                    Please check your product selection and ensure the quantity threshold is a valid non-negative number.
                </p>
            <?php elseif (empty($rows)): ?>
                <p class="notice">
                    No customers found who met the purchase threshold for product.
                </p>
            <?php else: ?>
                <table>
                    <caption>Customers who purchased at least <?= intval($quantityThreshold) + 1 ?> items</caption>
                    <thead>
                    <tr>
                        <th>Customer Name</th>
                        <th>Product Description</th>
                        <th class="num">Quantity Purchased</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['lastname'] . ', ' . $row['firstname']) ?></td>
                            <td><?= htmlspecialchars($row['description']) ?></td>
                            <td class="num"><?= htmlspecialchars($row['quantity']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        <?php endif; ?>

        <div class="page-footer">
            <a href="mainmenu.php" class="btn">Back to Main Menu</a>
        </div>
    </div>
</div>
</body>
</html>

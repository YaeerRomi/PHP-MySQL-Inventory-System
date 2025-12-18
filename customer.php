<?php
/*
 * File: Displays detailed information for a single customer and lists their purchases.
 * Programmer Name: 87
 */

require_once __DIR__ . '/db.php'; // Include database connection file

if (!isset($_GET['id'])) {
    die("No customer ID provided."); // Terminate if no customer ID is passed in the URL
}

$previous = "javascript:history.go(-1)"; // Default back link action
if(isset($_SERVER['HTTP_REFERER'])) {
    $previous = $_SERVER['HTTP_REFERER']; // Set back link to the previous page
}

$cusID = $_GET['id']; // Get the customer ID from the URL parameter

$query = " SELECT 
     c.cusID, 
     c.firstname, 
     c.lastname, 
     c.city, 
     c.phonenumber, 
     c.agentID,
     pu.prodID, 
     p.description, 
     p.cost, 
     pu.quantity 
    FROM customer AS c 
    LEFT JOIN purchases AS pu 
    ON c.cusID=pu.cusID
    LEFT JOIN product AS p 
    ON pu.prodID = p.prodID
    WHERE  c.cusID = '$cusID'
 "; // Query to get customer details and all their purchased products (if any)

$result = mysqli_query($connection, $query); // Execute the query
if (!$result) {
    die("Query failed: " . mysqli_error($connection)); // Handle query failure
}

$rows = []; // Initialize array to store query results
while ($row = mysqli_fetch_assoc($result)) {
    $rows[] = $row; // Fetch all rows
}

mysqli_free_result($result); // Free up memory used by the result set

if (empty($rows)) {
    die("Customer not found."); // Terminate if no customer record is found
}

$customer = $rows[0]; // The first row contains the customer's main details

$purchases = []; // Initialize array to store purchase details
foreach ($rows as $row) {
    if ($row['prodID'] !== null) {
        $purchases[] = $row; // Separate purchase records from the customer details
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Customer Details</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="main-wrapper">
        <div class="card">
            <div class="page-header">
                <?php if ($customer): ?>
                <h1>Customer Details</h1>
                <p><strong>ID:</strong> <?= htmlspecialchars($customer['cusID']) ?></p>
                <p><strong>Name:</strong> <?= htmlspecialchars($customer['firstname'] . ' ' . $customer['lastname']) ?></p>
                <p><strong>City:</strong> <?= htmlspecialchars($customer['city']) ?></p>
                <p><strong>Phone:</strong> <?= htmlspecialchars($customer['phonenumber']) ?></p>
                <p><strong>Agent:</strong> <?= htmlspecialchars($customer['agentID']) ?></p>
            </div>
        </div>

        <h2>Purchased Products</h2>

        <?php if (empty($purchases)): ?>
            <p>This customer has no purchases.</p>
        <?php else: ?>
            <table>
                <thead>
                <tr>
                    <th>Product ID</th>
                    <th>Description</th>
                    <th class="num">Cost</th>
                    <th class="num">Quantity</th>
                    <th class="num">Total Spent</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['prodID']) ?></td>
                        <td><?= htmlspecialchars($row['description']) ?></td>
                        <td class="num">$<?= number_format((float)$row['cost'], 2) ?></td>
                        <td class="num"><?= htmlspecialchars($row['quantity']) ?></td>
                        <td class="num">$<?= number_format((float)($row['cost'] * $row['quantity']) , 2) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
        <?php else: ?>
            <p>Customer not found.</p>
        <?php endif; ?>
    </div>

    <div class="page-footer">
        <a href="<?= htmlspecialchars($previous) ?>" class="btn">Back</a>
    </div>
</body>
</html>



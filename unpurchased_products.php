<?php
/*
 * File: Lists all products that have never been purchased.
 * Programmer Name: 87
 */


require_once __DIR__ . '/db.php';

$query = "SELECT p.description, p.quantityonhand 
        FROM product AS p
        LEFT JOIN purchases AS pu
        ON pu.prodID = p.prodID
        WHERE pu.prodID IS NULL
        ORDER BY description";

$result = $connection->query($query);
if (!$result) {
    die("Query failed: " . mysqli_error($connection)); // Handle query failure
}

$rows = [];
while ($row = mysqli_fetch_assoc($result)) {
    $rows[] = $row;
}

mysqli_free_result($result);


if (empty($rows)) {
    die("No products found."); // Terminate if no customer record is found
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Products Never Purchased</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="main-wrapper">
    <div class="card">
        <div class="page-header">
            <h2>Products never purchased</h2>
            <p class="muted">Shows product description and quantity on hand for products with no purchase records.</p>
        </div>
        <h2>Un-Purchased Products List</h2>
        <caption></caption>

        <?php if (empty($rows)): ?>
            <p class="muted">No matching products found.</p>
        <?php else: ?>
            <table>
                <thead>
                <tr>
                    <th>Description</th>
                    <th class="num">Quantity on hand</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($rows as $r): ?>
                    <tr>
                        <td><?= htmlspecialchars($r['description']) ?></td>
                        <td class="num"><?= htmlspecialchars($r['quantityonhand']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>


        <div class="page-footer">
            <p class="btn"><a href="mainmenu.php">Back to main menu</a></p>
        </div>
    </div>
</div>
</body>
</html>

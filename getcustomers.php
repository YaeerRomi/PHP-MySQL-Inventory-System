<?php
/*
 * File: Retrieves all customer records and renders them into an HTML table.
 * Programmer Name: 87
 */

require_once __DIR__ . '/db.php'; // Include database connection file

$query = " SELECT cusID, firstname, lastname, city, phonenumber, agentID FROM customer ORDER BY lastname, firstname "; // Query to fetch all customer details, ordered by name

$result = mysqli_query($connection, $query); // Execute the query
if (!$result) {
    die("Database query failed: " . mysqli_error($connection)); // Handle query failure
}

$rows = []; // Initialize array to hold query results
while ($row = mysqli_fetch_assoc($result)) {
    $rows[] = $row; // Fetch all customer records
}
mysqli_free_result($result); // Free up memory used by the result set
?>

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
    <?php if (empty($rows)): ?>
        <tr>
            <td colspan="7">No customers found.</td>
        </tr>
    <?php else: ?>
        <?php foreach ($rows as $row): ?>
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

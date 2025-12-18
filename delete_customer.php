<?php
/*
 * File: Handles the deletion of a customer, restricting deletion if purchases exist.
 * Programmer Name: 87
 */

require_once __DIR__ . '/db.php'; // Include database connection file

$errors = []; // Initialize array for error messages
$success = ''; // Initialize success message string

$customers = []; // Initialize array for customer dropdown list
// Prepare and execute query to get all customers
if ($s = $connection->prepare("SELECT cusID, firstname, lastname FROM customer ORDER BY lastname, firstname")) {
    $s->execute();
    $s->bind_result($cid, $fname, $lname);
    while ($s->fetch()) $customers[] = ['id'=>$cid, 'label'=>trim("$lname, $fname")]; // Fetch customer ID and name
    $s->close();
} else {
    $errors[] = "Could not load customers: " . htmlspecialchars($connection->error); // Handle query failure
}

// Function to find the correct purchases table name (checks for 'purchases' or 'purchase')
function find_purchases_table($conn) {
    foreach (['purchases','purchase'] as $t) {
        $r = $conn->query("SHOW TABLES LIKE '" . $conn->real_escape_string($t) . "'");
        if ($r && $r->num_rows) return $t; // Return table name if found
    }
    return null; // Return null if no purchases table is found
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') { // Check if form was submitted
    $cusID = isset($_POST['cusID']) ? trim($_POST['cusID']) : ''; // Get selected customer ID

    if ($cusID === '') {
        $errors[] = "No customer selected. Please choose from the list."; // Validate selection
    } else {
        // Check if the customer ID exists
        $chk = $connection->prepare("SELECT firstname, lastname FROM customer WHERE cusID = ? LIMIT 1");
        if (!$chk) {
            $errors[] = "DB error: " . htmlspecialchars($connection->error);
        } else {
            $chk->bind_param('s', $cusID);
            $chk->execute();
            $chk->store_result();
            if ($chk->num_rows === 0) {
                $errors[] = "Customer ID '" . htmlspecialchars($cusID) . "' was not found."; // Error if customer not found
            } else {
                $chk->bind_result($cfname, $clname);
                $chk->fetch(); // Get customer name for display
            }
            $chk->close();
        }

        if (empty($errors)) {
            $ptable = find_purchases_table($connection); // Find purchases table
            if ($ptable !== null) {
                // Count customer's purchases
                $pc = $connection->prepare("SELECT COUNT(*) FROM `{$ptable}` WHERE cusID = ?");
                if (!$pc) {
                    $errors[] = "DB error checking purchases: " . htmlspecialchars($connection->error);
                } else {
                    $pc->bind_param('s', $cusID);
                    $pc->execute();
                    $pc->bind_result($purchaseCount);
                    $pc->fetch();
                    $pc->close();

                    if ($purchaseCount > 0) {
                        $errors[] = "Cannot delete " . htmlspecialchars($cfname . ' ' . $clname) .
                                " (ID: " . htmlspecialchars($cusID) . ") because they have " . intval($purchaseCount) .
                                " purchase" . ($purchaseCount > 1 ? "s" : "") . " on record."; // Prevent deletion if purchases exist
                    }
                }
            } else {
                $errors[] = "No purchases table found in the database to verify purchase history. Deletion blocked to avoid accidental data loss."; // Error if table is missing
            }
        }

        if (empty($errors)) {
            // Proceed with deletion
            $del = $connection->prepare("DELETE FROM customer WHERE cusID = ?");
            if (!$del) {
                $errors[] = "DB error preparing delete: " . htmlspecialchars($connection->error);
            } else {
                $del->bind_param('s', $cusID);
                if ($del->execute() && $del->affected_rows > 0) {
                    $success = "Customer " . htmlspecialchars($cfname . ' ' . $clname) . " (ID: " . htmlspecialchars($cusID) . ") deleted."; // Set success message
                    // Refresh the customer list after successful delete
                    $customers = [];
                    if ($s = $connection->prepare("SELECT cusID, firstname, lastname FROM customer ORDER BY lastname, firstname")) {
                        $s->execute();
                        $s->bind_result($cid, $fname, $lname);
                        while ($s->fetch()) $customers[] = ['id'=>$cid, 'label'=>trim("$lname, $fname")];
                        $s->close();
                    }
                } else {
                    $errors[] = "Delete failed or customer no longer exists."; // Handle delete failure
                }
                $del->close();
            }
        }
    }
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Delete customer (simple)</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="main-wrapper">
    <div class="card">
        <div class="page-header">
            <h2>Delete customer</h2>
            <p class="muted">Choose a customer to delete. Deletion is permanent. Customers with purchases cannot be deleted.</p>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="error"><ul style="margin:0 0 0 18px;padding:0;"><?php foreach($errors as $e) echo "<li>$e</li>"; ?></ul></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="success"><?= $success ?></div>
        <?php endif; ?>

        <form method="post" onsubmit="return confirm('Delete selected customer? This cannot be undone.');">
            <label for="cus">Select customer</label>
            <select id="cus" name="cusID" required>
                <option value="">-- choose --</option>
                <?php foreach ($customers as $c): ?>
                    <option value="<?= htmlspecialchars($c['id']) ?>"><?= htmlspecialchars($c['label'] . " (" . $c['id'] . ")") ?></option>
                <?php endforeach; ?>
            </select>

            <div style="margin-top:12px">
                <button type="submit">Delete</button>
            </div>
        </form>
        <div class="page-footer">
            <a href="mainmenu.php" class="btn">Back to Main Menu</a>
            <a href="customers.php" class="btn">Go To Customers</a>
        </div>
    </div>

</div>
</body>
</html>

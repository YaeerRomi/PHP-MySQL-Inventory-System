<?php
/*
 * File: Handles the insertion of a new customer record with Agent ID selection.
 * Programmer Name: 87
 */

require_once __DIR__ . '/db.php'; // Include database connection file

$errors = []; // Initialize array for validation errors
$success = ''; // Initialize success message string

// Query to fetch all available agents (assuming agent table has agentID, firstname, lastname)
$agentQuery = "SELECT agentID, lastname, firstname FROM agent ORDER BY lastname, firstname";
$agentResult = mysqli_query($connection, $agentQuery);
$agents = [];
if ($agentResult) {
    while ($row = mysqli_fetch_assoc($agentResult)) {
        $agents[] = $row; // Store agent records
    }
    mysqli_free_result($agentResult); // Free memory
} else {
    $errors[] = "Could not load agents: " . htmlspecialchars(mysqli_error($connection)); // Agent query failed
}

// Check if agents were loaded and handle error if not
if (empty($agents) && empty($errors)) {
    $errors[] = "No agents found in the database. Cannot assign a customer.";
}

// Function to generate a unique Customer ID
function generate_customer_id($connection) {
    do {
        $id = strtoupper(bin2hex(random_bytes(1))); // Generate a random 2-char ID

        // Check if the generated ID already exists in the database
        $stmt = $connection->prepare("SELECT 1 FROM customer WHERE cusID = ? LIMIT 1");
        $stmt->bind_param('s', $id);
        $stmt->execute();
        $stmt->store_result();
        $exists = $stmt->num_rows > 0;
        $stmt->close();
    } while ($exists); // Repeat until a unique ID is found
    return $id;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') { // Check if form was submitted
    $cusID = isset($_POST['cusID']) ? trim($_POST['cusID']) : '';
    $firstname = isset($_POST['firstname']) ? trim($_POST['firstname']) : '';
    $lastname = isset($_POST['lastname']) ? trim($_POST['lastname']) : '';
    $city = isset($_POST['city']) ? trim($_POST['city']) : '';
    $phonenumber = isset($_POST['phonenumber']) ? trim($_POST['phonenumber']) : '';
    $agentID = isset($_POST['agentID']) ? trim($_POST['agentID']) : ''; // Get selected Agent ID

    // Basic validation for required fields
    if ($firstname === '') $errors[] = "First name is required.";
    if ($lastname === '') $errors[] = "Last name is required.";
    if ($agentID === '') $errors[] = "Agent ID is required."; // New validation for dropdown

    if ($cusID !== '') { // If user provided a customer ID
        // Check if the provided customer ID already exists
        $check = $connection->prepare("SELECT 1 FROM customer WHERE cusID = ? LIMIT 1");
        if (!$check) {
            $errors[] = "Database error preparing check statement.";
        } else {
            $check->bind_param('s', $cusID);
            $check->execute();
            $check->store_result();
            if ($check->num_rows > 0) {
                $errors[] = "Customer ID '{$cusID}' already exists. Please choose another ID or leave blank to auto-generate."; // Error if ID is not unique
            }
            $check->close();
        }
    } else {
        try {
            $cusID = generate_customer_id($connection); // Auto-generate a new unique ID
        } catch (Exception $e) {
            $errors[] = "Failed to generate a customer ID: " . $e->getMessage();
        }
    }

    if (empty($errors)) { // Proceed with insertion if no validation errors
        // Prepare SQL statement for inserting a new customer record
        $insert = $connection->prepare(
                "INSERT INTO customer (cusID, firstname, lastname, city, phonenumber, agentID)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        if (!$insert) {
            $errors[] = "Database error preparing insert statement.";
        } else {
            $insert->bind_param('ssssss', $cusID, $firstname, $lastname, $city, $phonenumber, $agentID);
            if ($insert->execute()) {
                $success = "Customer added successfully with ID <strong>" . htmlspecialchars($cusID) . "</strong>."; // Set success message
                $cusID = $firstname = $lastname = $city = $phonenumber = $agentID = ''; // Clear form fields
            } else {
                $errors[] = "Database insert failed: " . htmlspecialchars($insert->error); // Handle insert failure
            }
            $insert->close();
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Insert New Customer</title>
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <link rel="stylesheet" href="styles.css"> </head>
<body>
<div class="main-wrapper">
    <div class="card">
        <div class="page-header">
            <h1>Insert New Customer</h1>
            <p class="subtitle muted">Add a customer record. Leave Customer ID blank to auto-generate.</p>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="error">
                <ul style="margin:0; padding-left:18px;">
                    <?php foreach ($errors as $err): ?>
                        <li><?= htmlspecialchars($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="success"><?= $success ?></div>
        <?php endif; ?>

        <form method="post" action="">
            <div class="detail-grid">
                <div class="detail-item">
                    <label for="cusID">Customer ID (optional)</label>
                    <input id="cusID" name="cusID" type="text" value="<?= isset($cusID) ? htmlspecialchars($cusID) : '' ?>" placeholder="Leave blank to auto-generate">
                    <small class="muted">If you enter an ID it must be unique.</small>
                </div>

                <div class="detail-item">
                    <label for="firstname">First Name *</label>
                    <input id="firstname" name="firstname" type="text" value="<?= isset($firstname) ? htmlspecialchars($firstname) : '' ?>">
                </div>

                <div class="detail-item">
                    <label for="lastname">Last Name *</label>
                    <input id="lastname" name="lastname" type="text" value="<?= isset($lastname) ? htmlspecialchars($lastname) : '' ?>">
                </div>

                <div class="detail-item">
                    <label for="city">City</label>
                    <input id="city" name="city" type="text" value="<?= isset($city) ? htmlspecialchars($city) : '' ?>">
                </div>

                <div class="detail-item">
                    <label for="phonenumber">Phone Number</label>
                    <input id="phonenumber" name="phonenumber" type="text" value="<?= isset($phonenumber) ? htmlspecialchars($phonenumber) : '' ?>">
                </div>

                <div class="detail-item">
                    <label for="agentID">Agent ID *</label>
                    <select id="agentID" name="agentID" required>
                        <option value="" disabled selected>-- Select an Agent --</option>
                        <?php if (!empty($agents)): ?>
                            <?php foreach ($agents as $agent): ?>
                                <option
                                        value="<?= htmlspecialchars($agent['agentID']) ?>"
                                        <?= (isset($agentID) && $agentID === $agent['agentID']) ? 'selected' : '' ?>
                                >
                                    <?= htmlspecialchars($agent['lastname'] . ', ' . $agent['firstname'] . ' (' . $agent['agentID'] . ')') ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
            </div>

            <div class="form-actions">
                <input class="btn" type="submit" value="Create customer" />
                <button type="button" class="btn" id="generateBtn">Generate ID</button>
            </div>
        </form>

        <div class="page-footer">
            <a class="btn" href="mainmenu.php">Back to main menu</a>
            <a class="btn" href="customers.php">Go To Customer</a>
        </div>
    </div>

</div>

<script>
    document.getElementById('generateBtn').addEventListener('click', function() {
        function randHex(n) {
            let s = '';
            for (let i=0;i<n;i++) s += Math.floor(Math.random()*16).toString(16);
            return s.toUpperCase();
        }
        document.getElementById('cusID').value = randHex(2);
    });
</script>


</body>
</html>

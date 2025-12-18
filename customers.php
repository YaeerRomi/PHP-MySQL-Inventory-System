<?php
/*
 * File: Main page for viewing the customer list by including getcustomers.php.
 * Programmer Name: 87
 */

$previous = "javascript:history.go(-1)"; // Default back link action
if(isset($_SERVER['HTTP_REFERER'])) {
    $previous = $_SERVER['HTTP_REFERER']; // Set back link to the previous page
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
                   <h1>Customer Info:</h1>
                   <p>Click "View purchases" to see what a customer bought.</p>
               </div>
               <h2>Product List</h2>
               <main>
                   <?php include 'getcustomers.php'; ?>
               </main>

               <div class="page-footer">
                   <a href="mainmenu.php" class="btn">Back to Main Menu</a>
               </div>
           </div>
       </div>



</body>
</html>

<?php include "../../control/dealer_register_control.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>GasGo - Seller Registration</title>
    <link rel="stylesheet" href="../../dealer/css/style.css">
</head>
<body>
    <h1 id="page-title">GasGo</h1>
    <p class="page-note">LPG Cylinder Management and Delivery System</p>
    <h2>Seller / LPG Dealer Registration</h2>
    
    <form id="registrationForm" action="" method="post">
        <fieldset>
            <legend>Seller Information</legend>
            <p><label for="fullname">Full Name:</label><br><input type="text" id="fullname" name="fullname"></p>
            <p><label for="shopname">Business / Shop Name:</label><br><input type="text" id="shopname" name="shopname"> <span class="validation-error"><?php echo $shopError; ?></span></p>
            <p><label for="sellerid">Seller ID:</label><br><input type="text" id="sellerid" name="sellerid"> <span class="validation-error"><?php echo $sellerIdError; ?></span></p>
            <p><label for="email">Email Address:</label><br><input type="text" id="email" name="email"></p>
            <p><label for="phone">Phone Number:</label><br><input type="text" id="phone" name="phone"></p>
            <p><label for="password">Password (minimum 8 characters):</label><br><input type="password" id="password" name="password"> <span class="validation-error"><?php echo $passwordError; ?></span></p>
            <p><label for="confirm-password">Confirm Password:</label><br><input type="password" id="confirm-password" name="confirm-password"> <span class="validation-error"><?php echo $confirmError; ?></span></p>
            <p><label for="license">Trade License Number:</label><br><input type="text" id="license" name="license"> <span class="validation-error"><?php echo $licenseError; ?></span></p>
            <p><label for="address">Business Address:</label><br><input type="text" id="address" name="address"></p>
            <p><label for="area">Service Area:</label><br><input type="text" id="area" name="area"> <span class="validation-error"><?php echo $areaError; ?></span></p>
        </fieldset>
        <br>
        <fieldset>
            <legend>Business Opening Hours</legend>
            <p><label for="opening">Opening Time:</label><br><input type="text" id="opening" name="opening"> <span class="validation-error"><?php echo $hoursError; ?></span></p>
            <p><label for="closing">Closing Time:</label><br><input type="text" id="closing" name="closing"></p>
        </fieldset>
        <p><input type="submit" name="submit" value="Register"> <input type="reset" value="Clear Form"></p>
    
        <p class="success-message"><?php echo $successMessage; ?></p>
    </form>
    <p><a href="dashboard.php">Seller Dashboard</a> | <a href="../commonui/register.php">Registration Options</a> | <a href="../commonui/login.php">Login</a> | <a href="../index.php">Home</a></p>
    <script src="../../dealer/js/seller.js"></script>
</body>
</html>

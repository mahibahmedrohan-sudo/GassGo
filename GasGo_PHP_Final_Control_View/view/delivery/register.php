<?php include "../../control/delivery_register_control.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>GasGo - Delivery Partner Registration</title>    <link rel="stylesheet" href="../../delivery/css/style.css">
</head>
<body>
    <h1 id="page-title">GasGo</h1><h2>Delivery Partner Registration</h2>
    <p class="page-note">Register to deliver LPG cylinders to GasGo customers.</p>
    
    <form id="registrationForm" action="" method="post">
        <fieldset>
            <legend>Personal Information</legend>
            <p><label for="fullname">Full Name:</label><br><input type="text" id="fullname" name="fullname"> <span class="validation-error"><?php echo $nameError; ?></span></p>
            <p><label for="deliveryid">Delivery Partner ID:</label><br><input type="text" id="deliveryid" name="deliveryid"> <span class="validation-error"><?php echo $deliveryIdError; ?></span></p>
            <p><label for="phone">Phone Number:</label><br><input type="text" id="phone" name="phone"> <span class="validation-error"><?php echo $phoneError; ?></span></p>
            <p><label for="email">Email Address:</label><br><input type="text" id="email" name="email"></p>
            <p><label for="password">Password:</label><br><input type="password" id="password" name="password"> <span class="validation-error"><?php echo $passwordError; ?></span></p>
            <p><label for="confirm-password">Confirm Password:</label><br><input type="password" id="confirm-password" name="confirm-password"> <span class="validation-error"><?php echo $confirmError; ?></span></p>
<p><label for="vehicle">Vehicle Type:</label><br>
            <select id="vehicle" name="vehicle"><option value="">Select Vehicle</option><option value="motorcycle">Motorcycle</option><option value="van">Van</option><option value="pickup">Pickup</option><option value="other">Other</option></select> <span class="validation-error"><?php echo $vehicleError; ?></span></p>
            <p><label for="area">Service Area:</label><br><input type="text" id="area" name="area"> <span class="validation-error"><?php echo $areaError; ?></span></p>
            <p><label for="address">Present Address:</label><br><textarea id="address" name="address" rows="4" cols="35"></textarea></p>
        </fieldset>
        <p><input type="submit" name="submit" value="Register"> <input type="reset" value="Clear Form"></p>
    
        <p class="success-message"><?php echo $successMessage; ?></p>
    </form>
    <p><a href="dashboard.php">Delivery Dashboard</a> | <a href="../commonui/register.php">Registration Options</a> | <a href="../commonui/login.php">Login</a> | <a href="../index.php">Home</a></p>
    <script src="../../delivery/js/delivery.js"></script>
</body>
</html>

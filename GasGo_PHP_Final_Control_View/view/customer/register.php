<?php include "../../control/customer_register_control.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>GasGo - Customer Registration</title>
    <link rel="stylesheet" href="../../customer/css/style.css">
</head>
<body>
    <h1 id="page-title" align="center">GasGo</h1>
    <h2 align="center">Customer Registration</h2>
    <p align="center">Register with GasGo to order LPG gas cylinders at your doorstep.</p>
    <hr>
    <p align="center"><a href="../index.php">Home</a> | <a href="dashboard.php">Customer Dashboard</a></p>
    <hr>
    
    <form id="registrationForm" action="" method="post">
        <fieldset>
            <legend>Personal Information</legend>
            <p class="page-note"><label for="name">Full Name:</label><br><input type="text" id="name" name="name" placeholder="Enter your full name"> <span class="validation-error"><?php echo $nameError; ?></span></p>
            <p><label for="phone">Phone Number:</label><br><input type="text" id="phone" name="phone" placeholder="01XXXXXXXXX"> <span class="validation-error"><?php echo $phoneError; ?></span></p>
            <p><label for="email">Email Address:</label><br><input type="text" id="email" name="email" placeholder="Enter your email"> <span class="validation-error"><?php echo $emailError; ?></span></p>
            <p><label for="district">District:</label><br>
            <select id="district" name="district">
                <option value="">Select District</option><option value="Dhaka">Dhaka</option><option value="Gazipur">Gazipur</option><option value="Narayanganj">Narayanganj</option><option value="Chattogram">Chattogram</option><option value="Cumilla">Cumilla</option><option value="Other">Other</option>
            </select> <span class="validation-error"><?php echo $districtError; ?></span></p>
            <p><label for="area">Area:</label><br><input type="text" id="area" name="area"></p>
            <p><label for="address">Present Address:</label><br><textarea id="address" name="address" rows="4" cols="35"> <span class="validation-error"><?php echo $addressError; ?></span></textarea></p>
        </fieldset>
        <br>
        <fieldset>
            <legend>Account Information</legend>
            <p><label for="password">Password:</label><br><input type="password" id="password" name="password"> <span class="validation-error"><?php echo $passwordError; ?></span></p>
            <p><label for="confirm-password">Confirm Password:</label><br><input type="password" id="confirm-password" name="confirm-password"> <span class="validation-error"><?php echo $confirmError; ?></span></p>
        </fieldset>
        <p align="center"><input type="submit" name="submit" value="Register"> <input type="reset" value="Clear Form"></p>
    
        <p class="success-message"><?php echo $successMessage; ?></p>
    </form>
    <hr>
    <p align="center">Already registered? <a href="../commonui/login.php">Go to Login</a></p>
    <p align="center"><a href="../commonui/register.php">Registration Options</a></p>
    <script src="../../customer/js/customer.js"></script>
</body>
</html>

<?php include "../../control/login_control.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>GasGo - Login</title>
    <link rel="stylesheet" href="../../commonui/css/style.css">
</head>
<body>
    <h1 id="page-title">GasGo Login</h1>
    <p class="page-note">This is a front-end demonstration login page.</p>
    <form id="loginForm" action="" method="post">
        <p><label for="userid">Email or User ID:</label><br>
        <input type="text" id="userid" name="userid"> <span class="validation-error"><?php echo $userError; ?></span></p>
        <p><label for="password">Password:</label><br>
        <input type="password" id="password" name="password"> <span class="validation-error"><?php echo $passwordError; ?></span></p>
        <p><label for="category">User Category:</label><br>
        <select id="category" name="category">
            <option value="">Select Category</option>
            <option value="admin">Admin</option>
            <option value="seller">Seller / LPG Dealer</option>
            <option value="customer">Customer</option>
            <option value="delivery">Delivery Partner</option>
        </select> <span class="validation-error"><?php echo $categoryError; ?></span></p>
        
        <p><a href="forgot-password.php">Forgot Password?</a></p>
        <input type="submit" name="submit" value="Login">
    
        <p class="success-message"><?php echo $successMessage; ?></p>
    </form>
    <hr>
    <h3>New to GasGo?</h3>
    <p><a href="register.php">Register for an account</a></p>
    <h3>Demo Dashboard Links</h3>
    <p>Because this project uses HTML only, use these links to preview each role's dashboard:</p>
    <ul>
        <li><a href="../admin/dashboard.php">Admin Dashboard</a></li>
        <li><a href="../dealer/dashboard.php">Seller / Dealer Dashboard</a></li>
        <li><a href="../customer/dashboard.php">Customer Dashboard</a></li>
        <li><a href="../delivery/dashboard.php">Delivery Partner Dashboard</a></li>
    </ul>
    <p><a href="../index.php">Back to Home</a></p>
    <script src="../../commonui/js/login.js"></script>
</body>
</html>

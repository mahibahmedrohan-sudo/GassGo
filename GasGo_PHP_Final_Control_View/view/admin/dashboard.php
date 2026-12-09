<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>GasGo - Admin Dashboard</title>
    <link rel="stylesheet" href="../../admin/css/style.css">
</head>
<body>
    <h1 id="page-title" align="center">GasGo</h1>
    <h2 align="center">Admin Dashboard</h2>
    <p align="center">Welcome to the GasGo administration demo Page.</p>
    <hr>
    <p class="page-note"><a href="../index.php">Home</a> 
        | <a href="register.php">Admin Registration</a>
         | <a href="../commonui/login.php">Login</a></p>

    <h3>System Overview</h3>
    <table border="1" cellpadding="8">

        <tr><th>Section</th><th>Purpose</th><th>Open</th></tr>

        <tr><td>Customers</td><td>Preview customer ordering page</td><td><a href="../customer/dashboard.php">Customer Dashboard</a></td></tr>
        <tr><td>Sellers / Dealers</td><td>Preview stock management page</td><td><a href="../dealer/dashboard.php">Dealer Dashboard</a></td></tr>
        <tr><td>Delivery Partners</td><td>Preview delivery task page</td><td><a href="../delivery/dashboard.php">Delivery Dashboard</a></td></tr>
        
    </table>
    <h3>Admin Tasks (Demo)</h3>
    <ul>
        <li>Review user categories</li>
        <li>Monitor cylinder stock and prices</li>
        <li>Review orders and delivery status</li>
    </ul>
    <p>These are illustrative sections. Actual user management and reports require a backend.</p>
    <p><a href="../commonui/register.php">Registration Options</a></p>
</body>
</html>

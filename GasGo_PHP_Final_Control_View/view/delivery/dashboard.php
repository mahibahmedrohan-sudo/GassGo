<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>GasGo - Delivery Partner Dashboard</title>    <link rel="stylesheet" href="../../delivery/css/style.css">
</head>
<body>
    <h1 id="page-title" align="center">GasGo</h1><h2 align="center">Delivery Partner Dashboard</h2>
    <p align="center">Review sample delivery tasks and update a demo status.</p>
    <hr>
    <p class="page-note"><a href="../index.php">Home</a> | <a href="register.php">My Registration</a> | <a href="../commonui/login.php">Login</a></p>
    <h3>Assigned Deliveries (Sample)</h3>
    <table border="1" cellpadding="8">
        <tr><th>Order ID</th><th>Customer</th><th>Delivery Area</th><th>Cylinder</th><th>Status</th></tr>
        <tr><td>GG-001</td><td>Sample Customer</td><td>Dhaka</td><td>12 KG</td><td>Pending</td></tr>
        <tr><td>GG-002</td><td>Sample Customer 2</td><td>Gazipur</td><td>15 KG</td><td>Out for Delivery</td></tr>
    </table>
    <hr>
    <h3>Update Delivery Status (Demo)</h3>
    <form action="status-success.php" method="get">
        <p><label for="orderid">Order ID:</label><br><input type="text" id="orderid" name="orderid" required></p>
        <p><label for="status">Delivery Status:</label><br>
        <select id="status" name="status" required><option value="">Select Status</option><option value="pending">Pending</option><option value="out-for-delivery">Out for Delivery</option><option value="delivered">Delivered</option><option value="failed">Delivery Failed</option></select></p>
        <p><input type="submit" value="Submit Status"> <input type="reset" value="Clear"></p>
    </form>
    <p>This demo does not save delivery status updates.</p>
</body>
</html>

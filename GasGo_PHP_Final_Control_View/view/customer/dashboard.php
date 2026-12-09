<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>GasGo - Customer Dashboard</title>
    <link rel="stylesheet" href="../../customer/css/style.css">
</head>
<body>
    <h1 id="page-title" align="center">GasGo</h1>
    <h2 align="center">Customer Dashboard</h2>
    <p align="center">Welcome to the GasGo LPG Cylinder Ordering System!</p>
    <hr>
    <p align="center"><a href="../index.php">Home</a> | <a href="register.php">My Registration</a> | <a href="../commonui/login.php">Login</a></p>
    <hr>
    <h2>Available LPG Cylinders</h2>
    <p class="page-note">Choose a cylinder. Prices and stock below are sample values for the project.</p>
    <table border="1" cellpadding="10" cellspacing="0" width="100%">
        <tr><th>Cylinder Size</th><th>Availability</th><th>Price</th><th>Order</th></tr>
        <tr><td>12 KG LPG Cylinder</td><td>Available</td><td>Tk. 1350</td><td><a href="order.php?cylinder=12kg">Order 12 KG</a></td></tr>
        <tr><td>15 KG LPG Cylinder</td><td>Available</td><td>Tk. 1650</td><td><a href="order.php?cylinder=15kg">Order 15 KG</a></td></tr>
        <tr><td>22 KG LPG Cylinder</td><td>Available</td><td>Tk. 2350</td><td><a href="order.php?cylinder=22kg">Order 22 KG</a></td></tr>
    </table>
    <hr>
    <h2>My Shopping Cart (Sample)</h2>
    <table border="1" cellpadding="10" cellspacing="0" width="100%">
        <tr><th>Product</th><th>Quantity</th><th>Unit Price</th><th>Total Price</th></tr>
        <tr><td>12 KG LPG Cylinder</td><td>1</td><td>Tk. 1350</td><td>Tk. 1350</td></tr>
        <tr><td colspan="3" align="right"><strong>Grand Total:</strong></td><td><strong>Tk. 1350</strong></td></tr>
    </table>
    <p>This is a sample cart; HTML alone cannot dynamically add items or calculate totals.</p>
    <p><a href="order.php">Proceed to Order / Payment</a></p>
    <hr>
    <p align="center">Thank you for choosing GasGo!</p>
</body>
</html>

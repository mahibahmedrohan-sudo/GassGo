<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>GasGo - Seller Dashboard</title>
    <link rel="stylesheet" href="../../dealer/css/style.css">
</head>
<body>
    <h1 id="page-title">GasGo</h1>
    <h2>Seller / LPG Dealer Dashboard</h2>
    <nav><a href="../index.php">Home</a> | <a href="register.php">Seller Registration</a> | <a href="../commonui/login.php">Login</a></nav>
    <hr>
    <h3>Manage Cylinder Stock and Price</h3>
    <form action="stock-confirmation.php" method="get">
        <fieldset>
            <legend>Cylinder Information</legend>
            <p class="page-note"><label for="brand">LPG Brand:</label><br><input type="text" id="brand" name="brand" required></p>
            <p><label for="size">Cylinder Size:</label><br>
            <select id="size" name="size" required>
                <option value="">Select Size</option><option value="12kg">12 KG</option><option value="15kg">15 KG</option><option value="22kg">22 KG</option><option value="35kg">35 KG</option>
            </select></p>
            <p><label for="stock">Available Stock:</label><br><input type="number" id="stock" name="stock" min="0" required></p>
            <p><label for="price">Cylinder Price (BDT):</label><br><input type="number" id="price" name="price" min="0" step="0.01" required></p>
            <input type="submit" value="Add / Update Stock"> <input type="reset" value="Clear Form">
        </fieldset>
    </form>
    <h3>Available Cylinder Stock (Sample)</h3>
    <table border="1" cellpadding="8">
        <tr><th>LPG Brand</th><th>Cylinder Size</th><th>Stock Quantity</th><th>Price (BDT)</th></tr>
        <tr><td>Sample Brand</td><td>12 KG</td><td>20</td><td>1350</td></tr>
        <tr><td colspan="4">Sample information only; submitted changes are not saved.</td></tr>
    </table>
    <hr>
    <h3>Review Customer Orders (Sample)</h3>
    <table border="1" cellpadding="8">
        <tr><th>Order ID</th><th>Customer Name</th><th>Cylinder</th><th>Quantity</th><th>Order Status</th></tr>
        <tr><td>GG-001</td><td>Sample Customer</td><td>12 KG</td><td>1</td><td>Pending</td></tr>
    </table>
    <p><a href="status-confirmation.php">Open Delivery Status Demo</a></p>
</body>
</html>

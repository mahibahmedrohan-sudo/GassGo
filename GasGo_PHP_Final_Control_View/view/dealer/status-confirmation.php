<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>GasGo - Delivery Status Demo</title>    <link rel="stylesheet" href="../../dealer/css/style.css">
</head>
<body>
    <h1 id="page-title">GasGo</h1><h2>Delivery Status Demo</h2>
    <form action="status-confirmation.php" method="get">
        <p class="page-note"><label for="orderid">Order ID:</label><br><input type="text" id="orderid" name="orderid" required></p>
        <p><label for="status">Delivery Status:</label><br>
        <select id="status" name="status" required>
            <option value="">Select Status</option><option value="pending">Pending</option><option value="out-for-delivery">Out for Delivery</option><option value="delivered">Delivered</option><option value="cancelled">Cancelled</option>
        </select></p>
        <input type="submit" value="Submit Status">
    </form>
    <p>This is a demo only; status changes are not saved.</p>
    <p><a href="dashboard.php">Back to Seller Dashboard</a></p>
</body>
</html>

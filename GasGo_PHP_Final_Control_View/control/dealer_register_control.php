<?php
$shopError = $sellerIdError = $licenseError = $areaError = $hoursError = $passwordError = $confirmError = "";
$successMessage = "";
$hasError = false;

if (isset($_POST["submit"])) {
    $shop = trim($_POST["shopname"] ?? "");
    $sellerId = trim($_POST["sellerid"] ?? "");
    $license = trim($_POST["license"] ?? "");
    $area = trim($_POST["area"] ?? "");
    $opening = trim($_POST["opening"] ?? "");
    $closing = trim($_POST["closing"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm = $_POST["confirm-password"] ?? "";

    if (empty($shop)) { $shopError = "Business / shop name is required."; $hasError = true; }
    if (empty($sellerId) || !preg_match("/^SEL[0-9]{3}$/", $sellerId)) { $sellerIdError = "Seller ID must look like SEL001."; $hasError = true; }
    if (empty($license)) { $licenseError = "Trade licence number is required."; $hasError = true; }
    if (empty($area)) { $areaError = "Service area is required."; $hasError = true; }
    $timePattern = "/^([01][0-9]|2[0-3]):[0-5][0-9]$/";
    if (!preg_match($timePattern, $opening) || !preg_match($timePattern, $closing) || strcmp($opening, $closing) >= 0) { $hoursError = "Enter valid times; closing must be later than opening."; $hasError = true; }
    if (strlen($password) < 8) { $passwordError = "Password must have at least 8 characters."; $hasError = true; }
    if (strcmp($password, $confirm) != 0) { $confirmError = "Passwords do not match."; $hasError = true; }
    if (!$hasError) { $successMessage = "Seller registration validation successful. Database saving is not included in this lab."; }
}
?>
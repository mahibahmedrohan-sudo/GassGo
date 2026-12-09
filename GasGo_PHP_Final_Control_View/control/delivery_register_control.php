<?php
$nameError = $deliveryIdError = $phoneError = $vehicleError = $areaError = $passwordError = $confirmError = "";
$successMessage = "";
$hasError = false;

if (isset($_POST["submit"])) {
    $name = trim($_POST["fullname"] ?? "");
    $deliveryId = trim($_POST["deliveryid"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $vehicle = trim($_POST["vehicle"] ?? "");
    $area = trim($_POST["area"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm = $_POST["confirm-password"] ?? "";

    if (empty($name) || !preg_match("/^[A-Za-z ]+$/", $name)) { $nameError = "Enter a name using letters and spaces only."; $hasError = true; }
    if (empty($deliveryId) || !preg_match("/^DVP[0-9]{3}$/", $deliveryId)) { $deliveryIdError = "Delivery ID must look like DVP001."; $hasError = true; }
    if (!preg_match("/^01[0-9]{9}$/", $phone)) { $phoneError = "Phone must be 11 digits and start with 01."; $hasError = true; }
    if (!in_array($vehicle, array("motorcycle", "van", "pickup", "other"), true)) { $vehicleError = "Select your vehicle type."; $hasError = true; }
    if (empty($area)) { $areaError = "Service area is required."; $hasError = true; }
    if (strlen($password) < 6 || !preg_match("/[0-9]/", $password)) { $passwordError = "Password needs 6 characters and one number."; $hasError = true; }
    if (strcmp($password, $confirm) != 0) { $confirmError = "Passwords do not match."; $hasError = true; }
    if (!$hasError) { $successMessage = "Delivery partner registration validation successful. Database saving is not included in this lab."; }
}
?>
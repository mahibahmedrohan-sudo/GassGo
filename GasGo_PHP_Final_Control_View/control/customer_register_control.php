<?php
$nameError = $phoneError = $emailError = $districtError = $addressError = $passwordError = $confirmError = "";
$successMessage = "";
$hasError = false;

if (isset($_POST["submit"])) {
    $name = trim($_POST["name"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $district = trim($_POST["district"] ?? "");
    $area = trim($_POST["area"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm = $_POST["confirm-password"] ?? "";

    if (empty($name) || !preg_match("/^[A-Za-z ]+$/", $name)) { $nameError = "Enter a name using letters and spaces only."; $hasError = true; }
    if (!preg_match("/^01[0-9]{9}$/", $phone)) { $phoneError = "Phone must be 11 digits and start with 01."; $hasError = true; }
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) { $emailError = "Enter a valid email address."; $hasError = true; }
    if (!in_array($district, array("Dhaka", "Gazipur", "Narayanganj", "Chattogram", "Cumilla", "Other"), true)) { $districtError = "Select your district."; $hasError = true; }
    if (empty($area) || empty($address)) { $addressError = "Area and present address are required."; $hasError = true; }
    if (strlen($password) < 6 || !preg_match("/[0-9]/", $password)) { $passwordError = "Password needs 6 characters and one number."; $hasError = true; }
    if (strcmp($password, $confirm) != 0) { $confirmError = "Passwords do not match."; $hasError = true; }
    if (!$hasError) { $successMessage = "Customer registration validation successful. Database saving is not included in this lab."; }
}
?>
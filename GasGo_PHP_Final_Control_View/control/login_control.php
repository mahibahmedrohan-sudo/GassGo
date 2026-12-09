<?php
$userError = $passwordError = $categoryError = "";
$successMessage = "";
$hasError = false;

if (isset($_POST["submit"])) {
    $user = trim($_POST["userid"] ?? "");
    $password = $_POST["password"] ?? "";
    $category = trim($_POST["category"] ?? "");

    if (empty($user)) { $userError = "Enter your email or user ID."; $hasError = true; }
    elseif (strpos($user, "@") !== false && !filter_var($user, FILTER_VALIDATE_EMAIL)) { $userError = "Enter a valid email address."; $hasError = true; }
    if (empty($password) || strlen($password) < 6) { $passwordError = "Password must contain at least 6 characters."; $hasError = true; }
    if (!in_array($category, array("admin", "seller", "customer", "delivery"), true)) { $categoryError = "Select your user category."; $hasError = true; }
    if (!$hasError) { $successMessage = "Login information passed validation. Database authentication is not included in this lab."; }
}
?>
<?php
$nameError = $adminIdError = $emailError = $phoneError = $passwordError = $confirmError = $departmentError = $codeError = "";
$successMessage = "";
$hasError = false;

if (isset($_POST["submit"])) {
    $name = trim($_POST["fullname"] ?? "");
    $adminId = trim($_POST["adminid"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm = $_POST["confirm"] ?? "";
    $department = trim($_POST["department"] ?? "");
    $code = trim($_POST["code"] ?? "");

    if (empty($name) || !preg_match("/^[A-Za-z ]+$/", $name)) { $nameError = "Enter a name using letters and spaces only."; $hasError = true; }
    if (empty($adminId) || !preg_match("/^ADM[0-9]{3}$/", $adminId)) { $adminIdError = "Admin ID must look like ADM001."; $hasError = true; }
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) { $emailError = "Enter a valid email address."; $hasError = true; }
    if (empty($phone) || !preg_match("/^01[0-9]{9}$/", $phone)) { $phoneError = "Phone must be 11 digits and start with 01."; $hasError = true; }
    if (strlen($password) < 6 || !preg_match("/[0-9]/", $password)) { $passwordError = "Password needs 6 characters and one number."; $hasError = true; }
    if (strcmp($password, $confirm) != 0) { $confirmError = "Passwords do not match."; $hasError = true; }
    if (empty($department)) { $departmentError = "Select a department."; $hasError = true; }
    if (empty($code)) { $codeError = "Authorization code is required."; $hasError = true; }
    if (!$hasError) { $successMessage = "Admin registration validation successful. Database saving is not included in this lab."; }
}
?>
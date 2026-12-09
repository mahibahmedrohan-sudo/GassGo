<?php include "../../control/admin_register_control.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>GasGo - Admin Registration</title>
    <link rel="stylesheet" href="../../admin/css/style.css">
</head>
<body>
    <h1 id="page-title">GasGo</h1>
    <h2>Admin Registration</h2>
    <p class="page-note">Create an administrator account for the demonstration.</p>
    
    <form id="registrationForm" action="" method="post">
        <fieldset>
            <legend>Administrator Information</legend>

            <p><label for="fullname">Full Name:</label><br><input type="text" id="fullname" name="fullname"> <span class="validation-error"><?php echo $nameError; ?></span></p>

     <p><label for="adminid">Admin ID:</label><br><input type="text" id="adminid" name="adminid"> <span class="validation-error"><?php echo $adminIdError; ?></span></p>

 <p><label for="email">Email Address:</label><br><input type="text" id="email" name="email"> <span class="validation-error"><?php echo $emailError; ?></span></p>

            <p><label for="phone">Phone Number:</label><br><input type="text" id="phone" name="phone"> <span class="validation-error"><?php echo $phoneError; ?></span></p>

     <p><label for="password">Password:</label><br><input type="password" id="password" name="password"> <span class="validation-error"><?php echo $passwordError; ?></span></p>

     <p><label for="confirm">Confirm Password:</label><br><input type="password" id="confirm" name="confirm"> <span class="validation-error"><?php echo $confirmError; ?></span></p>

  <p><label for="department">Department:</label><br>


            <select id="department" name="department">

                <option value="">Select Department</option>

                <option value="management">Management</option>

                <option value="operations">Operations</option>
                <option value="support">Customer Support</option>
            </select> <span class="validation-error"><?php echo $departmentError; ?></span></p>
            <p><label for="code">Admin Authorization Code:</label><br><input type="password" id="code" name="code"> <span class="validation-error"><?php echo $codeError; ?></span></p>
        </fieldset>
        <p><input type="submit" name="submit" value="Register"> <input type="reset" value="Reset"></p>
    
        <p class="success-message"><?php echo $successMessage; ?></p>
    </form>
    <p><a href="../commonui/register.php">Back to Registration Options</a>
         | <a href="../commonui/login.php">Back to Login</a> 
         | <a href="../index.php">Home</a></p>
    <script src="../../admin/js/admin.js"></script>
</body>
</html>

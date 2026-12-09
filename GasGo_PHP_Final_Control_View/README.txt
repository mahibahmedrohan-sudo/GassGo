GasGo - PHP Include-Based Validation Project

Folder structure:
- view/ contains the user-facing PHP pages (HTML markup with PHP includes).
- control/ contains PHP validation controllers only.
- CSS, JavaScript and image assets are retained in their existing asset folders.

This follows the faculty sample pattern: each relevant page includes its controller at the top, for example: <?php include "../../control/admin_register_control.php"; ?>. The form submits to the same page using action="" and method="post". Validation messages appear beside the related fields.

No model/ folder, db.php, database connection, or database saving is included.

Run with XAMPP:
1. Extract this folder into C:\xampp\htdocs\
2. Start Apache in XAMPP. MySQL is not needed for this lab.
3. Open http://localhost/GasGo_PHP_Final_Control_View/view/index.php

All view pages have .php extensions so Apache processes the PHP includes. The five controllers handle admin, seller/dealer, customer, delivery partner, and common login validation.

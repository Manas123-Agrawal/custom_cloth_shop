<?php
session_start();

// Remove only admin session keys
unset($_SESSION["admin_id"], $_SESSION["admin_name"]);

header("Location: admin_login.php");
exit;
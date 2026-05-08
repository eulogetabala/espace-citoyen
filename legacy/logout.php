<?php
require_once 'includes/auth_logic.php';
logoutUser();
header('Location: index.php');
exit;
?>

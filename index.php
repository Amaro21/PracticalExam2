<?php
require_once 'session.php';
requireLogin();
header("Location: dashboard.php");
exit();
?>

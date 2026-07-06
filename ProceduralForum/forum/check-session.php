<?php
require_once "header.php";

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
?>

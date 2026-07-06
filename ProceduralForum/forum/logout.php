<?php
require_once 'header.php';

// Nettoyer la session
$_SESSION = [];
session_unset();
session_destroy();

// Redirection
header('Location: index.php');
exit;

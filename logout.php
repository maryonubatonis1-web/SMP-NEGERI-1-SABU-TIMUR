<?php
require_once 'config.php';

// Destroy the session
session_destroy();

// Redirect to homepage
redirect('index.php');
?>

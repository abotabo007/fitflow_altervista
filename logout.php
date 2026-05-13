<?php
require_once __DIR__ . '/includes/auth.php';
logout();
header('Location: ' . '/fitflow_altervista/index.php');
exit;

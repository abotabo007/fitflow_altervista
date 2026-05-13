<?php
// includes/head.php
$pageTitle = $pageTitle ?? 'FitFlow';
// BASE_URL definita in db.php (già incluso prima di head.php)
$baseUrl = defined('BASE_URL') ? BASE_URL : '';
?>
<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle) ?> | FitFlow</title>

  <!-- Bootstrap 5 CSS (CDN) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- FitFlow custom CSS (sovrascrive Bootstrap) -->
  <link rel="stylesheet" href="<?= $baseUrl ?>/fitflow_altervista/assets/css/style.css">
</head>
<body>

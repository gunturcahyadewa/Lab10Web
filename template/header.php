<!DOCTYPE html>
<html lang="id">
<head>
<link rel="stylesheet" href="/Lab10Web/assets/css/style.css">
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Aplikasi Modular PHP</title>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css">
</head>
<body>
<div class="shell">
<?php include __DIR__ . "/sidebar.php"; ?>
<div>
<main class="content">
<?php if (!empty($_SESSION["flash"])): ?>
  <div class="alert <?= e($_SESSION["flash"]["type"]) ?>"><?= e($_SESSION["flash"]["msg"]) ?></div>
  <?php unset($_SESSION["flash"]); ?>
<?php endif; ?>

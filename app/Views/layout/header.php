<?php
// app/Views/layout/header.php
declare(strict_types=1);
$base = '/public';
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Clientes - CRUD PHP</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php">Clientes</a>
    <div>
      <a class="btn btn-sm btn-outline-light" href="index.php?action=create">+ Novo</a>
    </div>
  </div>
</nav>
<main class="container my-4">

<?php
// header.php — shared layout header
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="This page includes content assisted by AI tools.">
  <title><?= htmlspecialchars($pageTitle ?? 'CodeStream Solutions') ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light text-dark">
  <header class="bg-primary text-white py-3 mb-4 shadow-sm">
    <div class="container">
      <h1 class="h3 mb-0">CodeStream Solutions</h1>
      <p class="mb-0 small opacity-75">PHP + MySQL User Directory</p>
    </div>
  </header>

  <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#">Navigation</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link active" href="userView.php">Users</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <main class="container my-4">

  
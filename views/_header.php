<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Event Planner</title>
  <!-- Bootstrap 5.3 CSS from CDN for responsive design and styling -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Custom application styles -->
  <link href="<?= $_SERVER['APP_BASE'] ?? '' ?>/css/styles.css" rel="stylesheet">
  <?php
    // Get base path set by index.php for proper URL construction in subdirectories
    $base = $_SERVER['APP_BASE'] ?? '';
  ?>
</head>
<body>
  <!-- Navigation bar - present on every page -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container-lg">
      <!-- Application logo/title linking to home page -->
      <a class="navbar-brand fw-bold" href="<?= $base ?>/">Event Planner</a>
      
      <!-- Mobile hamburger menu toggle -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      
      <!-- Navigation menu items -->
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <!-- Link to events list page -->
          <li class="nav-item"><a class="nav-link" href="<?= $base ?>/">Events</a></li>
          
          <!-- Admin menu - shows different links based on login status -->
          <?php if (!empty($_SESSION['admin_logged_in'])): ?>
            <!-- When logged in: show admin dashboard and logout -->
            <li class="nav-item"><a class="nav-link" href="<?= $base ?>/admin/events">Admin Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= $base ?>/admin/logout">Logout</a></li>
          <?php else: ?>
            <!-- When not logged in: show admin login link -->
            <li class="nav-item"><a class="nav-link" href="<?= $base ?>/admin/login">Admin</a></li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>
  
  <!-- Main content area for page-specific content -->
  <main class="container-lg mb-5">

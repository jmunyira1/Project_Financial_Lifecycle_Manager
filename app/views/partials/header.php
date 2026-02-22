  
<?php
if (!isset($_SESSION['pageTitle'])) {

$_SESSION['pageTitle'] = ' ';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= $_SESSION['pageTitle'] ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="<?= BASE_URL ?>assets/bootstrap.min.css">
  
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body>
<div class="container-fluid">
  <div class="row">

    <!-- Sidebar -->
    <div class="col-auto col-md-3 col-xl-2 px-sm-2 px-0 bg-light border-end">
      <div class="d-flex flex-column align-items-start px-3 pt-3 min-vh-100 w-100">
        <a href="/" class="d-flex align-items-center mb-3 text-decoration-none">
          <i class="bi bi-bootstrap-fill me-2 fs-4"></i>
          <span class="fs-4">Sidebar</span>
        </a>
        <hr class="w-100">

        <ul class="nav nav-pills flex-column mb-auto w-100">
          <li class="nav-item">
            <a href="<?= $router->generate('home'); ?>" class="nav-link active">
              <i class="bi bi-house-door me-2"></i> Dashboard
            </a>
          </li>

          <!-- App Dropdown -->
       
                <li class="nav-item">
                  <a href="<?= $router->generate('clients'); ?>" class="nav-link text-dark">
                    <i class="bi bi-chevron-right me-2"></i> Clients
                  </a>
                </li>
                <li class="nav-item">
                  <a href="<?= $router->generate('jobs'); ?>" class="nav-link text-dark">
                    <i class="bi bi-chevron-right me-2"></i> Jobs
                  </a>
                </li>
            

          <!-- Static Menu Items -->
        
        </ul>
      </div>
    </div>

    <!-- Main Content -->
    <div class="col">
      <!-- Header -->
<!-- Header -->
<!-- Header -->
<header class="p-3 mb-3 border-bottom bg-white">
  <div class="container-fluid">
    <div class="d-flex flex-wrap align-items-center justify-content-between">

      <?php if (isset($_SESSION['pageTitle']) && $_SESSION['pageTitle'] !== 'Dashboard') : ?>
        <div class="me-auto">
          <button class="btn btn-outline-secondary" onclick="history.back()">← Back</button>
        </div>
      <?php endif; ?>

      <div class="dropdown text-end ms-auto">
        <a href="#" class="d-block link-dark text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
          <img src="https://github.com/mdo.png" alt="mdo" width="32" height="32" class="rounded-circle">
        </a>
        <ul class="dropdown-menu text-small">
          <li><a class="dropdown-item" href="#">New project...</a></li>
          <li><a class="dropdown-item" href="#">Settings</a></li>
          <li><a class="dropdown-item" href="#">Profile</a></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item" href="#">Sign out</a></li>
        </ul>
      </div>

    </div>
  </div>
</header>



      <!-- Page Body -->
      <main class="container-fluid">
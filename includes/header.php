<?php require_once __DIR__ . '/../init.php'; ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo e(APP_NAME); ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
  <link rel="stylesheet" href="<?php echo rtrim(APP_URL,'/'); ?>/assets/app.css">
</head>
<body>
<nav class="navbar navbar-expand-lg bg-body-tertiary border-bottom sticky-top">
  <div class="container-fluid">
    <a class="navbar-brand fw-semibold" href="<?php echo rtrim(APP_URL,'/'); ?>/index.php"><?php echo e(APP_NAME); ?></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <?php if(is_logged_in()): ?>
          <li class="nav-item"><a class="nav-link" href="<?php echo rtrim(APP_URL,'/'); ?>/regions/index.php">Regions</a></li>
          <li class="nav-item"><a class="nav-link" href="<?php echo rtrim(APP_URL,'/'); ?>/populations/index.php">Populations</a></li>
          <li class="nav-item"><a class="nav-link" href="<?php echo rtrim(APP_URL,'/'); ?>/reports/overview.php">Reports</a></li>
        <?php endif; ?>
      </ul>
      <ul class="navbar-nav ms-auto">
        <?php if(is_logged_in()): $u = current_user(); ?>
          <li class="nav-item"><span class="nav-link">Hello, <?php echo e($u['name']); ?><?php if(is_admin()) echo ' (Admin)'; ?></span></li>
          <li class="nav-item"><a class="nav-link" href="<?php echo rtrim(APP_URL,'/'); ?>/auth/logout.php">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="<?php echo rtrim(APP_URL,'/'); ?>/auth/login.php">Login</a></li>
          <li class="nav-item"><a class="nav-link" href="<?php echo rtrim(APP_URL,'/'); ?>/auth/register.php">Register</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<main class="container py-3">
<?php flash(); ?>

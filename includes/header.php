<?php $pageTitle = $pageTitle ?? APP_NAME; ?>
<!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> | <?= e(APP_NAME) ?></title>
<meta name="description" content="Shop women's fashion and smart kitchen essentials at NeHaStrore.">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="<?= APP_URL ?>/assets/css/style.css" rel="stylesheet">
</head><body>
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top"><div class="container">
<a class="navbar-brand fw-bold brand" href="<?= APP_URL ?>/">NeHa<span>Strore</span></a>
<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#mainNav"><span class="navbar-toggler-icon"></span></button>
<div class="collapse navbar-collapse" id="mainNav"><ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
<li class="nav-item"><a class="nav-link" href="<?= APP_URL ?>/products.php">Shop all</a></li>
<li class="nav-item"><a class="nav-link" href="<?= APP_URL ?>/products.php?category=1">Women's wear</a></li>
<li class="nav-item"><a class="nav-link" href="<?= APP_URL ?>/products.php?category=2">Kitchen & home</a></li>
<li class="nav-item"><a class="nav-link" href="<?= APP_URL ?>/cart.php">Cart <span class="badge rounded-pill text-bg-dark"><?= cart_count() ?></span></a></li>
<?php if (current_user()): ?><li class="nav-item"><a class="nav-link" href="<?= APP_URL ?>/orders.php">My orders</a></li><li class="nav-item"><a class="nav-link" href="<?= APP_URL ?>/logout.php">Logout</a></li>
<?php else: ?><li class="nav-item"><a class="nav-link" href="<?= APP_URL ?>/login.php">Login</a></li><?php endif; ?>
</ul></div></div></nav>
<main>

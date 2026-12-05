<?php $cart = Cart::summary(); $user = Auth::user(); ?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="<?= csrf_token() ?>">
  <meta name="base-url" content="<?= e(url('')) ?>">
  <title><?= e($title ?? '') ?> · <?= e(config('app.name')) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <link href="<?= asset('css/style.css') ?>" rel="stylesheet">
</head>
<body>
<header class="site-header">
  <nav class="navbar navbar-expand-md container">
    <a class="brand" href="<?= url('/') ?>">Souk Noix</a>
    <button class="navbar-toggler border-0" data-bs-toggle="collapse" data-bs-target="#nav" aria-label="Menu"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto ms-md-4">
        <li class="nav-item"><a class="nav-link" href="<?= url('shop') ?>">Boutique</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= url('shop?promo=1') ?>">Promotions</a></li>
      </ul>
      <form class="d-flex me-md-3 my-2 my-md-0" action="<?= url('shop') ?>" role="search">
        <input class="form-control form-control-sm search-input" name="q" type="search" placeholder="Rechercher un produit" aria-label="Rechercher">
      </form>
      <ul class="navbar-nav align-items-md-center gap-md-2">
        <?php if ($user): ?>
          <li class="nav-item"><a class="nav-link" href="<?= url('orders') ?>">Mes commandes</a></li>
          <li class="nav-item">
            <form method="post" action="<?= url('logout') ?>"><?= csrf_field() ?><button class="btn btn-link nav-link p-md-2 px-0">Déconnexion</button></form>
          </li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="<?= url('login') ?>">Connexion</a></li>
          <li class="nav-item"><a class="btn btn-sm btn-outline-leaf" href="<?= url('register') ?>">Créer un compte</a></li>
        <?php endif; ?>
        <li class="nav-item"><a class="btn btn-sm btn-leaf" href="<?= url('cart') ?>">Panier <span class="badge-count" id="cart-count"><?= $cart['count'] ?></span></a></li>
      </ul>
    </div>
  </nav>
</header>

<main class="container py-4 py-md-5">
  <?php foreach (flash() as $f): ?>
    <div class="alert alert-<?= e($f['type']) ?> alert-dismissible" role="alert"><?= e($f['msg']) ?><button class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button></div>
  <?php endforeach; ?>
  <?= $content ?>
</main>

<footer class="site-footer">
  <div class="container d-flex flex-wrap justify-content-between gap-2">
    <span>Souk Noix · fruits secs et boissons</span>
    <span>Paiement à la livraison · Livraison dans toute la Tunisie</span>
  </div>
</footer>

<div class="toast-container position-fixed bottom-0 end-0 p-3"><div id="toast" class="toast" role="status"><div class="toast-body" id="toast-body"></div></div></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>

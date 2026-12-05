<?php $user = Auth::user(); ?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="<?= csrf_token() ?>">
  <title><?= e($title ?? '') ?> · Administration</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <link href="<?= asset('css/style.css') ?>" rel="stylesheet">
</head>
<body class="admin">
<div class="admin-shell">
  <aside class="admin-side">
    <a class="brand d-block mb-4" href="<?= url('admin') ?>">Souk Noix</a>
    <nav class="nav flex-column">
      <a class="nav-link" href="<?= url('admin') ?>">Tableau de bord</a>
      <a class="nav-link" href="<?= url('admin/products') ?>">Produits</a>
      <a class="nav-link" href="<?= url('admin/categories') ?>">Catégories</a>
      <a class="nav-link" href="<?= url('admin/orders') ?>">Commandes</a>
      <a class="nav-link mt-3" href="<?= url('/') ?>" target="_blank" rel="noopener">Voir la boutique</a>
    </nav>
    <form method="post" action="<?= url('admin/logout') ?>" class="mt-4"><?= csrf_field() ?>
      <div class="small text-muted mb-1"><?= e($user['name'] ?? '') ?></div>
      <button class="btn btn-sm btn-outline-leaf">Déconnexion</button>
    </form>
  </aside>
  <main class="admin-main">
    <?php foreach (flash() as $f): ?>
      <div class="alert alert-<?= e($f['type']) ?> alert-dismissible" role="alert"><?= e($f['msg']) ?><button class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button></div>
    <?php endforeach; ?>
    <?= $content ?>
  </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>

<?php $f = fn($k) => e($old[$k] ?? ''); $err = fn($k) => isset($errors[$k]) ? '<div class="invalid-feedback d-block">' . e($errors[$k]) . '</div>' : ''; ?>
<div class="auth-box">
  <h1 class="h3 mb-3">Créer un compte</h1>
  <form method="post" action="<?= url('register') ?>" novalidate>
    <?= csrf_field() ?>
    <div class="mb-3"><label class="form-label" for="name">Nom complet</label><input class="form-control" id="name" name="name" value="<?= $f('name') ?>" required><?= $err('name') ?></div>
    <div class="mb-3"><label class="form-label" for="email">Adresse e-mail</label><input class="form-control" id="email" name="email" type="email" value="<?= $f('email') ?>" required><?= $err('email') ?></div>
    <div class="mb-3"><label class="form-label" for="phone">Téléphone</label><input class="form-control" id="phone" name="phone" value="<?= $f('phone') ?>" required><?= $err('phone') ?></div>
    <div class="mb-3"><label class="form-label" for="address">Adresse de livraison <span class="muted">(facultatif)</span></label><input class="form-control" id="address" name="address" value="<?= $f('address') ?>"></div>
    <div class="row g-2 mb-3">
      <div class="col"><label class="form-label" for="password">Mot de passe</label><input class="form-control" id="password" name="password" type="password" minlength="8" required></div>
      <div class="col"><label class="form-label" for="password2">Confirmation</label><input class="form-control" id="password2" name="password2" type="password" required></div>
      <?= $err('password') ?>
    </div>
    <button class="btn btn-leaf w-100">Créer mon compte</button>
  </form>
  <p class="mt-3 small">Déjà inscrit ? <a href="<?= url('login') ?>">Se connecter</a></p>
</div>

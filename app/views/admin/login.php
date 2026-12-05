<div class="auth-box mx-auto" style="margin-top:12vh">
  <a class="brand d-block mb-1" href="<?= url('/') ?>">Souk Noix</a>
  <p class="muted">Espace d'administration</p>
  <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
  <form method="post" action="<?= url('admin/login') ?>">
    <?= csrf_field() ?>
    <div class="mb-3"><label class="form-label" for="email">Adresse e-mail</label><input class="form-control" id="email" name="email" type="email" required autofocus></div>
    <div class="mb-3"><label class="form-label" for="password">Mot de passe</label><input class="form-control" id="password" name="password" type="password" required></div>
    <button class="btn btn-leaf w-100">Se connecter</button>
  </form>
</div>

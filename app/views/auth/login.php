<div class="auth-box">
  <h1 class="h3 mb-3">Connexion</h1>
  <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
  <form method="post" action="<?= url('login') ?>">
    <?= csrf_field() ?>
    <div class="mb-3"><label class="form-label" for="email">Adresse e-mail</label><input class="form-control" id="email" name="email" type="email" value="<?= e($email) ?>" required autofocus></div>
    <div class="mb-3"><label class="form-label" for="password">Mot de passe</label><input class="form-control" id="password" name="password" type="password" required></div>
    <button class="btn btn-leaf w-100">Se connecter</button>
  </form>
  <p class="mt-3 small">Pas encore de compte ? <a href="<?= url('register') ?>">Créer un compte</a></p>
</div>

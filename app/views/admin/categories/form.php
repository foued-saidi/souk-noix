<?php $err = fn($k) => isset($errors[$k]) ? '<div class="invalid-feedback d-block">' . e($errors[$k]) . '</div>' : ''; ?>
<h1 class="h3 mb-4"><?= e($title) ?></h1>
<form method="post" action="<?= e($action) ?>" class="form-narrow">
  <?= csrf_field() ?>
  <div class="mb-3"><label class="form-label" for="code">Code</label><input class="form-control" id="code" name="code" value="<?= e($c['code']) ?>" maxlength="10" required><?= $err('code') ?></div>
  <div class="mb-3"><label class="form-label" for="name">Nom</label><input class="form-control" id="name" name="name" value="<?= e($c['name']) ?>" required><?= $err('name') ?></div>
  <div class="mb-3"><label class="form-label" for="description">Description</label><textarea class="form-control" id="description" name="description" rows="3"><?= e($c['description']) ?></textarea></div>
  <button class="btn btn-leaf">Enregistrer</button> <a class="btn btn-link" href="<?= url('admin/categories') ?>">Annuler</a>
</form>

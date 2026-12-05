<?php $err = fn($k) => isset($errors[$k]) ? '<div class="invalid-feedback d-block">' . e($errors[$k]) . '</div>' : ''; ?>
<h1 class="h3 mb-4"><?= e($title) ?></h1>
<form method="post" action="<?= e($action) ?>" enctype="multipart/form-data" class="form-wide">
  <?= csrf_field() ?>
  <div class="row g-3">
    <div class="col-md-4"><label class="form-label" for="reference">Référence</label><input class="form-control" id="reference" name="reference" value="<?= e($p['reference']) ?>" required><?= $err('reference') ?></div>
    <div class="col-md-8"><label class="form-label" for="designation">Désignation</label><input class="form-control" id="designation" name="designation" value="<?= e($p['designation']) ?>" required><?= $err('designation') ?></div>
    <div class="col-md-6"><label class="form-label" for="category_id">Catégorie</label>
      <select class="form-select" id="category_id" name="category_id" required><option value="">Choisir…</option>
        <?php foreach ($categories as $c): ?><option value="<?= $c['id'] ?>" <?= $p['category_id'] == $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?></select><?= $err('category_id') ?></div>
    <div class="col-md-6"><label class="form-label" for="format">Conditionnement</label><input class="form-control" id="format" name="format" value="<?= e($p['format']) ?>" placeholder="ex. 250 g, 1 L"></div>
    <div class="col-md-4"><label class="form-label" for="price">Prix (DT)</label><input class="form-control" id="price" name="price" value="<?= e($p['price']) ?>" inputmode="decimal" required><?= $err('price') ?></div>
    <div class="col-md-4"><label class="form-label" for="stock">Quantité en stock</label><input class="form-control" id="stock" name="stock" type="number" min="0" value="<?= e($p['stock']) ?>" required><?= $err('stock') ?></div>
    <div class="col-md-4"><label class="form-label" for="photo">Photo (JPG, PNG, WebP, 2 Mo)</label><input class="form-control" id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp"><?= $err('photo') ?>
      <?php if (!empty($p['photo'])): ?><img class="mt-2 rounded" src="<?= e(upload_url($p['photo'])) ?>" alt="" height="64"><?php endif; ?></div>
    <div class="col-12"><label class="form-label" for="description">Description</label><textarea class="form-control" id="description" name="description" rows="3"><?= e($p['description']) ?></textarea></div>
    <div class="col-md-4"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="is_available" name="is_available" <?= $p['is_available'] ? 'checked' : '' ?>><label class="form-check-label" for="is_available">Disponible en boutique</label></div></div>
    <div class="col-md-4"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="is_promo" name="is_promo" <?= $p['is_promo'] ? 'checked' : '' ?>><label class="form-check-label" for="is_promo">En promotion</label></div></div>
    <div class="col-md-4"><label class="form-label" for="promo_percent">Remise (%)</label><input class="form-control" id="promo_percent" name="promo_percent" type="number" min="0" max="90" value="<?= e($p['promo_percent']) ?>"><?= $err('promo_percent') ?></div>
  </div>
  <div class="mt-4"><button class="btn btn-leaf">Enregistrer</button> <a class="btn btn-link" href="<?= url('admin/products') ?>">Annuler</a></div>
</form>

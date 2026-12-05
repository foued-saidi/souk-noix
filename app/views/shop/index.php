<h1 class="h3 mb-3">Boutique</h1>

<form id="filters" class="filters" method="get" action="<?= url('shop') ?>">
  <input class="form-control" type="search" name="q" value="<?= e($filters['q']) ?>" placeholder="Rechercher (ex. amandes)" aria-label="Rechercher">
  <select class="form-select" name="category" aria-label="Catégorie">
    <option value="">Toutes les catégories</option>
    <?php foreach ($categories as $c): ?>
      <option value="<?= $c['id'] ?>" <?= $filters['category'] == $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
    <?php endforeach; ?>
  </select>
  <select class="form-select" name="sort" aria-label="Tri">
    <option value="">Nouveautés</option>
    <option value="price_asc"  <?= $filters['sort'] === 'price_asc' ? 'selected' : '' ?>>Prix croissant</option>
    <option value="price_desc" <?= $filters['sort'] === 'price_desc' ? 'selected' : '' ?>>Prix décroissant</option>
    <option value="name"       <?= $filters['sort'] === 'name' ? 'selected' : '' ?>>Nom A–Z</option>
  </select>
  <div class="form-check align-self-center">
    <input class="form-check-input" type="checkbox" name="promo" value="1" id="promo" <?= $filters['promo'] ? 'checked' : '' ?>>
    <label class="form-check-label" for="promo">Promotions</label>
  </div>
  <noscript><button class="btn btn-leaf">Filtrer</button></noscript>
</form>

<p class="muted small" id="result-count" aria-live="polite"><?= count($products) ?> produit<?= count($products) > 1 ? 's' : '' ?></p>
<div class="row g-3" id="grid">
  <?php foreach ($products as $p): ?><div class="col-6 col-md-4 col-lg-3"><?php include ROOT . '/app/views/partials/product_card.php'; ?></div><?php endforeach; ?>
  <?php if (!$products): ?><p class="muted">Aucun produit ne correspond. Essayez un autre mot ou retirez un filtre.</p><?php endif; ?>
</div>

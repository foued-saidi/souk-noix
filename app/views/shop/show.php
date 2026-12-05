<nav class="small muted mb-3"><a href="<?= url('shop') ?>">Boutique</a> / <a href="<?= url('shop?category=' . $p['category_id']) ?>"><?= e($p['category_name']) ?></a></nav>
<div class="row g-4 g-md-5 mb-5">
  <div class="col-md-5">
    <div class="detail-thumb tint-<?= (int)$p['category_id'] % 6 ?>">
      <?php if ($p['photo']): ?><img src="<?= e(upload_url($p['photo'])) ?>" alt="<?= e($p['designation']) ?>">
      <?php else: ?><span class="thumb-initial"><?= e(mb_substr($p['designation'], 0, 1)) ?></span><?php endif; ?>
    </div>
  </div>
  <div class="col-md-7">
    <div class="muted small mb-1">Réf. <?= e($p['reference']) ?> · <?= e($p['format']) ?></div>
    <h1 class="h2"><?= e($p['designation']) ?></h1>
    <div class="price-line fs-4 my-3">
      <strong><?= money($p['final_price']) ?></strong>
      <?php if ($p['is_promo']): ?><s class="muted fs-6"><?= money($p['price']) ?></s><span class="promo-inline">−<?= (int)$p['promo_percent'] ?> %</span><?php endif; ?>
    </div>
    <p class="prose"><?= nl2br(e($p['description'])) ?></p>
    <?php if ($p['stock'] > 0): ?>
      <p class="small <?= $p['stock'] <= 5 ? 'text-danger' : 'muted' ?>"><?= $p['stock'] <= 5 ? "Plus que {$p['stock']} en stock" : 'En stock' ?></p>
      <div class="d-flex gap-2 align-items-center">
        <input id="qty" type="number" class="form-control qty-input" value="1" min="1" max="<?= min(99, (int)$p['stock']) ?>" aria-label="Quantité">
        <button class="btn btn-leaf" data-add="<?= (int)$p['id'] ?>" data-qty-from="#qty">Ajouter au panier</button>
      </div>
    <?php else: ?>
      <p class="text-danger">Rupture de stock pour le moment.</p>
    <?php endif; ?>
  </div>
</div>
<?php if ($related): ?>
  <h2 class="h5 mb-3">Dans le même rayon</h2>
  <div class="row g-3"><?php foreach ($related as $p): ?><div class="col-6 col-md-3"><?php include ROOT . '/app/views/partials/product_card.php'; ?></div><?php endforeach; ?></div>
<?php endif; ?>

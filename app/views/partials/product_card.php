<?php /** @var array $p */ ?>
<article class="product-card">
  <a href="<?= url('product/' . $p['id']) ?>" class="thumb tint-<?= (int)$p['category_id'] % 6 ?>">
    <?php if ($p['photo']): ?>
      <img src="<?= e(upload_url($p['photo'])) ?>" alt="<?= e($p['designation']) ?>" loading="lazy">
    <?php else: ?>
      <span class="thumb-initial"><?= e(mb_substr($p['designation'], 0, 1)) ?></span>
    <?php endif; ?>
    <?php if ($p['is_promo']): ?><span class="promo-tag">−<?= (int)$p['promo_percent'] ?> %</span><?php endif; ?>
  </a>
  <div class="card-body-min">
    <div class="muted small"><?= e($p['category_name']) ?> · <?= e($p['format']) ?></div>
    <h3 class="h6 mb-1"><a href="<?= url('product/' . $p['id']) ?>"><?= e($p['designation']) ?></a></h3>
    <div class="price-line">
      <strong><?= money($p['final_price']) ?></strong>
      <?php if ($p['is_promo']): ?><s class="muted small"><?= money($p['price']) ?></s><?php endif; ?>
    </div>
    <?php if ($p['stock'] > 0): ?>
      <button class="btn btn-sm btn-leaf w-100 mt-2" data-add="<?= (int)$p['id'] ?>">Ajouter au panier</button>
    <?php else: ?>
      <button class="btn btn-sm btn-outline-secondary w-100 mt-2" disabled>Rupture de stock</button>
    <?php endif; ?>
  </div>
</article>

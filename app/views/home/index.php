<section class="hero">
  <h1>Fruits secs et boissons,<br>choisis un à un.</h1>
  <p class="lead muted">Dattes Deglet Nour, amandes, thés et jus du pays. Commandez en ligne, payez à la livraison.</p>
  <a href="<?= url('shop') ?>" class="btn btn-leaf btn-lg">Voir la boutique</a>
</section>

<section class="mb-5">
  <h2 class="h4 mb-3">Nos rayons</h2>
  <div class="row g-3">
    <?php foreach ($categories as $c): ?>
      <div class="col-6 col-md-3">
        <a class="cat-tile tint-<?= (int)$c['id'] % 6 ?>" href="<?= url('shop?category=' . $c['id']) ?>">
          <span class="cat-name"><?= e($c['name']) ?></span>
          <span class="small"><?= (int)$c['product_count'] ?> produit<?= $c['product_count'] > 1 ? 's' : '' ?></span>
        </a>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<?php if ($promos): ?>
<section class="mb-5">
  <div class="d-flex justify-content-between align-items-end mb-3">
    <h2 class="h4 mb-0">En promotion</h2><a href="<?= url('shop?promo=1') ?>">Tout voir</a>
  </div>
  <div class="row g-3"><?php foreach ($promos as $p): ?><div class="col-6 col-md-3"><?php include ROOT . '/app/views/partials/product_card.php'; ?></div><?php endforeach; ?></div>
</section>
<?php endif; ?>

<section>
  <div class="d-flex justify-content-between align-items-end mb-3">
    <h2 class="h4 mb-0">Derniers arrivages</h2><a href="<?= url('shop') ?>">Tout voir</a>
  </div>
  <div class="row g-3"><?php foreach ($latest as $p): ?><div class="col-6 col-md-3"><?php include ROOT . '/app/views/partials/product_card.php'; ?></div><?php endforeach; ?></div>
</section>

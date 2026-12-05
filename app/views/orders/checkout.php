<h1 class="h3 mb-4">Finaliser la commande</h1>
<div class="row g-4">
  <div class="col-lg-7">
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <form method="post" action="<?= url('checkout') ?>">
      <?= csrf_field() ?>
      <div class="mb-3"><label class="form-label" for="address">Adresse de livraison</label><textarea class="form-control" id="address" name="address" rows="3" required><?= e($_POST['address'] ?? $user['address']) ?></textarea></div>
      <div class="mb-3"><label class="form-label" for="phone">Téléphone</label><input class="form-control" id="phone" name="phone" value="<?= e($_POST['phone'] ?? $user['phone']) ?>" required></div>
      <p class="muted small">Vous payez à la livraison. Un e-mail vous confirmera la date une fois la commande validée.</p>
      <button class="btn btn-leaf">Confirmer la commande</button>
      <a class="btn btn-link" href="<?= url('cart') ?>">Modifier le panier</a>
    </form>
  </div>
  <div class="col-lg-5">
    <div class="summary">
      <?php foreach ($cart['items'] as $i): ?>
        <div class="d-flex justify-content-between small mb-1"><span><?= e($i['designation']) ?> × <?= $i['qty'] ?></span><span><?= money($i['amount']) ?></span></div>
      <?php endforeach; ?>
      <hr><div class="d-flex justify-content-between fs-5"><strong>Total</strong><strong><?= money($cart['total']) ?></strong></div>
    </div>
  </div>
</div>

<h1 class="h3 mb-4">Mon panier</h1>
<div id="cart-empty" class="<?= $cart['items'] ? 'd-none' : '' ?>">
  <p class="muted">Votre panier est vide. Parcourez la boutique pour ajouter des produits.</p>
  <a class="btn btn-leaf" href="<?= url('shop') ?>">Voir la boutique</a>
</div>

<div id="cart-full" class="row g-4 <?= $cart['items'] ? '' : 'd-none' ?>">
  <div class="col-lg-8">
    <div class="table-responsive">
      <table class="table align-middle cart-table">
        <thead><tr><th>Produit</th><th>Prix</th><th style="width:120px">Quantité</th><th class="text-end">Montant</th><th></th></tr></thead>
        <tbody id="cart-rows">
        <?php foreach ($cart['items'] as $i): ?>
          <tr data-id="<?= $i['id'] ?>">
            <td><a href="<?= url('product/' . $i['id']) ?>"><?= e($i['designation']) ?></a><div class="muted small"><?= e($i['format']) ?></div></td>
            <td><?= money($i['price']) ?></td>
            <td><input type="number" class="form-control form-control-sm" data-qty value="<?= $i['qty'] ?>" min="1" max="<?= min(99, $i['stock']) ?>" aria-label="Quantité de <?= e($i['designation']) ?>"></td>
            <td class="text-end amount"><?= money($i['amount']) ?></td>
            <td class="text-end"><button class="btn btn-sm btn-link text-danger" data-remove aria-label="Retirer <?= e($i['designation']) ?>">Retirer</button></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="summary">
      <div class="d-flex justify-content-between"><span>Articles</span><span id="sum-count"><?= $cart['count'] ?></span></div>
      <div class="d-flex justify-content-between fs-5 mt-2"><strong>Total</strong><strong id="cart-total"><?= money($cart['total']) ?></strong></div>
      <p class="muted small mt-2 mb-3">Paiement à la livraison. Frais de livraison confirmés lors de la validation.</p>
      <a class="btn btn-leaf w-100" href="<?= url('checkout') ?>">Commander</a>
    </div>
  </div>
</div>

<a class="small" href="<?= url('orders') ?>">← Mes commandes</a>
<h1 class="h3 my-3">Commande n°<?= $order['id'] ?> <span class="badge text-bg-<?= status_class($order['status']) ?> fs-6"><?= status_label($order['status']) ?></span></h1>
<p class="muted">Passée le <?= date_fr($order['created_at']) ?> · Livraison prévue : <?= $order['delivery_date'] ? date_fr($order['delivery_date']) : 'en attente de validation' ?><br>Adresse : <?= e($order['address']) ?></p>
<div class="table-responsive"><table class="table">
  <thead><tr><th>Produit</th><th>Prix</th><th>Qté</th><th class="text-end">Montant</th></tr></thead>
  <tbody><?php foreach ($order['items'] as $i): ?>
    <tr><td><?= e($i['designation']) ?></td><td><?= money($i['unit_price']) ?></td><td><?= $i['quantity'] ?></td><td class="text-end"><?= money($i['unit_price'] * $i['quantity']) ?></td></tr>
  <?php endforeach; ?></tbody>
  <tfoot><tr><th colspan="3" class="text-end">Total</th><th class="text-end"><?= money($order['total']) ?></th></tr></tfoot>
</table></div>

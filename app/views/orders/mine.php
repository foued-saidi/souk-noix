<h1 class="h3 mb-4">Mes commandes</h1>
<?php if (!$orders): ?>
  <p class="muted">Vous n'avez pas encore passé de commande.</p><a class="btn btn-leaf" href="<?= url('shop') ?>">Voir la boutique</a>
<?php else: ?>
<div class="table-responsive"><table class="table align-middle">
  <thead><tr><th>N°</th><th>Date</th><th>Total</th><th>Statut</th><th>Livraison</th><th></th></tr></thead>
  <tbody><?php foreach ($orders as $o): ?>
    <tr><td><?= $o['id'] ?></td><td><?= date_fr($o['created_at']) ?></td><td><?= money($o['total']) ?></td>
      <td><span class="badge text-bg-<?= status_class($o['status']) ?>"><?= status_label($o['status']) ?></span></td>
      <td><?= date_fr($o['delivery_date']) ?></td><td><a href="<?= url('orders/' . $o['id']) ?>">Détails</a></td></tr>
  <?php endforeach; ?></tbody>
</table></div>
<?php endif; ?>

<h1 class="h3 mb-3">Commandes</h1>
<ul class="nav nav-pills mb-3">
  <?php foreach ([''=>'Toutes','en_attente'=>'En attente','validee'=>'Validées','livree'=>'Livrées','annulee'=>'Annulées'] as $k => $l): ?>
    <li class="nav-item"><a class="nav-link <?= (string)$status === (string)$k ? 'active' : '' ?>" href="<?= url('admin/orders' . ($k ? "?status=$k" : '')) ?>"><?= $l ?></a></li>
  <?php endforeach; ?>
</ul>
<div class="table-responsive"><table class="table align-middle">
  <thead><tr><th>N°</th><th>Date</th><th>Client</th><th>Total</th><th>Statut</th><th>Livraison</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($orders as $o): ?>
    <tr><td><?= $o['id'] ?></td><td><?= date_fr($o['created_at']) ?></td><td><?= e($o['client_name']) ?></td><td><?= money($o['total']) ?></td>
      <td><span class="badge text-bg-<?= status_class($o['status']) ?>"><?= status_label($o['status']) ?></span></td><td><?= date_fr($o['delivery_date']) ?></td>
      <td class="text-end"><a class="btn btn-sm btn-outline-leaf" href="<?= url('admin/orders/' . $o['id']) ?>">Ouvrir</a></td></tr>
  <?php endforeach; ?>
  <?php if (!$orders): ?><tr><td colspan="7" class="muted">Aucune commande dans cette vue.</td></tr><?php endif; ?>
  </tbody>
</table></div>

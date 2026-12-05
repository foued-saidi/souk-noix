<h1 class="h3 mb-4">Tableau de bord</h1>
<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3"><div class="stat"><span class="stat-n"><?= $products ?></span>produits</div></div>
  <div class="col-6 col-lg-3"><div class="stat"><span class="stat-n"><?= (int)$stats['pending'] ?></span>commandes à valider</div></div>
  <div class="col-6 col-lg-3"><div class="stat"><span class="stat-n"><?= (int)$stats['total'] ?></span>commandes au total</div></div>
  <div class="col-6 col-lg-3"><div class="stat"><span class="stat-n"><?= money($stats['revenue']) ?></span>chiffre d'affaires</div></div>
</div>
<div class="row g-4">
  <div class="col-lg-7">
    <h2 class="h6">Dernières commandes</h2>
    <table class="table table-sm align-middle"><tbody>
      <?php foreach ($recent as $o): ?>
        <tr><td><a href="<?= url('admin/orders/' . $o['id']) ?>">n°<?= $o['id'] ?></a></td><td><?= e($o['client_name']) ?></td><td><?= money($o['total']) ?></td>
        <td><span class="badge text-bg-<?= status_class($o['status']) ?>"><?= status_label($o['status']) ?></span></td></tr>
      <?php endforeach; ?>
      <?php if (!$recent): ?><tr><td class="muted">Aucune commande pour le moment.</td></tr><?php endif; ?>
    </tbody></table>
  </div>
  <div class="col-lg-5">
    <h2 class="h6">Stock faible</h2>
    <ul class="list-unstyled">
      <?php foreach ($low as $p): ?>
        <li class="d-flex justify-content-between border-bottom py-1"><a href="<?= url('admin/products/' . $p['id'] . '/edit') ?>"><?= e($p['designation']) ?></a><span class="<?= $p['stock'] == 0 ? 'text-danger' : '' ?>"><?= $p['stock'] ?></span></li>
      <?php endforeach; ?>
      <?php if (!$low): ?><li class="muted">Tous les stocks sont corrects.</li><?php endif; ?>
    </ul>
  </div>
</div>

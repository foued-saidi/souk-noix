<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Produits</h1><a class="btn btn-leaf" href="<?= url('admin/products/new') ?>">Ajouter un produit</a>
</div>
<form class="filters mb-3" method="get">
  <input class="form-control" name="q" value="<?= e($f['q']) ?>" placeholder="Référence ou désignation">
  <select class="form-select" name="category"><option value="">Toutes les catégories</option>
    <?php foreach ($categories as $c): ?><option value="<?= $c['id'] ?>" <?= $f['category'] == $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?></select>
  <button class="btn btn-outline-leaf">Filtrer</button>
</form>
<div class="table-responsive"><table class="table align-middle">
  <thead><tr><th>Réf.</th><th>Désignation</th><th>Catégorie</th><th>Prix</th><th>Stock</th><th>État</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($products as $p): ?>
    <tr>
      <td><code><?= e($p['reference']) ?></code></td>
      <td><?= e($p['designation']) ?> <span class="muted small"><?= e($p['format']) ?></span></td>
      <td><?= e($p['category_name']) ?></td>
      <td><?= money($p['final_price']) ?><?php if ($p['is_promo']): ?> <span class="badge text-bg-warning">−<?= (int)$p['promo_percent'] ?> %</span><?php endif; ?></td>
      <td class="<?= $p['stock'] <= 5 ? 'text-danger' : '' ?>"><?= $p['stock'] ?></td>
      <td><?= $p['is_available'] ? '<span class="badge text-bg-success">En ligne</span>' : '<span class="badge text-bg-secondary">Masqué</span>' ?></td>
      <td class="text-end text-nowrap">
        <a class="btn btn-sm btn-outline-leaf" href="<?= url('admin/products/' . $p['id'] . '/edit') ?>">Modifier</a>
        <form class="d-inline" method="post" action="<?= url('admin/products/' . $p['id'] . '/delete') ?>" data-confirm="Supprimer « <?= e($p['designation']) ?> » ?"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger">Supprimer</button></form>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$products): ?><tr><td colspan="7" class="muted">Aucun produit trouvé.</td></tr><?php endif; ?>
  </tbody>
</table></div>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Catégories</h1><a class="btn btn-leaf" href="<?= url('admin/categories/new') ?>">Ajouter une catégorie</a>
</div>
<table class="table align-middle">
  <thead><tr><th>Code</th><th>Nom</th><th>Description</th><th>Produits</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($categories as $c): ?>
    <tr><td><code><?= e($c['code']) ?></code></td><td><?= e($c['name']) ?></td><td class="muted"><?= e($c['description']) ?></td><td><?= $c['product_count'] ?></td>
      <td class="text-end text-nowrap">
        <a class="btn btn-sm btn-outline-leaf" href="<?= url('admin/categories/' . $c['id'] . '/edit') ?>">Modifier</a>
        <form class="d-inline" method="post" action="<?= url('admin/categories/' . $c['id'] . '/delete') ?>" data-confirm="Supprimer la catégorie « <?= e($c['name']) ?> » ?"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger">Supprimer</button></form>
      </td></tr>
  <?php endforeach; ?>
  </tbody>
</table>

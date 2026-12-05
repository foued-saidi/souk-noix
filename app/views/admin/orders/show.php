<a class="small" href="<?= url('admin/orders') ?>">← Commandes</a>
<h1 class="h3 my-3">Commande n°<?= $o['id'] ?> <span class="badge text-bg-<?= status_class($o['status']) ?> fs-6"><?= status_label($o['status']) ?></span></h1>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<div class="row g-4">
  <div class="col-lg-7">
    <table class="table">
      <thead><tr><th>Produit</th><th>Prix</th><th>Qté</th><th class="text-end">Montant</th></tr></thead>
      <tbody><?php foreach ($o['items'] as $i): ?>
        <tr><td><?= e($i['designation']) ?></td><td><?= money($i['unit_price']) ?></td><td><?= $i['quantity'] ?></td><td class="text-end"><?= money($i['unit_price'] * $i['quantity']) ?></td></tr>
      <?php endforeach; ?></tbody>
      <tfoot><tr><th colspan="3" class="text-end">Total</th><th class="text-end"><?= money($o['total']) ?></th></tr></tfoot>
    </table>
  </div>
  <div class="col-lg-5">
    <div class="summary mb-3">
      <strong><?= e($o['client_name']) ?></strong><br>
      <span class="muted"><?= e($o['client_email']) ?> · <?= e($o['phone']) ?></span><br>
      <span><?= e($o['address']) ?></span><br>
      <span class="muted small">Passée le <?= date_fr($o['created_at']) ?></span>
      <?php if ($o['delivery_date']): ?><br><strong>Livraison : <?= date_fr($o['delivery_date']) ?></strong><?php endif; ?>
    </div>

    <?php if ($o['status'] === 'en_attente'): ?>
      <form method="post" action="<?= url('admin/orders/' . $o['id'] . '/validate') ?>" class="mb-2">
        <?= csrf_field() ?>
        <label class="form-label" for="delivery_date">Date de livraison</label>
        <div class="input-group">
          <input class="form-control" type="date" id="delivery_date" name="delivery_date" min="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d', strtotime('+2 days')) ?>" required>
          <button class="btn btn-leaf">Valider et prévenir le client</button>
        </div>
      </form>
    <?php endif; ?>
    <div class="d-flex gap-2">
      <?php if ($o['status'] === 'validee'): ?>
        <form method="post" action="<?= url('admin/orders/' . $o['id'] . '/deliver') ?>"><?= csrf_field() ?><button class="btn btn-leaf">Marquer comme livrée</button></form>
      <?php endif; ?>
      <?php if (in_array($o['status'], ['en_attente', 'validee'], true)): ?>
        <form method="post" action="<?= url('admin/orders/' . $o['id'] . '/cancel') ?>" data-confirm="Annuler cette commande ? Le stock sera remis à jour."><?= csrf_field() ?><button class="btn btn-outline-danger">Annuler la commande</button></form>
      <?php endif; ?>
    </div>
  </div>
</div>

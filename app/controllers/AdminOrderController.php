<?php
class AdminOrderController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();
        $status = $_GET['status'] ?? '';
        $status = in_array($status, ['en_attente', 'validee', 'livree', 'annulee'], true) ? $status : null;
        $this->view('admin/orders/index', ['title' => 'Commandes', 'orders' => Order::all($status), 'status' => $status], 'layouts/admin');
    }

    public function show(string $id): void
    {
        $this->requireAdmin();
        $o = Order::find((int)$id) ?? redirect('/admin/orders');
        $this->view('admin/orders/show', ['title' => 'Commande n°' . $o['id'], 'o' => $o, 'error' => null], 'layouts/admin');
    }

    /** Validation : fixe la date de livraison et prévient le client par e-mail. */
    public function validate(string $id): void
    {
        $this->requireAdmin();
        $o = Order::find((int)$id) ?? redirect('/admin/orders');
        $date = $_POST['delivery_date'] ?? '';
        $ts = strtotime($date);
        if ($o['status'] !== 'en_attente' || !$ts || $ts < strtotime('today')) {
            $this->view('admin/orders/show', ['title' => 'Commande n°' . $o['id'], 'o' => $o, 'error' => 'Choisissez une date de livraison à partir d\'aujourd\'hui.'], 'layouts/admin');
            return;
        }
        Order::validate((int)$id, date('Y-m-d', $ts));

        $lines = implode("\n", array_map(fn($i) => "- {$i['designation']} × {$i['quantity']}", $o['items']));
        $sent = Mailer::send($o['client_email'], "Commande n°{$o['id']} validée",
            "Bonjour {$o['client_name']},\n\nVotre commande n°{$o['id']} est validée.\nLivraison prévue le " . date('d/m/Y', $ts) .
            " à l'adresse : {$o['address']}.\n\n$lines\n\nTotal à payer à la livraison : " . money($o['total']) . "\n\n" . config('app.name'));
        flash($sent ? 'success' : 'warning', $sent ? 'Commande validée. E-mail envoyé au client.' : 'Commande validée, mais l\'e-mail n\'a pas pu partir (voir storage/mail.log).');
        redirect('/admin/orders/' . $id);
    }

    public function deliver(string $id): void
    {
        $this->requireAdmin();
        Order::deliver((int)$id);
        flash('success', 'Commande marquée comme livrée.');
        redirect('/admin/orders/' . $id);
    }

    public function cancel(string $id): void
    {
        $this->requireAdmin();
        Order::cancel((int)$id);
        flash('success', 'Commande annulée, stock remis à jour.');
        redirect('/admin/orders/' . $id);
    }
}

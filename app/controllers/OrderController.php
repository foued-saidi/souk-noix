<?php
class OrderController extends Controller
{
    public function checkout(): void
    {
        $user = $this->requireClient();
        $cart = Cart::summary();
        if (!$cart['items']) { flash('info', 'Votre panier est vide.'); redirect('/shop'); }
        $this->view('orders/checkout', ['title' => 'Finaliser la commande', 'cart' => $cart, 'user' => User::find($user['id']), 'error' => null]);
    }

    public function place(): void
    {
        $user = $this->requireClient();
        $cart = Cart::summary();
        if (!$cart['items']) redirect('/shop');

        $address = trim($_POST['address'] ?? '');
        $phone   = trim($_POST['phone'] ?? '');
        if (mb_strlen($address) < 8 || !preg_match('/^[0-9 +]{8,15}$/', $phone)) {
            $this->view('orders/checkout', ['title' => 'Finaliser la commande', 'cart' => $cart, 'user' => User::find($user['id']),
                'error' => 'Vérifiez votre adresse de livraison et votre numéro de téléphone.']);
            return;
        }
        try {
            $id = Order::create($user['id'], $cart, $address, $phone);
        } catch (RuntimeException $e) {
            flash('danger', $e->getMessage());
            redirect('/cart');
        }
        Cart::clear();
        Mailer::send($user['email'], "Commande n°$id reçue",
            "Bonjour {$user['name']},\n\nNous avons bien reçu votre commande n°$id d'un montant de " . money($cart['total']) .
            ".\nVous recevrez un e-mail dès qu'elle sera validée, avec la date de livraison.\n\n" . config('app.name'));
        flash('success', "Commande n°$id enregistrée. Paiement à la livraison.");
        redirect("/orders/$id");
    }

    public function mine(): void
    {
        $user = $this->requireClient();
        $this->view('orders/mine', ['title' => 'Mes commandes', 'orders' => Order::forUser($user['id'])]);
    }

    public function show(string $id): void
    {
        $user  = $this->requireClient();
        $order = Order::find((int)$id);
        if (!$order || (int)$order['user_id'] !== $user['id']) { http_response_code(404); $this->notFound(); return; }
        $this->view('orders/show', ['title' => 'Commande n°' . $order['id'], 'order' => $order]);
    }
}

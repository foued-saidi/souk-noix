<?php
/** API REST (JSON) utilisée par le JavaScript du front office via fetch(). */
class ApiController extends Controller
{
    private function productDto(array $p): array
    {
        return [
            'id' => (int)$p['id'], 'reference' => $p['reference'], 'designation' => $p['designation'],
            'description' => $p['description'], 'category' => $p['category_name'], 'category_id' => (int)$p['category_id'],
            'format' => $p['format'], 'stock' => (int)$p['stock'], 'photo' => upload_url($p['photo']),
            'is_promo' => (bool)$p['is_promo'], 'promo_percent' => (int)$p['promo_percent'],
            'price' => (float)$p['price'], 'final_price' => (float)$p['final_price'],
            'price_fmt' => money($p['price']), 'final_price_fmt' => money($p['final_price']),
            'url' => url('product/' . $p['id']),
        ];
    }

    private function cartDto(): array
    {
        $c = Cart::summary();
        $c['items'] = array_map(fn($i) => $i + ['price_fmt' => money($i['price']), 'amount_fmt' => money($i['amount'])], $c['items']);
        $c['total_fmt'] = money($c['total']);
        return $c;
    }

    // GET /api/products?q=&category=&promo=1&sort=
    public function products(): void
    {
        $list = Product::search([
            'q' => trim($_GET['q'] ?? ''), 'category' => (int)($_GET['category'] ?? 0),
            'promo' => !empty($_GET['promo']), 'sort' => $_GET['sort'] ?? '',
        ]);
        $this->json(['count' => count($list), 'data' => array_map([$this, 'productDto'], $list)]);
    }

    // GET /api/products/{id}
    public function product(string $id): void
    {
        $p = Product::find((int)$id);
        if (!$p) $this->json(['error' => 'Produit introuvable.'], 404);
        $this->json($this->productDto($p));
    }

    // GET /api/cart
    public function cart(): void { $this->json($this->cartDto()); }

    // POST /api/cart/items   {id, qty}
    public function cartAdd(): void
    {
        $in  = $this->input();
        $p   = Product::find((int)($in['id'] ?? 0));
        $qty = max(1, (int)($in['qty'] ?? 1));
        if (!$p || !$p['is_available'] || $p['stock'] < 1) $this->json(['error' => 'Produit indisponible.'], 422);

        $already = $_SESSION['cart'][(int)$p['id']] ?? 0;
        if ($already + $qty > $p['stock']) $this->json(['error' => "Stock limité : {$p['stock']} disponible(s)."] + $this->cartDto(), 422);

        Cart::add((int)$p['id'], $qty);
        $this->json(['message' => 'Ajouté au panier.'] + $this->cartDto(), 201);
    }

    // PUT /api/cart/items/{id}   {qty}
    public function cartUpdate(string $id): void
    {
        $p = Product::find((int)$id);
        if (!$p) $this->json(['error' => 'Produit introuvable.'], 404);
        $qty = (int)($this->input()['qty'] ?? 1);
        if ($qty > $p['stock']) $this->json(['error' => "Stock limité : {$p['stock']} disponible(s)."] + $this->cartDto(), 422);
        Cart::set((int)$id, $qty);
        $this->json($this->cartDto());
    }

    // DELETE /api/cart/items/{id}
    public function cartRemove(string $id): void
    {
        Cart::remove((int)$id);
        $this->json($this->cartDto());
    }
}

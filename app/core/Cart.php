<?php
/** Panier stocké en session : [id_produit => quantité]. Les prix viennent toujours de la base. */
class Cart
{
    private static function raw(): array { return $_SESSION['cart'] ?? []; }

    public static function add(int $id, int $qty): void
    {
        $c = self::raw();
        $c[$id] = ($c[$id] ?? 0) + $qty;
        $_SESSION['cart'] = $c;
    }

    public static function set(int $id, int $qty): void
    {
        $c = self::raw();
        if ($qty <= 0) unset($c[$id]); else $c[$id] = $qty;
        $_SESSION['cart'] = $c;
    }

    public static function remove(int $id): void { self::set($id, 0); }
    public static function clear(): void { unset($_SESSION['cart']); }

    public static function summary(): array
    {
        $items = []; $total = 0.0; $count = 0;
        foreach (self::raw() as $id => $qty) {
            $p = Product::find((int)$id);
            if (!$p || !$p['is_available'] || $p['stock'] < 1) { self::remove((int)$id); continue; }
            $qty = max(1, min((int)$qty, (int)$p['stock'], 99));
            self::set((int)$id, $qty);
            $amount = round($p['final_price'] * $qty, 3);
            $items[] = [
                'id' => (int)$p['id'], 'reference' => $p['reference'], 'designation' => $p['designation'],
                'format' => $p['format'], 'photo' => $p['photo'], 'category_id' => (int)$p['category_id'],
                'price' => (float)$p['final_price'], 'old_price' => (float)$p['price'], 'is_promo' => (bool)$p['is_promo'],
                'stock' => (int)$p['stock'], 'qty' => $qty, 'amount' => $amount,
            ];
            $total += $amount; $count += $qty;
        }
        return ['items' => $items, 'total' => round($total, 3), 'count' => $count];
    }
}

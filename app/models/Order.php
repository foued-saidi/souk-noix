<?php
class Order extends Model
{
    /** Crée la commande et décrémente le stock dans une seule transaction. */
    public static function create(int $userId, array $cart, string $address, string $phone): int
    {
        $db = self::db();
        $db->beginTransaction();
        try {
            self::run("INSERT INTO orders (user_id, total, address, phone) VALUES (?, ?, ?, ?)", [$userId, $cart['total'], $address, $phone]);
            $orderId = (int)$db->lastInsertId();

            $item  = $db->prepare("INSERT INTO order_items (order_id, product_id, designation, unit_price, quantity) VALUES (?, ?, ?, ?, ?)");
            $stock = $db->prepare("UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?");
            foreach ($cart['items'] as $i) {
                $stock->execute([$i['qty'], $i['id'], $i['qty']]);
                if ($stock->rowCount() !== 1) throw new RuntimeException("Stock insuffisant pour « {$i['designation']} ».");
                $item->execute([$orderId, $i['id'], $i['designation'], $i['price'], $i['qty']]);
            }
            $db->commit();
            return $orderId;
        } catch (Throwable $e) {
            $db->rollBack();
            throw $e;
        }
    }

    public static function all(?string $status = null): array
    {
        $sql = "SELECT o.*, u.name AS client_name, u.email AS client_email FROM orders o JOIN users u ON u.id = o.user_id";
        $p = [];
        if ($status) { $sql .= " WHERE o.status = :s"; $p['s'] = $status; }
        return self::run($sql . " ORDER BY o.id DESC", $p)->fetchAll();
    }

    public static function forUser(int $userId): array
    {
        return self::run("SELECT * FROM orders WHERE user_id = :u ORDER BY id DESC", ['u' => $userId])->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $o = self::run("SELECT o.*, u.name AS client_name, u.email AS client_email
                        FROM orders o JOIN users u ON u.id = o.user_id WHERE o.id = :id", ['id' => $id])->fetch();
        if (!$o) return null;
        $o['items'] = self::run("SELECT * FROM order_items WHERE order_id = :id", ['id' => $id])->fetchAll();
        return $o;
    }

    public static function validate(int $id, string $deliveryDate): void
    {
        self::run("UPDATE orders SET status = 'validee', delivery_date = :d WHERE id = :id AND status = 'en_attente'", ['d' => $deliveryDate, 'id' => $id]);
    }

    public static function deliver(int $id): void
    {
        self::run("UPDATE orders SET status = 'livree' WHERE id = :id AND status = 'validee'", ['id' => $id]);
    }

    /** Annule et remet les quantités en stock. */
    public static function cancel(int $id): void
    {
        $db = self::db();
        $db->beginTransaction();
        try {
            $st = self::run("UPDATE orders SET status = 'annulee' WHERE id = :id AND status IN ('en_attente','validee')", ['id' => $id]);
            if ($st->rowCount() === 1) {
                self::run("UPDATE products p JOIN order_items i ON i.product_id = p.id SET p.stock = p.stock + i.quantity WHERE i.order_id = :id", ['id' => $id]);
            }
            $db->commit();
        } catch (Throwable $e) {
            $db->rollBack();
            throw $e;
        }
    }

    public static function stats(): array
    {
        return self::run("SELECT
              SUM(status = 'en_attente') AS pending,
              COUNT(*) AS total,
              COALESCE(SUM(CASE WHEN status IN ('validee','livree') THEN total END), 0) AS revenue
            FROM orders")->fetch();
    }
}

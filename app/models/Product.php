<?php
class Product extends Model
{
    /** final_price = prix après promotion éventuelle */
    private const SELECT = "SELECT p.*, c.name AS category_name, c.code AS category_code,
        ROUND(IF(p.is_promo = 1, p.price * (100 - p.promo_percent) / 100, p.price), 3) AS final_price
        FROM products p JOIN categories c ON c.id = p.category_id";

    public static function search(array $f = [], bool $onlyVisible = true): array
    {
        $where = []; $p = [];
        if ($onlyVisible) $where[] = 'p.is_available = 1';
        if (!empty($f['q'])) {
            $where[] = '(p.designation LIKE :q1 OR p.reference LIKE :q2 OR p.description LIKE :q3)';
            $like = '%' . $f['q'] . '%';
            $p += ['q1' => $like, 'q2' => $like, 'q3' => $like];
        }
        if (!empty($f['category'])) { $where[] = 'p.category_id = :cat'; $p['cat'] = (int)$f['category']; }
        if (!empty($f['promo']))    { $where[] = 'p.is_promo = 1'; }

        $order = match ($f['sort'] ?? '') {
            'price_asc'  => 'final_price ASC',
            'price_desc' => 'final_price DESC',
            'name'       => 'p.designation ASC',
            default      => 'p.id DESC',
        };
        $sql = self::SELECT . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . " ORDER BY $order";
        return self::run($sql, $p)->fetchAll();
    }

    public static function find(int $id): ?array
    {
        return self::run(self::SELECT . ' WHERE p.id = :id', ['id' => $id])->fetch() ?: null;
    }

    public static function related(int $categoryId, int $exceptId, int $limit = 4): array
    {
        return self::run(self::SELECT . " WHERE p.category_id = :c AND p.id <> :id AND p.is_available = 1 ORDER BY p.id DESC LIMIT $limit",
            ['c' => $categoryId, 'id' => $exceptId])->fetchAll();
    }

    public static function create(array $d): void
    {
        self::run("INSERT INTO products (reference, designation, description, category_id, price, stock, format, photo, is_available, is_promo, promo_percent)
                   VALUES (:reference, :designation, :description, :category_id, :price, :stock, :format, :photo, :is_available, :is_promo, :promo_percent)", $d);
    }

    public static function update(int $id, array $d): void
    {
        self::run("UPDATE products SET reference = :reference, designation = :designation, description = :description,
                   category_id = :category_id, price = :price, stock = :stock, format = :format, photo = :photo,
                   is_available = :is_available, is_promo = :is_promo, promo_percent = :promo_percent WHERE id = :id", $d + ['id' => $id]);
    }

    public static function delete(int $id): void
    {
        self::run("DELETE FROM products WHERE id = :id", ['id' => $id]);
    }

    public static function referenceExists(string $ref, int $exceptId = 0): bool
    {
        return (bool)self::run("SELECT 1 FROM products WHERE reference = :r AND id <> :id", ['r' => $ref, 'id' => $exceptId])->fetch();
    }

    public static function lowStock(int $threshold = 5): array
    {
        return self::run("SELECT id, designation, stock FROM products WHERE stock <= :t ORDER BY stock ASC LIMIT 6", ['t' => $threshold])->fetchAll();
    }

    public static function count(): int { return (int)self::run("SELECT COUNT(*) FROM products")->fetchColumn(); }
}

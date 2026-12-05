<?php
class Category extends Model
{
    public static function all(): array
    {
        return self::run("SELECT c.*, COUNT(p.id) AS product_count
                          FROM categories c LEFT JOIN products p ON p.category_id = c.id
                          GROUP BY c.id ORDER BY c.name")->fetchAll();
    }

    public static function find(int $id): ?array
    {
        return self::run("SELECT * FROM categories WHERE id = :id", ['id' => $id])->fetch() ?: null;
    }

    public static function create(array $d): void
    {
        self::run("INSERT INTO categories (code, name, description) VALUES (:code, :name, :description)", $d);
    }

    public static function update(int $id, array $d): void
    {
        self::run("UPDATE categories SET code = :code, name = :name, description = :description WHERE id = :id", $d + ['id' => $id]);
    }

    public static function delete(int $id): void
    {
        self::run("DELETE FROM categories WHERE id = :id", ['id' => $id]);
    }

    public static function codeExists(string $code, int $exceptId = 0): bool
    {
        return (bool)self::run("SELECT 1 FROM categories WHERE code = :c AND id <> :id", ['c' => $code, 'id' => $exceptId])->fetch();
    }
}

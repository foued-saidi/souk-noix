<?php
class User extends Model
{
    public static function findByEmail(string $email): ?array
    {
        return self::run("SELECT * FROM users WHERE email = :e", ['e' => $email])->fetch() ?: null;
    }

    public static function find(int $id): ?array
    {
        return self::run("SELECT * FROM users WHERE id = :id", ['id' => $id])->fetch() ?: null;
    }

    public static function create(string $name, string $email, string $password, string $phone, string $address): int
    {
        self::run("INSERT INTO users (name, email, password_hash, phone, address, role) VALUES (:n, :e, :h, :p, :a, 'client')", [
            'n' => $name, 'e' => $email, 'h' => password_hash($password, PASSWORD_DEFAULT), 'p' => $phone, 'a' => $address,
        ]);
        return (int)self::db()->lastInsertId();
    }
}

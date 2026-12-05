<?php
abstract class Model
{
    protected static function db(): PDO { return Database::pdo(); }

    protected static function run(string $sql, array $params = []): PDOStatement
    {
        $st = self::db()->prepare($sql);
        $st->execute($params);
        return $st;
    }
}

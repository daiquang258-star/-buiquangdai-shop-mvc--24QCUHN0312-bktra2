<?php
class Product
{
    public static function all(): array
    {
        return Database::connect()->query('SELECT * FROM products ORDER BY id')->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $st = Database::connect()->prepare('SELECT * FROM products WHERE id = :id');
        $st->execute(['id' => $id]);
        return $st->fetch() ?: null;
    }
}

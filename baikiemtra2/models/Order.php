<?php
class Order
{
    public static function create(string $customerName, float $total): int
    {
        $pdo = Database::connect();
        $st = $pdo->prepare(
            'INSERT INTO orders (customer_name, total_amount, created_at) VALUES (:n, :t, NOW())'
        );
        $st->execute(['n' => $customerName, 't' => $total]);
        return (int) $pdo->lastInsertId();
    }
}

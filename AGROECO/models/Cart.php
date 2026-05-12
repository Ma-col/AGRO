<?php
class Cart {
    private $pdo;
    public function __construct($pdo) { $this->pdo = $pdo; }

    // Добавить товар в корзину
    public function add($userId, $productId, $quantity = 1) {
        // Проверяем, есть ли уже этот товар в корзине
        $stmt = $this->pdo->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$userId, $productId]);
        $exists = $stmt->fetch();

        if ($exists) {
            $newQty = $exists['quantity'] + $quantity;
            $stmt = $this->pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
            return $stmt->execute([$newQty, $exists['id']]);
        } else {
            $stmt = $this->pdo->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
            return $stmt->execute([$userId, $productId, $quantity]);
        }
    }

    // Получить все товары в корзине клиента с ценами и расчетом выгоды
    public function getItems($userId) {
    $sql = "SELECT c.id as cart_id, c.quantity, p.id as product_id, p.name, p.sku, p.unit, p.base_price, p.image_url,
            COALESCE(ip.price, p.base_price) as final_price
            FROM cart c
            JOIN products p ON c.product_id = p.id
            LEFT JOIN individual_prices ip ON p.id = ip.product_id AND ip.user_id = c.user_id
            WHERE c.user_id = ?";
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}
public function removeByProduct($userId, $productId) {
    $stmt = $this->pdo->prepare("DELETE FROM cart WHERE user_id = ? AND product_id = ?");
    return $stmt->execute([$userId, $productId]);
}
    public function remove($cartId) {
        $stmt = $this->pdo->prepare("DELETE FROM cart WHERE id = ?");
        return $stmt->execute([$cartId]);
    }

    public function clear($userId) {
        $stmt = $this->pdo->prepare("DELETE FROM cart WHERE user_id = ?");
        return $stmt->execute([$userId]);
    }
}
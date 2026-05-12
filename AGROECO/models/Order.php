<?php
class Order {
    private $pdo;
    public function __construct($pdo) { $this->pdo = $pdo; }

    public function create($userId, $items, $totalAmount) {
        try {
            $this->pdo->beginTransaction();

            // 1. Создаем запись в таблице сделок (deals)
            $stmt = $this->pdo->prepare("INSERT INTO deals (user_id, total_amount, status) VALUES (?, ?, 'new')");
            $stmt->execute([$userId, $totalAmount]);
            $dealId = $this->pdo->lastInsertId();

            // 2. Переносим товары из корзины в состав заказа (deal_products)
            $stmtItem = $this->pdo->prepare("INSERT INTO deal_products (deal_id, product_id, quantity, base_price, individual_price, subtotal) VALUES (?, ?, ?, ?, ?, ?)");
            
            foreach ($items as $item) {
                $subtotal = $item['final_price'] * $item['quantity'];
                $stmtItem->execute([
                    $dealId, 
                    $item['product_id'], 
                    $item['quantity'], 
                    $item['base_price'], 
                    $item['final_price'], 
                    $subtotal
                ]);
            }

            // 3. Очищаем корзину клиента
            $stmtClear = $this->pdo->prepare("DELETE FROM cart WHERE user_id = ?");
            $stmtClear->execute([$userId]);

            $this->pdo->commit();
            return $dealId;

        } catch (Exception $e) {
            $this->pdo->rollBack();
            return false;
        }
    }
    public function getOrdersByUserId($userId) {
    $stmt = $this->pdo->prepare("SELECT * FROM deals WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

public function getOrderDetails($dealId) {
    $stmt = $this->pdo->prepare("
        SELECT dp.*, p.name, p.sku, p.unit 
        FROM deal_products dp 
        JOIN products p ON dp.product_id = p.id 
        WHERE dp.deal_id = ?
    ");
    $stmt->execute([$dealId]);
    return $stmt->fetchAll();
}
public function createClaim($userId, $dealId, $description, $photoPath) {
    $stmt = $this->pdo->prepare("INSERT INTO complaints (user_id, deal_id, description, photo_url, status) VALUES (?, ?, ?, ?, 'open')");
    return $stmt->execute([$userId, $dealId, $description, $photoPath]);
}

public function getMyClaims($userId) {
    $stmt = $this->pdo->prepare("SELECT * FROM complaints WHERE user_id = ? ORDER BY id DESC");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}
}
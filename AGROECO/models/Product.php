<?php
class Product {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Получение списка товаров с фильтрами
    public function getCatalog($userId, $filters = []) {
        $params = [$userId, $userId];
        $where = "";

        // Поиск по названию или артикулу
        if (!empty($filters['search'])) {
            $where .= " AND (p.name LIKE ? OR p.sku LIKE ?)";
            $params[] = "%".$filters['search']."%";
            $params[] = "%".$filters['search']."%";
        }

        // Фильтр по категории
        if (!empty($filters['category'])) {
            $where .= " AND p.category_id = ?";
            $params[] = $filters['category'];
        }

        // Фильтр по термическому состоянию (Охлажденное/Замороженное)
        if (!empty($filters['thermal'])) {
            $where .= " AND p.thermal_state = ?";
            $params[] = $filters['thermal'];
        }

        $sql = "SELECT p.*, c.name as category_name, ip.price as special_price, cart.quantity as cart_qty 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id
                LEFT JOIN individual_prices ip ON p.id = ip.product_id AND ip.user_id = ?
                LEFT JOIN cart ON p.id = cart.product_id AND cart.user_id = ?
                WHERE 1=1 $where 
                ORDER BY p.name ASC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // Получение всех категорий для сайдбара
    public function getCategories() {
        $stmt = $this->pdo->query("SELECT * FROM categories ORDER BY name ASC");
        return $stmt->fetchAll();
    }

    // Детальная информация об одном товаре
    public function getProductById($id, $userId) {
        $sql = "SELECT p.*, c.name as category_name, ip.price as special_price, 
                cart.quantity as cart_qty 
                FROM products p 
                JOIN categories c ON p.category_id = c.id
                LEFT JOIN individual_prices ip ON p.id = ip.product_id AND ip.user_id = ?
                LEFT JOIN cart ON p.id = cart.product_id AND cart.user_id = ?
                WHERE p.id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$userId, $userId, $id]);
        return $stmt->fetch();
    }

    // Получение характеристик товара (EAV-модель)
    public function getAttributes($productId) {
        $stmt = $this->pdo->prepare("
            SELECT a.name, pa.value 
            FROM product_attributes pa 
            JOIN attributes a ON pa.attribute_id = a.id 
            WHERE pa.product_id = ?
        ");
        $stmt->execute([$productId]);
        return $stmt->fetchAll();
    }
}
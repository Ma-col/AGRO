<?php
session_start();

// 1. ПОДКЛЮЧЕНИЕ СИСТЕМНЫХ ФАЙЛОВ
require_once 'config/db.php';
require_once 'models/User.php';
require_once 'models/Product.php';
require_once 'models/Cart.php';
require_once 'models/Order.php';
require_once 'controllers/AuthController.php';

// 2. ИНИЦИАЛИЗАЦИЯ ОБЪЕКТОВ
$userModel = new User($pdo);
$productModel = new Product($pdo);
$cartModel = new Cart($pdo);
$orderModel = new Order($pdo);
$authController = new AuthController($userModel);

// 3. ГЛОБАЛЬНЫЕ ДАННЫЕ ДЛЯ ХЕДЕРА
$headerCart = ['count' => 0, 'total' => 0];
if (isset($_SESSION['user_id'])) {
    $hItems = $cartModel->getItems($_SESSION['user_id']);
    foreach ($hItems as $hi) {
        $headerCart['count'] += $hi['quantity'];
        $headerCart['total'] += $hi['final_price'] * $hi['quantity'];
    }
}

// 4. РОУТИНГ
$action = $_GET['action'] ?? 'login_form';

switch ($action) {
    // --- АВТОРИЗАЦИЯ И ПРОФИЛЬ ---
    case 'login_form': include 'views/auth/login.php'; break;
    case 'login':
    if ($authController->login($_POST['username'], $_POST['password'])) {
        header("Location: index.php?action=dashboard"); // Раньше был catalog
    } else { 
            $error = "Неверный логин или пароль";
            include 'views/auth/login.php';
        }
        break;
    case 'register_form': include 'views/auth/register.php'; break;
    case 'do_register':
        $result = $authController->register($_POST);
        if ($result === true) {
            $user = $userModel->findByUsername($_POST['username']);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['company_name'] = $user['company_name'];
            header("Location: index.php?action=catalog");
        } else {
            $error = $result;
            include 'views/auth/register.php';
        }
        break;
        case 'dashboard':
    if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit; }
    include 'views/client/dashboard.php';
    break;
    case 'logout': session_destroy(); header("Location: index.php"); break;
    case 'profile':
        if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit; }
        $addresses = $pdo->prepare("SELECT * FROM user_addresses WHERE user_id = ?");
        $addresses->execute([$_SESSION['user_id']]);
        $addresses = $addresses->fetchAll();
        include 'views/client/profile.php';
        break;
    case 'add_address':
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $stmt = $pdo->prepare("INSERT INTO user_addresses (user_id, address_text) VALUES (?, ?)");
            $stmt->execute([$_SESSION['user_id'], $_POST['address']]);
        }
        header("Location: index.php?action=profile");
        break;
    case 'remove_address':
        $stmt = $pdo->prepare("DELETE FROM user_addresses WHERE id = ? AND user_id = ?");
        $stmt->execute([$_GET['id'], $_SESSION['user_id']]);
        header("Location: index.php?action=profile");
        break;

    // --- КАТАЛОГ ---
    case 'catalog':
        if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit; }
        $categories = $productModel->getCategories();
        $products = $productModel->getCatalog($_SESSION['user_id'], $_GET);
        include 'views/client/catalog.php';
        break;
    case 'product_details':
        if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit; }
        $product = $productModel->getProductById($_GET['id'], $_SESSION['user_id']);
        $attributes = $productModel->getAttributes($_GET['id']);
        include 'views/client/product_details.php';
        break;

    // --- КОРЗИНА И ЗАКАЗЫ ---
    case 'cart':
        if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit; }
        $cartItems = $cartModel->getItems($_SESSION['user_id']);
        include 'views/client/cart.php';
        break;
    case 'add_to_cart_ajax':
        if (!isset($_SESSION['user_id'])) exit;
        $cartModel->add($_SESSION['user_id'], $_POST['product_id'], $_POST['quantity']);
        echo json_encode(['status' => 'success']);
        exit;
    case 'remove_from_cart_ajax':
        if (!isset($_SESSION['user_id'])) exit;
        $cartModel->removeByProduct($_SESSION['user_id'], $_POST['product_id']);
        echo json_encode(['status' => 'success']);
        exit;
    case 'remove_from_cart':
        $cartModel->remove($_GET['id']);
        header("Location: index.php?action=cart");
        break;
    case 'checkout':
        if (!isset($_SESSION['user_id'])) exit;
        $items = $cartModel->getItems($_SESSION['user_id']);
        $total = 0;
        foreach($items as $item) { $total += $item['final_price'] * $item['quantity']; }
        if ($total >= 10000) {
            $dealId = $orderModel->create($_SESSION['user_id'], $items, $total, $_POST['address'] ?? '', $_POST['delivery_type'] ?? '');
            if ($dealId) header("Location: index.php?action=order_success&id=" . $dealId);
        } else { header("Location: index.php?action=cart&error=min_sum"); }
        break;
    case 'order_success': include 'views/client/order_success.php'; break;
    case 'my_orders':
        $orders = $orderModel->getOrdersByUserId($_SESSION['user_id']);
        include 'views/client/my_orders.php';
        break;

    // --- ПРЕТЕНЗИИ ---
    case 'new_claim':
        $orders = $orderModel->getOrdersByUserId($_SESSION['user_id']);
        include 'views/client/new_claim.php';
        break;
    case 'do_claim':
        $photoPath = '';
        if (!empty($_FILES['photo']['name'])) {
            $photoPath = 'uploads/claims/' . time() . '_' . $_FILES['photo']['name'];
            move_uploaded_file($_FILES['photo']['tmp_name'], $photoPath);
        }
        $orderModel->createClaim($_SESSION['user_id'], $_POST['deal_id'], $_POST['description'], $photoPath);
        header("Location: index.php?action=my_claims");
        break;
    case 'my_claims':
        $claims = $orderModel->getMyClaims($_SESSION['user_id']);
        include 'views/client/my_claims.php';
        break;

    default: include 'views/auth/login.php'; break;
}
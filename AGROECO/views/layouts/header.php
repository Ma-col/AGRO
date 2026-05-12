<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>AGROECO B2B | Кабинет контрагента</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="main-header">
        <div class="header-inner">
            <a href="index.php?action=catalog" class="logo">AGROECO <span>B2B</span></a>
          
<div class="user-block" style="display:flex; align-items:center; gap:20px;">
    <!-- Ссылки ЛК -->
    <nav style="display:flex; gap:15px; margin-right: 20px;">
        <a href="index.php?action=my_orders" style="font-size: 13px; color: var(--slate-700); text-decoration:none;">Заказы</a>
        <a href="index.php?action=profile" style="font-size: 13px; color: var(--slate-700); text-decoration:none;">Профиль</a>
        <a href="index.php?action=my_claims" style="font-size: 13px; color: var(--slate-700); text-decoration:none;">Претензии</a>
    </nav>

    <a href="index.php?action=cart" class="header-cart-btn">
    <div class="cart-info">
        <?php if($headerCart['count'] > 0): ?>
            <span class="cart-label">Ваш заказ:</span>
            <span class="cart-total"><?php echo number_format($headerCart['total'], 0, '.', ' '); ?> р.</span>
        <?php else: ?>
            <span class="cart-label" style="line-height: 2.5;">Корзина</span>
        <?php endif; ?>
    </div>
    <?php if(($headerCart['count'] ?? 0) > 0): ?>
        <span class="cart-badge"><?php echo (int)$headerCart['count']; ?></span>
    <?php endif; ?>
</a>

    <div class="header-separator"></div>

    <a href="index.php?action=logout" class="btn-logout">Выйти</a>
</div>
    </header>
    
    <!-- Открываем обертку для контента. Она закроется в футере -->
    <div class="main-wrapper">
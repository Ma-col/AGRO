<?php include 'views/layouts/header.php'; ?>

<div class="page-container" style="max-width: 1000px; margin: 40px auto;">
    <h1 style="margin-bottom: 40px;">Личный кабинет: <?php echo $_SESSION['company_name']; ?></h1>

    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 40px;">
        <div class="p-card" style="padding: 30px;">
            <div style="font-size: 32px; color: var(--primary);">📦</div>
            <h3 style="margin: 15px 0;">Каталог</h3>
            <p style="font-size: 13px; color: var(--text-muted);">Актуальный прайс-лист и наличие</p>
            <a href="index.php?action=catalog" class="btn-agro btn-main">В КАТАЛОГ</a>
        </div>
        <div class="p-card" style="padding: 30px;">
            <div style="font-size: 32px; color: var(--primary);">📋</div>
            <h3 style="margin: 15px 0;">Мои заказы</h3>
            <p style="font-size: 13px; color: var(--text-muted);">История сделок и статусы</p>
            <a href="index.php?action=my_orders" class="btn-agro btn-sub">ПЕРЕЙТИ</a>
        </div>
        <div class="p-card" style="padding: 30px;">
            <div style="font-size: 32px; color: var(--primary);">⚠️</div>
            <h3 style="margin: 15px 0;">Претензии</h3>
            <p style="font-size: 13px; color: var(--text-muted);">Работа с качеством продукции</p>
            <a href="index.php?action=my_claims" class="btn-agro btn-sub">ПЕРЕЙТИ</a>
        </div>
    </div>
</div>

<?php include 'views/layouts/footer.php'; ?>
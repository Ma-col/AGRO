<?php include 'views/layouts/header.php'; ?>

<div class="portal-layout" style="display: block; max-width: 1000px;">
    
    <div style="margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center;">
        <h1 style="margin: 0; font-size: 28px; font-weight: 800;">Мои заказы</h1>
        <a href="index.php?action=catalog" class="btn-agro btn-sub" style="width: auto;">Вернуться в каталог</a>
    </div>

    <?php if (empty($orders)): ?>
        <div style="background: var(--white); padding: 40px; border-radius: 8px; border: 1px solid var(--border); text-align: center;">
            <p style="color: var(--text-muted);">У вас пока нет оформленных заказов.</p>
        </div>
    <?php else: ?>
        <div class="orders-list">
            <?php foreach($orders as $o): ?>
            <div class="order-card">
                <div class="order-info">
                    <div class="order-data-block">
                        <span class="order-label">Заказ №</span>
                        <strong style="font-size: 16px; color: var(--text-main);">AGRO-<?php echo $o['id']; ?></strong>
                    </div>
                    <div class="order-data-block">
                        <span class="order-label">Дата</span>
                        <?php echo date('d.m.Y', strtotime($o['created_at'])); ?>
                    </div>
                    <div class="order-data-block">
                        <span class="order-label">Сумма</span>
                        <strong style="color: var(--primary);"><?php echo number_format($o['total_amount'], 2); ?> р.</strong>
                    </div>
                    <div class="order-data-block">
                        <span class="order-label">Статус</span>
                        <span class="status-pill" style="background: <?php echo ($o['status'] == 'new') ? '#fee2e2' : '#dcfce7'; ?>;">
                            <?php echo strtoupper($o['status']); ?>
                        </span>
                    </div>
                </div>

                <div class="order-actions">
                    <!-- Кнопка всегда видна для теста. Условие удалено для проверки -->
                    <a href="index.php?action=new_claim&deal_id=<?php echo $o['id']; ?>" 
                       class="btn-agro btn-main" style="width: auto; padding: 8px 16px; font-size: 11px;">
                       Подать претензию
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include 'views/layouts/footer.php'; ?>
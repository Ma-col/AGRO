<?php include 'views/layouts/header.php'; ?>

<div class="page-container" style="max-width: 1000px; margin: 40px auto;">
    <h1 style="margin-bottom: 30px;">Мои претензии</h1>

    <?php if (empty($claims)): ?>
        <p>У вас пока нет активных претензий.</p>
    <?php else: ?>
        <table style="width: 100%; background: #fff; border: 1px solid var(--border); border-radius: 8px; border-collapse: collapse;">
            <thead>
                <tr style="background: #f9fafb;">
                    <th style="padding: 20px; text-align: left;">Заказ</th>
                    <th style="padding: 20px; text-align: left;">Описание</th>
                    <th style="padding: 20px; text-align: center;">Статус</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($claims as $c): ?>
                <tr>
                    <td style="padding: 20px;">Заказ №<?php echo $c['deal_id']; ?></td>
                    <td style="padding: 20px;"><?php echo htmlspecialchars($c['description']); ?></td>
                    <td style="padding: 20px; text-align: center;">
                        <span style="padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: 700; 
                              <?php echo ($c['status'] == 'open') ? 'background:#fef3c7; color:#92400e;' : 'background:#dcfce7; color:#166534;'; ?>">
                            <?php echo $c['status'] == 'open' ? 'НА РАССМОТРЕНИИ' : 'РЕШЕНО'; ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php include 'views/layouts/footer.php'; ?>
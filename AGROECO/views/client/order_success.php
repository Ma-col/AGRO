<?php include 'views/layouts/header.php'; ?>
<div class="page-container" style="text-align: center; padding: 100px 0;">
    <div style="background: #fff; max-width: 600px; margin: 0 auto; padding: 50px; border-radius: 12px; border: 1px solid #eee;">
        <div style="font-size: 60px; color: var(--agro-green); margin-bottom: 20px;">✓</div>
        <h1 style="color: #333;">Заказ №<?php echo $_GET['id']; ?> успешно создан!</h1>
        <p style="color: #666; font-size: 16px; margin-bottom: 30px;">
            Ваша заявка принята и передана в отдел продаж. Менеджер свяжется с вами в ближайшее время для подтверждения отгрузки.
        </p>
        <a href="index.php?action=catalog" class="btn-agro btn-main" style="display:inline-block; width:auto; padding: 12px 40px;">ВЕРНУТЬСЯ В КАТАЛОГ</a>
    </div>
</div>
<?php include 'views/layouts/footer.php'; ?>
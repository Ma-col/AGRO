<?php include 'views/layouts/header.php'; ?>

<div class="page-container" style="max-width: 800px; margin: 40px auto;">
    <h1 style="margin-bottom: 30px;">Профиль компании</h1>

    <!-- Блок данных -->
    <div class="auth-card" style="max-width: 100%; margin-bottom: 40px;">
        <h3 style="margin-top: 0;">Реквизиты</h3>
        <div class="form-group"><label>Название организации</label>
            <div class="form-control" style="background:#f9fafb;"><?php echo $_SESSION['company_name']; ?></div>
        </div>
        <div class="form-group"><label>ИНН</label>
            <div class="form-control" style="background:#f9fafb;"><?php echo $_SESSION['inn'] ?? 'Не указан'; ?></div>
        </div>
    </div>

    <!-- Адреса -->
    <h3 style="margin-bottom: 20px;">Адреса доставки</h3>
    <div style="display: flex; flex-direction: column; gap: 15px;">
        <?php foreach ($addresses as $addr): ?>
            <div class="p-card" style="padding: 15px; flex-direction: row; justify-content: space-between;">
                <span><?php echo $addr['address_text']; ?></span>
                <a href="index.php?action=remove_address&id=<?php echo $addr['id']; ?>" style="color:var(--error); font-size: 12px;">Удалить</a>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Форма добавления -->
    <form action="index.php?action=add_address" method="POST" style="margin-top: 20px;">
        <div class="form-group">
            <input type="text" name="address" class="form-control" placeholder="Новый адрес доставки..." required>
        </div>
        <button type="submit" class="btn-agro btn-sub" style="width: auto;">Добавить адрес</button>
    </form>
</div>

<?php include 'views/layouts/footer.php'; ?>
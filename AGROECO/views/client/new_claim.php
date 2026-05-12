<?php include 'views/layouts/header.php'; ?>

<div class="page-container" style="max-width: 800px; margin: 40px auto;">
    <h1 style="margin-bottom: 30px;">Подача претензии</h1>
    
    <form action="index.php?action=do_claim" method="POST" enctype="multipart/form-data" style="background: #fff; padding: 30px; border-radius: 8px; border: 1px solid var(--border);">
        <div class="form-group">
            <label>Выберите номер заказа</label>
            <select name="deal_id" class="form-control" required>
    <?php foreach($orders as $o): ?>
        <option value="<?php echo $o['id']; ?>" <?php echo ($selectedDealId == $o['id']) ? 'selected' : ''; ?>>
            Заказ №<?php echo $o['id']; ?> от <?php echo date('d.m.Y', strtotime($o['created_at'])); ?>
        </option>
    <?php endforeach; ?>
</select>
        </div>
        
        <div class="form-group">
            <label>Описание проблемы</label>
            <textarea name="description" class="form-control" rows="5" required placeholder="Опишите, что случилось с товаром..."></textarea>
        </div>
        
        <div class="form-group">
            <label>Прикрепить фото брака</label>
            <input type="file" name="photo" class="form-control" accept="image/*">
        </div>
        
        <button type="submit" class="btn-agro btn-main">ОТПРАВИТЬ ПРЕТЕНЗИЮ</button>
    </form>
</div>
<?php include 'views/layouts/footer.php'; ?>
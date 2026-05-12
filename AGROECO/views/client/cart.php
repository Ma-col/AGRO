<?php include 'views/layouts/header.php'; ?>

<div class="portal-layout" style="display: block; max-width: 1200px; margin: 0 auto; padding: 40px 20px;">
    
    <div style="margin-bottom: 24px;">
        <a href="index.php?action=catalog" class="btn-agro btn-sub" style="width: auto; display: inline-flex;">&larr; Вернуться в каталог</a>
    </div>

    <h1 style="margin: 0 0 32px; font-weight: 900; color: var(--text-main);">Ваша корзина</h1>

    <?php if (empty($cartItems)): ?>
        <div class="empty-cart">Корзина пуста</div>
    <?php else: ?>
        <form action="index.php?action=checkout" method="POST" class="cart-layout" style="display: flex; gap: 32px; align-items: flex-start;">
            
            <div class="cart-table-wrapper" style="flex: 1;">
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>Номенклатура</th>
                            <th style="text-align: center;">Количество</th>
                            <th style="text-align: right;">Сумма</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $totalOrder = 0; 
                        foreach ($cartItems as $item): 
                            $subtotal = $item['final_price'] * $item['quantity'];
                            $totalOrder += $subtotal;
                        ?>
                        <tr data-id="<?php echo $item['product_id']; ?>">
                            <td style="padding: 20px;">
                                <div style="font-weight: 700; color: var(--text-main);"><?php echo $item['name']; ?></div>
                                <div style="font-family: monospace; font-size: 11px; color: var(--text-muted);">SKU: <?php echo $item['sku'] ?? 'Н/Д'; ?></div>
                            </td>
                            <td>
                                <div class="counter-box" style="width: 100px; margin: 0 auto;">
                                    <button type="button" class="counter-btn" onclick="updateCartQty(this, -1)">−</button>
                                    <input type="number" class="counter-input cart-qty-input" value="<?php echo (int)$item['quantity']; ?>" onchange="manualCartInput(this)">
                                    <button type="button" class="counter-btn" onclick="updateCartQty(this, 1)">+</button>
                                </div>
                            </td>
                            <td style="text-align: right; font-weight: 700;"><?php echo number_format($item['final_price'], 2); ?> р.</td>
                            <td style="text-align: right; font-weight: 800;"><?php echo number_format($subtotal, 2); ?> р.</td>
                            <td style="text-align: center;">
                                <a href="index.php?action=remove_from_cart&id=<?php echo $item['cart_id']; ?>" style="color: var(--error); font-size: 18px; text-decoration: none;">&times;</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <aside class="checkout-sidebar">
                <h3 style="margin-top:0;">Оформление заказа</h3>
                <div class="form-group">
                    <label>Тип получения</label>
                    <select name="delivery_type" class="form-control">
                        <option value="pickup">Самовывоз</option>
                        <option value="delivery">Доставка логистикой</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Адрес</label>
                    <select name="address" class="form-control">
                        <?php 
                        $stmt = $pdo->prepare("SELECT address_text FROM user_addresses WHERE user_id = ?");
                        $stmt->execute([$_SESSION['user_id']]);
                        foreach($stmt as $addr) echo "<option value='".$addr['address_text']."'>".$addr['address_text']."</option>";
                        ?>
                    </select>
                </div>

                <div class="p-total-row" style="font-size: 20px; font-weight: 900; margin-bottom: 20px;">
                    <span>Итого:</span> <span><?php echo number_format($totalOrder, 2); ?> р.</span>
                </div>

                <?php if ($totalOrder < 10000): ?>
                    <div style="color:var(--error); font-size:12px; margin-bottom:10px;">Минимальный заказ 10 000 р.</div>
                    <button type="button" class="btn-agro" style="background:#ccc; cursor:not-allowed;" disabled>Оформить заказ</button>
                <?php else: ?>
                    <button type="submit" class="btn-agro btn-main">Оформить заказ</button>
                <?php endif; ?>
            </aside>
        </form>
    <?php endif; ?>
</div>

<script>
// Эти функции уже есть в твоем скрипте, они должны работать
function updateCartQty(btn, delta) {
    const row = btn.closest('tr');
    const input = row.querySelector('.cart-qty-input');
    let val = parseInt(input.value) + delta;
    if (val <= 0) { location.href = 'index.php?action=remove_from_cart&id=' + row.dataset.id; } 
    else { input.value = val; sendUpdateRequest(row.dataset.id, val); }
}
function manualCartInput(input) {
    const row = input.closest('tr');
    let val = parseInt(input.value);
    if (val <= 0) { location.href = 'index.php?action=remove_from_cart&id=' + row.dataset.id; } 
    else { sendUpdateRequest(row.dataset.id, val); }
}
function sendUpdateRequest(productId, qty) {
    const formData = new FormData();
    formData.append('product_id', productId);
    formData.append('quantity', qty);
    fetch('index.php?action=add_to_cart_ajax', { method: 'POST', body: formData }).then(() => location.reload());
}
</script>

<?php include 'views/layouts/footer.php'; ?>
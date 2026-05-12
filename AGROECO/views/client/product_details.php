<?php include 'views/layouts/header.php'; ?>

<?php 
    // Подготовка данных
    $price = $product['special_price'] ?? $product['base_price'];
    $inCart = !empty($product['cart_qty']); 
    $currentQty = $inCart ? (int)$product['cart_qty'] : 1;
?>

<div style="max-width: 1200px; margin: 40px auto; padding: 0 32px;">
    
    <!-- Кнопка Назад -->
    <div style="margin-bottom: 24px;">
        <a href="index.php?action=catalog" class="btn-sub" style="display: inline-block; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: 600;">
            &larr; Вернуться в каталог
        </a>
    </div>

    <!-- Основной блок товара -->
    <div style="display: flex; gap: 40px; align-items: flex-start; margin-bottom: 40px;">
        
        <!-- Лево: Изображение -->
        <div style="width: 420px; height: 420px; flex-shrink: 0; background: var(--surface); border: 1px solid var(--border); border-radius: 12px; display: flex; align-items: center; justify-content: center; overflow: hidden; padding: 20px;">
            <?php if(!empty($product['image_url'])): ?>
                <img src="<?php echo $product['image_url']; ?>" style="max-width: 100%; max-height: 100%; object-fit: contain;">
            <?php else: ?>
                <div style="color: var(--text-light); font-size: 14px; font-weight: 500;">ФОТО ОТСУТСТВУЕТ</div>
            <?php endif; ?>
        </div>

        <!-- Право: Панель управления заказом (Используем класс p-card для работы JS) -->
        <div class="p-card <?php echo $inCart ? 'is-in-cart' : ''; ?>" data-id="<?php echo $product['id']; ?>" data-price="<?php echo $price; ?>" style="flex: 1; padding: 40px;">
            
            <div class="p-badge" style="position: relative; display: inline-block; top: 0; left: 0; margin-bottom: 15px;">
                <?php echo $product['thermal_state'] ?? 'Охлажденное'; ?>
            </div>
            
            <div style="font-family: monospace; color: var(--text-light); font-size: 13px; margin-bottom: 8px;">
                АРТ: <?php echo $product['sku']; ?>
            </div>
            
            <h1 style="margin: 0 0 20px; font-size: 32px; color: var(--text-main); letter-spacing: -0.02em;">
                <?php echo $product['name']; ?>
            </h1>

            <div class="p-stock" style="font-size: 14px; margin-bottom: 30px;">
                В наличии на складе: <?php echo number_format($product['stock_quantity'], 0, '.', ' '); ?> <?php echo $product['unit']; ?>
            </div>
            
            <!-- Блок цены -->
            <div style="background: var(--bg-app); padding: 24px; border-radius: 8px; margin-bottom: 30px; border: 1px solid var(--border);">
                <div style="font-size: 12px; color: var(--text-muted); font-weight: 700; text-transform: uppercase; margin-bottom: 8px;">
                    Ваша цена для заказа:
                </div>
                <div style="font-size: 36px; color: var(--primary); font-weight: 900; letter-spacing: -1px;">
                    <?php echo number_format($price, 2, '.', ' '); ?> 
                    <span style="font-size: 16px; font-weight: 500; color: var(--text-muted);">р. / <?php echo $product['unit']; ?></span>
                </div>
            </div>

            <!-- БЛОК КОРЗИНЫ -->
            <div class="cart-action-container" style="max-width: 350px;">
                <button class="btn-agro btn-main btn-add-first" style="height: 54px; font-size: 16px;" onclick="addToCart(this, true)">
                    В КОРЗИНУ
                </button>

                <div class="p-counter-wrapper">
                    <div class="counter-box" style="height: 54px; border-width: 2px;">
                        <button class="counter-btn" style="width: 50px;" onclick="updateQty(this, -1)">−</button>
                        <input type="number" class="counter-input" style="font-size: 18px;" value="<?php echo $currentQty; ?>" min="0" onchange="manualInput(this)">
                        <button class="counter-btn" style="width: 50px;" onclick="updateQty(this, 1)">+</button>
                    </div>
                    
                    <div class="p-total-row" style="margin-top: 15px; font-size: 14px;">
                        <span class="p-total-label">СУММА ЗАКАЗА:</span>
                        <span class="p-total-sum" style="font-size: 20px;">
                            <span class="btn-sum"><?php echo number_format($price * $currentQty, 2, '.', ' '); ?></span> р.
                        </span>
                    </div>
                </div>
            </div>
            
            <?php if($inCart): ?>
                <a href="index.php?action=cart" class="btn-agro btn-sub p-counter-wrapper" style="max-width: 350px; margin-top: 15px; border-color: var(--primary) !important; color: var(--primary) !important;">
                    ПЕРЕЙТИ К ОФОРМЛЕНИЮ &rarr;
                </a>
            <?php endif; ?>

        </div>
    </div>

    <!-- ТЕХНИЧЕСКАЯ СПЕЦИФИКАЦИЯ -->
    <div style="background: var(--surface); padding: 40px; border-radius: 12px; border: 1px solid var(--border);">
        <h2 style="color: var(--text-main); margin-top: 0; margin-bottom: 24px; font-size: 20px; font-weight: 800;">Техническая спецификация</h2>
        
        <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
            <?php if(!empty($attributes)): ?>
                <?php foreach($attributes as $a): ?>
                <tr style="border-bottom: 1px solid var(--border);">
                    <td style="padding: 16px 0; color: var(--text-muted); width: 40%; font-weight: 600;"><?php echo $a['name']; ?></td>
                    <td style="padding: 16px 0; color: var(--text-main); font-weight: 500;"><?php echo $a['value']; ?></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td style="padding: 20px 0; color: var(--text-light); font-style: italic;">
                        Дополнительные параметры для данной номенклатуры не загружены в систему.
                    </td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
</div>

<div id="toast" class="toast"></div>

<!-- СКРИПТЫ УПРАВЛЕНИЯ КОРЗИНОЙ -->
<script>
function addToCart(element, isFirstTime) {
    const card = element.closest('.p-card');
    const id = card.dataset.id;
    const qty = card.querySelector('.counter-input').value;
    const formData = new FormData();
    formData.append('product_id', id);
    formData.append('quantity', qty);

    fetch('index.php?action=add_to_cart_ajax', { method: 'POST', body: formData })
    .then(r => r.json())
    .then(() => {
        if(isFirstTime) {
            card.classList.add('is-in-cart');
            setTimeout(() => location.reload(), 500); // Легкий релоад для отображения кнопки "Перейти к оформлению"
        }
        showToast('Товар успешно добавлен', 'success');
    });
}

function removeFromCart(card) {
    const id = card.dataset.id;
    const formData = new FormData();
    formData.append('product_id', id);
    
    fetch('index.php?action=remove_from_cart_ajax', { method: 'POST', body: formData })
    .then(r => r.json())
    .then(() => {
        card.classList.remove('is-in-cart');
        card.querySelector('.counter-input').value = 1;
        showToast('Товар удален из заказа', 'info');
        setTimeout(() => location.reload(), 500); // Обновляем страницу, чтобы скрыть кнопку оформления
    });
}

function updateQty(btn, delta) {
    const card = btn.closest('.p-card');
    const input = card.querySelector('.counter-input');
    let val = parseInt(input.value) + delta;
    if (val <= 0) { removeFromCart(card); } 
    else { input.value = val; syncData(card, val); }
}

function manualInput(input) {
    const card = input.closest('.p-card');
    let val = parseInt(input.value);
    if (isNaN(val) || val <= 0) { removeFromCart(card); } 
    else { syncData(card, val); }
}

function syncData(card, qty) {
    const price = parseFloat(card.dataset.price);
    const sumSpan = card.querySelector('.btn-sum');
    sumSpan.innerText = (qty * price).toLocaleString('ru-RU', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    
    const formData = new FormData();
    formData.append('product_id', card.dataset.id);
    formData.append('quantity', qty);
    fetch('index.php?action=add_to_cart_ajax', { method: 'POST', body: formData });
}

function showToast(text, type) {
    const toast = document.getElementById('toast');
    toast.innerText = text;
    toast.style.background = (type === 'success') ? 'var(--success)' : 'var(--slate-800)';
    toast.style.display = 'block';
    setTimeout(() => toast.style.display = 'none', 2500);
}
</script>

<?php include 'views/layouts/footer.php'; ?>
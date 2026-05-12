<?php include 'views/layouts/header.php'; ?>

<div class="portal-layout">
    <!-- ЛЕВЫЙ САЙДБАР -->
    <aside class="sidebar">
        <div class="filter-card">
            <div class="filter-group">
                <label class="filter-label">КАТЕГОРИИ</label>
                <div class="category-tree">
                    <a href="index.php?action=catalog" class="category-link <?php echo !isset($_GET['category']) ? 'active' : ''; ?>">Весь ассортимент</a>
                    <?php foreach($categories as $cat): ?>
                        <a href="index.php?action=catalog&category=<?php echo $cat['id']; ?>" 
                           class="category-link <?php echo (isset($_GET['category']) && $_GET['category'] == $cat['id']) ? 'active' : ''; ?>">
                            <?php echo $cat['name']; ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <div style="margin-top: 30px;" class="filter-group">
                <label class="filter-label">СОСТОЯНИЕ</label>
                <a href="index.php?action=catalog&thermal=Охлажденное" class="category-link <?php echo ($_GET['thermal'] ?? '') == 'Охлажденное' ? 'active' : ''; ?>">Охлажденное</a>
                <a href="index.php?action=catalog&thermal=Замороженное" class="category-link <?php echo ($_GET['thermal'] ?? '') == 'Замороженное' ? 'active' : ''; ?>">Замороженное</a>
            </div>

            <a href="index.php?action=catalog" class="category-link" style="margin-top:20px; color:#be123c; border: 1px solid #fecaca; text-align:center;">Очистить фильтры</a>
        </div>
    </aside>

    <!-- ОСНОВНОЙ КОНТЕНТ -->
    <main class="content-area">
        <!-- ВЕРХНЯЯ ПАНЕЛЬ -->
        <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 40px; border-bottom: 2px solid var(--slate-200); padding-bottom: 20px;">
            <div>
                <h1 style="margin: 0; font-size: 32px; font-weight: 900; letter-spacing: -0.02em;">Каталог продукции</h1>
                <p style="margin: 8px 0 0; color: var(--slate-500); font-size: 14px; font-weight: 500;">
                    Личный кабинет партнера: <b><?php echo $_SESSION['company_name']; ?></b>
                </p>
            </div>
            
            <div class="search-wrapper">
                <input type="text" id="live-search" class="form-control" placeholder="Поиск по названию или SKU..." value="<?php echo $_GET['search'] ?? ''; ?>">
            </div>
        </div>

        <!-- СЕТКА КАРТОЧЕК -->
        <div class="product-grid" id="product-list">
            <?php foreach ($products as $p): 
                $price = $p['special_price'] ?? $p['base_price'];
                $inCart = !empty($p['cart_qty']); 
                $currentQty = $inCart ? (int)$p['cart_qty'] : 1;
            ?>
            <div class="p-card <?php echo $inCart ? 'is-in-cart' : ''; ?>" data-id="<?php echo $p['id']; ?>" data-price="<?php echo $price; ?>">
                <div class="p-badge"><?php echo $p['thermal_state'] ?? 'Охлажденное'; ?></div>
                
                <div class="p-img-box" onclick="location.href='index.php?action=product_details&id=<?php echo $p['id']; ?>'">
                    <?php if(!empty($p['image_url'])): ?>
                        <img src="<?php echo $p['image_url']; ?>" alt="">
                    <?php else: ?>
                        <div style="color:#cbd5e1; font-size:12px;">ФОТО ОТСУТСТВУЕТ</div>
                    <?php endif; ?>
                </div>

                <div class="p-sku">SKU: <?php echo $p['sku']; ?></div>
                <h3 class="p-name"><?php echo $p['name']; ?></h3>
                
                <div style="margin-bottom:15px; font-size:12px; font-weight:700; color: var(--primary);">
                    В наличии: <?php echo number_format($p['stock_quantity'], 0, '.', ' '); ?> <?php echo $p['unit']; ?>
                </div>

                <div class="p-price"><?php echo number_format($price, 2, '.', ' '); ?> <span>р. / <?php echo $p['unit']; ?></span></div>

                <div class="cart-action-container">
                    <button class="btn-agro btn-main btn-add-first" onclick="addToCart(this, true)">В корзину</button>

                    <div class="p-counter-wrapper">
                        <div class="counter-box">
                            <button class="counter-btn" onclick="updateQty(this, -1)">−</button>
                            <input type="number" class="counter-input" value="<?php echo $currentQty; ?>" min="0" onchange="manualInput(this)">
                            <button class="counter-btn" onclick="updateQty(this, 1)">+</button>
                        </div>
                        <div class="p-total-row">
                            <span>ИТОГО:</span>
                            <span class="p-total-sum"><span class="btn-sum"><?php echo number_format($price * $currentQty, 2, '.', ' '); ?></span> р.</span>
                        </div>
                    </div>
                </div>
                
                <a href="index.php?action=product_details&id=<?php echo $p['id']; ?>" class="btn-agro btn-sub" style="margin-top:12px; font-size:11px;">Спецификация</a>
            </div>
            <?php endforeach; ?>
        </div>
    </main>
</div>

<div id="toast" class="toast"></div>

<script>
// 1. ЖИВОЙ ПОИСК
let searchTimeout;
document.getElementById('live-search').addEventListener('input', function() {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        fetch('index.php?action=catalog&search=' + this.value)
            .then(r => r.text())
            .then(html => {
                const doc = new DOMParser().parseFromString(html, 'text/html');
                document.getElementById('product-list').innerHTML = doc.getElementById('product-list').innerHTML;
            });
    }, 300);
});

// 2. ДОБАВЛЕНИЕ (AJAX)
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
        if(isFirstTime) card.classList.add('is-in-cart');
        showToast('Товар добавлен в заказ', 'success');
        updateHeaderCart(); // Нужно будет добавить эту функцию
    });
}

// 3. УДАЛЕНИЕ (AJAX)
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
        updateHeaderCart();
    });
}

// 4. КНОПКИ +/- 
function updateQty(btn, delta) {
    const card = btn.closest('.p-card');
    const input = card.querySelector('.counter-input');
    let val = parseInt(input.value) + delta;

    if (val <= 0) {
        removeFromCart(card);
    } else {
        input.value = val;
        syncData(card, val);
    }
}

// 5. РУЧНОЙ ВВОД
function manualInput(input) {
    const card = input.closest('.p-card');
    let val = parseInt(input.value);
    if (isNaN(val) || val <= 0) {
        removeFromCart(card);
    } else {
        syncData(card, val);
    }
}

// 6. СИНХРОНИЗАЦИЯ
function syncData(card, qty) {
    const price = parseFloat(card.dataset.price);
    const sumSpan = card.querySelector('.btn-sum');
    sumSpan.innerText = (qty * price).toLocaleString('ru-RU', {minimumFractionDigits: 2, maximumFractionDigits: 2});

    const formData = new FormData();
    formData.append('product_id', card.dataset.id);
    formData.append('quantity', qty);
    fetch('index.php?action=add_to_cart_ajax', { method: 'POST', body: formData })
    .then(() => updateHeaderCart());
}

function updateHeaderCart() {
    // Просто перезагружаем страницу, чтобы обновить хедер (самый надежный способ для диплома)
    // Либо можно добавить AJAX-запрос для обновления цифр в шапке
}

function showToast(text, type) {
    const toast = document.getElementById('toast');
    toast.innerText = text;
    toast.style.display = 'block';
    setTimeout(() => toast.style.display = 'none', 2000);
}
</script>

<?php include 'views/layouts/footer.php'; ?>
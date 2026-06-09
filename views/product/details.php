<?php $h = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); ?>
<!-- GA4 meta -->
<meta name="item_id"    content="<?= $h($product['id'] ?? '') ?>">
<meta name="item_name"  content="<?= $h($product['name'] ?? '') ?>">
<meta name="item_price" content="<?= $h($product['price'] ?? '') ?>">

<!-- Breadcrumbs -->
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/main/index">Головна</a></li>
        <?php if (!empty($product['category_name'])): ?>
            <li class="breadcrumb-item"><a href="/main/index?category=<?= (int)($product['category_id'] ?? 0) ?>"><?= $h($product['category_name']) ?></a></li>
        <?php endif; ?>
        <li class="breadcrumb-item active"><?= $h($product['name']) ?></li>
    </ol>
</nav>

<!-- ═══ PRODUCT MAIN ═══ -->
<div class="row g-4 mb-4">
    <!-- Image -->
    <div class="col-md-5">
        <div class="card overflow-hidden" style="border-radius:var(--radius-lg);">
            <img src="<?= $h($product['image']) ?>" class="img-fluid" alt="<?= $h($product['name']) ?>" style="max-height:420px;object-fit:cover;width:100%;">
        </div>
    </div>

    <!-- Info -->
    <div class="col-md-7">
        <div class="card h-100" style="border-radius:var(--radius-lg);">
            <div class="card-body p-4">
                <!-- Title + Wishlist -->
                <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                    <h2 style="font-size:1.5rem;font-weight:800;line-height:1.3;margin:0;"><?= $h($product['name']) ?></h2>
                    <?php if (isset($_SESSION['user'])): ?>
                    <form method="post" action="/wishlist/<?= $inWishlist ? 'remove' : 'add' ?>">
                        <input type="hidden" name="csrf_token" value="<?= $h($_SESSION['csrf_token'] ?? '') ?>">
                        <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                        <button type="submit" class="btn btn-outline-<?= $inWishlist ? 'danger' : 'secondary' ?> btn-sm" title="<?= $inWishlist ? 'Видалити з обраного' : 'Додати в обране' ?>">
                            <i class="bi bi-heart<?= $inWishlist ? '-fill' : '' ?>"></i>
                            <?= $inWishlist ? 'В обраному' : 'В обране' ?>
                        </button>
                    </form>
                    <?php endif; ?>
                </div>

                <!-- Badges: brand, category, rating -->
                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                    <span class="badge" style="background:var(--primary-surface);color:var(--primary);font-size:.75rem;"><?= $h($product['brand']) ?></span>
                    <?php if (!empty($product['category_name'])): ?>
                    <span class="badge" style="background:var(--accent-surface);color:var(--accent);font-size:.75rem;"><?= $h($product['category_name']) ?></span>
                    <?php endif; ?>
                    <?php if ($avgRating && $avgRating['review_count'] > 0): ?>
                    <span class="d-flex align-items-center gap-1 ms-1">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="bi bi-star<?= $i <= round($avgRating['avg_rating']) ? '-fill text-warning' : '' ?>" style="font-size:.8rem;"></i>
                        <?php endfor; ?>
                        <span class="text-muted small">(<?= (int)$avgRating['review_count'] ?> відгуків)</span>
                    </span>
                    <?php endif; ?>
                </div>

                <!-- Price + Stock -->
                <div class="mb-3">
                    <div class="d-flex align-items-baseline gap-2">
                        <span style="font-size:2.2rem;font-weight:800;color:var(--accent);line-height:1;"><?= $h($product['price']) ?></span>
                        <span style="font-size:1rem;color:var(--text-muted);">UAH</span>
                    </div>
                    <div class="mt-2">
                        <?php if ((int)($product['stock'] ?? 0) > 0): ?>
                            <span class="badge badge-stock-in py-1 px-2"><i class="bi bi-check-circle me-1"></i>В наявності: <?= (int)$product['stock'] ?> шт.</span>
                        <?php else: ?>
                            <span class="badge badge-stock-out py-1 px-2"><i class="bi bi-x-circle me-1"></i>Немає в наявності</span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Actions -->
                <?php $stockQty = (int)($product['stock'] ?? 0); ?>
                <?php if (!empty($_SESSION['flash_error'])): ?>
                <div class="alert alert-danger py-2 mb-3"><?= $h($_SESSION['flash_error']) ?></div>
                <?php unset($_SESSION['flash_error']); endif; ?>
                <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
                    <?php if ($stockQty > 0): ?>
                    <form class="d-flex gap-2 align-items-center order-form" method="post" action="/order/create">
                        <input type="hidden" name="csrf_token" value="<?= $h($_SESSION['csrf_token'] ?? '') ?>">
                        <input type="hidden" name="product_id" value="<?= $h($product['id']) ?>">
                        <input type="number" class="form-control" name="quantity" min="1" max="<?= $stockQty ?>" value="1" style="width:80px;border-radius:var(--radius);" required>
                        <button type="submit" class="btn btn-accent"><i class="bi bi-lightning-fill me-1"></i> Купити зараз</button>
                    </form>
                    <?php if (isset($_SESSION['user'])): ?>
                    <form method="post" action="/cart/add">
                        <input type="hidden" name="csrf_token" value="<?= $h($_SESSION['csrf_token'] ?? '') ?>">
                        <input type="hidden" name="product_id" value="<?= $h($product['id']) ?>">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="btn btn-sport"><i class="bi bi-cart-plus me-1"></i> В кошик</button>
                    </form>
                    <?php endif; ?>
                    <?php else: ?>
                    <button type="button" class="btn btn-secondary" disabled><i class="bi bi-x-circle me-1"></i> Неможливо замовити</button>
                    <?php endif; ?>
                </div>

                <!-- Guarantees -->
                <div class="pt-3" style="border-top:1px solid var(--border);">
                    <div class="d-flex gap-4 flex-wrap" style="font-size:.8rem;color:var(--text-muted);">
                        <span><i class="bi bi-truck me-1 text-success"></i>Доставка 1–3 дні</span>
                        <span><i class="bi bi-arrow-repeat me-1 text-primary"></i>Повернення 14 днів</span>
                        <span><i class="bi bi-shield-check me-1 text-warning"></i>Гарантія якості</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ═══ TABS ═══ -->
<div class="ap-tabs" id="productTabs">
    <div class="ap-tab active" data-tab="desc"><i class="bi bi-file-text"></i> Опис</div>
    <div class="ap-tab" data-tab="reviews"><i class="bi bi-chat-left-text"></i> Відгуки <?php if(!empty($reviews)):?><span class="badge bg-secondary ms-1" style="font-size:.65rem;"><?= count($reviews) ?></span><?php endif;?></div>
    <?php if (!empty($boughtTogether)): ?>
    <div class="ap-tab" data-tab="together"><i class="bi bi-bag-check"></i> Купують разом</div>
    <?php endif; ?>
    <?php if (!empty($similar)): ?>
    <div class="ap-tab" data-tab="similar"><i class="bi bi-grid"></i> Схожі товари</div>
    <?php endif; ?>
</div>

<!-- Tab: Description -->
<div class="ap-tab-content active" id="tab-desc">
    <div class="card">
        <div class="card-body p-4">
            <?php if (!empty($product['description'])): ?>
            <h6 class="fw-700 mb-2"><i class="bi bi-text-paragraph me-1" style="color:var(--primary-light);"></i> Опис</h6>
            <p class="mb-3"><?= nl2br($h($product['description'])) ?></p>
            <?php endif; ?>
            <?php if (!empty($product['features'])): ?>
            <h6 class="fw-700 mb-2"><i class="bi bi-list-check me-1" style="color:var(--primary-light);"></i> Характеристики</h6>
            <p class="mb-0"><?= nl2br($h($product['features'])) ?></p>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Tab: Bought together -->
<?php if (!empty($boughtTogether)): ?>
<div class="ap-tab-content" id="tab-together">
    <div class="section-header mb-3">
        <h5><i class="bi bi-bag-check"></i> Часто купують разом</h5>
    </div>
    <div class="row g-3">
    <?php foreach ($boughtTogether as $bt): ?>
    <div class="col-6 col-md-3">
        <div class="card product-card h-100">
            <div class="overflow-hidden"><img src="<?= $h($bt['image']) ?>" class="card-img-top" alt="<?= $h($bt['name']) ?>" style="height:160px;"></div>
            <div class="card-body p-3 d-flex flex-column">
                <div class="product-brand mb-1"><?= $h($bt['brand'] ?? '') ?></div>
                <div class="product-name small mb-2"><?= $h($bt['name']) ?></div>
                <div class="mt-auto">
                    <div class="product-price mb-2"><?= $h($bt['price']) ?> <small>UAH</small></div>
                    <a href="/product/details?id=<?= (int)$bt['id'] ?>" class="btn btn-sport btn-sm w-100">Деталі</a>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<!-- Tab: Similar -->
<?php if (!empty($similar)): ?>
<div class="ap-tab-content" id="tab-similar">
    <div class="section-header mb-3">
        <h5><i class="bi bi-grid"></i> Схожі товари</h5>
    </div>
    <div class="row g-3">
    <?php foreach ($similar as $sp): ?>
    <div class="col-6 col-md-3">
        <div class="card product-card h-100">
            <div class="overflow-hidden"><img src="<?= $h($sp['image']) ?>" class="card-img-top" alt="<?= $h($sp['name']) ?>" style="height:160px;"></div>
            <div class="card-body p-3 d-flex flex-column">
                <div class="product-brand mb-1"><?= $h($sp['brand'] ?? '') ?></div>
                <div class="product-name small mb-2"><?= $h($sp['name']) ?></div>
                <div class="mt-auto">
                    <div class="product-price mb-2"><?= $h($sp['price']) ?> <small>UAH</small></div>
                    <a href="/product/details?id=<?= (int)$sp['id'] ?>" class="btn btn-sport btn-sm w-100">Деталі</a>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<!-- Tab: Reviews -->
<div class="ap-tab-content" id="tab-reviews">
<?php if (isset($_SESSION['user'])): ?>
<div class="card mb-3">
    <div class="card-header"><i class="bi bi-pencil-square me-1"></i> Написати відгук</div>
    <div class="card-body">
        <form method="post" action="/review/add">
            <input type="hidden" name="csrf_token" value="<?= $h($_SESSION['csrf_token'] ?? '') ?>">
            <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
            <div class="mb-3">
                <label class="form-label fw-600 small">Ваша оцінка</label>
                <div class="star-rating">
                    <?php for ($i = 5; $i >= 1; $i--): ?>
                    <input type="radio" name="rating" value="<?= $i ?>" id="star<?= $i ?>" required>
                    <label for="star<?= $i ?>" title="<?= $i ?>"><i class="bi bi-star-fill"></i></label>
                    <?php endfor; ?>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-600 small">Коментар</label>
                <textarea class="form-control" name="comment" rows="3" placeholder="Поділіться враженнями від товару..." maxlength="1000" style="border-radius:var(--radius);"></textarea>
            </div>
            <button type="submit" class="btn btn-sport btn-sm"><i class="bi bi-send me-1"></i> Надіслати відгук</button>
        </form>
    </div>
</div>
<?php else: ?>
<div class="alert alert-analytics"><i class="bi bi-info-circle me-2"></i><a href="/user/login" class="fw-600">Увійдіть</a>, щоб залишити відгук.</div>
<?php endif; ?>

<?php if (!empty($reviews)): ?>
<div class="d-flex flex-column gap-3">
<?php foreach ($reviews as $r): ?>
<div class="card">
    <div class="card-body py-3 px-4">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <div class="d-flex align-items-center gap-2">
                <div class="review-avatar"><?= mb_strtoupper(mb_substr($r['login'] ?? 'U', 0, 1)) ?></div>
                <div>
                    <strong style="font-size:.9rem;"><?= $h($r['login'] ?? 'Користувач') ?></strong>
                    <div>
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="bi bi-star<?= $i <= (int)$r['rating'] ? '-fill text-warning' : '' ?>" style="font-size:.75rem;"></i>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>
            <small class="text-muted"><?= $h($r['created_at']) ?></small>
        </div>
        <?php if (!empty($r['comment'])): ?>
        <p class="mb-0" style="font-size:.9rem;"><?= $h($r['comment']) ?></p>
        <?php endif; ?>
    </div>
</div>
<?php endforeach; ?>
</div>
<?php else: ?>
<div class="text-center py-4">
    <i class="bi bi-chat-left-text display-4 text-muted"></i>
    <p class="text-muted mt-2">Відгуків ще немає. Будьте першим!</p>
</div>
<?php endif; ?>
</div>

<!-- Tab switching script -->
<script>
(function() {
    const tabs = document.querySelectorAll('#productTabs .ap-tab');
    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            tabs.forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.ap-tab-content').forEach(c => c.classList.remove('active'));
            tab.classList.add('active');
            const el = document.getElementById('tab-' + tab.dataset.tab);
            if (el) el.classList.add('active');
        });
    });
})();
</script>

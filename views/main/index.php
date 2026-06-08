<?php $h = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); ?>

<!-- ═══ HERO ═══ -->
<div class="hero-section">
    <div class="container">
        <h1><i class="bi bi-car-front-fill me-2"></i> Автозапчастини для вашого авто</h1>
        <p>Понад <?= count($products ?? []) ?> товарів з інтелектуальним підбором на основі ваших інтересів</p>
        <?php if (isset($_SESSION['user'])): ?>
        <div class="d-flex justify-content-center gap-2 mt-3">
            <a href="/recommendation/index" class="btn btn-accent btn-sm"><i class="bi bi-lightbulb me-1"></i> Мої рекомендації</a>
            <a href="/wishlist/index" class="btn btn-outline-light btn-sm"><i class="bi bi-heart me-1"></i> Обране</a>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- ═══ RECENTLY VIEWED ═══ -->
<?php if (!empty($recentlyViewed)): ?>
<div class="mb-4">
    <div class="section-header">
        <h5><i class="bi bi-clock-history"></i> Нещодавно переглянуті</h5>
        <a href="/recommendation/index">Всі рекомендації <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="row g-3">
        <?php foreach ($recentlyViewed as $rv): ?>
        <div class="col-6 col-md-4 col-lg-2">
            <div class="card product-card h-100">
                <img src="<?= $h($rv['image']) ?>" class="card-img-top" alt="<?= $h($rv['name']) ?>" style="height:120px;">
                <div class="card-body p-2">
                    <div class="product-name small mb-1"><?= $h($rv['name']) ?></div>
                    <div class="product-price" style="font-size:.9rem;"><?= $h($rv['price']) ?> <small>UAH</small></div>
                    <a href="/product/details?id=<?= (int)$rv['id'] ?>" class="btn btn-sport btn-sm w-100 mt-1">Деталі</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<!-- ═══ PERSONALIZED RECOMMENDATIONS ═══ -->
<?php if (!empty($recommended)): ?>
<div class="mb-4">
    <div class="section-header">
        <h5><i class="bi bi-stars"></i> Рекомендовані для вас</h5>
        <a href="/recommendation/index">Детальніше <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="row g-3">
        <?php foreach ($recommended as $rec): ?>
        <div class="col-6 col-md-4 col-lg-2">
            <div class="card product-card h-100">
                <img src="<?= $h($rec['image']) ?>" class="card-img-top" alt="<?= $h($rec['name']) ?>" style="height:120px;">
                <div class="card-body p-2">
                    <div class="product-name small mb-1"><?= $h($rec['name']) ?></div>
                    <div class="product-price" style="font-size:.9rem;"><?= $h($rec['price']) ?> <small>UAH</small></div>
                    <a href="/product/details?id=<?= (int)$rec['id'] ?>" class="btn btn-sport btn-sm w-100 mt-1">Деталі</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<!-- ═══ SEARCH / FILTER ═══ -->
<div class="search-bar mb-4">
    <form class="row g-3 align-items-end search-form" method="GET" action="/main/index" novalidate>
        <div class="col-md-4">
            <label for="name" class="form-label fw-600 small">Пошук запчастин</label>
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                <input type="text" class="form-control" name="name" id="name"
                       placeholder="Назва запчастини..."
                       value="<?= $h($_GET['name'] ?? '') ?>">
            </div>
        </div>
        <div class="col-md-3">
            <label for="brand" class="form-label fw-600 small">Виробник</label>
            <select class="form-select" name="brand" id="brand">
                <option value="">Всі виробники</option>
                <?php foreach ($brands ?? [] as $b): ?>
                    <option value="<?= $h($b) ?>" <?= (($_GET['brand'] ?? '') === $b) ? 'selected' : '' ?>><?= $h($b) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label for="category" class="form-label fw-600 small">Категорія</label>
            <select class="form-select" name="category" id="category">
                <option value="">Всі категорії</option>
                <?php foreach ($categories ?? [] as $cat): ?>
                    <option value="<?= $h($cat['id']) ?>" <?= (intval($_GET['category'] ?? 0) === (int)$cat['id']) ? 'selected' : '' ?>><?= $h($cat['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-sport flex-grow-1"><i class="bi bi-funnel me-1"></i> Фільтр</button>
            <a href="/main/index" class="btn btn-outline-secondary" title="Скинути"><i class="bi bi-x-circle"></i></a>
        </div>
    </form>
</div>

<!-- ═══ CATEGORY PILLS ═══ -->
<?php if (!empty($categories)): ?>
<div class="category-pills">
    <a href="/main/index" class="category-pill <?= empty($_GET['category']) ? 'active' : '' ?>">Всі</a>
    <?php foreach ($categories as $cat): ?>
        <a href="/main/index?category=<?= (int)$cat['id'] ?>" class="category-pill <?= (intval($_GET['category'] ?? 0) === (int)$cat['id']) ? 'active' : '' ?>"><?= $h($cat['name']) ?></a>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- ═══ PRODUCTS GRID ═══ -->
<div class="row g-4" id="products-grid"></div>
<nav class="mt-4" id="pagination"></nav>

<script>
const products = <?= json_encode($products ?? [], JSON_HEX_TAG | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_THROW_ON_ERROR) ?>;
const itemsPerPage = 12;
let currentPage = 1;

function esc(str) {
    const d = document.createElement('div');
    d.textContent = str;
    return d.innerHTML;
}

function renderProducts(page) {
    const start = (page - 1) * itemsPerPage;
    const visible = products.slice(start, start + itemsPerPage);
    const grid = document.getElementById('products-grid');
    grid.innerHTML = '';

    if (products.length === 0) {
        grid.innerHTML = '<div class="col-12 text-center py-5"><i class="bi bi-search display-1 text-muted"></i><p class="text-muted mt-3">Товарів не знайдено. Спробуйте змінити фільтри.</p></div>';
        return;
    }

    visible.forEach(p => {
        const stockBadge = parseInt(p.stock) > 0
            ? `<span class="badge badge-stock-in"><i class="bi bi-check-circle me-1"></i>В наявності</span>`
            : `<span class="badge badge-stock-out"><i class="bi bi-x-circle me-1"></i>Немає</span>`;
        const catName = p.category_name ? esc(p.category_name) : '';

        const col = document.createElement('div');
        col.className = 'col-6 col-md-4 col-lg-3';
        col.innerHTML = `
            <div class="card product-card h-100">
                <div class="overflow-hidden">
                    <img src="${esc(p.image)}" class="card-img-top" alt="${esc(p.name)}">
                </div>
                <div class="card-body d-flex flex-column p-3">
                    <div class="product-brand mb-1">${esc(p.brand)}${catName ? ' · ' + catName : ''}</div>
                    <div class="product-name mb-2">${esc(p.name)}</div>
                    <div class="mt-auto">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <div class="product-price">${esc(String(p.price))} <small>UAH</small></div>
                            ${stockBadge}
                        </div>
                        <a href="/product/details?id=${encodeURIComponent(p.id)}" class="btn btn-sport btn-sm w-100">
                            <i class="bi bi-eye me-1"></i> Переглянути
                        </a>
                    </div>
                </div>
            </div>`;
        grid.appendChild(col);
    });
}

function renderPagination() {
    const total = Math.ceil(products.length / itemsPerPage);
    const nav = document.getElementById('pagination');
    if (total <= 1) { nav.innerHTML = ''; return; }
    let html = '<ul class="pagination justify-content-center">';
    if (currentPage > 1)
        html += `<li class="page-item"><a class="page-link" href="#" data-page="${currentPage-1}"><i class="bi bi-chevron-left"></i></a></li>`;
    for (let i = 1; i <= total; i++) {
        html += `<li class="page-item ${i===currentPage?'active':''}"><a class="page-link" href="#" data-page="${i}">${i}</a></li>`;
    }
    if (currentPage < total)
        html += `<li class="page-item"><a class="page-link" href="#" data-page="${currentPage+1}"><i class="bi bi-chevron-right"></i></a></li>`;
    html += '</ul>';
    nav.innerHTML = html;
    nav.querySelectorAll('a').forEach(a => a.addEventListener('click', e => {
        e.preventDefault();
        currentPage = parseInt(a.dataset.page);
        renderProducts(currentPage);
        renderPagination();
        window.scrollTo({top: document.getElementById('products-grid').offsetTop - 90, behavior: 'smooth'});
    }));
}

renderProducts(currentPage);
renderPagination();
</script>

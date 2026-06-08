<?php $h = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); ?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/main/index">Головна</a></li>
        <li class="breadcrumb-item active">Обране</li>
    </ol>
</nav>

<h3><i class="bi bi-heart"></i> Обране</h3>

<?php if (empty($items)): ?>
    <div class="alert alert-info">Ваш список обраного порожній.</div>
    <a href="/main/index" class="btn btn-sport">Перейти до каталогу</a>
<?php else: ?>
<div class="row g-3">
    <?php foreach ($items as $item): ?>
    <div class="col-6 col-md-4 col-lg-3">
        <div class="card h-100">
            <img src="<?= $h($item['image']) ?>" class="card-img-top" alt="<?= $h($item['name']) ?>" style="height:200px;object-fit:cover;">
            <div class="card-body d-flex flex-column">
                <h6 class="card-title"><?= $h($item['name']) ?></h6>
                <p class="text-muted small mb-1"><?= $h($item['brand']) ?>
                    <?php if (!empty($item['category_name'])): ?>
                        &middot; <?= $h($item['category_name']) ?>
                    <?php endif; ?>
                </p>
                <p class="fw-bold text-danger"><?= $h($item['price']) ?> UAH</p>
                <div class="mt-auto d-flex gap-2">
                    <a href="/product/details?id=<?= (int)$item['product_id'] ?>" class="btn btn-sport btn-sm flex-grow-1">Деталі</a>
                    <form method="post" action="/wishlist/remove">
                        <input type="hidden" name="csrf_token" value="<?= $h($_SESSION['csrf_token'] ?? '') ?>">
                        <input type="hidden" name="product_id" value="<?= (int)$item['product_id'] ?>">
                        <button type="submit" class="btn btn-outline-danger btn-sm" title="Видалити"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

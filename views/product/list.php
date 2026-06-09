<?php $h = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); ?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/main/index">Головна</a></li>
        <li class="breadcrumb-item active">Всі товари</li>
    </ol>
</nav>

<div class="section-header mb-4">
    <h5><i class="bi bi-grid-3x3-gap"></i> Всі товари <span class="badge bg-secondary ms-2" style="font-size:.7rem;"><?= count($products) ?></span></h5>
</div>

<div class="row g-4">
    <?php foreach ($products as $product): ?>
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card product-card h-100">
                <?php if ($product['image']): ?>
                <div class="overflow-hidden">
                    <img src="<?= $h($product['image']) ?>" class="card-img-top" alt="<?= $h($product['name']) ?>">
                </div>
                <?php endif; ?>
                <div class="card-body d-flex flex-column p-3">
                    <div class="product-brand mb-1"><?= $h($product['brand']) ?></div>
                    <div class="product-name mb-2"><?= $h($product['name']) ?></div>
                    <div class="mt-auto">
                        <div class="product-price mb-2"><?= $h($product['price']) ?> <small>UAH</small></div>
                        <a href="/product/details?id=<?= $h($product['id']) ?>" class="btn btn-sport btn-sm w-100"><i class="bi bi-eye me-1"></i> Переглянути</a>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php $h = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); ?>
<h2 class="mb-4" style="color:#1565c0;"><i class="bi bi-tags-fill"></i> Категорії</h2>

<?php if (empty($categories)): ?>
    <div class="alert alert-info">No categories found.</div>
<?php else: ?>
<div class="row g-3">
    <?php foreach ($categories as $cat): ?>
        <div class="col-6 col-md-4 col-lg-3">
            <a href="/main/index?category=<?= $h($cat['id']) ?>" class="text-decoration-none">
                <div class="card h-100 text-center shadow-sm border-0" style="transition:.2s;">
                    <div class="card-body d-flex flex-column justify-content-center">
                        <i class="bi bi-tag-fill fs-1" style="color:#1565c0;"></i>
                        <h5 class="card-title mt-2 mb-0"><?= $h($cat['name']) ?></h5>
                    </div>
                </div>
            </a>
        </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

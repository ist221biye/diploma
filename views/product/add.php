<?php $h = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); ?>
<nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="/main/index">Головна</a></li><li class="breadcrumb-item"><a href="/admin/dashboard">Адмін-панель</a></li><li class="breadcrumb-item active">Додати товар</li></ol></nav>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header dark d-flex align-items-center gap-2">
                <i class="bi bi-plus-circle"></i> Додати новий товар
            </div>
            <div class="card-body p-4">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0"><?php foreach ($errors as $e): ?><li><?= $h($e) ?></li><?php endforeach; ?></ul>
                    </div>
                <?php endif; ?>
                <form method="post" action="/product/add" enctype="multipart/form-data" class="needs-validation" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= $h($_SESSION['csrf_token'] ?? '') ?>">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label for="name" class="form-label">Назва товару</label>
                            <input type="text" class="form-control" id="name" name="name" required maxlength="255" placeholder="Назва запчастини">
                            <div class="invalid-feedback">Назва обов'язкова.</div>
                        </div>
                        <div class="col-md-4">
                            <label for="brand" class="form-label">Виробник</label>
                            <input type="text" class="form-control" id="brand" name="brand" required maxlength="100" placeholder="Bosch, Febi...">
                            <div class="invalid-feedback">Виробник обов'язковий.</div>
                        </div>
                        <div class="col-md-4">
                            <label for="price" class="form-label">Ціна (UAH)</label>
                            <input type="number" class="form-control" id="price" name="price" min="0.01" step="0.01" required placeholder="0.00">
                            <div class="invalid-feedback">Введіть ціну.</div>
                        </div>
                        <div class="col-md-4">
                            <label for="stock" class="form-label">Кількість</label>
                            <input type="number" class="form-control" id="stock" name="stock" min="0" value="0">
                        </div>
                        <div class="col-md-4">
                            <label for="category_id" class="form-label">Категорія</label>
                            <select class="form-select" id="category_id" name="category_id">
                                <option value="">— Без категорії —</option>
                                <?php foreach ($categories ?? [] as $cat): ?>
                                    <option value="<?= $h($cat['id']) ?>"><?= $h($cat['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="description" class="form-label">Опис</label>
                            <textarea class="form-control" id="description" name="description" rows="3" required placeholder="Опишіть товар..."></textarea>
                            <div class="invalid-feedback">Опис обов'язковий.</div>
                        </div>
                        <div class="col-12">
                            <label for="features" class="form-label">Характеристики</label>
                            <textarea class="form-control" id="features" name="features" rows="2" placeholder="Технічні характеристики..."></textarea>
                        </div>
                        <div class="col-12">
                            <label for="image" class="form-label">Фото товару</label>
                            <input type="file" class="form-control" id="image" name="image" accept="image/*" required>
                            <div class="invalid-feedback">Оберіть фото.</div>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-sport px-5"><i class="bi bi-plus-circle me-2"></i>Додати товар</button>
                            <a href="/admin/dashboard" class="btn btn-outline-secondary ms-2">Скасувати</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
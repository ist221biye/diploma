<?php $h = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); ?>

<nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="/main/index">Головна</a></li><li class="breadcrumb-item"><a href="/admin/dashboard">Адмін-панель</a></li><li class="breadcrumb-item active">Редагувати товар</li></ol></nav>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header dark d-flex align-items-center gap-2">
                <i class="bi bi-pencil-square"></i> Редагувати товар
            </div>
            <div class="card-body p-4">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger"><ul class="mb-0">
                        <?php foreach ($errors as $e): ?><li><?= $h($e) ?></li><?php endforeach; ?>
                    </ul></div>
                <?php endif; ?>
                <form method="post" action="" enctype="multipart/form-data" class="needs-validation" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= $h($_SESSION['csrf_token'] ?? '') ?>">
                    <input type="hidden" name="id" value="<?= $h($product['id'] ?? '') ?>">

                    <div class="row g-3">
                        <div class="col-md-8">
                            <label for="name" class="form-label">Назва товару</label>
                            <input type="text" class="form-control" id="name" name="name"
                                   value="<?= $h($product['name'] ?? '') ?>" required maxlength="255">
                            <div class="invalid-feedback">Назва обов'язкова.</div>
                        </div>

                        <div class="col-md-4">
                            <label for="brand" class="form-label">Виробник</label>
                            <input type="text" class="form-control" id="brand" name="brand"
                                   value="<?= $h($product['brand'] ?? '') ?>" required maxlength="100">
                            <div class="invalid-feedback">Виробник обов'язковий.</div>
                        </div>

                        <div class="col-md-4">
                            <label for="category_id" class="form-label">Категорія</label>
                            <select class="form-select" id="category_id" name="category_id">
                                <option value="">— Без категорії —</option>
                                <?php foreach ($categories ?? [] as $cat): ?>
                                    <option value="<?= $h($cat['id']) ?>"
                                        <?= (int)($product['category_id'] ?? 0) === (int)$cat['id'] ? 'selected' : '' ?>>
                                        <?= $h($cat['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label for="price" class="form-label">Ціна (UAH)</label>
                            <input type="number" class="form-control" id="price" name="price" step="0.01" min="0"
                                   value="<?= $h($product['price'] ?? '') ?>" required>
                            <div class="invalid-feedback">Введіть ціну.</div>
                        </div>

                        <div class="col-md-4">
                            <label for="stock" class="form-label">Кількість</label>
                            <input type="number" class="form-control" id="stock" name="stock" min="0"
                                   value="<?= $h($product['stock'] ?? 0) ?>" required>
                            <div class="invalid-feedback">Введіть кількість.</div>
                        </div>

                        <div class="col-12">
                            <label for="description" class="form-label">Опис</label>
                            <textarea class="form-control" id="description" name="description" rows="3" required><?= $h($product['description'] ?? '') ?></textarea>
                            <div class="invalid-feedback">Опис обов'язковий.</div>
                        </div>

                        <div class="col-12">
                            <label for="features" class="form-label">Характеристики</label>
                            <textarea class="form-control" id="features" name="features" rows="3" required><?= $h($product['features'] ?? '') ?></textarea>
                            <div class="invalid-feedback">Характеристики обов'язкові.</div>
                        </div>

                        <div class="col-12">
                            <label for="image" class="form-label">Фото (залиште порожнім, щоб зберегти поточне)</label>
                            <input type="file" class="form-control" id="image" name="image" accept="image/*">
                        </div>

                        <div class="col-12">
                            <button type="submit" class="btn btn-sport px-5"><i class="bi bi-check-circle me-2"></i>Зберегти зміни</button>
                            <a href="/admin/dashboard" class="btn btn-outline-secondary ms-2">Скасувати</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

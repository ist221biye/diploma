<?php $h = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); ?>
<div class="row justify-content-center">
    <div class="col-lg-5">
        <div class="card shadow">
            <div class="card-header bg-dark text-white">
                <i class="bi bi-tag"></i> <?= isset($category) ? 'Edit Category' : 'New Category' ?>
            </div>
            <div class="card-body">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger"><ul class="mb-0">
                        <?php foreach ($errors as $e): ?><li><?= $h($e) ?></li><?php endforeach; ?>
                    </ul></div>
                <?php endif; ?>
                <form method="post" class="needs-validation" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= $h($_SESSION['csrf_token'] ?? '') ?>">
                    <div class="mb-3">
                        <label for="name" class="form-label">Category Name</label>
                        <input type="text" class="form-control" id="name" name="name"
                               value="<?= $h($category['name'] ?? '') ?>" required minlength="2" maxlength="100">
                        <div class="invalid-feedback">Name must be 2-100 characters.</div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-sport">Save</button>
                        <a href="/admin/dashboard" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
$h     = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
$order = $order[0] ?? $order ?? [];
?>
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card shadow">
            <div class="card-header bg-dark text-white"><i class="bi bi-pencil-square"></i> Edit Order #<?= $h($order['id'] ?? '') ?></div>
            <div class="card-body">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger"><ul class="mb-0">
                        <?php foreach ($errors as $e): ?><li><?= $h($e) ?></li><?php endforeach; ?>
                    </ul></div>
                <?php endif; ?>
                <form method="post" action="/admin/editOrder?id=<?= $h($order['id'] ?? '') ?>" class="needs-validation" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= $h($_SESSION['csrf_token'] ?? '') ?>">

                    <div class="mb-3">
                        <label for="product_id" class="form-label">Product ID</label>
                        <input type="number" class="form-control" id="product_id" name="product_id" min="1"
                               value="<?= $h($order['product_id'] ?? '') ?>" required>
                        <div class="invalid-feedback">Enter a valid product ID.</div>
                    </div>

                    <div class="mb-3">
                        <label for="user_id" class="form-label">User ID</label>
                        <input type="number" class="form-control" id="user_id" name="user_id" min="1"
                               value="<?= $h($order['user_id'] ?? '') ?>" required>
                        <div class="invalid-feedback">Enter a valid user ID.</div>
                    </div>

                    <div class="mb-3">
                        <label for="order_date" class="form-label">Order Date</label>
                        <input type="text" class="form-control" id="order_date" name="order_date"
                               value="<?= $h($order['order_date'] ?? '') ?>" placeholder="YYYY-MM-DD HH:MM:SS">
                    </div>

                    <div class="mb-3">
                        <label for="quantity" class="form-label">Quantity</label>
                        <input type="number" class="form-control" id="quantity" name="quantity" min="1"
                               value="<?= $h($order['quantity'] ?? 1) ?>" required>
                        <div class="invalid-feedback">Enter quantity (min 1).</div>
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <?php foreach (\models\Order::ALLOWED_STATUSES as $st): ?>
                                <option value="<?= $h($st) ?>"
                                    <?= ($order['status'] ?? 'new') === $st ? 'selected' : '' ?>>
                                    <?= $h(ucfirst($st)) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-sport">Save Changes</button>
                        <a href="/admin/dashboard" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

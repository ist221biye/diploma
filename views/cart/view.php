<?php
$h    = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
$csrf = $h($_SESSION['csrf_token'] ?? '');
?>

<nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="/main/index">Головна</a></li><li class="breadcrumb-item active"><?= isset($checkout) ? 'Підтвердження' : 'Кошик' ?></li></ol></nav>

<?php if (!empty($_SESSION['flash_error'])): ?>
<div class="alert alert-danger py-2 mb-3"><?= $h($_SESSION['flash_error']) ?></div>
<?php unset($_SESSION['flash_error']); endif; ?>

<div class="d-flex align-items-center justify-content-between mb-4">
    <h3 class="mb-0" style="font-weight:700;">
        <i class="bi bi-<?= isset($checkout) ? 'check2-square' : 'cart3' ?> me-2" style="color:var(--primary);"></i>
        <?= isset($checkout) ? 'Підтвердження замовлення' : 'Кошик' ?>
    </h3>
    <?php if (!empty($cartItems)): ?>
    <span class="badge bg-secondary" style="font-size:13px;"><?= count($cartItems) ?> товарів</span>
    <?php endif; ?>
</div>

<?php if (empty($cartItems)): ?>
    <div class="text-center py-5">
        <i class="bi bi-cart-x" style="font-size:5rem;color:var(--border);"></i>
        <h5 class="mt-3" style="color:var(--text-muted);">Кошик порожній</h5>
        <p class="text-muted">Додайте товари із каталогу, щоб почати покупки.</p>
        <a href="/main/index" class="btn btn-sport px-4"><i class="bi bi-grid me-2"></i>До каталогу</a>
    </div>
<?php else: ?>
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body p-0">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background:var(--secondary);color:#e0e0e0;">
                        <tr>
                            <th class="ps-3" style="font-size:12px;font-weight:600;text-transform:uppercase;">Товар</th>
                            <th style="font-size:12px;font-weight:600;text-transform:uppercase;">Ціна</th>
                            <th style="font-size:12px;font-weight:600;text-transform:uppercase;">Кількість</th>
                            <th style="font-size:12px;font-weight:600;text-transform:uppercase;">Сума</th>
                            <?php if (empty($checkout)): ?><th></th><?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($cartItems as $item): ?>
                        <tr>
                            <td class="ps-3">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="<?= $h($item['image']) ?>" alt="" style="width:60px;height:60px;object-fit:cover;border-radius:8px;">
                                    <div>
                                        <a href="/product/details?id=<?= $h($item['id']) ?>" class="fw-600" style="color:var(--text);"><?= $h($item['name']) ?></a>
                                        <div class="text-muted small"><?= $h($item['brand']) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td style="font-weight:600;color:var(--primary);"><?= $h(number_format((float)$item['price'], 2)) ?>&nbsp;UAH</td>
                            <td>
                                <?php if (empty($checkout)): ?>
                                    <form class="d-inline-flex align-items-center gap-1" method="post" action="/cart/update">
                                        <input type="hidden" name="csrf_token"  value="<?= $csrf ?>">
                                        <input type="hidden" name="product_id"  value="<?= $h($item['id']) ?>">
                                        <?php $itemStock = max(0, (int)($item['stock'] ?? 0)); ?>
                                        <input type="number" class="form-control form-control-sm" name="quantity"
                                               value="<?= $h(min((int)$item['cart_qty'], max(1, $itemStock))) ?>" min="1"
                                               max="<?= max(1, $itemStock) ?>" style="width:65px;" required>
                                        <?php if ($itemStock <= 0): ?>
                                            <span class="badge badge-stock-out">Немає</span>
                                        <?php elseif ((int)$item['cart_qty'] > $itemStock): ?>
                                            <span class="badge bg-warning text-dark">Макс. <?= $itemStock ?></span>
                                        <?php endif; ?>
                                        <button type="submit" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-repeat"></i></button>
                                    </form>
                                <?php else: ?>
                                    <span class="badge bg-secondary"><?= $h($item['cart_qty']) ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="fw-bold"><?= $h(number_format((float)$item['price'] * $item['cart_qty'], 2)) ?>&nbsp;UAH</td>
                            <?php if (empty($checkout)): ?>
                            <td>
                                <form method="post" action="/cart/remove">
                                    <input type="hidden" name="csrf_token"  value="<?= $csrf ?>">
                                    <input type="hidden" name="product_id"  value="<?= $h($item['id']) ?>">
                                    <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Видалити?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">
            <a href="/main/index" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Продовжити покупки</a>
        </div>
    </div>

    <!-- Order summary -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><i class="bi bi-receipt me-2"></i>Рахунок</div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2" style="font-size:14px;">
                    <span class="text-muted">Товарів:</span>
                    <span><?= count($cartItems) ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2" style="font-size:14px;">
                    <span class="text-muted">Доставка:</span>
                    <span class="text-success">Безкоштовно</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between mb-3">
                    <strong style="font-size:16px;">Разом:</strong>
                    <strong style="font-size:20px;color:var(--primary);"><?= $h(number_format($total, 2)) ?>&nbsp;UAH</strong>
                </div>
                <?php
                $hasStockIssues = false;
                foreach ($cartItems as $cartItem) {
                    if ((int)($cartItem['stock'] ?? 0) < (int)$cartItem['cart_qty']) {
                        $hasStockIssues = true;
                        break;
                    }
                }
                ?>
                <?php if (empty($checkout)): ?>
                    <?php if ($hasStockIssues): ?>
                    <button type="button" class="btn btn-secondary w-100 py-2" disabled>Оновіть кількість товарів</button>
                    <?php else: ?>
                    <a href="/cart/checkout" class="btn btn-sport w-100 py-2">Оформити замовлення <i class="bi bi-arrow-right ms-1"></i></a>
                    <?php endif; ?>
                <?php else: ?>
                    <?php if ($hasStockIssues): ?>
                    <button type="button" class="btn btn-secondary w-100 py-2" disabled>Недостатньо товару на складі</button>
                    <?php else: ?>
                    <form method="post" action="/cart/checkout">
                        <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                        <button type="submit" class="btn btn-sport w-100 py-2"><i class="bi bi-check-lg me-2"></i>Підтвердити</button>
                    </form>
                    <?php endif; ?>
                <?php endif; ?>
                <div class="d-flex gap-2 mt-3" style="font-size:12px;color:var(--text-muted);">
                    <i class="bi bi-shield-lock text-success" style="font-size:16px;"></i>
                    <span>Безпечна оплата. SSL-захищено.</span>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

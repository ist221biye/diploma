<?php $h = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); ?>
<nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="/main/index">Головна</a></li><li class="breadcrumb-item active">Історія замовлень</li></ol></nav>

<div class="d-flex align-items-center justify-content-between mb-4">
    <h3 class="mb-0" style="font-weight:700;"><i class="bi bi-clock-history me-2" style="color:var(--primary);"></i> Мої замовлення</h3>
    <?php if (!empty($orders)): ?>
    <a href="/export/myOrders" class="btn btn-outline-secondary btn-sm"><i class="bi bi-download me-1"></i> Експорт CSV</a>
    <?php endif; ?>
</div>

<?php if (empty($orders)): ?>
    <div class="text-center py-5">
        <i class="bi bi-bag-x" style="font-size:5rem;color:var(--border);"></i>
        <h5 class="mt-3" style="color:var(--text-muted);">Замовлень ще немає</h5>
        <p class="text-muted">Зробіть перше замовлення вже зараз!</p>
        <a href="/main/index" class="btn btn-sport px-4"><i class="bi bi-cart me-2"></i>До каталогу</a>
    </div>
<?php else: ?>
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background:var(--secondary);color:#e0e0e0;">
                        <tr>
                            <th class="ps-3" style="font-size:12px;text-transform:uppercase;">#</th>
                            <th style="font-size:12px;text-transform:uppercase;">Товар</th>
                            <th style="font-size:12px;text-transform:uppercase;">К-сть</th>
                            <th style="font-size:12px;text-transform:uppercase;">Ціна</th>
                            <th style="font-size:12px;text-transform:uppercase;">Сума</th>
                            <th style="font-size:12px;text-transform:uppercase;">Статус</th>
                            <th style="font-size:12px;text-transform:uppercase;">Дата</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td class="ps-3 text-muted">#<?= $h($order['id']) ?></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <?php if (!empty($order['product_image'])): ?>
                                            <img src="<?= $h($order['product_image']) ?>" alt="" style="width:44px;height:44px;object-fit:cover;border-radius:6px;">
                                        <?php endif; ?>
                                        <div>
                                            <div class="fw-600" style="font-size:13.5px;"><?= $h($order['product_name'] ?? '(видалено)') ?></div>
                                            <div class="text-muted small"><?= $h($order['product_brand'] ?? '') ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge bg-secondary"><?= $h($order['quantity']) ?></span></td>
                                <td style="color:var(--text-muted);"><?= $h(number_format((float)($order['product_price'] ?? 0), 2)) ?>&nbsp;UAH</td>
                                <td class="fw-bold" style="color:var(--primary);"><?= $h(number_format((float)($order['product_price'] ?? 0) * (int)$order['quantity'], 2)) ?>&nbsp;UAH</td>
                                <td><span class="status-<?= $h($order['status'] ?? 'new') ?>"><?= $h(ucfirst($order['status'] ?? 'new')) ?></span></td>
                                <td class="text-muted small"><?= $h($order['order_date'] ?? '') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php if (empty($orders)): ?>
    <div class="text-center py-5">
        <p class="text-muted">Ви ще не зробили жодного замовлення.</p>
        <a href="/main/index" class="btn btn-sport">Переглянути каталог</a>
    </div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Товар</th>
                    <th>Виробник</th>
                    <th>К-сть</th>
                    <th>Ціна</th>
                    <th>Сума</th>
                    <th>Статус</th>
                    <th>Дата</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><?= $h($order['id']) ?></td>
                        <td>
                            <?php if (!empty($order['product_image'])): ?>
                                <img src="<?= $h($order['product_image']) ?>" alt="" style="width:48px;height:48px;object-fit:cover;border-radius:6px;" class="me-2">
                            <?php endif; ?>
                            <?= $h($order['product_name'] ?? '(deleted)') ?>
                        </td>
                        <td><?= $h($order['product_brand'] ?? '') ?></td>
                        <td><?= $h($order['quantity']) ?></td>
                        <td><?= $h(number_format((float)($order['product_price'] ?? 0), 2)) ?>&nbsp;UAH</td>
                        <td class="fw-bold"><?= $h(number_format((float)($order['product_price'] ?? 0) * (int)$order['quantity'], 2)) ?>&nbsp;UAH</td>
                        <td><span class="status-<?= $h($order['status'] ?? 'new') ?>"><?= $h(ucfirst($order['status'] ?? 'new')) ?></span></td>
                        <td><?= $h($order['order_date'] ?? '') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="d-flex gap-2">
        <a href="/main/index" class="btn btn-sport"><i class="bi bi-cart"></i> Продовжити покупки</a>
        <a href="/export/myOrders" class="btn btn-outline-secondary"><i class="bi bi-download"></i> Експорт CSV</a>
    </div>
<?php endif; ?>

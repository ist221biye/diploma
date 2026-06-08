<?php $h = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); ?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/main/index">Головна</a></li>
        <li class="breadcrumb-item active">Адмін-панель</li>
    </ol>
</nav>

<!-- Page header -->
<div class="d-flex align-items-center justify-content-between mb-4">
    <h2 class="mb-0" style="font-weight:800;"><i class="bi bi-speedometer2 me-2" style="color:var(--primary);"></i> Адмін-панель</h2>
    <div class="d-flex gap-2">
        <a href="/export/orders" class="btn btn-outline-secondary btn-sm"><i class="bi bi-download me-1"></i> Експорт CSV</a>
        <a href="/product/add" class="btn btn-sport btn-sm"><i class="bi bi-plus-circle me-1"></i> Новий товар</a>
    </div>
</div>

<!-- Quick stats -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(230,81,0,.12);color:var(--primary);"><i class="bi bi-box-seam"></i></div>
            <div><div class="stat-value"><?= count($products ?? []) ?></div><div class="stat-label">Товарів</div></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(21,101,192,.12);color:#1565c0;"><i class="bi bi-receipt"></i></div>
            <div><div class="stat-value"><?= count($orders ?? []) ?></div><div class="stat-label">Замовлень</div></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(46,125,50,.12);color:#2e7d32;"><i class="bi bi-tags"></i></div>
            <div><div class="stat-value"><?= count($categories ?? []) ?></div><div class="stat-label">Категорій</div></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(233,30,99,.12);color:#e91e63;"><i class="bi bi-envelope"></i></div>
            <div><div class="stat-value"><?= count($messages ?? []) ?></div><div class="stat-label">Повідомлень</div></div>
        </div>
    </div>
</div>

<!-- Admin Tabs -->
<div class="card mb-4">
    <div class="card-body p-0">
        <div style="border-bottom:1px solid var(--border);display:flex;overflow-x:auto;scrollbar-width:none;">
            <button class="admin-tab-btn active" data-panel="analytics"><i class="bi bi-graph-up"></i> Аналітика</button>
            <button class="admin-tab-btn" data-panel="products"><i class="bi bi-box"></i> Товари</button>
            <button class="admin-tab-btn" data-panel="orders"><i class="bi bi-receipt"></i> Замовлення</button>
            <button class="admin-tab-btn" data-panel="categories"><i class="bi bi-tags"></i> Категорії</button>
            <button class="admin-tab-btn" data-panel="messages"><i class="bi bi-envelope"></i> Повідомлення <?php if(!empty($messages)):?><span class="badge bg-danger ms-1"><?= count($messages) ?></span><?php endif;?></button>
        </div>

        <!-- Analytics Panel -->
        <div class="admin-panel active p-4" id="panel-analytics">
            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-header dark"><i class="bi bi-graph-up me-2"></i> Продажі за 30 днів</div>
                        <div class="card-body"><canvas id="salesChart"></canvas></div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-header dark"><i class="bi bi-pie-chart me-2"></i> Активність користувачів</div>
                        <div class="card-body"><canvas id="activityChart"></canvas></div>
                    </div>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-header dark"><i class="bi bi-eye me-2"></i> Популярні товари</div>
                        <div class="card-body p-0">
                            <table class="table table-sm mb-0">
                                <thead><tr><th class="ps-3">Товар</th><th>Переглядів</th></tr></thead>
                                <tbody>
                                <?php foreach ($topViewed ?? [] as $tv): ?>
                                    <tr><td class="ps-3 small"><?= $h($tv['name'] ?? "ID:{$tv['product_id']}") ?></td><td><span class="badge bg-primary"><?= (int)$tv['view_count'] ?></span></td></tr>
                                <?php endforeach; ?>
                                <?php if (empty($topViewed)): ?><tr><td colspan="2" class="ps-3 text-muted small">Немає даних</td></tr><?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-header dark"><i class="bi bi-star me-2"></i> Найвищий рейтинг</div>
                        <div class="card-body p-0">
                            <table class="table table-sm mb-0">
                                <thead><tr><th class="ps-3">Товар</th><th>Рейтинг</th></tr></thead>
                                <tbody>
                                <?php foreach ($topRated ?? [] as $tr): ?>
                                    <tr>
                                        <td class="ps-3 small"><?= $h($tr['name'] ?? '') ?></td>
                                        <td><?php for ($i=1;$i<=5;$i++): ?><i class="bi bi-star<?= $i<=round($tr['avg_rating'])?'-fill text-warning':'' ?>" style="font-size:.7rem;"></i><?php endfor; ?> <small>(<?= (int)$tr['review_count'] ?>)</small></td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (empty($topRated)): ?><tr><td colspan="2" class="ps-3 text-muted small">Немає даних</td></tr><?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-header dark"><i class="bi bi-search me-2"></i> Популярні запити</div>
                        <div class="card-body p-0">
                            <table class="table table-sm mb-0">
                                <thead><tr><th class="ps-3">Запит</th><th>К-сть</th></tr></thead>
                                <tbody>
                                <?php foreach ($recentSearches ?? [] as $rs): ?>
                                    <tr><td class="ps-3 small"><?= $h($rs['search_query']) ?></td><td><span class="badge bg-secondary"><?= (int)$rs['cnt'] ?></span></td></tr>
                                <?php endforeach; ?>
                                <?php if (empty($recentSearches)): ?><tr><td colspan="2" class="ps-3 text-muted small">Немає даних</td></tr><?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Products Panel -->
        <div class="admin-panel p-4" id="panel-products">
            <div class="d-flex justify-content-end mb-3">
                <a href="/product/add" class="btn btn-sport btn-sm"><i class="bi bi-plus-circle me-1"></i> Додати товар</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background:var(--secondary);color:#e0e0e0;">
                        <tr>
                            <th class="ps-3" style="font-size:12px;text-transform:uppercase;">ID</th>
                            <th style="font-size:12px;text-transform:uppercase;">Товар</th>
                            <th style="font-size:12px;text-transform:uppercase;">Виробник</th>
                            <th style="font-size:12px;text-transform:uppercase;">Ціна</th>
                            <th style="font-size:12px;text-transform:uppercase;">Залишок</th>
                            <th style="font-size:12px;text-transform:uppercase;">Дії</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($products as $p): ?>
                        <tr>
                            <td class="ps-3 text-muted small"><?= $h($p['id']) ?></td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="<?= $h($p['image']) ?>" style="width:44px;height:44px;object-fit:cover;border-radius:6px;" alt="">
                                    <span class="fw-600" style="font-size:13.5px;"><?= $h($p['name']) ?></span>
                                </div>
                            </td>
                            <td class="small"><?= $h($p['brand']) ?></td>
                            <td style="color:var(--primary);font-weight:600;"><?= $h($p['price']) ?></td>
                            <td><?php if ((int)($p['stock']??0)>0): ?><span class="badge bg-success"><?= (int)$p['stock'] ?></span><?php else: ?><span class="badge bg-danger">0</span><?php endif; ?></td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="/admin/editProduct?id=<?= $h($p['id']) ?>" class="btn btn-warning btn-sm">Змінити</a>
                                    <a href="/admin/deleteProduct?id=<?= $h($p['id']) ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Видалити?')"><i class="bi bi-trash"></i></a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php if ($productPages > 1): ?>
            <nav class="mt-3"><ul class="pagination pagination-sm justify-content-center mb-0">
                <?php for ($i=1;$i<=$productPages;$i++): ?><li class="page-item <?= $i===$productPage?'active':'' ?>"><a class="page-link" href="?product_page=<?= $i ?>&order_page=<?= $orderPage ?>"><?= $i ?></a></li><?php endfor; ?>
            </ul></nav>
            <?php endif; ?>
        </div>

        <!-- Orders Panel -->
        <div class="admin-panel p-4" id="panel-orders">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background:var(--secondary);color:#e0e0e0;">
                        <tr>
                            <th class="ps-3" style="font-size:12px;text-transform:uppercase;">ID</th>
                            <th style="font-size:12px;text-transform:uppercase;">Товар</th>
                            <th style="font-size:12px;text-transform:uppercase;">Корист.</th>
                            <th style="font-size:12px;text-transform:uppercase;">К-сть</th>
                            <th style="font-size:12px;text-transform:uppercase;">Дата</th>
                            <th style="font-size:12px;text-transform:uppercase;">Статус</th>
                            <th style="font-size:12px;text-transform:uppercase;">Дії</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($orders as $o): ?>
                        <tr>
                            <td class="ps-3 text-muted small">#<?= $h($o['id']) ?></td>
                            <td class="small"><?= $h($o['product_id']) ?></td>
                            <td class="small"><?= $h($o['user_id']) ?></td>
                            <td><span class="badge bg-secondary"><?= $h($o['quantity']) ?></span></td>
                            <td class="small text-muted"><?= $h($o['order_date']) ?></td>
                            <td>
                                <form method="post" action="/admin/updateOrderStatus" class="d-inline-flex gap-1">
                                    <input type="hidden" name="csrf_token" value="<?= $h($_SESSION['csrf_token'] ?? '') ?>">
                                    <input type="hidden" name="order_id" value="<?= $h($o['id']) ?>">
                                    <select name="status" class="form-select form-select-sm" style="width:auto;font-size:12px;" onchange="this.form.submit()">
                                        <?php foreach (\models\Order::ALLOWED_STATUSES as $st): ?>
                                            <option value="<?= $h($st) ?>" <?= ($o['status']??'new')===$st?'selected':'' ?>><?= $h(ucfirst($st)) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </form>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="/admin/editOrder?id=<?= $h($o['id']) ?>" class="btn btn-warning btn-sm">Змінити</a>
                                    <a href="/admin/deleteOrder?id=<?= $h($o['id']) ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Видалити?')"><i class="bi bi-trash"></i></a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php if ($orderPages > 1): ?>
            <nav class="mt-3"><ul class="pagination pagination-sm justify-content-center mb-0">
                <?php for ($i=1;$i<=$orderPages;$i++): ?><li class="page-item <?= $i===$orderPage?'active':'' ?>"><a class="page-link" href="?product_page=<?= $productPage ?>&order_page=<?= $i ?>"><?= $i ?></a></li><?php endfor; ?>
            </ul></nav>
            <?php endif; ?>
        </div>

        <!-- Categories Panel -->
        <div class="admin-panel p-4" id="panel-categories">
            <div class="d-flex justify-content-end mb-3">
                <a href="/category/create" class="btn btn-sport btn-sm"><i class="bi bi-plus-circle me-1"></i> Додати категорію</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background:var(--secondary);color:#e0e0e0;">
                        <tr>
                            <th class="ps-3" style="font-size:12px;text-transform:uppercase;">ID</th>
                            <th style="font-size:12px;text-transform:uppercase;">Назва</th>
                            <th style="font-size:12px;text-transform:uppercase;">Дії</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($categories ?? [] as $cat): ?>
                        <tr>
                            <td class="ps-3 text-muted small"><?= $h($cat['id']) ?></td>
                            <td class="fw-600"><?= $h($cat['name']) ?></td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="/category/edit?id=<?= $h($cat['id']) ?>" class="btn btn-warning btn-sm">Змінити</a>
                                    <a href="/category/delete?id=<?= $h($cat['id']) ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Видалити?')"><i class="bi bi-trash"></i></a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Messages Panel -->
        <div class="admin-panel p-4" id="panel-messages">
            <?php if (empty($messages)): ?>
                <div class="text-center py-4"><i class="bi bi-envelope-open" style="font-size:3rem;color:var(--border);"></i><p class="text-muted mt-2">Повідомлень немає.</p></div>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background:var(--secondary);color:#e0e0e0;">
                        <tr>
                            <th class="ps-3" style="font-size:12px;text-transform:uppercase;">Ім'я</th>
                            <th style="font-size:12px;text-transform:uppercase;">Email</th>
                            <th style="font-size:12px;text-transform:uppercase;">Тема</th>
                            <th style="font-size:12px;text-transform:uppercase;">Повідомлення</th>
                            <th style="font-size:12px;text-transform:uppercase;">Дата</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($messages as $msg): ?>
                        <tr>
                            <td class="ps-3 fw-600"><?= $h($msg['name']) ?></td>
                            <td class="small"><?= $h($msg['email']) ?></td>
                            <td class="small"><?= $h($msg['subject']) ?></td>
                            <td class="small text-muted" style="max-width:200px;"><?= $h(mb_substr($msg['message'], 0, 80)) ?>...</td>
                            <td class="small text-muted"><?= $h($msg['created_at'] ?? '') ?></td>
                            <td><a href="/admin/deleteMessage?id=<?= $h($msg['id']) ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Видалити?')"><i class="bi bi-trash"></i></a></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
<script>
document.querySelectorAll('.admin-tab-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.admin-tab-btn').forEach(b => b.classList.remove('active'));
        document.querySelectorAll('.admin-panel').forEach(p => p.classList.remove('active'));
        btn.classList.add('active');
        document.getElementById('panel-' + btn.dataset.panel).classList.add('active');
    });
});

const salesData = <?= json_encode($dailySales ?? [], JSON_HEX_TAG) ?>;
const actData   = <?= json_encode($activityStats ?? [], JSON_HEX_TAG) ?>;

new Chart(document.getElementById('salesChart'), {
    type: 'line',
    data: {
        labels: salesData.map(d => d.day),
        datasets: [{ label: 'Замовлення', data: salesData.map(d => d.orders), borderColor: '#e65100', backgroundColor: 'rgba(230,81,0,.12)', fill: true, tension: .3, pointRadius: 4 }]
    },
    options: { responsive:true, plugins:{legend:{display:false}}, scales:{ y:{beginAtZero:true,ticks:{stepSize:1}} } }
});

const actLabels = { view:'Перегляди', search:'Пошук', add_to_cart:'Кошик', purchase:'Покупки', wishlist:'Обране', review:'Відгуки' };
const actColors = ['#e65100','#1565c0','#2e7d32','#f44336','#e91e63','#9c27b0'];
new Chart(document.getElementById('activityChart'), {
    type: 'doughnut',
    data: { labels: actData.map(d => actLabels[d.action_type]||d.action_type), datasets:[{ data: actData.map(d=>d.cnt), backgroundColor: actColors.slice(0,actData.length), borderWidth:2 }] },
    options: { responsive:true, plugins:{legend:{position:'bottom'}} }
});
</script>

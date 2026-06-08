<?php $h = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); ?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/main/index">Головна</a></li>
        <li class="breadcrumb-item active">Мої рекомендації</li>
    </ol>
</nav>

<!-- ═══ PAGE HEADER ═══ -->
<div class="d-flex align-items-center justify-content-between mb-4">
    <h4 class="fw-800 mb-0"><i class="bi bi-lightbulb me-2" style="color:var(--accent);"></i> Мої рекомендації</h4>
    <a href="/user/profile" class="btn btn-outline-secondary btn-sm"><i class="bi bi-person me-1"></i> Профіль</a>
</div>

<!-- ═══ ALGORITHM INFO ═══ -->
<div class="alert alert-analytics p-3 mb-4">
    <div class="d-flex align-items-start gap-2">
        <i class="bi bi-cpu" style="font-size:1.3rem;"></i>
        <div>
            <strong>Інтелектуальна система підбору</strong>
            <p class="mb-0 small mt-1">Система аналізує ваші дії — перегляди, покупки, кошик та обране — і формує персональні рекомендації. Кожна дія має свою вагу: покупка (5), кошик (3), обране (2), перегляд (1). Чим вищий % збігу — тим краще товар відповідає вашим інтересам.</p>
        </div>
    </div>
</div>

<!-- ═══ TABS ═══ -->
<div class="ap-tabs mb-0" id="recTabs">
    <div class="ap-tab active" data-tab="recs"><i class="bi bi-stars"></i> Рекомендації <?php if(!empty($recommendations)):?><span class="badge bg-primary ms-1" style="font-size:.6rem;"><?= count($recommendations) ?></span><?php endif;?></div>
    <div class="ap-tab" data-tab="interests"><i class="bi bi-bar-chart"></i> Профіль інтересів</div>
    <div class="ap-tab" data-tab="recent"><i class="bi bi-clock-history"></i> Нещодавно переглянуті</div>
    <div class="ap-tab" data-tab="how"><i class="bi bi-cpu"></i> Як це працює</div>
</div>

<!-- ═══ TAB: RECOMMENDATIONS ═══ -->
<div class="ap-tab-content active" id="tab-recs">
    <!-- Summary stats -->
    <?php if (!empty($summary) && (int)($summary['total_actions'] ?? 0) > 0): ?>
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-icon" style="background:var(--primary-surface);color:var(--primary);"><i class="bi bi-eye"></i></div>
                <div><div class="stat-value"><?= (int)($summary['unique_views'] ?? 0) ?></div><div class="stat-label">Переглянуто</div></div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-icon" style="background:rgba(46,125,50,.1);color:var(--success);"><i class="bi bi-bag-check"></i></div>
                <div><div class="stat-value"><?= (int)($summary['unique_purchases'] ?? 0) ?></div><div class="stat-label">Куплено</div></div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-icon" style="background:rgba(249,168,37,.1);color:var(--warning);"><i class="bi bi-search"></i></div>
                <div><div class="stat-value"><?= (int)($summary['unique_searches'] ?? 0) ?></div><div class="stat-label">Пошуків</div></div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-icon" style="background:rgba(198,40,40,.1);color:var(--danger);"><i class="bi bi-heart"></i></div>
                <div><div class="stat-value"><?= (int)($summary['wishlisted'] ?? 0) ?></div><div class="stat-label">В обраному</div></div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Recommendation cards -->
    <?php if (empty($recommendations)): ?>
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="bi bi-emoji-smile display-1" style="color:var(--border);"></i>
            <h5 class="mt-3 fw-700">Поки недостатньо даних</h5>
            <p class="text-muted">Перегляньте кілька товарів, додайте їх у кошик або обране — і система підбере персональні рекомендації.</p>
            <a href="/main/index" class="btn btn-sport"><i class="bi bi-grid me-1"></i> Перейти до каталогу</a>
        </div>
    </div>
    <?php else: ?>
    <div class="row g-3">
        <?php foreach ($recommendations as $rec): ?>
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card product-card h-100">
                <div class="position-relative overflow-hidden">
                    <img src="<?= $h($rec['image']) ?>" class="card-img-top" alt="<?= $h($rec['name']) ?>">
                    <span class="match-badge"><?= (int)$rec['score'] ?>% збіг</span>
                </div>
                <div class="card-body p-3 d-flex flex-column">
                    <div class="product-brand mb-1"><?= $h($rec['brand'] ?? '') ?><?php if (!empty($rec['category_name'])): ?> · <?= $h($rec['category_name']) ?><?php endif; ?></div>
                    <div class="product-name mb-2"><?= $h($rec['name']) ?></div>
                    <div class="product-price mb-2"><?= $h($rec['price']) ?> <small>UAH</small></div>
                    <div class="reason-box mb-2">
                        <i class="bi bi-robot me-1"></i> <?= $h($rec['reason'] ?? '') ?>
                    </div>
                    <a href="/product/details?id=<?= (int)$rec['id'] ?>" class="btn btn-sport btn-sm w-100 mt-auto"><i class="bi bi-eye me-1"></i> Переглянути</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<!-- ═══ TAB: INTERESTS PROFILE ═══ -->
<div class="ap-tab-content" id="tab-interests">
    <?php if (!empty($interests)): ?>
    <div class="row g-4">
        <div class="col-md-7">
            <div class="card h-100">
                <div class="card-header dark"><i class="bi bi-bar-chart"></i> Активність по категоріях</div>
                <div class="card-body p-4"><canvas id="interestsChart" height="280"></canvas></div>
            </div>
        </div>
        <div class="col-md-5">
            <div class="card h-100">
                <div class="card-header dark"><i class="bi bi-table"></i> Деталі по категоріях</div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0">
                        <thead><tr><th class="ps-3">Категорія</th><th class="text-center">Перегляди</th><th class="text-center">Кошик</th><th class="text-center">Покупки</th><th class="text-center">Обране</th></tr></thead>
                        <tbody>
                        <?php foreach ($interests as $int): ?>
                        <tr>
                            <td class="ps-3 fw-600"><?= $h($int['category_name']) ?></td>
                            <td class="text-center"><?= (int)$int['views'] ?></td>
                            <td class="text-center"><?= (int)$int['cart_adds'] ?></td>
                            <td class="text-center"><?= (int)$int['purchases'] ?></td>
                            <td class="text-center"><?= (int)$int['wishlisted'] ?></td>
                        </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="card-body pt-2 pb-3">
                    <small class="text-muted"><i class="bi bi-info-circle me-1"></i>Ваги: перегляд = 1, кошик = 3, покупка = 5, обране = 2</small>
                </div>
            </div>
        </div>
    </div>
    <?php else: ?>
    <div class="text-center py-5 text-muted">
        <i class="bi bi-bar-chart display-1"></i>
        <p class="mt-3">Немає даних про інтереси. Почніть переглядати товари!</p>
    </div>
    <?php endif; ?>
</div>

<!-- ═══ TAB: RECENTLY VIEWED ═══ -->
<div class="ap-tab-content" id="tab-recent">
    <?php if (!empty($recentlyViewed)): ?>
    <div class="row g-3">
        <?php foreach ($recentlyViewed as $rv): ?>
        <div class="col-6 col-md-4 col-lg-2">
            <div class="card product-card h-100">
                <div class="overflow-hidden"><img src="<?= $h($rv['image']) ?>" class="card-img-top" alt="<?= $h($rv['name']) ?>" style="height:130px;"></div>
                <div class="card-body p-2">
                    <div class="product-name small mb-1"><?= $h($rv['name']) ?></div>
                    <div class="product-price" style="font-size:.9rem;"><?= $h($rv['price']) ?> <small>UAH</small></div>
                    <a href="/product/details?id=<?= (int)$rv['id'] ?>" class="btn btn-sport btn-sm w-100 mt-1">Деталі</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="text-center py-5 text-muted">
        <i class="bi bi-clock-history display-1"></i>
        <p class="mt-3">Ви ще не переглядали товари.</p>
        <a href="/main/index" class="btn btn-sport btn-sm">Перейти до каталогу</a>
    </div>
    <?php endif; ?>
</div>

<!-- ═══ TAB: HOW IT WORKS ═══ -->
<div class="ap-tab-content" id="tab-how">
    <div class="card">
        <div class="card-body p-4">
            <h5 class="fw-800 mb-3"><i class="bi bi-cpu me-2" style="color:var(--primary);"></i> Як працює інтелектуальна система рекомендацій?</h5>
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="d-flex gap-3 mb-3">
                        <div style="width:40px;height:40px;background:var(--primary-surface);color:var(--primary);border-radius:var(--radius);display:flex;align-items:center;justify-content:center;font-weight:800;flex-shrink:0;">1</div>
                        <div><strong>Збір даних</strong><p class="small text-muted mb-0">Система фіксує всі ваші дії: перегляди товарів, пошукові запити, додавання в кошик, покупки, додавання в обране та відгуки.</p></div>
                    </div>
                    <div class="d-flex gap-3 mb-3">
                        <div style="width:40px;height:40px;background:var(--primary-surface);color:var(--primary);border-radius:var(--radius);display:flex;align-items:center;justify-content:center;font-weight:800;flex-shrink:0;">2</div>
                        <div><strong>Зважування дій</strong><p class="small text-muted mb-0">Кожна дія отримує вагу: перегляд (1), обране (2), кошик (3), покупка (5). Це формує ваш профіль інтересів по категоріях.</p></div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-flex gap-3 mb-3">
                        <div style="width:40px;height:40px;background:var(--primary-surface);color:var(--primary);border-radius:var(--radius);display:flex;align-items:center;justify-content:center;font-weight:800;flex-shrink:0;">3</div>
                        <div><strong>Підбір товарів</strong><p class="small text-muted mb-0">Товари з ваших улюблених категорій, які ви ще не переглядали, ранжуються за вагою категорії та популярністю серед покупців.</p></div>
                    </div>
                    <div class="d-flex gap-3 mb-3">
                        <div style="width:40px;height:40px;background:var(--primary-surface);color:var(--primary);border-radius:var(--radius);display:flex;align-items:center;justify-content:center;font-weight:800;flex-shrink:0;">4</div>
                        <div><strong>Пояснення</strong><p class="small text-muted mb-0">Для кожного товару відображається причина рекомендації та відсоток збігу з вашими інтересами (Explainable AI).</p></div>
                    </div>
                </div>
            </div>
            <hr style="border-color:var(--border);">
            <div class="d-flex flex-wrap gap-3">
                <div class="d-flex align-items-center gap-2"><span class="badge" style="background:var(--primary-surface);color:var(--primary);">Перегляд = 1</span></div>
                <div class="d-flex align-items-center gap-2"><span class="badge" style="background:var(--accent-surface);color:var(--accent);">Обране = 2</span></div>
                <div class="d-flex align-items-center gap-2"><span class="badge" style="background:rgba(255,152,0,.1);color:#e65100;">Кошик = 3</span></div>
                <div class="d-flex align-items-center gap-2"><span class="badge" style="background:rgba(46,125,50,.1);color:var(--success);">Покупка = 5</span></div>
            </div>
        </div>
    </div>
</div>

<!-- ═══ SCRIPTS ═══ -->
<?php if (!empty($interests)): ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
<script>
const interests = <?= json_encode($interests, JSON_HEX_TAG | JSON_UNESCAPED_UNICODE) ?>;
new Chart(document.getElementById('interestsChart'), {
    type: 'bar',
    data: {
        labels: interests.map(i => i.category_name),
        datasets: [
            {label: 'Перегляди (×1)', data: interests.map(i => parseInt(i.views)), backgroundColor: '#42a5f5'},
            {label: 'Кошик (×3)', data: interests.map(i => parseInt(i.cart_adds)), backgroundColor: '#ff9800'},
            {label: 'Покупки (×5)', data: interests.map(i => parseInt(i.purchases)), backgroundColor: '#4caf50'},
            {label: 'Обране (×2)', data: interests.map(i => parseInt(i.wishlisted)), backgroundColor: '#e91e63'},
        ]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom', labels: { padding: 12, usePointStyle: true, pointStyle: 'circle' } } },
        scales: { x: { stacked: true }, y: { stacked: true, beginAtZero: true, ticks: { stepSize: 1 } } }
    }
});
</script>
<?php endif; ?>

<script>
(function() {
    const tabs = document.querySelectorAll('#recTabs .ap-tab');
    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            tabs.forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.ap-tab-content').forEach(c => c.classList.remove('active'));
            tab.classList.add('active');
            document.getElementById('tab-' + tab.dataset.tab)?.classList.add('active');
        });
    });
})();
</script>

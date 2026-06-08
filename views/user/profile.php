<?php $h = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); ?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/main/index">Головна</a></li>
        <li class="breadcrumb-item active">Профіль</li>
    </ol>
</nav>

<div class="row g-4">
    <!-- ═══ PROFILE CARD ═══ -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body p-4 text-center">
                <div style="width:80px;height:80px;background:linear-gradient(135deg,var(--primary-light),var(--primary));color:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:2rem;font-weight:800;margin:0 auto 1rem;">
                    <?= mb_strtoupper(mb_substr($user['firstname'] ?? 'U', 0, 1)) ?>
                </div>
                <h4 class="fw-800 mb-1"><?= $h($user['firstname'] ?? '') ?> <?= $h($user['lastname'] ?? '') ?></h4>
                <p class="text-muted small mb-2"><?= $h($user['login'] ?? '') ?></p>
                <span class="badge <?= ($user['role'] ?? 0) == 1 ? 'bg-danger' : '' ?> mb-3" style="<?= ($user['role'] ?? 0) != 1 ? 'background:var(--primary-surface);color:var(--primary);' : '' ?>">
                    <?= ($user['role'] ?? 0) == 1 ? 'Адміністратор' : 'Користувач' ?>
                </span>

                <!-- Stats Grid -->
                <?php if (!empty($summary) && (int)($summary['total_actions'] ?? 0) > 0): ?>
                <div class="row g-2 mt-2 mb-3">
                    <div class="col-6">
                        <div class="stat-card justify-content-center flex-column" style="padding:.75rem;">
                            <div class="stat-value" style="font-size:1.5rem;color:var(--primary);"><?= (int)($summary['unique_views'] ?? 0) ?></div>
                            <div class="stat-label">Переглядів</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="stat-card justify-content-center flex-column" style="padding:.75rem;">
                            <div class="stat-value" style="font-size:1.5rem;color:var(--success);"><?= (int)($summary['unique_purchases'] ?? 0) ?></div>
                            <div class="stat-label">Покупок</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="stat-card justify-content-center flex-column" style="padding:.75rem;">
                            <div class="stat-value" style="font-size:1.5rem;color:var(--warning);"><?= (int)($summary['unique_searches'] ?? 0) ?></div>
                            <div class="stat-label">Запитів</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="stat-card justify-content-center flex-column" style="padding:.75rem;">
                            <div class="stat-value" style="font-size:1.5rem;color:var(--danger);"><?= (int)($summary['wishlisted'] ?? 0) ?></div>
                            <div class="stat-label">В обраному</div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <div class="d-grid gap-2">
                    <a href="/recommendation/index" class="btn btn-sport"><i class="bi bi-lightbulb me-1"></i> Мої рекомендації</a>
                    <a href="/wishlist/index" class="btn btn-outline-danger btn-sm"><i class="bi bi-heart me-1"></i> Обране</a>
                    <a href="/order/history" class="btn btn-outline-secondary btn-sm"><i class="bi bi-clock-history me-1"></i> Історія замовлень</a>
                    <a href="/user/logout" class="btn btn-outline-dark btn-sm"><i class="bi bi-box-arrow-right me-1"></i> Вийти</a>
                </div>
            </div>
        </div>
    </div>

    <!-- ═══ INTERESTS ═══ -->
    <div class="col-lg-8">
        <?php if (!empty($interests)): ?>
        <div class="card mb-4">
            <div class="card-header dark"><i class="bi bi-bar-chart"></i> Ваш профіль інтересів</div>
            <div class="card-body p-4">
                <canvas id="profileInterestsChart" height="200"></canvas>
                <hr style="border-color:var(--border);">
                <div class="row g-2">
                    <?php
                    $totalAct = array_sum(array_column($interests, 'total_actions'));
                    foreach ($interests as $int):
                        $pct = $totalAct > 0 ? round((int)$int['total_actions'] / $totalAct * 100) : 0;
                    ?>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <span class="fw-600 small"><?= $h($int['category_name']) ?></span>
                            <span class="badge" style="background:var(--primary-surface);color:var(--primary);font-size:.7rem;"><?= $pct ?>%</span>
                        </div>
                        <div class="progress mb-2" style="height:6px;">
                            <div class="progress-bar" style="width:<?= $pct ?>%;background:var(--primary);"></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Algorithm info -->
        <div class="alert alert-analytics p-3">
            <div class="d-flex align-items-start gap-2">
                <i class="bi bi-cpu" style="font-size:1.2rem;"></i>
                <div>
                    <strong style="font-size:.9rem;">Як формуються ваші інтереси?</strong>
                    <p class="mb-0 small mt-1">Інтелектуальна система аналізує ваші дії: перегляди (вага 1), додавання в кошик (3), покупки (5), обране (2) та відгуки (2). На основі цих даних формується ваш унікальний профіль інтересів, який використовується для персональних рекомендацій.</p>
                </div>
            </div>
        </div>
        <?php else: ?>
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="bi bi-graph-up display-1" style="color:var(--border);"></i>
                <h5 class="mt-3 fw-700">Поки немає даних про інтереси</h5>
                <p class="text-muted">Перегляньте товари, додайте їх в кошик або обране — і система почне формувати ваш профіль інтересів.</p>
                <a href="/main/index" class="btn btn-sport"><i class="bi bi-grid me-1"></i> Перейти до каталогу</a>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php if (!empty($interests)): ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
<script>
const interests = <?= json_encode($interests, JSON_HEX_TAG | JSON_UNESCAPED_UNICODE) ?>;
const colors = ['#0d47a1','#e91e63','#2e7d32','#ff6d00','#7b1fa2','#00838f','#795548','#546e7a'];
new Chart(document.getElementById('profileInterestsChart'), {
    type: 'doughnut',
    data: {
        labels: interests.map(i => i.category_name),
        datasets: [{ data: interests.map(i => parseInt(i.total_actions)), backgroundColor: colors.slice(0, interests.length), borderWidth: 3, borderColor: '#fff' }]
    },
    options: { responsive: true, plugins: { legend: { position: 'bottom', labels: { padding: 16, usePointStyle: true, pointStyle: 'circle' } } } }
});
</script>
<?php endif; ?>

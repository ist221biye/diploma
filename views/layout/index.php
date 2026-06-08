<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoParts — Інтернет-магазин автозапчастин</title>
    <!-- Google Analytics -->
    <?php if (defined('GA_MEASUREMENT_ID') && GA_MEASUREMENT_ID !== 'G-XXXXXXXXXX'): ?>
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?= htmlspecialchars(GA_MEASUREMENT_ID, ENT_QUOTES, 'UTF-8') ?>"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', '<?= htmlspecialchars(GA_MEASUREMENT_ID, ENT_QUOTES, 'UTF-8') ?>', { 'debug_mode': true });
    </script>
    <?php else: ?>
    <script>function gtag(){}</script>
    <?php endif; ?>
    <!-- Fonts & CSS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="/public/css/style.css" rel="stylesheet">
</head>
<body>

<!-- ═══ NAVBAR ═══ -->
<nav class="navbar navbar-expand-lg fixed-top ap-navbar">
    <div class="container">
        <a class="navbar-brand" href="/main/index">
            <i class="bi bi-car-front-fill"></i> AutoParts
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="/main/index"><i class="bi bi-house"></i> Головна</a></li>
                <li class="nav-item"><a class="nav-link" href="/category/index"><i class="bi bi-grid-3x3-gap"></i> Каталог</a></li>
                <li class="nav-item"><a class="nav-link" href="/page/about"><i class="bi bi-info-circle"></i> Про нас</a></li>
                <li class="nav-item"><a class="nav-link" href="/page/contact"><i class="bi bi-telephone"></i> Контакти</a></li>
            </ul>
            <ul class="navbar-nav">
                <?php if (isset($_SESSION['user'])): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="/wishlist/index">
                            <i class="bi bi-heart"></i> Обране
                            <?php $wishCount = \models\Wishlist::count((int)$_SESSION['user']['id']); if ($wishCount > 0): ?>
                                <span class="badge bg-danger nav-badge"><?= (int)$wishCount ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/cart/view">
                            <i class="bi bi-cart3"></i> Кошик
                            <?php $cartCount = \models\Cart::count(); if ($cartCount > 0): ?>
                                <span class="badge bg-warning text-dark nav-badge"><?= (int)$cartCount ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="/recommendation/index"><i class="bi bi-lightbulb"></i> Рекомендації</a></li>
                    <li class="nav-item"><a class="nav-link" href="/user/profile"><i class="bi bi-person-circle"></i> <?= htmlspecialchars($_SESSION['user']['firstname'] ?? 'Профіль', ENT_QUOTES, 'UTF-8') ?></a></li>
                    <?php if ($_SESSION['user']['role'] == '1'): ?>
                        <li class="nav-item"><a class="nav-link" href="/admin/dashboard"><i class="bi bi-speedometer2"></i> Адмін</a></li>
                    <?php endif; ?>
                    <li class="nav-item"><a class="nav-link" href="/user/logout"><i class="bi bi-box-arrow-right"></i></a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="/user/login"><i class="bi bi-box-arrow-in-right"></i> Вхід</a></li>
                    <li class="nav-item"><a class="nav-link btn btn-accent btn-sm ms-2 px-3" href="/user/register"><i class="bi bi-person-plus"></i> Реєстрація</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- ═══ MAIN CONTENT ═══ -->
<main class="container py-4 fade-in">
    <?= $Content ?>
</main>

<!-- ═══ FOOTER ═══ -->
<footer class="ap-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="footer-brand mb-2"><i class="bi bi-car-front-fill"></i> AutoParts</div>
                <p style="font-size:.85rem;">Інтернет-магазин автомобільних запчастин з інтелектуальною системою рекомендацій. Ми аналізуємо ваші вподобання, щоб пропонувати найкращі товари.</p>
            </div>
            <div class="col-6 col-lg-2">
                <h6>Магазин</h6>
                <div class="d-flex flex-column gap-1">
                    <a href="/main/index">Каталог</a>
                    <a href="/category/index">Категорії</a>
                    <a href="/page/about">Про нас</a>
                    <a href="/page/contact">Контакти</a>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <h6>Покупцю</h6>
                <div class="d-flex flex-column gap-1">
                    <a href="/user/profile">Мій профіль</a>
                    <a href="/order/history">Мої замовлення</a>
                    <a href="/wishlist/index">Обране</a>
                    <a href="/recommendation/index">Рекомендації</a>
                </div>
            </div>
            <div class="col-lg-4">
                <h6>Інтелектуальна система</h6>
                <p style="font-size:.825rem;">Система відстежує ваші перегляди, покупки та інтереси для формування персональних рекомендацій на основі зваженого алгоритму. Кожна дія впливає на ваш профіль.</p>
                <div class="d-flex gap-2 flex-wrap">
                    <span class="badge bg-light text-dark" style="font-size:.7rem;"><i class="bi bi-eye me-1"></i>Перегляди</span>
                    <span class="badge bg-light text-dark" style="font-size:.7rem;"><i class="bi bi-cart me-1"></i>Кошик</span>
                    <span class="badge bg-light text-dark" style="font-size:.7rem;"><i class="bi bi-bag-check me-1"></i>Покупки</span>
                    <span class="badge bg-light text-dark" style="font-size:.7rem;"><i class="bi bi-heart me-1"></i>Обране</span>
                    <span class="badge bg-light text-dark" style="font-size:.7rem;"><i class="bi bi-star me-1"></i>Відгуки</span>
                </div>
            </div>
        </div>
        <div class="footer-bottom text-center">
            &copy; <?= date('Y') ?> AutoParts — Інтернет-магазин автозапчастин з інтелектуальною системою дій користувача. Усі права захищено.
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="/public/js/analytics-events.js"></script>
</body>
</html>

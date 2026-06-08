<?php $h = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); ?>
<div class="row justify-content-center py-4">
    <div class="col-md-6 col-lg-5">
        <div class="auth-card">
            <div class="auth-header">
                <div class="auth-icon"><i class="bi bi-person-plus-fill"></i></div>
                <h3>Створити акаунт</h3>
                <p>Швидка реєстрація для покупок в AutoParts</p>
            </div>
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger mb-3">
                    <ul class="mb-0"><?php foreach ($errors as $error): ?><li><?= $h($error) ?></li><?php endforeach; ?></ul>
                </div>
            <?php endif; ?>
            <form method="post" action="/user/register" class="needs-validation" novalidate>
                <input type="hidden" name="csrf_token" value="<?= $h($_SESSION['csrf_token'] ?? '') ?>">
                <div class="mb-3">
                    <label for="login" class="form-label">Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" class="form-control" id="login" name="login" placeholder="your@email.com" required>
                    </div>
                    <div class="invalid-feedback">Введіть коректний email.</div>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Пароль</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Мін. 8 символів" required minlength="8">
                    </div>
                    <div class="invalid-feedback">Пароль мін. 8 символів.</div>
                </div>
                <div class="row mb-3">
                    <div class="col">
                        <label for="firstname" class="form-label">Ім’я</label>
                        <input type="text" class="form-control" id="firstname" name="firstname" placeholder="Іван" required>
                        <div class="invalid-feedback">Ім’я обов’язкове.</div>
                    </div>
                    <div class="col">
                        <label for="lastname" class="form-label">Прізвище</label>
                        <input type="text" class="form-control" id="lastname" name="lastname" placeholder="Петренко" required>
                        <div class="invalid-feedback">Прізвище обов’язкове.</div>
                    </div>
                </div>
                <button type="submit" class="btn btn-sport w-100 py-2"><i class="bi bi-person-check me-2"></i>Зареєструватись</button>
            </form>
            <p class="text-center mt-4 mb-0" style="font-size:14px;">Вже є акаунт? <a href="/user/login" class="fw-600">Увійдіть</a></p>
        </div>
    </div>
</div>

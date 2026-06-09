<?php $h = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); ?>
<div class="row justify-content-center py-4">
    <div class="col-md-5 col-lg-4">
        <div class="auth-card">
            <div class="auth-header">
                <div class="auth-icon"><i class="bi bi-person-fill"></i></div>
                <h3>Вхід до акаунту</h3>
                <p>Авторизуйтесь, щоб продовжити покупки</p>
            </div>
            <?php if (isset($error)): ?>
                <div class="alert alert-danger mb-3"><i class="bi bi-exclamation-circle me-2"></i><?= $h($error) ?></div>
            <?php endif; ?>
            <form method="post" action="/user/login" class="needs-validation" novalidate>
                <input type="hidden" name="csrf_token" value="<?= $h($_SESSION['csrf_token'] ?? '') ?>">
                <div class="mb-3">
                    <label for="login" class="form-label">Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" class="form-control" id="login" name="login" placeholder="your@email.com" required>
                    </div>
                    <div class="invalid-feedback">Введіть коректний email.</div>
                </div>
                <div class="mb-4">
                    <label for="password" class="form-label">Пароль</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Мін. 8 символів" required minlength="8">
                    </div>
                    <div class="invalid-feedback">Пароль мін. 8 символів.</div>
                </div>
                <button type="submit" class="btn btn-sport w-100 py-2"><i class="bi bi-box-arrow-in-right me-2"></i>Увійти</button>
            </form>
            <p class="text-center mt-4 mb-0" style="font-size:14px;">Немаєте акаунту? <a href="/user/register" class="fw-600">Зареєструйтесь</a></p>
        </div>
    </div>
</div>

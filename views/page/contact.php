<?php $h = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); ?>
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card shadow">
            <div class="card-header bg-dark text-white"><i class="bi bi-chat-dots"></i> Contact Us</div>
            <div class="card-body">
                <?php if (!empty($success)): ?>
                    <div class="alert alert-success"><i class="bi bi-check-circle"></i> <?= $h($success) ?></div>
                <?php endif; ?>
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger"><ul class="mb-0">
                        <?php foreach ($errors as $e): ?><li><?= $h($e) ?></li><?php endforeach; ?>
                    </ul></div>
                <?php endif; ?>
                <form method="post" action="/page/contact" class="needs-validation" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= $h($_SESSION['csrf_token'] ?? '') ?>">

                    <div class="mb-3">
                        <label for="name" class="form-label">Your Name</label>
                        <input type="text" class="form-control" id="name" name="name"
                               value="<?= $h($_POST['name'] ?? '') ?>" required minlength="2">
                        <div class="invalid-feedback">Please enter your name (min 2 chars).</div>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email"
                               value="<?= $h($_POST['email'] ?? '') ?>" required>
                        <div class="invalid-feedback">Enter a valid email address.</div>
                    </div>

                    <div class="mb-3">
                        <label for="subject" class="form-label">Subject</label>
                        <input type="text" class="form-control" id="subject" name="subject"
                               value="<?= $h($_POST['subject'] ?? '') ?>">
                    </div>

                    <div class="mb-3">
                        <label for="message" class="form-label">Message</label>
                        <textarea class="form-control" id="message" name="message" rows="5" required minlength="10"><?= $h($_POST['message'] ?? '') ?></textarea>
                        <div class="invalid-feedback">Message must be at least 10 characters.</div>
                    </div>

                    <button type="submit" class="btn btn-sport"><i class="bi bi-send"></i> Send Message</button>
                </form>
            </div>
        </div>
    </div>
</div>

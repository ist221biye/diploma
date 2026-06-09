<div class="text-center py-5">
    <div style="width:100px;height:100px;border-radius:50%;background:rgba(198,40,40,.1);display:flex;align-items:center;justify-content:center;margin:0 auto 1.5rem;">
        <i class="bi bi-exclamation-triangle" style="font-size:2.5rem;color:var(--danger);"></i>
    </div>
    <h1 class="display-4 fw-800" style="color:var(--danger);"><?= intval($statusCode) ?></h1>
    <p class="lead text-muted">Упс, щось пішло не так.</p>
    <a href="/main/index" class="btn btn-sport mt-3"><i class="bi bi-house me-1"></i> На головну</a>
</div>

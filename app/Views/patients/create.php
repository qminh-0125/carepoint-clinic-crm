<section class="panel">
    <div class="panel-header">
        <div>
            <p class="page-kicker">Hồ sơ bệnh nhân</p>
            <h1>Thêm bệnh nhân</h1>
            <p class="page-desc">Nhập thông tin liên hệ và trạng thái chăm sóc ban đầu.</p>
        </div>
    </div>
    <?php if (!empty($errors['general'])): ?><div class="flash error"><?= e($errors['general']) ?></div><?php endif; ?>
    <form method="post" action="/patients/store">
        <?= csrf_field() ?>
        <?php require APP_ROOT . '/app/Views/patients/form.php'; ?>
        <div class="actions">
            <button class="button" type="submit">Lưu</button>
            <a class="button secondary" href="/patients">Quay lại</a>
        </div>
    </form>
</section>

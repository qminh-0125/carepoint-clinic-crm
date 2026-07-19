<section class="panel">
    <div class="panel-header">
        <div>
            <p class="page-kicker">Cập nhật hồ sơ</p>
            <h1>Sửa bệnh nhân</h1>
            <p class="page-desc">Điều chỉnh thông tin liên hệ, ghi chú và trạng thái chăm sóc.</p>
        </div>
    </div>
    <?php if (!empty($errors['general'])): ?><div class="flash error"><?= e($errors['general']) ?></div><?php endif; ?>
    <form method="post" action="/patients/update">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= e($patient['id'] ?? '') ?>">
        <?php require APP_ROOT . '/app/Views/patients/form.php'; ?>
        <div class="actions">
            <button class="button" type="submit">Cập nhật</button>
            <a class="button secondary" href="/patients">Quay lại</a>
        </div>
    </form>
</section>

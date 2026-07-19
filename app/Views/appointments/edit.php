<section class="panel">
    <div class="panel-header">
        <div>
            <p class="page-kicker">Cập nhật lịch khám</p>
            <h1>Sửa lịch hẹn</h1>
            <p class="page-desc">Cập nhật thời gian, chuyên khoa và trạng thái lịch hẹn.</p>
        </div>
    </div>
    <?php if (!empty($errors['general'])): ?><div class="flash error"><?= e($errors['general']) ?></div><?php endif; ?>
    <form method="post" action="/appointments/update">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= e($appointment['id'] ?? '') ?>">
        <?php require APP_ROOT . '/app/Views/appointments/form.php'; ?>
        <div class="actions">
            <button class="button" type="submit">Cập nhật</button>
            <a class="button secondary" href="/appointments">Quay lại</a>
        </div>
    </form>
</section>

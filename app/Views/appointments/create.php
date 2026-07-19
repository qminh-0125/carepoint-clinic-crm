<section class="panel">
    <div class="panel-header">
        <div>
            <p class="page-kicker">Lịch khám</p>
            <h1>Thêm lịch hẹn</h1>
            <p class="page-desc">Tạo lịch khám mới và gắn với bệnh nhân theo email nếu đã có hồ sơ.</p>
        </div>
    </div>
    <?php if (!empty($errors['general'])): ?><div class="flash error"><?= e($errors['general']) ?></div><?php endif; ?>
    <form method="post" action="/appointments/store">
        <?= csrf_field() ?>
        <?php require APP_ROOT . '/app/Views/appointments/form.php'; ?>
        <div class="actions">
            <button class="button" type="submit">Lưu</button>
            <a class="button secondary" href="/appointments">Quay lại</a>
        </div>
    </form>
</section>

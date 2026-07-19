<?php partial('flash'); ?>
<section class="login-wrap">
    <div class="login-info">
        <div>
            <p class="page-kicker" style="color: rgba(255,255,255,.78);">CarePoint Clinic</p>
            <h1>Đăng nhập hệ thống</h1>
            <p>Nhân viên phòng khám dùng tài khoản được cấp để quản lý bệnh nhân và lịch hẹn.</p>
        </div>
        <p style="margin: 24px 0 0;">Theo dõi công việc trong ngày, cập nhật hồ sơ và xác nhận lịch hẹn từ một màn hình quản trị.</p>
    </div>
    <div class="login-form">
        <h2>Thông tin đăng nhập</h2>
        <?php if (!empty($errors['general'])): ?>
            <div class="flash error" style="margin-top: 14px;"><?= e($errors['general']) ?></div>
        <?php endif; ?>
        <form method="post" action="/login">
            <?= csrf_field() ?>
            <div style="margin-top: 16px;">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="<?= e(old('email')) ?>" autocomplete="email">
                <?php if (!empty($errors['email'])): ?><div class="field-error"><?= e($errors['email']) ?></div><?php endif; ?>
            </div>
            <div style="margin-top: 14px;">
                <label for="password">Mật khẩu</label>
                <input id="password" name="password" type="password" autocomplete="current-password">
                <?php if (!empty($errors['password'])): ?><div class="field-error"><?= e($errors['password']) ?></div><?php endif; ?>
            </div>
            <label style="margin-top: 14px; font-weight: 400;">
                <input type="checkbox" name="remember" value="1" style="width: auto; min-height: auto;"> Ghi nhớ đăng nhập
            </label>
            <div class="actions">
                <button class="button" type="submit">Đăng nhập</button>
            </div>
        </form>
    </div>
</section>

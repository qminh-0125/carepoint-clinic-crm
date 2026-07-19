<?php partial('flash'); ?>
<section class="public-wrap">
    <div class="info-panel">
        <p class="page-kicker" style="color: rgba(255,255,255,.78);">CarePoint Clinic</p>
        <h1>Đăng ký tư vấn khám</h1>
        <p>Để lại thông tin liên hệ và nhu cầu khám. Nhân viên phòng khám sẽ liên hệ lại để tư vấn thời gian phù hợp.</p>
        <div class="visit-card">
            <div>
                <span>Khung tư vấn</span>
                <strong>08:00 - 17:30</strong>
            </div>
            <div>
                <span>Chuyên khoa</span>
                <strong>Tổng quát, nha khoa, da liễu</strong>
            </div>
            <div>
                <span>Liên hệ</span>
                <strong>carepoint@example.com</strong>
            </div>
        </div>
    </div>
    <div class="panel">
        <div class="panel-header">
            <div>
                <p class="page-kicker">Thông tin bệnh nhân</p>
                <h2>Nhập thông tin tư vấn</h2>
            </div>
        </div>
        <?php if (!empty($errors['general'])): ?>
            <div class="flash error"><?= e($errors['general']) ?></div>
        <?php endif; ?>
        <form method="post" action="/public-patients">
            <?= csrf_field() ?>
            <div class="hidden-field">
                <label for="website">Website</label>
                <input id="website" name="website" value="">
            </div>
            <div class="form-grid">
                <div>
                    <label for="full_name">Họ tên</label>
                    <input id="full_name" name="full_name" value="<?= e(old('full_name')) ?>">
                    <?php if (!empty($errors['full_name'])): ?><div class="field-error"><?= e($errors['full_name']) ?></div><?php endif; ?>
                </div>
                <div>
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="<?= e(old('email')) ?>">
                    <?php if (!empty($errors['email'])): ?><div class="field-error"><?= e($errors['email']) ?></div><?php endif; ?>
                </div>
                <div>
                    <label for="phone">Số điện thoại</label>
                    <input id="phone" name="phone" value="<?= e(old('phone')) ?>">
                    <?php if (!empty($errors['phone'])): ?><div class="field-error"><?= e($errors['phone']) ?></div><?php endif; ?>
                </div>
                <div>
                    <label for="date_of_birth">Ngày sinh</label>
                    <input id="date_of_birth" name="date_of_birth" type="date" value="<?= e(old('date_of_birth')) ?>">
                    <?php if (!empty($errors['date_of_birth'])): ?><div class="field-error"><?= e($errors['date_of_birth']) ?></div><?php endif; ?>
                </div>
                <div class="form-wide">
                    <label for="note">Nhu cầu khám</label>
                    <textarea id="note" name="note"><?= e(old('note')) ?></textarea>
                    <?php if (!empty($errors['note'])): ?><div class="field-error"><?= e($errors['note']) ?></div><?php endif; ?>
                </div>
            </div>
            <div class="actions">
                <button class="button" type="submit">Gửi thông tin</button>
            </div>
        </form>
    </div>
</section>

<?php $lockFields = !empty($statusOnly); ?>
<div class="form-grid">
    <div>
        <label for="full_name">Họ tên</label>
        <input id="full_name" name="full_name" value="<?= e(old('full_name')) ?>" <?= $lockFields ? 'readonly' : '' ?>>
        <?php if (!empty($errors['full_name'])): ?><div class="field-error"><?= e($errors['full_name']) ?></div><?php endif; ?>
    </div>
    <div>
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="<?= e(old('email')) ?>" <?= $lockFields ? 'readonly' : '' ?>>
        <?php if (!empty($errors['email'])): ?><div class="field-error"><?= e($errors['email']) ?></div><?php endif; ?>
    </div>
    <div>
        <label for="phone">Số điện thoại</label>
        <input id="phone" name="phone" value="<?= e(old('phone')) ?>" <?= $lockFields ? 'readonly' : '' ?>>
        <?php if (!empty($errors['phone'])): ?><div class="field-error"><?= e($errors['phone']) ?></div><?php endif; ?>
    </div>
    <div>
        <label for="date_of_birth">Ngày sinh</label>
        <input id="date_of_birth" name="date_of_birth" type="date" value="<?= e(old('date_of_birth')) ?>" <?= $lockFields ? 'readonly' : '' ?>>
        <?php if (!empty($errors['date_of_birth'])): ?><div class="field-error"><?= e($errors['date_of_birth']) ?></div><?php endif; ?>
    </div>
    <div>
        <label for="gender">Giới tính</label>
        <select id="gender" name="gender" <?= $lockFields ? 'disabled' : '' ?>>
            <?php foreach ($genders as $item): ?>
                <option value="<?= e($item) ?>" <?= old('gender', 'other') === $item ? 'selected' : '' ?>><?= e(gender_label($item)) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label for="status">Trạng thái</label>
        <select id="status" name="status">
            <?php foreach ($statuses as $item): ?>
                <option value="<?= e($item) ?>" <?= old('status', 'new') === $item ? 'selected' : '' ?>><?= e(patient_status_label($item)) ?></option>
            <?php endforeach; ?>
        </select>
        <?php if (!empty($errors['status'])): ?><div class="field-error"><?= e($errors['status']) ?></div><?php endif; ?>
    </div>
</div>
<div style="margin-top: 14px;">
    <label for="note">Ghi chú</label>
        <textarea id="note" name="note" <?= $lockFields ? 'readonly' : '' ?>><?= e(old('note')) ?></textarea>
    <?php if (!empty($errors['note'])): ?><div class="field-error"><?= e($errors['note']) ?></div><?php endif; ?>
</div>

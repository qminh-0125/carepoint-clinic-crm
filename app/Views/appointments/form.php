<?php $lockFields = !empty($statusOnly); ?>
<div class="form-grid">
    <div>
        <label for="appointment_code">Mã lịch hẹn</label>
        <input id="appointment_code" name="appointment_code" value="<?= e(old('appointment_code')) ?>" <?= $lockFields ? 'readonly' : '' ?>>
        <?php if (!empty($errors['appointment_code'])): ?><div class="field-error"><?= e($errors['appointment_code']) ?></div><?php endif; ?>
    </div>
    <div>
        <label for="patient_name">Tên bệnh nhân</label>
        <input id="patient_name" name="patient_name" value="<?= e(old('patient_name')) ?>" <?= $lockFields ? 'readonly' : '' ?>>
        <?php if (!empty($errors['patient_name'])): ?><div class="field-error"><?= e($errors['patient_name']) ?></div><?php endif; ?>
    </div>
    <div>
        <label for="patient_email">Email</label>
        <input id="patient_email" name="patient_email" type="email" value="<?= e(old('patient_email')) ?>" <?= $lockFields ? 'readonly' : '' ?>>
        <?php if (!empty($errors['patient_email'])): ?><div class="field-error"><?= e($errors['patient_email']) ?></div><?php endif; ?>
    </div>
    <div>
        <label for="patient_phone">Số điện thoại</label>
        <input id="patient_phone" name="patient_phone" value="<?= e(old('patient_phone')) ?>" <?= $lockFields ? 'readonly' : '' ?>>
        <?php if (!empty($errors['patient_phone'])): ?><div class="field-error"><?= e($errors['patient_phone']) ?></div><?php endif; ?>
    </div>
    <div>
        <label for="appointment_date">Ngày hẹn</label>
        <input id="appointment_date" name="appointment_date" type="date" value="<?= e(old('appointment_date')) ?>" <?= $lockFields ? 'readonly' : '' ?>>
        <?php if (!empty($errors['appointment_date'])): ?><div class="field-error"><?= e($errors['appointment_date']) ?></div><?php endif; ?>
    </div>
    <div>
        <label for="appointment_time">Giờ hẹn</label>
        <input id="appointment_time" name="appointment_time" type="time" value="<?= e(substr((string) old('appointment_time'), 0, 5)) ?>" <?= $lockFields ? 'readonly' : '' ?>>
        <?php if (!empty($errors['appointment_time'])): ?><div class="field-error"><?= e($errors['appointment_time']) ?></div><?php endif; ?>
    </div>
    <div>
        <label for="department">Chuyên khoa</label>
        <select id="department" name="department" <?= $lockFields ? 'disabled' : '' ?>>
            <?php foreach ($departments as $item): ?>
                <option value="<?= e($item) ?>" <?= old('department', 'general') === $item ? 'selected' : '' ?>><?= e(department_label($item)) ?></option>
            <?php endforeach; ?>
        </select>
        <?php if (!empty($errors['department'])): ?><div class="field-error"><?= e($errors['department']) ?></div><?php endif; ?>
    </div>
    <div>
        <label for="status">Trạng thái</label>
        <select id="status" name="status">
            <?php foreach ($statuses as $item): ?>
                <option value="<?= e($item) ?>" <?= old('status', 'pending') === $item ? 'selected' : '' ?>><?= e(appointment_status_label($item)) ?></option>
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

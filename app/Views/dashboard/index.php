<?php partial('flash'); ?>
<div class="page-head">
    <div>
        <p class="page-kicker">Tổng quan phòng khám</p>
        <h1>Bảng điều khiển</h1>
        <p class="page-desc">Theo dõi nhanh bệnh nhân tiềm năng và các lịch hẹn cần xử lý.</p>
    </div>
    <a class="button" href="/appointments/create">Thêm lịch hẹn</a>
</div>

<section class="stats-grid">
    <div class="stat">
        <span>Bệnh nhân mới</span>
        <strong><?= e($patientStats['new']) ?></strong>
        <small>Cần liên hệ tư vấn</small>
    </div>
    <div class="stat">
        <span>Đã hẹn lịch</span>
        <strong><?= e($patientStats['scheduled']) ?></strong>
        <small>Đã chuyển sang lịch khám</small>
    </div>
    <div class="stat">
        <span>Lịch chờ xác nhận</span>
        <strong><?= e($appointmentStats['pending']) ?></strong>
        <small>Cần gọi xác nhận</small>
    </div>
    <div class="stat">
        <span>Lịch đã xác nhận</span>
        <strong><?= e($appointmentStats['confirmed']) ?></strong>
        <small>Sẵn sàng tiếp nhận</small>
    </div>
</section>

<section class="panel" style="margin-top: 18px;">
    <div class="panel-header">
        <div>
            <p class="page-kicker">Theo dõi trong ngày</p>
            <h2>Lịch hẹn sắp tới</h2>
        </div>
        <a class="button secondary" href="/appointments">Xem tất cả</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
            <tr>
                <th>Mã lịch</th>
                <th>Bệnh nhân</th>
                <th>Ngày giờ</th>
                <th>Chuyên khoa</th>
                <th>Trạng thái</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($appointmentStats['upcoming'] as $item): ?>
                <tr>
                    <td><strong><?= e($item['appointment_code']) ?></strong></td>
                    <td><?= e($item['patient_name']) ?></td>
                    <td><?= e($item['appointment_date']) ?> <?= e(substr($item['appointment_time'], 0, 5)) ?></td>
                    <td><?= e(department_label($item['department'])) ?></td>
                    <td><span class="badge <?= e($item['status']) ?>"><?= e(appointment_status_label($item['status'])) ?></span></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

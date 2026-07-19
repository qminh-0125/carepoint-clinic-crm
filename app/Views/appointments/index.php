<?php partial('flash'); ?>
<div class="page-head">
    <div>
        <p class="page-kicker">Lịch khám</p>
        <h1>Quản lý lịch hẹn</h1>
        <p class="page-desc">Theo dõi lịch khám theo mã hẹn, chuyên khoa, ngày và trạng thái.</p>
    </div>
    <a class="button" href="/appointments/create">Thêm lịch hẹn</a>
</div>

<section class="panel">
    <div class="panel-header">
        <div>
            <h2>Danh sách lịch hẹn</h2>
            <p class="page-desc">Có thể lọc theo chuyên khoa và trạng thái để xử lý nhanh.</p>
        </div>
    </div>
    <form class="toolbar appointments-toolbar" method="get" action="/appointments">
        <div>
            <label for="q">Từ khóa</label>
            <input id="q" name="q" value="<?= e($q) ?>" placeholder="Mã, tên, email, số điện thoại">
        </div>
        <div>
            <label for="status">Trạng thái</label>
            <select id="status" name="status">
                <option value="">Tất cả</option>
                <?php foreach ($statuses as $item): ?>
                    <option value="<?= e($item) ?>" <?= $status === $item ? 'selected' : '' ?>><?= e(appointment_status_label($item)) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="department">Chuyên khoa</label>
            <select id="department" name="department">
                <option value="">Tất cả</option>
                <?php foreach ($departments as $item): ?>
                    <option value="<?= e($item) ?>" <?= $department === $item ? 'selected' : '' ?>><?= e(department_label($item)) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="date_from">Từ ngày</label>
            <input id="date_from" name="date_from" type="date" value="<?= e($date_from) ?>">
        </div>
        <div>
            <label for="date_to">Đến ngày</label>
            <input id="date_to" name="date_to" type="date" value="<?= e($date_to) ?>">
        </div>
        <div>
            <label for="sort">Sắp xếp</label>
            <select id="sort" name="sort">
                <?php foreach (['appointment_date' => 'Ngày hẹn', 'appointment_code' => 'Mã lịch', 'patient_name' => 'Bệnh nhân', 'department' => 'Chuyên khoa', 'status' => 'Trạng thái', 'created_at' => 'Ngày tạo', 'id' => 'ID'] as $value => $label): ?>
                    <option value="<?= e($value) ?>" <?= $sort === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="direction">Chiều</label>
            <select id="direction" name="direction">
                <option value="asc" <?= $direction === 'asc' ? 'selected' : '' ?>>Tăng dần</option>
                <option value="desc" <?= $direction === 'desc' ? 'selected' : '' ?>>Giảm dần</option>
            </select>
        </div>
        <button class="button" type="submit">Lọc</button>
        <a class="button secondary" href="/appointments/create">Thêm mới</a>
    </form>

    <div class="meta-row">
        <p class="muted">Tổng: <?= e($totalItems) ?> dòng, trang <?= e($page) ?>/<?= e($totalPages) ?></p>
        <a class="button secondary" href="/appointments">Xóa bộ lọc</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
            <tr>
                <th>Mã lịch</th>
                <th>Bệnh nhân</th>
                <th>Email</th>
                <th>Ngày giờ</th>
                <th>Chuyên khoa</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($items as $appointment): ?>
                <tr>
                    <td><strong><?= e($appointment['appointment_code']) ?></strong></td>
                    <td><?= e($appointment['patient_name']) ?></td>
                    <td><?= e($appointment['patient_email']) ?></td>
                    <td><?= e($appointment['appointment_date']) ?> <?= e(substr($appointment['appointment_time'], 0, 5)) ?></td>
                    <td><?= e(department_label($appointment['department'])) ?></td>
                    <td><span class="badge <?= e($appointment['status']) ?>"><?= e(appointment_status_label($appointment['status'])) ?></span></td>
                    <td>
                        <div class="table-actions">
                            <a href="/appointments/edit?id=<?= e($appointment['id']) ?>">Sửa</a>
                            <?php if (is_admin()): ?>
                                <form method="post" action="/appointments/delete" onsubmit="return confirm('Xóa lịch hẹn này?');">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= e($appointment['id']) ?>">
                                    <button class="link-button" type="submit">Xóa</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$items): ?>
                <tr><td colspan="7" class="muted">Không có dữ liệu.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="pagination">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <?php $url = '/appointments?' . http_build_query(['q' => $q, 'status' => $status, 'department' => $department, 'date_from' => $date_from, 'date_to' => $date_to, 'sort' => $sort, 'direction' => $direction, 'page' => $i]); ?>
            <?= $i === $page ? '<span>' . e($i) . '</span>' : '<a href="' . e($url) . '">' . e($i) . '</a>' ?>
        <?php endfor; ?>
    </div>
</section>

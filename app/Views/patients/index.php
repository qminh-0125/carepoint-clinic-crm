<?php partial('flash'); ?>
<div class="page-head">
    <div>
        <p class="page-kicker">Hồ sơ tiềm năng</p>
        <h1>Quản lý bệnh nhân</h1>
        <p class="page-desc">Tìm kiếm, lọc trạng thái và cập nhật thông tin bệnh nhân.</p>
    </div>
    <a class="button" href="/patients/create">Thêm bệnh nhân</a>
</div>

<section class="panel">
    <div class="panel-header">
        <div>
            <h2>Danh sách bệnh nhân</h2>
            <p class="page-desc">Dữ liệu được sắp xếp và phân trang để dễ theo dõi.</p>
        </div>
    </div>
    <form class="toolbar" method="get" action="/patients">
        <div>
            <label for="q">Từ khóa</label>
            <input id="q" name="q" value="<?= e($q) ?>" placeholder="Tên, email, số điện thoại">
        </div>
        <div>
            <label for="status">Trạng thái</label>
            <select id="status" name="status">
                <option value="">Tất cả</option>
                <?php foreach ($statuses as $item): ?>
                    <option value="<?= e($item) ?>" <?= $status === $item ? 'selected' : '' ?>><?= e(patient_status_label($item)) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="sort">Sắp xếp</label>
            <select id="sort" name="sort">
                <?php foreach (['created_at' => 'Ngày tạo', 'full_name' => 'Họ tên', 'email' => 'Email', 'status' => 'Trạng thái', 'id' => 'ID'] as $value => $label): ?>
                    <option value="<?= e($value) ?>" <?= $sort === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="direction">Chiều</label>
            <select id="direction" name="direction">
                <option value="desc" <?= $direction === 'desc' ? 'selected' : '' ?>>Giảm dần</option>
                <option value="asc" <?= $direction === 'asc' ? 'selected' : '' ?>>Tăng dần</option>
            </select>
        </div>
        <button class="button" type="submit">Lọc</button>
        <a class="button secondary" href="/patients/create">Thêm mới</a>
    </form>

    <div class="meta-row">
        <p class="muted">Tổng: <?= e($totalItems) ?> dòng, trang <?= e($page) ?>/<?= e($totalPages) ?></p>
        <a class="button secondary" href="/patients">Xóa bộ lọc</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>Họ tên</th>
                <th>Email</th>
                <th>Số điện thoại</th>
                <th>Trạng thái</th>
                <th>Ngày tạo</th>
                <th>Thao tác</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($items as $patient): ?>
                <tr>
                    <td><?= e($patient['id']) ?></td>
                    <td><strong><?= e($patient['full_name']) ?></strong></td>
                    <td><?= e($patient['email']) ?></td>
                    <td><?= e($patient['phone']) ?></td>
                    <td><span class="badge <?= e($patient['status']) ?>"><?= e(patient_status_label($patient['status'])) ?></span></td>
                    <td><?= e($patient['created_at']) ?></td>
                    <td>
                        <div class="table-actions">
                            <a href="/patients/edit?id=<?= e($patient['id']) ?>">Sửa</a>
                            <?php if (is_admin()): ?>
                                <form method="post" action="/patients/delete" onsubmit="return confirm('Xóa bệnh nhân này?');">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= e($patient['id']) ?>">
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
            <?php $url = '/patients?' . http_build_query(['q' => $q, 'status' => $status, 'sort' => $sort, 'direction' => $direction, 'page' => $i]); ?>
            <?= $i === $page ? '<span>' . e($i) . '</span>' : '<a href="' . e($url) . '">' . e($i) . '</a>' ?>
        <?php endfor; ?>
    </div>
</section>

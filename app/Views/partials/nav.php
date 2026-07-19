<?php $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/'; ?>
<nav class="nav">
    <a class="brand" href="/">
        <span class="brand-mark">CP</span>
        <span>CarePoint Clinic CRM</span>
    </a>
    <div class="nav-links">
        <a class="<?= $path === '/public-patients/create' ? 'active' : '' ?>" href="/public-patients/create">Đăng ký tư vấn</a>
        <?php if (is_logged_in()): ?>
            <a class="<?= $path === '/dashboard' ? 'active' : '' ?>" href="/dashboard">Bảng điều khiển</a>
            <a class="<?= str_starts_with($path, '/patients') ? 'active' : '' ?>" href="/patients">Bệnh nhân</a>
            <a class="<?= str_starts_with($path, '/appointments') ? 'active' : '' ?>" href="/appointments">Lịch hẹn</a>
            <a class="<?= $path === '/health' ? 'active' : '' ?>" href="/health">Trạng thái</a>
            <span class="user-chip"><?= e(current_user_name()) ?></span>
            <form method="post" action="/logout">
                <?= csrf_field() ?>
                <button class="link-button" type="submit">Đăng xuất</button>
            </form>
        <?php else: ?>
            <a class="<?= $path === '/login' ? 'active' : '' ?>" href="/login">Đăng nhập</a>
        <?php endif; ?>
    </div>
</nav>

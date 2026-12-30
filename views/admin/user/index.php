<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h2 class="mb-0">Quản lý người dùng</h2>
        <small class="text-muted">Số lượng người dùng: <?= count($users) ?></small>
    </div>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<table class="table table-bordered table-hover">
    <thead class="table-light">
        <tr>
            <th>ID</th>
            <th>Họ tên</th>
            <th>Tên đăng nhập</th>
            <th>Email</th>
            <th>Điện thoại</th>
            <th>Vai trò</th>
            <th>Trạng thái</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($users as $u): ?>
            <tr>
                <td><?= (int) $u->id ?></td>
                <td><?= htmlspecialchars($u->fullname) ?></td>
                <td><?= htmlspecialchars($u->username) ?></td>
                <td><?= htmlspecialchars($u->email) ?></td>
                <td><?= htmlspecialchars($u->phone ?? "") ?></td>
                <td><?= htmlspecialchars($u->role) ?></td>
                <td><?= $u->status === 1 ? "Hoạt động" : "Bị khóa" ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

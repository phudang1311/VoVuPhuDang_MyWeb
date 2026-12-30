<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h2 class="mb-0">Quản lý thương hiệu</h2>
        <small class="text-muted">Số lượng thương hiệu: <?= count($brands) ?></small>
    </div>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<table class="table table-bordered table-hover">
    <thead class="table-light">
        <tr>
            <th>ID</th>
            <th>Tên thương hiệu</th>
            <th>Slug</th>
            <th>Mô tả</th>
            <th>Trạng thái</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($brands as $brand): ?>
            <tr>
                <td><?= (int) $brand->id ?></td>
                <td><?= htmlspecialchars($brand->name) ?></td>
                <td><?= htmlspecialchars($brand->slug ?? "") ?></td>
                <td><?= htmlspecialchars($brand->description ?? "") ?></td>
                <td><?= $brand->status === 1 ? "Hoạt động" : "Ngừng hoạt động" ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

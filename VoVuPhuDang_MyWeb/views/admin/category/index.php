<h2>Quản lý danh mục</h2>
<p>Số lượng danh mục: <?= count($categories) ?></p>
<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>
<?php $mess = $_GET["mess"] ?? ""; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Quản lý danh mục</h2>
    <a href="index.php?page=category&action=create" class="btn btn-primary">+ Thêm danh mục</a>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php elseif ($mess === "created"): ?>
    <div class="alert alert-success">Thêm danh mục thành công.</div>
<?php elseif ($mess === "updated"): ?>
    <div class="alert alert-success">Cập nhật danh mục thành công.</div>
<?php elseif ($mess === "deleted"): ?>
    <div class="alert alert-success">Xóa danh mục thành công.</div>
<?php elseif ($mess === "delete_failed"): ?>
    <div class="alert alert-danger">Không thể xóa danh mục (có thể đang chứa sản phẩm).</div>
<?php endif; ?>

<table class="table table-bordered table-hover">
    <thead class="table-light">
        <tr>
            <th>ID</th>
            <th>Tên danh mục</th>
            <th>Slug</th>
            <th>Mô tả</th>
            <th>Trạng thái</th>
            <th>Thao tác</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($categories as $category): ?>
            <tr>
                <td><?= (int) $category->id ?></td>
                <td><?= htmlspecialchars($category->name) ?></td>
                <td><?= htmlspecialchars($category->slug ?? "") ?></td>
                <td><?= htmlspecialchars($category->description ?? "") ?></td>
                <td><?= $category->status === 1 ? "Hoạt động" : "Ngừng hoạt động" ?></td>
                <td>
                    <a href="index.php?page=category&action=edit&id=<?= (int) $category->id ?>"
                       class="btn btn-warning btn-sm">Sửa</a>
                    <form method="POST"
                          action="index.php?page=category&action=delete"
                          class="d-inline"
                          onsubmit="return confirm('Bạn có muốn xóa danh mục này?')">
                        <input type="hidden" name="id" value="<?= (int) $category->id ?>">
                        <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

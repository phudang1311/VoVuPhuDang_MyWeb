<?php $mess = $_GET["mess"] ?? ""; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0">Quản lý sản phẩm</h4>
        <small class="text-muted">Số lượng sản phẩm: <?= count($products) ?></small>
    </div>
    <a href="index.php?page=product&action=create" class="btn btn-primary">+ Thêm sản phẩm</a>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php elseif ($mess === "created"): ?>
    <div class="alert alert-success">Thêm sản phẩm thành công.</div>
<?php elseif ($mess === "updated"): ?>
    <div class="alert alert-success">Cập nhật sản phẩm thành công.</div>
<?php elseif ($mess === "deleted"): ?>
    <div class="alert alert-success">Xóa sản phẩm thành công.</div>
<?php elseif ($mess === "delete_failed"): ?>
    <div class="alert alert-danger">Không thể xóa sản phẩm.</div>
<?php elseif ($mess === "not_found"): ?>
    <div class="alert alert-warning">Không tìm thấy sản phẩm.</div>
<?php elseif ($mess === "load_failed"): ?>
    <div class="alert alert-danger">Không thể tải thông tin sản phẩm.</div>
<?php endif; ?>

<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>STT</th>
                <th>Hình ảnh</th>
                <th>SKU</th>
                <th>Tên sản phẩm</th>
                <th>Danh mục</th>
                <th>Thương hiệu</th>
                <th>Giá bán</th>
                <th>Tồn kho</th>
                <th>Nổi bật</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($products)): ?>
                <tr>
                    <td colspan="11" class="text-center text-muted py-4">Chưa có sản phẩm nào.</td>
                </tr>
            <?php endif; ?>

            <?php foreach ($products as $index => $product): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td style="width: 70px;">
                        <?php if (!empty($product->image)): ?>
                            <img src="../uploads/<?= htmlspecialchars($product->image) ?>"
                                 alt="<?= htmlspecialchars($product->name) ?>"
                                 class="img-thumbnail" style="width: 56px; height: 56px; object-fit: cover;">
                        <?php else: ?>
                            <div class="d-flex align-items-center justify-content-center bg-light border rounded"
                                 style="width: 56px; height: 56px; font-size: 28px;">🧸</div>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($product->sku ?? "") ?></td>
                    <td class="fw-semibold"><?= htmlspecialchars($product->name) ?></td>
                    <td><?= htmlspecialchars($product->categoryName ?? "") ?></td>
                    <td><?= htmlspecialchars($product->brandName ?? "") ?></td>
                    <td>
                        <?php if ($product->salePrice !== null && $product->salePrice < $product->price): ?>
                            <div class="text-muted text-decoration-line-through small">
                                <?= number_format($product->price, 0, ",", ".") ?> đ
                            </div>
                            <div class="text-danger fw-bold">
                                <?= number_format($product->salePrice, 0, ",", ".") ?> đ
                            </div>
                        <?php else: ?>
                            <span class="fw-bold"><?= number_format($product->price, 0, ",", ".") ?> đ</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($product->quantity > 0): ?>
                            <?= $product->quantity ?>
                        <?php else: ?>
                            <span class="text-danger fw-bold">Hết hàng</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-center">
                        <?php if ($product->isFeatured == 1): ?>
                            <span class="text-warning fs-5">★</span>
                        <?php else: ?>
                            <span class="text-muted">—</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($product->status == 1): ?>
                            <span class="badge bg-success">Hoạt động</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">Ngừng hoạt động</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-nowrap">
                        <a href="index.php?page=product&action=edit&id=<?= (int) $product->id ?>"
                           class="btn btn-warning btn-sm">Sửa</a>
                        <form method="POST"
                              action="index.php?page=product&action=delete"
                              class="d-inline"
                              onsubmit="return confirm('Bạn có muốn xóa sản phẩm này?')">
                            <input type="hidden" name="id" value="<?= (int) $product->id ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
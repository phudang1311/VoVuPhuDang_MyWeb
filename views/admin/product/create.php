<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Thêm sản phẩm</h4>
    <a href="index.php?page=product" class="btn btn-outline-secondary btn-sm">Quay lại danh sách</a>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST"
      action="index.php?page=product&action=store"
      enctype="multipart/form-data"
      class="card card-body">

    <h6 class="text-muted">Thông tin sản phẩm</h6>
    <div class="mb-3">
        <label class="form-label">Tên sản phẩm *</label>
        <input type="text" name="name" class="form-control" required maxlength="200"
               placeholder="Nhập tên sản phẩm"
               value="<?= htmlspecialchars($old["name"] ?? "") ?>">
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Mã SKU</label>
            <input type="text" name="sku" class="form-control" maxlength="50"
                   placeholder="Ví dụ: BEAR-021"
                   value="<?= htmlspecialchars($old["sku"] ?? "") ?>">
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Slug</label>
            <input type="text" name="slug" class="form-control" maxlength="250"
                   placeholder="gau-teddy-nau-50cm"
                   value="<?= htmlspecialchars($old["slug"] ?? "") ?>">
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Danh mục *</label>
            <select name="category_id" class="form-select" required>
                <option value="">-- Chọn danh mục --</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= (int) $category->id ?>"
                        <?= (string) ($old["category_id"] ?? "") === (string) $category->id ? "selected" : "" ?>>
                        <?= htmlspecialchars($category->name) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Thương hiệu</label>
            <select name="brand_id" class="form-select">
                <option value="">-- Chọn thương hiệu --</option>
                <?php foreach ($brands as $brand): ?>
                    <option value="<?= (int) $brand->id ?>"
                        <?= (string) ($old["brand_id"] ?? "") === (string) $brand->id ? "selected" : "" ?>>
                        <?= htmlspecialchars($brand->name) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <hr>
    <h6 class="text-muted">Giá bán và tồn kho</h6>
    <div class="row">
        <div class="col-md-4 mb-3">
            <label class="form-label">Giá bán (đ) *</label>
            <input type="number" name="price" class="form-control" required min="0" step="1000"
                   value="<?= htmlspecialchars($old["price"] ?? "") ?>">
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Giá khuyến mãi (đ)</label>
            <input type="number" name="sale_price" class="form-control" min="0" step="1000"
                   value="<?= htmlspecialchars($old["sale_price"] ?? "") ?>">
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Số lượng tồn kho</label>
            <input type="number" name="quantity" class="form-control" min="0" step="1"
                   value="<?= htmlspecialchars($old["quantity"] ?? "0") ?>">
        </div>
    </div>

    <hr>
    <h6 class="text-muted">Hình ảnh và mô tả</h6>
    <div class="mb-3">
        <label class="form-label">Hình ảnh sản phẩm</label>
        <div class="mb-2">
            <img id="preview" src="../assets/images/default-product.jpg"
                 width="200" class="img-thumbnail" alt="Xem trước hình ảnh">
        </div>
        <input type="file" name="image" id="image" class="form-control"
               accept="image/jpeg,image/png,image/webp">
        <small class="text-muted">Định dạng JPG, PNG, WEBP. Tối đa 200 KB.</small>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Trạng thái</label>
            <select name="status" class="form-select">
                <option value="1" <?= (string) ($old["status"] ?? "1") === "1" ? "selected" : "" ?>>Hoạt động</option>
                <option value="0" <?= (string) ($old["status"] ?? "1") === "0" ? "selected" : "" ?>>Ngừng hoạt động</option>
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label d-block">Sản phẩm nổi bật</label>
            <div class="form-check mt-2">
                <input type="checkbox" name="is_featured" id="is_featured" value="1"
                       class="form-check-input" <?= ((int) ($old["is_featured"] ?? 0)) === 1 ? "checked" : "" ?>>
                <label for="is_featured" class="form-check-label">Hiển thị nổi bật</label>
            </div>
        </div>
    </div>

    <div>
        <button type="submit" class="btn btn-primary">Lưu dữ liệu</button>
        <a href="index.php?page=product" class="btn btn-secondary">Quay lại</a>
    </div>
</form>
<script src="../assets/js/image-preview.js"></script>

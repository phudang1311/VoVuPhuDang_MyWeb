<?php
const UPLOAD_MAX_SIZE = 200 * 1024;

function uploadImage(array $file, string $folder): ?string
{
    // 1. Người dùng có chọn tập tin không
    if (($file["error"] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    // 2. Kiểm tra lỗi upload
    if ($file["error"] !== UPLOAD_ERR_OK) {
        throw new RuntimeException("Upload thất bại.");
    }
    // 3. Kiểm tra dung lượng
    if ($file["size"] > UPLOAD_MAX_SIZE) {
        throw new RuntimeException("Hình ảnh không được vượt quá 200 KB.");
    }
    // 4. Các định dạng cho phép (MIME => phần mở rộng)
    $allowedTypes = [
        "image/jpeg" => "jpg",
        "image/png"  => "png",
        "image/webp" => "webp"
    ];
    // 5. Kiểm tra MIME thật của tập tin (không tin $_FILES["image"]["type"])
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file["tmp_name"]);
    if (!isset($allowedTypes[$mime])) {
        throw new RuntimeException("Định dạng hình ảnh không hợp lệ (chỉ JPG, PNG, WEBP).");
    }
    // 6. Kiểm tra thư mục lưu trữ
    if (!is_dir($folder)) {
        throw new RuntimeException("Thư mục lưu hình ảnh không tồn tại.");
    }
    // 7. Tạo tên mới ngẫu nhiên để không trùng
    $fileName = bin2hex(random_bytes(16)) . "." . $allowedTypes[$mime];
    // 8. Đường dẫn đích
    $destination = rtrim($folder, "/\\") . "/" . $fileName;
    // 9. Di chuyển từ thư mục tạm sang thư mục đích
    if (!move_uploaded_file($file["tmp_name"], $destination)) {
        throw new RuntimeException("Không thể lưu hình ảnh.");
    }
    // 10. Trả về tên file để lưu vào CSDL
    return $fileName;
}
function deleteImage(?string $fileName, string $folder): bool
{
    if (empty($fileName)) {
        return false;
    }
    if (!preg_match('/^[a-zA-Z0-9_-]+\.(jpg|jpeg|png|webp)$/i', $fileName)) {
        return false;
    }
    $filePath = rtrim($folder, "/\\") . "/" . $fileName;
    if (is_file($filePath)) {
        return unlink($filePath);
    }
    return false;
}
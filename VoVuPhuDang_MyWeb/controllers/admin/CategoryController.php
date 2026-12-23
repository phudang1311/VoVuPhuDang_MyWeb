<?php
require_once __DIR__ . "/../../dao/CategoryDAO.php";


class CategoryController
{
    private function render(string $title, string $viewPath, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        ob_start();
        require __DIR__ . "/../../views/admin/" . $viewPath;
        $content = ob_get_clean();
        require __DIR__ . "/../../views/admin/layouts/main.php";
    }

    public function index(): void
    {
        $title = "Quản lý danh mục";
        $categories = [];
        $error = "";

        try {
            $categoryDAO = new CategoryDAO();
            $categories = $categoryDAO->getAll();
        } catch (PDOException $e) {
            $error = "Không thể tải dữ liệu danh mục.";
        }

        $this->render($title, "category/index.php", compact("categories", "error"));
    }

    public function create(): void
    {
        $title = "Thêm danh mục";
        $error = "";
        $old = ["name" => "", "slug" => "", "description" => "", "status" => 1];
        $this->render($title, "category/create.php", compact("error", "old"));
    }

    public function store(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            echo "Phương thức không được hỗ trợ.";
            return;
        }

        $title = "Thêm danh mục";
        $name = trim($_POST["name"] ?? "");
        $slug = trim($_POST["slug"] ?? "");
        $description = trim($_POST["description"] ?? "");
        $status = (int) ($_POST["status"] ?? 1);
        $old = compact("name", "slug", "description", "status");
        $error = "";

        if ($name === "") {
            $error = "Tên danh mục không được để trống.";
        } elseif (mb_strlen($name) > 100 || mb_strlen($slug) > 150) {
            $error = "Tên danh mục hoặc Slug vượt quá độ dài cho phép.";
        } elseif (!in_array($status, [0, 1], true)) {
            $error = "Trạng thái không hợp lệ.";
        } else {
            try {
                $category = new Category($name);
                $category->slug = $slug !== "" ? $slug : null;
                $category->description = $description !== "" ? $description : null;
                $category->status = $status;

                $categoryDAO = new CategoryDAO();
                if ($categoryDAO->insert($category)) {
                    header("Location: index.php?page=category&mess=created");
                    exit;
                }
                $error = "Thêm danh mục không thành công.";
            } catch (PDOException $e) {
                $error = "Không thể thêm danh mục (có thể trùng Slug).";
            }
        }

        $this->render($title, "category/create.php", compact("error", "old"));
    }

    public function edit(): void
    {
        $id = (int) ($_GET["id"] ?? 0);
        if ($id <= 0) {
            http_response_code(400);
            echo "ID danh mục không hợp lệ.";
            return;
        }

        $title = "Cập nhật danh mục";
        $error = "";
        $category = null;

        try {
            $categoryDAO = new CategoryDAO();
            $category = $categoryDAO->getById($id);
            if (!$category) {
                http_response_code(404);
                echo "Không tìm thấy danh mục.";
                return;
            }
        } catch (PDOException $e) {
            $error = "Không thể tải thông tin danh mục.";
        }

        $this->render($title, "category/edit.php", compact("category", "error"));
    }

    public function update(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            echo "Phương thức không được hỗ trợ.";
            return;
        }

        $id = (int) ($_POST["id"] ?? 0);
        $name = trim($_POST["name"] ?? "");
        $slug = trim($_POST["slug"] ?? "");
        $description = trim($_POST["description"] ?? "");
        $status = (int) ($_POST["status"] ?? 1);

        if ($id <= 0) {
            http_response_code(400);
            echo "ID danh mục không hợp lệ.";
            return;
        }

        $title = "Cập nhật danh mục";
        $error = "";
        $category = new Category($name);
        $category->id = $id;
        $category->slug = $slug !== "" ? $slug : null;
        $category->description = $description !== "" ? $description : null;
        $category->status = $status;

        if ($name === "") {
            $error = "Tên danh mục không được để trống.";
        } elseif (mb_strlen($name) > 100 || mb_strlen($slug) > 150) {
            $error = "Tên danh mục hoặc Slug vượt quá độ dài cho phép.";
        } elseif (!in_array($status, [0, 1], true)) {
            $error = "Trạng thái không hợp lệ.";
        } else {
            try {
                $categoryDAO = new CategoryDAO();
                $existing = $categoryDAO->getById($id);
                if (!$existing) {
                    http_response_code(404);
                    echo "Không tìm thấy danh mục.";
                    return;
                }
                $category->image = $existing->image;

                if ($categoryDAO->update($category)) {
                    header("Location: index.php?page=category&mess=updated");
                    exit;
                }
                $error = "Cập nhật danh mục không thành công.";
            } catch (PDOException $e) {
                $error = "Không thể cập nhật danh mục (có thể trùng Slug).";
            }
        }

        $this->render($title, "category/edit.php", compact("category", "error"));
    }

    public function delete(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            return;
        }

        $id = (int) ($_POST["id"] ?? 0);
        try {
            $categoryDAO = new CategoryDAO();
            if ($id > 0 && $categoryDAO->delete($id)) {
                header("Location: index.php?page=category&mess=deleted");
            } else {
                header("Location: index.php?page=category&mess=delete_failed");
            }
        } catch (PDOException $e) {
            header("Location: index.php?page=category&mess=delete_failed");
        }
        exit;
    }
}

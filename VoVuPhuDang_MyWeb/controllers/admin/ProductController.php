<?php
require_once __DIR__ . "/../../dao/ProductDAO.php";

class ProductController
{
    public function index(): void
    {
        $title = "Quản lý sản phẩm";
        $products = [];
        $error = "";

        try {
            $productDAO = new ProductDAO();
            $products = $productDAO->getAll();
        } catch (PDOException $e) {
            $error = "Không thể tải dữ liệu sản phẩm.";
        }

        ob_start();
        require __DIR__ . "/../../views/admin/product/index.php";
        $content = ob_get_clean();
        require __DIR__ . "/../../views/admin/layouts/main.php";
    }
}

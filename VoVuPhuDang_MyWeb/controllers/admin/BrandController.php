<?php
require_once __DIR__ . "/../../dao/BrandDAO.php";

class BrandController
{
    public function index(): void
    {
        $title = "Quản lý thương hiệu";
        $brands = [];
        $error = "";

        try {
            $brandDAO = new BrandDAO();
            $brands = $brandDAO->getAll();
        } catch (PDOException $e) {
            $error = "Không thể tải dữ liệu thương hiệu.";
        }

        ob_start();
        require __DIR__ . "/../../views/admin/brand/index.php";
        $content = ob_get_clean();
        require __DIR__ . "/../../views/admin/layouts/main.php";
    }
}

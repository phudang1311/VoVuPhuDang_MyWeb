<?php
class DashboardController
{
    public function index(): void
    {
        $title = "Trang tổng quan";
        ob_start();
        require __DIR__ . "/../../views/admin/dashboard.php";
        $content = ob_get_clean();
        require __DIR__ . "/../../views/admin/layouts/main.php";
    }
}

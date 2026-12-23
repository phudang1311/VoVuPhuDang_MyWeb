<?php
require_once __DIR__ . "/../../dao/UserDAO.php";

class UserController
{
    public function index(): void
    {
        $title = "Quản lý người dùng";
        $users = [];
        $error = "";

        try {
            $userDAO = new UserDAO();
            $users = $userDAO->getAll();
        } catch (PDOException $e) {
            $error = "Không thể tải dữ liệu người dùng.";
        }

        ob_start();
        require __DIR__ . "/../../views/admin/user/index.php";
        $content = ob_get_clean();
        require __DIR__ . "/../../views/admin/layouts/main.php";
    }
}

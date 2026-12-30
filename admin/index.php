<?php
require_once __DIR__ . "/../controllers/admin/DashboardController.php";
require_once __DIR__ . "/../controllers/admin/CategoryController.php";
require_once __DIR__ . "/../controllers/admin/BrandController.php";
require_once __DIR__ . "/../controllers/admin/ProductController.php";
require_once __DIR__ . "/../controllers/admin/UserController.php";

$page = $_GET["page"] ?? "dashboard";
$action = $_GET["action"] ?? "index";

switch ($page) {
    case "dashboard":
        (new DashboardController())->index();
        break;
    case "category":
        $controller = new CategoryController();
        switch ($action) {
            case "index":
                $controller->index();
                break;
            case "create":
                $controller->create();
                break;
            case "store":
                $controller->store();
                break;
            case "edit":
                $controller->edit();
                break;
            case "update":
                $controller->update();
                break;
            case "delete":
                $controller->delete();
                break;
            default:
                http_response_code(404);
                echo "Chức năng không tồn tại.";
                break;
        }
        break;
    case "brand":
        (new BrandController())->index();
        break;
     case "product":
        $controller = new ProductController();
        switch ($action) {
            case "index":
                $controller->index();
                break;
            case "create":
                $controller->create();
                break;
            case "store":
                $controller->store();
                break;
            case "edit":
                $controller->edit();
                break;
            case "update":
                $controller->update();
                break;
            case "delete":
                $controller->delete();
                break;
            default:
                http_response_code(404);
                echo "Chức năng không tồn tại.";
                break;
        }
        break;
    case "user":
        (new UserController())->index();
        break;
    default:
        http_response_code(404);
        echo "Trang không tồn tại.";
        break;
}

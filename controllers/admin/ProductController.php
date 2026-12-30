<?php
require_once __DIR__ . "/../../dao/ProductDAO.php";
require_once __DIR__ . "/../../dao/CategoryDAO.php";
require_once __DIR__ . "/../../dao/BrandDAO.php";
require_once __DIR__ . "/../../helpers/upload.php";
class ProductController
{

    private function render(string $title, string $viewPath, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        ob_start();
        require __DIR__ . "/../../views/admin/" . $viewPath;
        $content = ob_get_clean();
        require __DIR__ . "/../../views/admin/layouts/main.php";
    }

    private function defaultOld(): array
    {
        return [
            "name" => "", "sku" => "", "slug" => "",
            "category_id" => "", "brand_id" => "",
            "price" => "", "sale_price" => "", "quantity" => "0",
            "description" => "", "is_featured" => 0, "status" => "1"
        ];
    }
    private function readInput(): array
    {
        return [
            "name"        => trim($_POST["name"] ?? ""),
            "sku"         => trim($_POST["sku"] ?? ""),
            "slug"        => trim($_POST["slug"] ?? ""),
            "category_id" => trim($_POST["category_id"] ?? ""),
            "brand_id"    => trim($_POST["brand_id"] ?? ""),
            "price"       => trim($_POST["price"] ?? ""),
            "sale_price"  => trim($_POST["sale_price"] ?? ""),
            "quantity"    => trim($_POST["quantity"] ?? ""),
            "description" => trim($_POST["description"] ?? ""),
            "is_featured" => isset($_POST["is_featured"]) ? 1 : 0,
            "status"      => trim($_POST["status"] ?? "1")
        ];
    }

   
    private function validate(array $in, ?int $excludeId = null): string
    {
        $productDAO = new ProductDAO();

        if ($in["name"] === "") {
            return "Tên sản phẩm không được để trống.";
        }
        if (mb_strlen($in["name"]) > 200) {
            return "Tên sản phẩm không vượt quá 200 ký tự.";
        }
        if (mb_strlen($in["sku"]) > 50) {
            return "Mã SKU không vượt quá 50 ký tự.";
        }
        if ($in["sku"] !== "" && $productDAO->existsBySku($in["sku"], $excludeId)) {
            return "Mã SKU đã tồn tại.";
        }
        if (mb_strlen($in["slug"]) > 250) {
            return "Slug không vượt quá 250 ký tự.";
        }
        if ($in["slug"] !== "" && $productDAO->existsBySlug($in["slug"], $excludeId)) {
            return "Slug đã tồn tại.";
        }

        $categoryId = filter_var($in["category_id"], FILTER_VALIDATE_INT);
        if ($categoryId === false || $categoryId <= 0) {
            return "Vui lòng chọn danh mục.";
        }
        if ((new CategoryDAO())->getById($categoryId) === null) {
            return "Danh mục không tồn tại.";
        }

        
        if ($in["brand_id"] !== "") {
            $brandId = filter_var($in["brand_id"], FILTER_VALIDATE_INT);
            if ($brandId === false || $brandId <= 0 || (new BrandDAO())->getById($brandId) === null) {
                return "Thương hiệu không tồn tại.";
            }
        }

     
        if (!is_numeric($in["price"]) || (float) $in["price"] < 0) {
            return "Giá bán không hợp lệ.";
        }
       
        if ($in["sale_price"] !== "") {
            if (!is_numeric($in["sale_price"]) || (float) $in["sale_price"] < 0
                || (float) $in["sale_price"] >= (float) $in["price"]) {
                return "Giá khuyến mãi không hợp lệ (phải không âm và nhỏ hơn giá bán).";
            }
        }
      
        $quantity = filter_var($in["quantity"], FILTER_VALIDATE_INT);
        if ($quantity === false || $quantity < 0) {
            return "Số lượng tồn kho phải là số nguyên không âm.";
        }
       
        if (!in_array($in["status"], ["0", "1"], true)) {
            return "Trạng thái không hợp lệ.";
        }
        return "";
    }

 
    private function buildProduct(array $in): Product
    {
        $product = new Product($in["name"], (int) $in["category_id"]);
        $product->sku = $in["sku"] !== "" ? $in["sku"] : null;
        $product->slug = $in["slug"] !== "" ? $in["slug"] : null;
        $product->brandId = $in["brand_id"] !== "" ? (int) $in["brand_id"] : null;
        $product->price = (float) $in["price"];
        $product->salePrice = $in["sale_price"] !== "" ? (float) $in["sale_price"] : null;
        $product->quantity = (int) $in["quantity"];
        $product->description = $in["description"] !== "" ? $in["description"] : null;
        $product->isFeatured = (int) $in["is_featured"];
        $product->status = (int) $in["status"];
        return $product;
    }

 
    private function loadLookups(string &$error): array
    {
        $categories = [];
        $brands = [];
        try {
            $categories = (new CategoryDAO())->getAll();
            $brands = (new BrandDAO())->getAll();
        } catch (PDOException $e) {
            $error .= " Không thể tải danh mục, thương hiệu.";
        }
        return [$categories, $brands];
    }

    public function index(): void
    {
        $title = "Quản lý sản phẩm";
        $products = [];
        $error = "";

        try {
            $productDAO = new ProductDAO();
            $products = $productDAO->getAll();
        } catch (PDOException $e) {
            $error = "Không thể tải danh sách sản phẩm.";
        }

        $this->render($title, "product/index.php", compact("products", "error"));
    }

    public function create(): void
    {
        $error = "";
        [$categories, $brands] = $this->loadLookups($error);
        $old = $this->defaultOld();
        $this->render("Thêm sản phẩm", "product/create.php", compact("categories", "brands", "error", "old"));
    }

        public function store(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            echo "Phương thức không được hỗ trợ.";
            return;
        }

        $old = $this->readInput();
        $error = "";
        $fileName = null;
        $folder = dirname(__DIR__, 2) . "/uploads/products";

        try {
            $error = $this->validate($old);
            if ($error === "") {
                // Upload ảnh sau khi dữ liệu đã hợp lệ
                $fileName = uploadImage($_FILES["image"] ?? ["error" => UPLOAD_ERR_NO_FILE], $folder);

                $product = $this->buildProduct($old);
                $product->image = $fileName;

                if ((new ProductDAO())->insert($product)) {
                    header("Location: index.php?page=product&mess=created");
                    exit;
                }
                $error = "Thêm sản phẩm không thành công.";
            }
        } catch (PDOException $e) {
            $error = "Không thể lưu sản phẩm vào CSDL.";
        } catch (RuntimeException $e) {
            $error = $e->getMessage();
        }

        // Thêm thất bại: xóa ảnh vừa upload để không rác thư mục
        if ($error !== "" && $fileName !== null) {
            deleteImage($fileName, $folder);
        }

        [$categories, $brands] = $this->loadLookups($error);
        $this->render("Thêm sản phẩm", "product/create.php", compact("categories", "brands", "error", "old"));
    }
  
    private function productToOld(Product $p): array
    {
        return [
            "name"        => $p->name,
            "sku"         => $p->sku ?? "",
            "slug"        => $p->slug ?? "",
            "category_id" => (string) $p->categoryId,
            "brand_id"    => $p->brandId !== null ? (string) $p->brandId : "",
            "price"       => (string) $p->price,
            "sale_price"  => $p->salePrice !== null ? (string) $p->salePrice : "",
            "quantity"    => (string) $p->quantity,
            "description" => $p->description ?? "",
            "is_featured" => $p->isFeatured,
            "status"      => (string) $p->status
        ];
    }

    public function edit(): void
    {
        $id = (int) ($_GET["id"] ?? 0);
        if ($id <= 0) {
            header("Location: index.php?page=product");
            exit;
        }

        $error = "";
        try {
            $product = (new ProductDAO())->getById($id);
            if ($product === null) {
                header("Location: index.php?page=product&mess=not_found");
                exit;
            }
        } catch (PDOException $e) {
            header("Location: index.php?page=product&mess=load_failed");
            exit;
        }

        $old = $this->productToOld($product);
        [$categories, $brands] = $this->loadLookups($error);
        $this->render("Cập nhật sản phẩm", "product/edit.php", compact("product", "old", "categories", "brands", "error"));
    }
        public function update(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            echo "Phương thức không được hỗ trợ.";
            return;
        }

        $id = (int) ($_POST["id"] ?? 0);
        $old = $this->readInput();
        $error = "";
        $product = null;
        $newImage = null;
        $folder = dirname(__DIR__, 2) . "/uploads/products";

        try {
            $productDAO = new ProductDAO();
            $product = $productDAO->getById($id);
            if ($product === null) {
                header("Location: index.php?page=product&mess=not_found");
                exit;
            }
            $oldImage = $product->image; // Lấy tên ảnh cũ từ CSDL, không lấy từ form

            $error = $this->validate($old, $id);
            if ($error === "") {
                // Chỉ upload khi người dùng có chọn ảnh mới
                $newImage = uploadImage($_FILES["image"] ?? ["error" => UPLOAD_ERR_NO_FILE], $folder);

                $updated = $this->buildProduct($old);
                $updated->id = $id;
                $updated->image = $newImage ?? $oldImage; // Không chọn ảnh mới thì giữ ảnh cũ

                if ($productDAO->update($updated)) {
                    // Cập nhật CSDL xong mới xóa ảnh cũ
                    if ($newImage !== null && $oldImage !== null && $oldImage !== $newImage) {
                        deleteImage($oldImage, $folder);
                    }
                    header("Location: index.php?page=product&mess=updated");
                    exit;
                }
                $error = "Cập nhật sản phẩm không thành công.";
            }
        } catch (PDOException $e) {
            $error = "Không thể cập nhật dữ liệu.";
        } catch (RuntimeException $e) {
            $error = $e->getMessage();
        }

        if ($error !== "" && $newImage !== null) {
            deleteImage($newImage, $folder);
        }

        if ($product === null) {
            header("Location: index.php?page=product&mess=load_failed");
            exit;
        }

        [$categories, $brands] = $this->loadLookups($error);
        $this->render("Cập nhật sản phẩm", "product/edit.php", compact("product", "old", "categories", "brands", "error"));
    }
    
    public function delete(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            echo "Phương thức không được hỗ trợ.";
            return;
        }

        $id = (int) ($_POST["id"] ?? 0);
        $folder = dirname(__DIR__, 2) . "/uploads/products";
        try {
            $productDAO = new ProductDAO();
            $product = $productDAO->getById($id);
            if ($product !== null && $productDAO->delete($id)) {
                deleteImage($product->image, $folder); // Xóa CSDL xong mới xóa file ảnh
                header("Location: index.php?page=product&mess=deleted");
            } else {
                header("Location: index.php?page=product&mess=delete_failed");
            }
        } catch (PDOException $e) {
            header("Location: index.php?page=product&mess=delete_failed");
        }
        exit;
    }
}
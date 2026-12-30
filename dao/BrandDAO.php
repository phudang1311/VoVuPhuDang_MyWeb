<?php
require_once __DIR__ . "/../config/DatabasePDO.php";
require_once __DIR__ . "/../models/Brand.php";

class BrandDAO
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = DatabasePDO::getConnection();
    }

    public function getAll(): array
    {
        $stmt = $this->conn->query("SELECT * FROM brands ORDER BY id DESC");
        $brands = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $brand = new Brand($row["name"]);
            $brand->id = (int) $row["id"];
            $brand->slug = $row["slug"];
            $brand->description = $row["description"];
            $brand->image = $row["image"];
            $brand->status = (int) $row["status"];
            $brand->createdAt = $row["created_at"];
            $brand->updatedAt = $row["updated_at"];
            $brands[] = $brand;
        }
        return $brands;
    }
    
    public function getById(int $id): ?Brand
    {
        $stmt = $this->conn->prepare("SELECT * FROM brands WHERE id = :id");
        $stmt->execute(["id" => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return null;
        }
        $brand = new Brand($row["name"]);
        $brand->id = (int) $row["id"];
        $brand->slug = $row["slug"];
        $brand->description = $row["description"];
        $brand->image = $row["image"];
        $brand->status = (int) $row["status"];
        $brand->createdAt = $row["created_at"];
        $brand->updatedAt = $row["updated_at"];
        return $brand;
    }
}

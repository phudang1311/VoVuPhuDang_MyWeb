<?php
require_once __DIR__ . "/../config/DatabasePDO.php";
require_once __DIR__ . "/../models/User.php";

class UserDAO
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = DatabasePDO::getConnection();
    }

    public function getAll(): array
    {
        $stmt = $this->conn->query("SELECT * FROM users ORDER BY id DESC");
        $users = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $u = new User($row["fullname"], $row["username"], $row["email"]);
            $u->id = (int) $row["id"];
            $u->passwordHash = $row["password_hash"];
            $u->phone = $row["phone"];
            $u->address = $row["address"];
            $u->avatar = $row["avatar"];
            $u->role = $row["role"];
            $u->status = (int) $row["status"];
            $u->createdAt = $row["created_at"];
            $u->updatedAt = $row["updated_at"];
            $users[] = $u;
        }
        return $users;
    }
}

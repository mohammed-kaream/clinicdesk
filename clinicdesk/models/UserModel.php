<?php
require_once __DIR__ . "/../core/BaseModel.php";

class UserModel extends BaseModel
{

    public function findById(int $id): ?array
    {
        $sql = "SELECT * FROM users WHERE id = ?";
        $result = $this->execute($sql, [$id], "i");
        return $result->fetch_assoc() ?? null;
    }

    public function findByEmail(string $email): ?array
    {
        $sql = "SELECT * FROM users WHERE email = ?";
        $result = $this->execute($sql, [$email], "s");
        return $result->fetch_assoc() ?? null;
    }

    public function create(array $data): int
    {
        // تأكد إن الباسوورد موجود
        if (!isset($data["password"])) {
            throw new Exception("Password is required");
        }

        // تشفير الباسوورد
        $hashedPassword = password_hash($data["password"], PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (name, email, password, role, phone, is_active) VALUES (?, ?, ?, ?, ?, 1)";
        $this->execute($sql, [
            $data["name"],
            $data["email"],
            $hashedPassword,
            $data["role"],
            $data["phone"] ?? null
        ], "sssss");

        return $this->conn->insert_id;
    }


    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE users SET name = ?, phone = ?, avatar = ? WHERE id = ?";
        $this->execute($sql, [
            $data["name"],
            $data["phone"] ?? null,
            $data["avatar"] ?? null,
            $id
        ], "sssi");
        return true;
    }

    public function updatePassword(int $id, string $newPassword): bool
    {
        $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
        $sql = "UPDATE users SET password = ? WHERE id = ?";
        $this->execute($sql, [$newHash, $id], "si");
        return true;
    }

    public function getAllPaginated(int $page, string $role = ""): array
    {
        $perPage = 10;
        $offset = ($page - 1) * $perPage;
        $sql = "SELECT * FROM users";
        $params = [];
        $types = "";

        if ($role !== "") {
            $sql .= " WHERE role = ?";
            $params[] = $role;
            $types = "s";
        }

        $sql .= " LIMIT ? OFFSET ?";
        $params[] = $perPage;
        $params[] = $offset;
        $types .= "ii";

        $result = $this->execute($sql, $params, $types);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function countAll(string $role = ""): int
    {
        $sql = "SELECT COUNT(*) as total FROM users";
        $params = [];
        $types = "";

        if ($role !== "") {
            $sql .= " WHERE role = ?";
            $params[] = $role;
            $types = "s";
        }

        $result = $this->execute($sql, $params, $types);
        $row = $result->fetch_assoc();
        return (int)$row["total"];
    }

    public function toggleActive(int $id): bool
    {
        $sql = "UPDATE users SET is_active = IF(is_active=1,0,1) WHERE id = ?";
        $this->execute($sql, [$id], "i");
        return true;
    }
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM users WHERE id = ?";
        return $this->execute($sql, [$id], "i");
    }
}

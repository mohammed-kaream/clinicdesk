<?php
require_once __DIR__ . "/../core/BaseModel.php";

class SpecializationModel extends BaseModel
{

    public function getAll(): array
    {
        $sql = "SELECT * FROM specializations ORDER BY name ASC";
        $result = $this->execute($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function create(string $name): int
    {
        $sql = "INSERT INTO specializations (name) VALUES (?)";
        $this->execute($sql, [$name], "s");
        return $this->conn->insert_id;
    }

    public function delete(int $id): bool
    {
        $sql = "DELETE FROM specializations WHERE id = ?";
        return $this->execute($sql, [$id], "i");
    }

    public function isSafeToDelete(int $id): bool
    {
        $sql = "SELECT COUNT(*) as total FROM doctors WHERE specialization_id = ?";
        $result = $this->execute($sql, [$id], "i");
        $row = $result->fetch_assoc();
        return $row["total"] == 0;
    }
}

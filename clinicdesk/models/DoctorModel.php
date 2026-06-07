<?php
require_once __DIR__ . "/../core/BaseModel.php";

class DoctorModel extends BaseModel {

    public function findByUserId(int $userId): ?array {
        $sql = "SELECT d.*, u.name, u.email, u.phone, u.avatar, s.name AS specialization
                FROM doctors d
                JOIN users u ON d.user_id = u.id
                JOIN specializations s ON d.specialization_id = s.id
                WHERE d.user_id = ?";
        $result = $this->execute($sql, [$userId], "i");
        return $result->fetch_assoc() ?? null;
    }

    public function getAll(): array {
        $sql = "SELECT d.*, u.name, s.name AS specialization
                FROM doctors d
                JOIN users u ON d.user_id = u.id
                JOIN specializations s ON d.specialization_id = s.id";
        $result = $this->execute($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getAllPaginated(int $page): array {
        $perPage = 10;
        $offset = ($page - 1) * $perPage;
        $sql = "SELECT d.*, u.name, u.email, s.name AS specialization
                FROM doctors d
                JOIN users u ON d.user_id = u.id
                JOIN specializations s ON d.specialization_id = s.id
                LIMIT ? OFFSET ?";
        
        // التعديل الصحيح: المصفوفة أولاً ثم الأنواع "ii"
        $result = $this->execute($sql, [$perPage, $offset], "ii");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function create(array $data): int {
        $sql = "INSERT INTO doctors (user_id, specialization_id, bio, consultation_fee, available_days)
                VALUES (?, ?, ?, ?, ?)";
        
        // تحويل الأيام المحددة إلى نص مفصول بفاصلة قبل التخزين في قاعدة البيانات
        $availableDaysStr = is_array($data["available_days"]) ? implode(",", $data["available_days"]) : $data["available_days"];

        $this->execute($sql, [
            $data["user_id"],
            $data["specialization_id"],
            $data["bio"] ?? null,
            $data["consultation_fee"],
            $availableDaysStr
        ], "iisss");
        
        return $this->db->lastInsertId() ?? 0;
    }

    public function update(int $doctorId, array $data): bool {
        $sql = "UPDATE doctors SET specialization_id = ?, bio = ?, consultation_fee = ?, available_days = ?
                WHERE id = ?";
        
        $availableDaysStr = is_array($data["available_days"]) ? implode(",", $data["available_days"]) : $data["available_days"];

        return $this->execute($sql, [
            $data["specialization_id"],
            $data["bio"] ?? null,
            $data["consultation_fee"],
            $availableDaysStr,
            $doctorId
        ], "isssi");
    }

    public function getAvailableDays(int $doctorId): array {
        $sql = "SELECT available_days FROM doctors WHERE id = ?";
        $result = $this->execute($sql, [$doctorId], "i");
        $row = $result->fetch_assoc();
        return $row ? explode(",", $row["available_days"]) : [];
    }

    // --- دوال الإضافة الجديدة (الحذف وجلب التخصصات) ---

    // دالة حذف الطبيب وحسابه من جدول المستخدمين (سيحذف من الجدولين بسبب الـ CASCADE في القاعدة)
    public function delete(int $userId): bool {
        $sql = "DELETE FROM users WHERE id = ? AND role = 'doctor'";
        return $this->execute($sql, [$userId], "i");
    }

    // دالة جلب التخصصات لعرضها في القائمة المنسدلة بالفورم
    public function getSpecializations(): array {
        $sql = "SELECT * FROM specializations";
        $result = $this->execute($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
}

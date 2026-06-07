<?php
require_once __DIR__ . "/../core/BaseModel.php";

class AppointmentModel extends BaseModel {

    public function book(array $data): bool {
        $sql = "INSERT INTO appointments (patient_id, doctor_id, appt_date, appt_time, status, reason)
                VALUES (?, ?, ?, ?, 'pending', ?)";
        return $this->execute($sql, "iisss", [
            $data["patient_id"],
            $data["doctor_id"],
            $data["appt_date"],
            $data["appt_time"],
            $data["reason"] ?? null
        ]);
    }

    public function hasConflict(int $doctorId, string $date, string $time): bool {
        $sql = "SELECT id FROM appointments WHERE doctor_id = ? AND appt_date = ? AND appt_time = ?";
        $result = $this->execute($sql, "iss", [$doctorId, $date, $time]);
        return $result->num_rows > 0;
    }

    public function getByPatient(int $patientId, int $page, array $filters = []): array {
        $perPage = 10;
        $offset = ($page - 1) * $perPage;
        $sql = "SELECT a.*, d.id AS doctor_id, u.name AS doctor_name, s.name AS specialization
                FROM appointments a
                JOIN doctors d ON a.doctor_id = d.id
                JOIN users u ON d.user_id = u.id
                JOIN specializations s ON d.specialization_id = s.id
                WHERE a.patient_id = ?";
        $params = [$patientId];
        $types = "i";

        if (!empty($filters["status"])) {
            $sql .= " AND a.status = ?";
            $params[] = $filters["status"];
            $types .= "s";
        }

        $sql .= " LIMIT ? OFFSET ?";
        $params[] = $perPage;
        $params[] = $offset;
        $types .= "ii";

        $result = $this->execute($sql, $types, $params);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getByDoctor(int $doctorId, int $page, array $filters = []): array {
        $perPage = 10;
        $offset = ($page - 1) * $perPage;
        $sql = "SELECT a.*, u.name AS patient_name
                FROM appointments a
                JOIN users u ON a.patient_id = u.id
                WHERE a.doctor_id = ?";
        $params = [$doctorId];
        $types = "i";

        if (!empty($filters["status"])) {
            $sql .= " AND a.status = ?";
            $params[] = $filters["status"];
            $types .= "s";
        }

        $sql .= " LIMIT ? OFFSET ?";
        $params[] = $perPage;
        $params[] = $offset;
        $types .= "ii";

        $result = $this->execute($sql, $types, $params);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function updateStatus(int $id, string $status, string $notes = ""): bool {
        $sql = "UPDATE appointments SET status = ?, doctor_notes = ? WHERE id = ?";
        return $this->execute($sql, "ssi", [$status, $notes, $id]);
    }

    public function findById(int $id): ?array {
        $sql = "SELECT a.*, p.name AS patient_name, d.id AS doctor_id, u.name AS doctor_name
                FROM appointments a
                JOIN users p ON a.patient_id = p.id
                JOIN doctors d ON a.doctor_id = d.id
                JOIN users u ON d.user_id = u.id
                WHERE a.id = ?";
        $result = $this->execute($sql, "i", [$id]);
        return $result->fetch_assoc() ?? null;
    }
}

<?php
require_once __DIR__ . "/../core/BaseModel.php";

class PrescriptionModel extends BaseModel {

    public function findByAppointmentId(int $apptId): ?array {
        $sql = "SELECT * FROM prescriptions WHERE appointment_id = ?";
        $result = $this->execute($sql, "i", [$apptId]);
        return $result->fetch_assoc() ?? null;
    }

    public function create(array $data): int {
        $sql = "INSERT INTO prescriptions (appointment_id, diagnosis, medications, notes, file_path)
                VALUES (?, ?, ?, ?, ?)";
        $this->execute($sql, "issss", [
            $data["appointment_id"],
            $data["diagnosis"],
            $data["medications"],
            $data["notes"] ?? null,
            $data["file_path"] ?? null
        ]);
        return $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool {
        $sql = "UPDATE prescriptions SET diagnosis = ?, medications = ?, notes = ?, file_path = ?
                WHERE id = ?";
        return $this->execute($sql, "ssssi", [
            $data["diagnosis"],
            $data["medications"],
            $data["notes"] ?? null,
            $data["file_path"] ?? null,
            $id
        ]);
    }

    public function getByPatient(int $patientId): array {
        $sql = "SELECT p.*, a.appt_date, a.appt_time, d.id AS doctor_id, u.name AS doctor_name
                FROM prescriptions p
                JOIN appointments a ON p.appointment_id = a.id
                JOIN doctors d ON a.doctor_id = d.id
                JOIN users u ON d.user_id = u.id
                WHERE a.patient_id = ?";
        $result = $this->execute($sql, "i", [$patientId]);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}

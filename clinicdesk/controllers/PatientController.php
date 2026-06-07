<?php
class PatientController {
    private $appointmentModel;
    private $prescriptionModel;

    public function __construct() {
        $this->appointmentModel = new AppointmentModel();
        $this->prescriptionModel = new PrescriptionModel();
    }

    public function dashboard() {
        Auth::requireRole("patient");
        $patientId = $_SESSION["user"]["id"];
        $appointments = $this->appointmentModel->getByPatient($patientId, 1);
        include "views/patient/dashboard.php";
    }

    public function bookAppointment() {
        Auth::requireRole("patient");
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $data = [
                "patient_id" => $_SESSION["user"]["id"],
                "doctor_id" => $_POST["doctor_id"],
                "appt_date" => $_POST["appt_date"],
                "appt_time" => $_POST["appt_time"],
                "reason" => $_POST["reason"] ?? ""
            ];

            if ($this->appointmentModel->hasConflict($data["doctor_id"], $data["appt_date"], $data["appt_time"])) {
                $error = "هذا الموعد محجوز بالفعل";
                include "views/patient/book.php";
                return;
            }

            $this->appointmentModel->book($data);
            header("Location: index.php?page=patient_dashboard");
            exit();
        } else {
            include "views/patient/book.php";
        }
    }

    public function appointments() {
        Auth::requireRole("patient");
        $patientId = $_SESSION["user"]["id"];
        $page = $_GET["page_num"] ?? 1;
        $status = $_GET["status"] ?? "";
        $filters = ["status" => $status];
        $appointments = $this->appointmentModel->getByPatient($patientId, $page, $filters);
        include "views/patient/appointments.php";
    }

    public function prescriptions() {
        Auth::requireRole("patient");
        $patientId = $_SESSION["user"]["id"];
        $prescriptions = $this->prescriptionModel->getByPatient($patientId);
        include "views/patient/prescriptions.php";
    }
}

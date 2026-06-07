<?php
session_start();
require_once "core/Auth.php";
require_once "models/UserModel.php";
require_once "models/DoctorModel.php";
require_once "models/AppointmentModel.php";
require_once "models/PrescriptionModel.php";
require_once "models/SpecializationModel.php";
require_once "controllers/AuthController.php";
require_once "controllers/AdminController.php";
require_once "controllers/DoctorController.php";
require_once "controllers/PatientController.php";

$page = $_GET["page"] ?? "login";
$authController = new AuthController();
$adminController = new AdminController();
$doctorController = new DoctorController();
$patientController = new PatientController();

switch ($page) {
    case "login":
        $authController->login();
        break;
    case "logout":
        $authController->logout();
        break;
    case "admin_dashboard":
        $adminController->dashboard();
        break;
    case "manage_users":
        $adminController->manageUsers();
        break;
    case "toggle_user_active":
        $adminController->toggleUserActive($_GET["id"]);
        break;
    case "manage_doctors":
        $adminController->manageDoctors();
        break;
    case "manage_specializations":
        $adminController->manageSpecializations();
        break;
    case "add_specialization":
        $adminController->addSpecialization();
        break;
    case "delete_specialization":
        $adminController->deleteSpecialization($_GET["id"]);
        break;
    case "doctor_dashboard":
        $doctorController->dashboard();
        break;
    case "doctor_appointments":
        $doctorController->appointments();
        break;
    case "update_appointment_status":
        $doctorController->updateAppointmentStatus();
        break;
    case "doctor_prescriptions":
        $doctorController->prescriptions();
        break;
    case "add_prescription":
        $doctorController->addPrescription();
        break;
    case "patient_dashboard":
        $patientController->dashboard();
        break;
    case "book_appointment":
        $patientController->bookAppointment();
        break;
    case "patient_appointments":
        $patientController->appointments();
        break;
    case "patient_prescriptions":
        $patientController->prescriptions();
        break;
    default:
        $authController->login();
        break;
    case "add_user":
        $adminController->addUser();
        break;
    case "delete_user":
        $adminController->deleteUser($_GET["id"]);
        break;

    // ==========================================
    // تم إضافة الحالات المخصصة لإدارة الأطباء هنا أدناه
    // ==========================================
    case "add_doctor":
        $doctorController->create(); // استدعاء دالة عرض ومعالجة إضافة الطبيب
        break;
    case "delete_doctor":
        $doctorController->delete(); // استدعاء دالة حذف الطبيب المحمية
        break;
}

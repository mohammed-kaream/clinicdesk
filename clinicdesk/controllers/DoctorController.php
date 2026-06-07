<?php
// استدعاء ملفات الحماية والنماذج المطلوبة حسب معايير المشروع
require_once __DIR__ . "/../core/Auth.php";
require_once __DIR__ . "/../core/CSRF.php";
require_once __DIR__ . "/../models/UserModel.php";

class DoctorController {
    private $doctorModel;
    private $appointmentModel;
    private $prescriptionModel;
    private $userModel; // إضافة موديل المستخدمين لإتمام عملية الإضافة المترابطة

    public function __construct() {
        $this->doctorModel = new DoctorModel();
        $this->appointmentModel = new AppointmentModel();
        $this->prescriptionModel = new PrescriptionModel();
        $this->userModel = new UserModel(); // تهيئة الموديل
    }

    // --- العمليات الحالية الخاصة بالطبيب (تم الإبقاء عليها كما هي) ---

    public function dashboard() {
        Auth::requireRole("doctor");
        $doctorId = $_SESSION["user"]["id"];
        $appointments = $this->appointmentModel->getByDoctor($doctorId, 1);
        include "views/doctor/dashboard.php";
    }

    public function appointments() {
        Auth::requireRole("doctor");
        $doctorId = $_SESSION["user"]["id"];
        $page = $_GET["page_num"] ?? 1;
        $status = $_GET["status"] ?? "";
        $filters = ["status" => $status];
        $appointments = $this->appointmentModel->getByDoctor($doctorId, $page, $filters);
        include "views/doctor/appointments.php";
    }

    public function updateAppointmentStatus() {
        Auth::requireRole("doctor");
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $id = $_POST["id"];
            $status = $_POST["status"];
            $notes = $_POST["notes"] ?? "";
            $this->appointmentModel->updateStatus((int)$id, $status, $notes);
            header("Location: index.php?page=doctor_appointments");
            exit();
        }
    }

    public function prescriptions() {
        Auth::requireRole("doctor");
        $doctorId = $_SESSION["user"]["id"];
        $appointments = $this->appointmentModel->getByDoctor($doctorId, 1);
        include "views/doctor/prescriptions.php";
    }

    public function addPrescription() {
        Auth::requireRole("doctor");
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $data = [
                "appointment_id" => $_POST["appointment_id"],
                "diagnosis" => $_POST["diagnosis"],
                "medications" => $_POST["medications"],
                "notes" => $_POST["notes"] ?? "",
                "file_path" => $_POST["file_path"] ?? null
            ];
            $this->prescriptionModel->create($data);
            header("Location: index.php?page=doctor_prescriptions");
            exit();
        }
    }

    // =========================================================================
    // --- العمليات الجديدة الخاصة بالأدمن (إضافة وحذف الأطباء) ---
    // =========================================================================

    // 1. ميزة إضافة طبيب جديد (تتعامل مع جدولي users و doctors في نفس الوقت)
    public function create() {
        Auth::requireRole("admin"); // حماية المسار للأدمن فقط
        
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            // التحقق الصارم من توكن الحماية لمنع هجمات CSRF
            if (!CSRF::validateToken($_POST["csrf_token"] ?? "")) {
                $_SESSION["flash"] = ["type" => "danger", "message" => "خطأ في التحقق الأمن المتقدم (CSRF)."];
                header("Location: index.php?page=doctors&action=create");
                exit();
            }

            // تشفير كلمة المرور المؤقتة المحددة من قبل الأدمن باستخدام BCRYPT
            $passwordHash = password_hash($_POST["password"], PASSWORD_BCRYPT);

            // تجهيز بيانات المستخدم الأساسية لدور طبيب
            $userData = [
                "name" => $_POST["name"],
                "email" => filter_var($_POST["email"], FILTER_SANITIZE_EMAIL),
                "password" => $passwordHash,
                "role" => "doctor",
                "phone" => $_POST["phone"] ?? null
            ];

            // إدخال الحساب في جدول users وجلب الـ ID المولد تلقائياً
            $userId = $this->userModel->create($userData);

            if ($userId) {
                // تجهيز البيانات المهنية لجدول doctors وربطها بالـ user_id الجديد
                $doctorData = [
                    "user_id" => $userId,
                    "specialization_id" => (int)$_POST["specialization_id"],
                    "bio" => $_POST["bio"] ?? null,
                    "consultation_fee" => (float)$_POST["consultation_fee"],
                    "available_days" => $_POST["available_days"] ?? [] // مصفوفة الـ Checkboxes المرسلة
                ];

                // إنشاء سجل الطبيب الإضافي
                $this->doctorModel->create($doctorData);

                $_SESSION["flash"] = ["type" => "success", "message" => "تم إضافة الطبيب وإنشاء حسابه بنجاح!"];
                header("Location: index.php?page=doctors");
                exit();
            } else {
                $_SESSION["flash"] = ["type" => "danger", "message" => "فشل إنشاء حساب المستخدم الخاص بالطبيب."];
            }
        }

        // جلب التخصصات من قاعدة البيانات لملء قائمة الاختيارات بالفورم
        $specializations = $this->doctorModel->getSpecializations();
        $pageTitle = "إضافة طبيب جديد";
        
        // تضمين واجهة العرض الخاصة بالإدخال من مجلد الـ views المخصص للأدمن
        include "views/doctors/create.php";
    }

    // 2. ميزة حذف الطبيب (تعتمد على إرسال طلب POST آمن لحذف الحساب بالكامل)
    public function delete() {
        Auth::requireRole("admin"); // حماية المسار للأدمن فقط
        
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            // التحقق من توكن الحماية CSRF
            if (!CSRF::validateToken($_POST["csrf_token"] ?? "")) {
                $_SESSION["flash"] = ["type" => "danger", "message" => "فشل التحقق الأمن المتقدم."];
                header("Location: index.php?page=doctors");
                exit();
            }

            $userId = (int)$_POST["user_id"];

            // تنفيذ عملية الحذف من جدول المستخدمين (تأثير CASCADE سيحذف سجل الأطباء تلقائياً)
            if ($this->doctorModel->delete($userId)) {
                $_SESSION["flash"] = ["type" => "success", "message" => "تم حذف الطبيب وحسابه المرتبط نهائياً."];
            } else {
                $_SESSION["flash"] = ["type" => "danger", "message" => "حدث خطأ أثناء محاولة حذف الطبيب."];
            }
        }
        
        header("Location: index.php?page=doctors");
        exit();
    }
}

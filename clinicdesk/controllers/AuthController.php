<?php
require_once __DIR__ . "/../core/CSRF.php";
require_once __DIR__ . "/../models/UserModel.php";
require_once __DIR__ . "/../core/Auth.php";

class AuthController
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    // تسجيل الدخول
    public function login()
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $email = trim($_POST["email"] ?? "");
            $password = $_POST["password"] ?? "";
            $token = $_POST["csrf_token"] ?? "";

            // التحقق من CSRF
            if (!CSRF::validateToken($token)) {
                $error = "انتهت صلاحية الجلسة، حاول مرة أخرى.";
                $csrf = CSRF::generateToken();
                include "views/auth/login.php";
                return;
            }

            // البحث عن المستخدم
            $user = $this->userModel->findByEmail($email);

            if ($user && password_verify($password, $user["password"])) {
                // تسجيل الدخول
                Auth::login($user);

                // التحويل حسب الدور
                switch ($user["role"]) {
                    case "admin":
                        header("Location: index.php?page=admin_dashboard");
                        break;
                    case "doctor":
                        header("Location: index.php?page=doctor_dashboard");
                        break;
                    default:
                        header("Location: index.php?page=patient_dashboard");
                        break;
                }
                exit();
            } else {
                // خطأ في البريد أو كلمة المرور
                $error = "البريد أو كلمة المرور غير صحيحة";
                $csrf = CSRF::generateToken();
                include "views/auth/login.php";
            }
        } else {
            // توليد التوكن عند عرض صفحة تسجيل الدخول
            $csrf = CSRF::generateToken();
            include "views/auth/login.php";
        }
    }

    // تسجيل مستخدم جديد
    public function register()
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $name = trim($_POST["name"] ?? "");
            $email = trim($_POST["email"] ?? "");
            $password = $_POST["password"] ?? "";
            $role = $_POST["role"] ?? "patient";
            $token = $_POST["csrf_token"] ?? "";

            // التحقق من CSRF
            if (!CSRF::validateToken($token)) {
                $error = "انتهت صلاحية الجلسة، حاول مرة أخرى.";
                $csrf = CSRF::generateToken();
                include "views/auth/register.php";
                return;
            }

            // التحقق إذا البريد موجود مسبقًا
            if ($this->userModel->findByEmail($email)) {
                $error = "البريد مستخدم بالفعل";
                $csrf = CSRF::generateToken();
                include "views/auth/register.php";
                return;
            }

            // إنشاء مستخدم جديد
            $created = $this->userModel->create([
                "name" => $name,
                "email" => $email,
                "password" => $password, // رح يتشفر داخل UserModel
                "role" => $role
            ]);

            if ($created) {
                $success = "تم إنشاء الحساب بنجاح، يمكنك تسجيل الدخول الآن.";
                $csrf = CSRF::generateToken();
                include "views/auth/login.php";
            } else {
                $error = "حدث خطأ أثناء إنشاء الحساب.";
                $csrf = CSRF::generateToken();
                include "views/auth/register.php";
            }
        } else {
            // عرض صفحة التسجيل مع توليد التوكن
            $csrf = CSRF::generateToken();
            include "views/auth/register.php";
        }
    }

    // تسجيل الخروج
    public function logout()
    {
        Auth::logout();
        header("Location: index.php?page=login");
        exit();
    }
}

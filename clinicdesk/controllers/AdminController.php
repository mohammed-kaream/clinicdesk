<?php
class AdminController
{
    private $userModel;
    private $doctorModel;
    private $specializationModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->doctorModel = new DoctorModel();
        $this->specializationModel = new SpecializationModel();
    }

    public function dashboard()
    {
        Auth::requireRole("admin");
        $usersCount = $this->userModel->countAll();
        $doctorsCount = count($this->doctorModel->getAll());
        $specializationsCount = count($this->specializationModel->getAll());

        include "views/admin/dashboard.php";
    }

    public function manageUsers()
    {
        Auth::requireRole("admin");
        $page = $_GET["page_num"] ?? 1;
        $users = $this->userModel->getAllPaginated($page);
        include "views/admin/users.php";
    }

    public function toggleUserActive()
    {
        Auth::requireRole("admin");
        $id = $_GET["id"] ?? 0;
        $this->userModel->toggleActive((int)$id);
        header("Location: index.php?page=manage_users");
        exit();
    }

    public function manageDoctors()
    {
        Auth::requireRole("admin");
        $page = $_GET["page_num"] ?? 1;
        $doctors = $this->doctorModel->getAllPaginated($page);
        include "views/admin/doctors.php";
    }

    public function manageSpecializations()
    {
        Auth::requireRole("admin");
        $specializations = $this->specializationModel->getAll();
        include "views/admin/specializations.php";
    }

    public function addSpecialization()
    {
        Auth::requireRole("admin");
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $name = $_POST["name"] ?? "";
            $this->specializationModel->create($name);
            header("Location: index.php?page=manage_specializations");
            exit();
        }
    }

    public function deleteSpecialization()
    {
        Auth::requireRole("admin");
        $id = $_GET["id"] ?? 0;
        if ($this->specializationModel->isSafeToDelete((int)$id)) {
            $this->specializationModel->delete((int)$id);
        }
        header("Location: index.php?page=manage_specializations");
        exit();
    }
    public function addUser()
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $name = $_POST["name"];
            $email = $_POST["email"];
            $password = password_hash($_POST["password"], PASSWORD_DEFAULT);
            $role = $_POST["role"];

            $this->userModel->create([
                "name" => $name,
                "email" => $email,
                "password" => $password,
                "role" => $role
            ]);

            header("Location: index.php?page=manage_users");
            exit();
        } else {
            include "views/admin/add_user.php";
        }
    }
    public function deleteUser($id)
    {
        // منع حذف المستخدم الحالي
        if (isset($_SESSION["user_id"]) && $_SESSION["user_id"] == $id) {
            die("❌ لا يمكنك حذف المستخدم الحالي.");
        }

        $this->userModel->delete((int)$id);
        header("Location: index.php?page=users");
        exit();
    }
}

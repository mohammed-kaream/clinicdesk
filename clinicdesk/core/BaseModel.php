<?php
class BaseModel {
    protected $conn;

    public function __construct() {
        $this->conn = new mysqli("localhost", "root", "", "clinicdesk");
        if ($this->conn->connect_error) {
            die("فشل الاتصال بقاعدة البيانات: " . $this->conn->connect_error);
        }
    }

    // دالة عامة لتنفيذ الاستعلامات
    protected function execute(string $query, array $params = [], string $types = "") {
        $stmt = $this->conn->prepare($query);
        if (!$stmt) {
            die("خطأ في تحضير الاستعلام: " . $this->conn->error);
        }

        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }

        $stmt->execute();
        return $stmt->get_result();
    }
}

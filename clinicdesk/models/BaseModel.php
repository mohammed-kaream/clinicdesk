<?php
abstract class BaseModel {
    protected $db;

    public function __construct() {
        // استدعاء كلاس Database من core/Database.php
        $this->db = Database::getInstance();
    }

    // دالة عامة لتنفيذ أي استعلام
    protected function execute(string $sql, string $types = "", array $params = []) {
        return $this->db->query($sql, $types, $params);
    }
}

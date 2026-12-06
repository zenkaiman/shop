<?php
require_once __DIR__ . '/config.php';

class Database
{
    private static ?Database $instance = null;
    private mysqli $conn;

    private function __construct()
    {
        $this->conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        $this->conn->set_charset(DB_CHARSET);
    }


    /** Lấy instance duy nhất của lớp */
    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    /** SELECT: trả về mảng các dòng (mỗi dòng là mảng kết hợp) */
    public function select(string $sql, string $type = '', array $param = [])
    {
        $stmt = $this->conn->prepare($sql);
        if (!empty($param)) {
            $stmt->bind_param($type, ...$param);
        }
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    /** INSERT / UPDATE / DELETE: trả về số dòng bị ảnh hưởng */
    public function execute(string $sql, string $type = '', array $param = [])
    {
        $stmt = $this->conn->prepare($sql);
        if (!empty($param)) {
            $stmt->bind_param($type, ...$param);
        }
        $stmt->execute();
        $affected = $stmt->affected_rows;
        $stmt->close();
        return $affected;
    }
    public function count(string $sql, string $type = '', array $param = [])
    {
        $stmt = $this->conn->prepare($sql);
        if (!empty($param)) {
            $stmt->bind_param($type, ...$param);
        }
        $stmt->execute();
        $stmt->bind_result($total);
        $stmt->fetch();
        $stmt->close();
        return $total ?? 0;
    }
}

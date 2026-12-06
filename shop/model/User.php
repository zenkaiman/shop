<?php
require_once __DIR__ . '/Database.php';

class User
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function findByEmail(string $email)
    {
        $rows = $this->db->select("SELECT * FROM users WHERE email = ?", "s", [$email]);
        return $rows[0] ?? null;
    }

    public function find(int $id)
    {
        $rows = $this->db->select("SELECT * FROM users WHERE id = ?", "i", [$id]);
        return $rows[0] ?? null;
    }

    public function register(string $fullname, string $email, string $password)
    {
        $this->db->execute(
            "INSERT INTO users (fullname, email, password, role) VALUES (?,?,?, 'customer')",
            "sss", [$fullname, $email, password_hash($password, PASSWORD_DEFAULT)]);
        return (int)$this->db->select("SELECT LAST_INSERT_ID() AS id")[0]['id'];
    }

    /** Trả về user nếu đúng email + mật khẩu, ngược lại null */
    public function login(string $email, string $password): ?array
    {
        $u = $this->findByEmail($email);
        return ($u && password_verify($password, $u['password'])) ? $u : null;
    }

    public function getAll()
    {
        return $this->db->select("SELECT id, fullname, email, role, created_at FROM users ORDER BY id");
    }

    public function toggleRole(int $id)
    {
        return $this->db->execute(
            "UPDATE users SET role = IF(role='admin','customer','admin') WHERE id = ?", "i", [$id]);
    }

    public function delete(int $id)
    {
        return $this->db->execute("DELETE FROM users WHERE id = ?", "i", [$id]);
    }
}

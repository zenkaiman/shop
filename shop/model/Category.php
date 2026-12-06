<?php
require_once __DIR__ . '/Database.php';

class Category
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getAll()
    {
        return $this->db->select("SELECT * FROM categories ORDER BY id");
    }

    public function find(int $id)
    {
        $rows = $this->db->select("SELECT * FROM categories WHERE id = ?", "i", [$id]);
        return $rows[0] ?? null;
    }

    /** Các danh mục của một sản phẩm */
    public function getByProduct(int $productId)
    {
        return $this->db->select(
            "SELECT c.* FROM categories c
             JOIN product_categories pc ON pc.category_id = c.id
             WHERE pc.product_id = ? ORDER BY c.id", "i", [$productId]);
    }
}

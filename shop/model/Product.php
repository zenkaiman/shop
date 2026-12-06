<?php
require_once __DIR__ . '/Database.php';

class Product
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /** N sản phẩm mới nhất (trang chủ) */
    public function latest(int $limit = 6)
    {
        return $this->db->select(
            "SELECT * FROM products ORDER BY created_at DESC, id DESC LIMIT ?", "i", [$limit]);
    }

    public function getAll()
    {
        return $this->db->select("SELECT * FROM products ORDER BY created_at DESC, id DESC");
    }

    /** Lọc theo danh mục qua bảng product_categories */
    public function getByCategory(int $categoryId)
    {
        return $this->db->select(
            "SELECT p.* FROM products p
             JOIN product_categories pc ON pc.product_id = p.id
             WHERE pc.category_id = ?
             ORDER BY p.created_at DESC, p.id DESC", "i", [$categoryId]);
    }

    public function find(int $id)
    {
        $rows = $this->db->select("SELECT * FROM products WHERE id = ?", "i", [$id]);
        return $rows[0] ?? null;
    }

    /** Lấy nhiều sản phẩm theo mảng id (dùng cho giỏ hàng), trả về mảng [id => sản phẩm] */
    public function findMany(array $ids)
    {
        $ids = array_values(array_map('intval', $ids));
        if (!$ids) return [];
        $in = implode(',', array_fill(0, count($ids), '?'));
        $rows = $this->db->select("SELECT * FROM products WHERE id IN ($in)", str_repeat('i', count($ids)), $ids);
        $map = [];
        foreach ($rows as $r) $map[$r['id']] = $r;
        return $map;
    }

    /** Danh sách cho trang quản trị, kèm tên danh mục nối chuỗi */
    public function getAllWithCategories()
    {
        return $this->db->select(
            "SELECT p.*, GROUP_CONCAT(c.name ORDER BY c.id SEPARATOR ', ') AS category_names
             FROM products p
             LEFT JOIN product_categories pc ON pc.product_id = p.id
             LEFT JOIN categories c ON c.id = pc.category_id
             GROUP BY p.id ORDER BY p.id DESC");
    }

    /** Mảng id danh mục của sản phẩm (để tick checkbox khi sửa) */
    public function getCategoryIds(int $id)
    {
        $rows = $this->db->select("SELECT category_id FROM product_categories WHERE product_id = ?", "i", [$id]);
        return array_map('intval', array_column($rows, 'category_id'));
    }

    public function create(array $d, array $categoryIds)
    {
        $this->db->execute(
            "INSERT INTO products (name, price, image, description, stock) VALUES (?,?,?,?,?)",
            "sissi", [$d['name'], $d['price'], $d['image'], $d['description'], $d['stock']]);
        $id = (int)$this->db->select("SELECT LAST_INSERT_ID() AS id")[0]['id'];
        $this->syncCategories($id, $categoryIds);
        return $id;
    }

    public function update(int $id, array $d, array $categoryIds)
    {
        $this->db->execute(
            "UPDATE products SET name=?, price=?, image=?, description=?, stock=? WHERE id=?",
            "sissii", [$d['name'], $d['price'], $d['image'], $d['description'], $d['stock'], $id]);
        $this->syncCategories($id, $categoryIds);
    }

    public function delete(int $id)
    {
        $product = $this->find($id);
        $deleted = $this->db->execute("DELETE FROM products WHERE id = ?", "i", [$id]);

        if ($deleted && $product) {
            $this->deleteImageFile($product['image'] ?? null);
        }

        return $deleted;
    }

    /** Xóa file ảnh cục bộ khi sản phẩm bị xóa; bỏ qua ảnh dùng link bên ngoài. */
    public function deleteImageFile(?string $image): void
    {
        $image = trim((string)$image);
        if (!preg_match('#^uploads/[A-Za-z0-9._-]+$#', $image)) {
            return;
        }

        $uploadDir = realpath(__DIR__ . '/../uploads');
        if ($uploadDir === false) {
            return;
        }

        $file = realpath($uploadDir . '/' . basename($image));
        if ($file === false || dirname($file) !== $uploadDir || !is_file($file)) {
            return;
        }

        @unlink($file);
    }

    private function syncCategories(int $productId, array $categoryIds)
    {
        $this->db->execute("DELETE FROM product_categories WHERE product_id = ?", "i", [$productId]);
        foreach (array_unique(array_map('intval', $categoryIds)) as $cid) {
            $this->db->execute(
                "INSERT INTO product_categories (product_id, category_id) VALUES (?,?)", "ii", [$productId, $cid]);
        }
    }
}

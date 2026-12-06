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
            "SELECT id, name, price, image, description, stock, created_at FROM products ORDER BY created_at DESC, id DESC LIMIT ?", "i", [$limit]);
    }

    public function getAll()
    {
        return $this->db->select("SELECT id, name, price, image, description, stock, created_at FROM products ORDER BY created_at DESC, id DESC");
    }

    /** Lọc theo danh mục qua bảng product_categories */
    public function getByCategory(int $categoryId)
    {
        return $this->db->select(
            "SELECT p.id, p.name, p.price, p.image, p.description, p.stock, p.created_at FROM products p
             JOIN product_categories pc ON pc.product_id = p.id
             WHERE pc.category_id = ?
             ORDER BY p.created_at DESC, p.id DESC", "i", [$categoryId]);
    }

    public function find(int $id)
    {
        $rows = $this->db->select("SELECT id, name, price, image, description, stock, created_at FROM products WHERE id = ?", "i", [$id]);
        return $rows[0] ?? null;
    }

    /** Đường dẫn hiển thị: ảnh trong CSDL hoặc link ảnh cũ */
    public function imageUrl(array $product): string
    {
        $image = trim((string)($product['image'] ?? ''));
        if ($image === 'db') {
            return 'product-image.php?id=' . (int)$product['id'];
        }
        return $image;
    }

    /** Lấy dữ liệu nhị phân của ảnh đã lưu trong CSDL */
    public function getImageData(int $id): ?array
    {
        $rows = $this->db->select(
            "SELECT image_data, image_mime FROM products WHERE id = ? AND image = 'db'",
            "i", [$id]);
        return $rows[0] ?? null;
    }

    /** Lấy nhiều sản phẩm theo mảng id (dùng cho giỏ hàng), trả về mảng [id => sản phẩm] */
    public function findMany(array $ids)
    {
        $ids = array_values(array_map('intval', $ids));
        if (!$ids) return [];
        $in = implode(',', array_fill(0, count($ids), '?'));
        $rows = $this->db->select("SELECT id, name, price, image, description, stock, created_at FROM products WHERE id IN ($in)", str_repeat('i', count($ids)), $ids);
        $map = [];
        foreach ($rows as $r) $map[$r['id']] = $r;
        return $map;
    }

    /** Danh sách cho trang quản trị, kèm tên danh mục nối chuỗi */
    public function getAllWithCategories()
    {
        return $this->db->select(
            "SELECT p.id, p.name, p.price, p.image, p.description, p.stock, p.created_at,
                    GROUP_CONCAT(c.name ORDER BY c.id SEPARATOR ', ') AS category_names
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
            "INSERT INTO products (name, price, image, description, stock, image_data, image_mime) VALUES (?,?,?,?,?,?,?)",
            "sississ", [
                $d['name'],
                $d['price'],
                $d['image'],
                $d['description'],
                $d['stock'],
                $d['image_data'] ?? null,
                $d['image_mime'] ?? null,
            ]);
        $id = (int)$this->db->select("SELECT LAST_INSERT_ID() AS id")[0]['id'];
        $this->syncCategories($id, $categoryIds);
        return $id;
    }

    public function update(int $id, array $d, array $categoryIds)
    {
        $sql = "UPDATE products SET name=?, price=?, image=?, description=?, stock=?";
        $types = "sissi";
        $params = [$d['name'], $d['price'], $d['image'], $d['description'], $d['stock']];

        // Chỉ cập nhật dữ liệu ảnh khi có ảnh mới hoặc khi người dùng xóa ảnh.
        if (array_key_exists('image_data', $d)) {
            $sql .= ", image_data=?, image_mime=?";
            $types .= "ss";
            $params[] = $d['image_data'];
            $params[] = $d['image_mime'] ?? null;
        }

        $sql .= " WHERE id=?";
        $types .= "i";
        $params[] = $id;

        $this->db->execute($sql, $types, $params);
        $this->syncCategories($id, $categoryIds);
    }

    public function delete(int $id)
    {
        return $this->db->execute("DELETE FROM products WHERE id = ?", "i", [$id]);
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

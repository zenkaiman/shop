<?php
require_once __DIR__ . '/includes/init.php';
if (!isset($_SESSION['user'])) {
    flash('warning', 'Vui lòng đăng nhập để tiếp tục.');
    header('Location: login.php?redirect=admin-products.php');
    exit;
}
if ($_SESSION['user']['role'] !== 'admin') {
    http_response_code(403);
    exit('403 - Bạn không có quyền truy cập trang này.');
}
$productModel = new Product();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $deleteId = (int)$_POST['delete'];
    $productToDelete = $deleteId > 0 ? $productModel->find($deleteId) : null;

    if (!$productToDelete) {
        flash('danger', 'Không tìm thấy sản phẩm cần xóa.');
    } elseif ($productModel->delete($deleteId)) {
        flash('success', 'Đã xóa sản phẩm.');
    } else {
        flash('danger', 'Không thể xóa sản phẩm. Vui lòng thử lại.');
    }

    header('Location: admin-products.php'); exit;
}

$products = $productModel->getAllWithCategories();
$pageTitle = 'Quản lý sản phẩm';
include __DIR__ . '/includes/header.php';
?>
  <main class="container my-4 flex-grow-1">
    <h2 class="mb-3">Trang quản trị</h2>
    <ul class="nav nav-tabs mb-3">
      <li class="nav-item"><a class="nav-link active" href="admin-products.php">Sản phẩm</a></li>
      <li class="nav-item"><a class="nav-link" href="admin-users.php">Người dùng</a></li>
    </ul>
    <a href="admin-product-form.php" class="btn btn-primary mb-3">+ Thêm sản phẩm</a>
    <div class="table-responsive">
      <table class="table table-bordered align-middle bg-white">
        <thead class="table-light"><tr><th>ID</th><th>Ảnh</th><th>Tên</th><th>Danh mục</th><th>Giá</th><th>Tồn</th><th>Thao tác</th></tr></thead>
        <tbody>
        <?php foreach ($products as $p): ?>
          <tr>
            <td><?= $p['id'] ?></td>
            <td><img src="<?= htmlspecialchars($p['image']) ?>" class="thumb" alt=""></td>
            <td><a href="admin-product-form.php?id=<?= $p['id'] ?>" class="text-decoration-none" title="Sửa sản phẩm"><?= htmlspecialchars($p['name']) ?></a></td>
            <td><?= htmlspecialchars($p['category_names'] ?? '') ?></td>
            <td align="right"><?= number_format($p['price'], 0, ',', '.') ?> ₫</td>
            <td><?= (int)$p['stock'] ?></td>
            <td class="text-nowrap">
              <a href="admin-product-form.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-warning" title="Sửa sản phẩm" aria-label="Sửa sản phẩm <?= htmlspecialchars($p['name']) ?>">Sửa</a>
              <form method="post" class="d-inline" onsubmit="return confirm('Xóa sản phẩm này?')">
                <button name="delete" value="<?= $p['id'] ?>" class="btn btn-sm btn-danger">Xóa</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </main>
<?php include __DIR__ . '/includes/footer.php'; ?>

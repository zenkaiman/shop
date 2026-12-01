<?php
require_once __DIR__ . '/includes/init.php';
if (!isset($_SESSION['user'])) {
    flash('warning', 'Vui lòng đăng nhập để tiếp tục.');
    header('Location: login.php?redirect=admin-product-form.php');
    exit;
}
if ($_SESSION['user']['role'] !== 'admin') {
    http_response_code(403);
    exit('403 - Bạn không có quyền truy cập trang này.');
}
$productModel = new Product();
$categories = (new Category())->getAll();

$id = (int)($_GET['id'] ?? 0);
$product = ['name' => '', 'price' => '', 'stock' => 0, 'image' => '', 'description' => ''];
$selected = [];
if ($id > 0) {
    $found = $productModel->find($id);
    if (!$found) { flash('danger', 'Không tìm thấy sản phẩm.'); header('Location: admin-products.php'); exit; }
    $product = $found;
    $selected = $productModel->getCategoryIds($id);
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product = [
        'name'        => trim($_POST['name'] ?? ''),
        'price'       => (int)($_POST['price'] ?? 0),
        'stock'       => max(0, (int)($_POST['stock'] ?? 0)),
        'image'       => trim($_POST['image'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
    ];
    $selected = array_map('intval', $_POST['cats'] ?? []);

    if ($product['name'] === '') {
        $error = 'Vui lòng nhập tên sản phẩm.';
    } elseif ($product['price'] < 0) {
        $error = 'Giá không hợp lệ.';
    } else {
        if ($id > 0) {
            $productModel->update($id, $product, $selected);
            flash('success', 'Đã cập nhật sản phẩm.');
        } else {
            $productModel->create($product, $selected);
            flash('success', 'Đã thêm sản phẩm.');
        }
        header('Location: admin-products.php'); exit;
    }
}

$pageTitle = $id > 0 ? 'Sửa sản phẩm' : 'Thêm sản phẩm';
include __DIR__ . '/includes/header.php';
?>
  <main class="container my-4 flex-grow-1">
    <h2 class="mb-3">Trang quản trị</h2>
    <ul class="nav nav-tabs mb-3">
      <li class="nav-item"><a class="nav-link active" href="admin-products.php">Sản phẩm</a></li>
      <li class="nav-item"><a class="nav-link" href="admin-users.php">Người dùng</a></li>
    </ul>
    <div class="card card-body">
      <h5><?= $id > 0 ? 'Sửa sản phẩm' : 'Thêm sản phẩm' ?></h5>
      <?php if ($error): ?><div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div><?php endif; ?>
      <form method="post" class="row g-3">
        <div class="col-md-6"><label class="form-label">Tên sản phẩm</label><input name="name" class="form-control" value="<?= htmlspecialchars($product['name']) ?>" required></div>
        <div class="col-md-3"><label class="form-label">Giá (₫)</label><input type="number" name="price" min="0" class="form-control" value="<?= htmlspecialchars($product['price']) ?>" required></div>
        <div class="col-md-3"><label class="form-label">Tồn kho</label><input type="number" name="stock" min="0" class="form-control" value="<?= htmlspecialchars($product['stock']) ?>"></div>
        <div class="col-12"><label class="form-label">Link ảnh</label><input name="image" class="form-control" value="<?= htmlspecialchars($product['image']) ?>"></div>
        <div class="col-12"><label class="form-label">Mô tả</label><textarea name="description" rows="3" class="form-control"><?= htmlspecialchars($product['description']) ?></textarea></div>
        <div class="col-12">
          <label class="form-label d-block">Danh mục</label>
          <?php foreach ($categories as $c): ?>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="checkbox" name="cats[]" value="<?= $c['id'] ?>" id="c<?= $c['id'] ?>" <?= in_array((int)$c['id'], $selected, true) ? 'checked' : '' ?>>
              <label class="form-check-label" for="c<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></label>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="col-12"><button class="btn btn-primary">Lưu</button> <a href="admin-products.php" class="btn btn-secondary">Hủy</a></div>
      </form>
    </div>
  </main>
<?php include __DIR__ . '/includes/footer.php'; ?>

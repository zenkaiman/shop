<?php
require_once __DIR__ . '/includes/init.php';
$productModel = new Product();
$product = $productModel->find((int)($_GET['id'] ?? 0));
if (!$product) {
    flash('danger', 'Không tìm thấy sản phẩm.');
    header('Location: products.php'); exit;
}
$categories = (new Category())->getByProduct((int)$product['id']);

$pageTitle = $product['name'];
include __DIR__ . '/includes/header.php';
?>
  <main class="container my-4 flex-grow-1">
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Trang chủ</a></li>
        <li class="breadcrumb-item active"><?= htmlspecialchars($product['name']) ?></li>
      </ol>
    </nav>
    <div class="row g-4">
      <div class="col-md-6"><img src="<?= htmlspecialchars($productModel->imageUrl($product)) ?>" class="img-fluid rounded shadow-sm w-100" alt="<?= htmlspecialchars($product['name']) ?>"></div>
      <div class="col-md-6">
        <h2><?= htmlspecialchars($product['name']) ?></h2>
        <p>
          <?php foreach ($categories as $c): ?>
            <a class="badge bg-secondary text-decoration-none" href="products.php?cat=<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></a>
          <?php endforeach; ?>
        </p>
        <h3 class="text-danger"><?= number_format($product['price'], 0, ',', '.') ?> ₫</h3>
        <p><?= nl2br(htmlspecialchars($product['description'])) ?></p>
        <?php if ($product['stock'] > 0): ?>
          <p class="text-muted">Còn lại: <?= (int)$product['stock'] ?> sản phẩm</p>
          <form method="post" action="cart.php" class="d-flex gap-2">
            <input type="hidden" name="action" value="add">
            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
            <input type="number" name="qty" value="1" min="1" max="<?= (int)$product['stock'] ?>" class="form-control qty-input">
            <button class="btn btn-primary btn-lg">Mua hàng</button>
          </form>
        <?php else: ?>
          <p class="text-danger fw-bold">Hết hàng</p>
        <?php endif; ?>
      </div>
    </div>
  </main>
<?php include __DIR__ . '/includes/footer.php'; ?>

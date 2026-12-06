<?php
require_once __DIR__ . '/includes/init.php';
$productModel = new Product();
$products = $productModel->latest(6);
$pageTitle = 'Trang chủ';
include __DIR__ . '/includes/header.php';
?>
  <main class="container my-4 flex-grow-1">
    <h2 class="mb-3">Sản phẩm mới nhất</h2>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
      <?php foreach ($products as $p): ?>
        <div class="col">
          <div class="card h-100 shadow-sm">
            <a href="product-detail.php?id=<?= $p['id'] ?>"><img src="<?= htmlspecialchars($productModel->imageUrl($p)) ?>" class="card-img-top" alt="<?= htmlspecialchars($p['name']) ?>"></a>
            <div class="card-body d-flex flex-column">
              <h6 class="card-title"><a class="text-decoration-none text-dark" href="product-detail.php?id=<?= $p['id'] ?>"><?= htmlspecialchars($p['name']) ?></a></h6>
              <p class="text-danger fw-bold mb-3"><?= number_format($p['price'], 0, ',', '.') ?> ₫</p>
              <form method="post" action="cart.php" class="mt-auto">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                <input type="hidden" name="qty" value="1">
                <button class="btn btn-primary w-100">Thêm vào giỏ</button>
              </form>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-4"><a href="products.php" class="btn btn-outline-primary">Xem tất cả sản phẩm</a></div>
  </main>
<?php include __DIR__ . '/includes/footer.php'; ?>

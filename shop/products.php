<?php
require_once __DIR__ . '/includes/init.php';
$catModel = new Category();
$productModel = new Product();

$catId = (int)($_GET['cat'] ?? 0);
$categories = $catModel->getAll();
$products = $catId > 0 ? $productModel->getByCategory($catId) : $productModel->getAll();

$pageTitle = 'Sản phẩm';
include __DIR__ . '/includes/header.php';
?>
  <main class="container my-4 flex-grow-1">
    <h2 class="mb-3">Sản phẩm</h2>
    <ul class="nav nav-pills mb-4">
      <li class="nav-item"><a class="nav-link <?= $catId === 0 ? 'active' : '' ?>" href="products.php">Tất cả</a></li>
      <?php foreach ($categories as $c): ?>
        <li class="nav-item"><a class="nav-link <?= $catId === (int)$c['id'] ? 'active' : '' ?>" href="products.php?cat=<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></a></li>
      <?php endforeach; ?>
    </ul>
    <?php if (!$products): ?>
      <div class="alert alert-info">Chưa có sản phẩm nào.</div>
    <?php else: ?>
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
    <?php endif; ?>
  </main>
<?php include __DIR__ . '/includes/footer.php'; ?>

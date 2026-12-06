<?php
require_once __DIR__ . '/includes/init.php';
$productModel = new Product();

$kw = $_GET['keyword'] ?? '';
$kw1 = '%' . $kw . '%';
$page = $_GET['page'] ?? 1;

$Perpage = 4;
$startRecord = ($page - 1) * $Perpage;

$sql = "SELECT id, name, price, image, description, stock, created_at FROM products WHERE name LIKE ? LIMIT ?,?";
$products = Database::getInstance()->select($sql, 'sii', [$kw1, $startRecord, $Perpage]);

//Tính tổng số trang lấy được
$sql2 = "SELECT count(*) FROM products WHERE name LIKE ?";
$totalProducts = Database::getInstance()->count($sql2, 's', [$kw1]);

echo 'Tổng sản phẩm nanana....' .$totalProducts;

$maxpage = ceil($totalProducts / $Perpage);

$showing = min($Perpage, $totalProducts - ($page-1)* $Perpage);
$showing = max(0, $showing);

$pageTitle = 'Kết quả tìm kiếm';
include __DIR__ . '/includes/header.php';
?>
<main class="container my-4 flex-grow-1">
  <h2 class="mb-3">Kết quả tìm kiếm</h2>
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
  <div class="clearfix">
    <div class="hint-text">Showing <b>4</b> out of <b>11</b> entries</div>
    <ul class="pagination">
      <li class="page-item"><a href="#" class="page-link">Previous</a></li>
       <?php for ($i = 1; $i <= $maxpage; $i++): ?>
          <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
            <a href="?keyword=<?= urlencode($kw) ?>&page=<?= $i ?>" class="page-link"><?= $i ?></a>
          </li>
        <?php endfor; ?>
      <li class="page-item"><a href="#" class="page-link">Next</a></li>
    </ul>
  </div>
  <div class="text-center mt-4"><a href="products.php" class="btn btn-outline-primary">Xem tất cả sản phẩm</a></div>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
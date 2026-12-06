<?php
require_once __DIR__ . '/includes/init.php';
$productModel = new Product();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $cart = $_SESSION['cart'] ?? [];

    if ($action === 'add') {
        $pid = (int)($_POST['product_id'] ?? 0);
        $qty = max(1, (int)($_POST['qty'] ?? 1));
        $p = $productModel->find($pid);
        if (!$p) {
            flash('danger', 'Sản phẩm không tồn tại.');
        } elseif ($p['stock'] <= 0) {
            flash('danger', 'Sản phẩm đã hết hàng.');
        } else {
            $new = ($cart[$pid] ?? 0) + $qty;
            if ($new > $p['stock']) {
                $new = (int)$p['stock'];
                flash('warning', "Chỉ còn {$p['stock']} sản phẩm «{$p['name']}» trong kho.");
            } else {
                flash('success', "Đã thêm «{$p['name']}» vào giỏ hàng.");
            }
            $cart[$pid] = $new;
        }
    } elseif ($action === 'update') {
        if (isset($_POST['remove'])) {
            unset($cart[(int)$_POST['remove']]);
            flash('success', 'Đã xóa sản phẩm khỏi giỏ.');
        } else {
            $items = $productModel->findMany(array_keys($cart));
            foreach (($_POST['qty'] ?? []) as $pid => $qty) {
                $pid = (int)$pid; $qty = (int)$qty;
                if (!isset($cart[$pid])) continue;
                if ($qty <= 0) { unset($cart[$pid]); continue; }
                $cart[$pid] = isset($items[$pid]) ? min($qty, (int)$items[$pid]['stock']) : $qty;
            }
            flash('success', 'Đã cập nhật giỏ hàng.');
        }
    } elseif ($action === 'clear') {
        $cart = [];
        flash('success', 'Đã hủy giỏ hàng.');
    }

    $_SESSION['cart'] = $cart;
    header('Location: cart.php'); exit;   // Post/Redirect/Get: tránh gửi lại form khi F5
}

$cart = $_SESSION['cart'] ?? [];
$products = $productModel->findMany(array_keys($cart));
$total = 0;

$pageTitle = 'Giỏ hàng';
include __DIR__ . '/includes/header.php';
?>
  <main class="container my-4 flex-grow-1">
    <h2 class="mb-3">Giỏ hàng</h2>
    <?php if (!$cart || !$products): ?>
      <div class="alert alert-info">Giỏ hàng trống. <a href="products.php" class="alert-link">Mua sắm ngay</a></div>
    <?php else: ?>
      <form method="post">
        <input type="hidden" name="action" value="update">
        <div class="table-responsive">
          <table class="table table-bordered align-middle bg-white">
            <thead class="table-light"><tr><th>Sản phẩm</th><th>Đơn giá</th><th>Số lượng</th><th>Thành tiền</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($cart as $pid => $qty):
                if (!isset($products[$pid])) continue;
                $p = $products[$pid];
                $sub = $p['price'] * $qty;
                $total += $sub; ?>
              <tr>
                <td><img src="<?= htmlspecialchars($productModel->imageUrl($p)) ?>" class="thumb me-2" alt=""><?= htmlspecialchars($p['name']) ?></td>
                <td align="right"><?= number_format($p['price'], 0, ',', '.') ?> ₫</td>
                <td><input type="number" name="qty[<?= $pid ?>]" value="<?= (int)$qty ?>" min="1" max="<?= (int)$p['stock'] ?>" onchange="this.form.submit()" class="form-control qty-input"></td>
                <td align="right"><?= number_format($sub, 0, ',', '.') ?> ₫</td>
                <td><button name="remove" value="<?= $pid ?>" onclick="return confirm('Bạn chắc chắn muốn xóa khỏi giỏ hàng?')" class="btn btn-sm btn-outline-danger">Xóa</button></td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <button class="btn btn-outline-secondary">Cập nhật giỏ hàng</button>
      </form>
      <div class="text-end mt-3">
        <h4>Tổng: <span class="text-danger"><?= number_format($total, 0, ',', '.') ?> ₫</span></h4>
        <div class="d-flex justify-content-end gap-2">
          <form method="post" onsubmit="return confirm('Bạn chắc chắn muốn hủy toàn bộ giỏ hàng?')">
            <input type="hidden" name="action" value="clear">
            <button class="btn btn-outline-danger btn-lg">Hủy giỏ hàng</button>
          </form>
        </div>
      </div>
    <?php endif; ?>
  </main>
<?php include __DIR__ . '/includes/footer.php'; ?>

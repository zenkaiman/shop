<?php
require_once __DIR__ . '/includes/init.php';
if (!isset($_SESSION['user'])) {
    flash('warning', 'Vui lòng đăng nhập để tiếp tục.');
    header('Location: login.php?redirect=admin-users.php');
    exit;
}
if ($_SESSION['user']['role'] !== 'admin') {
    http_response_code(403);
    exit('403 - Bạn không có quyền truy cập trang này.');
}
$userModel = new User();
$meId = (int)$_SESSION['user']['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $uid = (int)($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';
    if ($uid === $meId) {
        flash('warning', 'Bạn không thể đổi quyền hoặc xóa chính mình.');
    } elseif ($action === 'role') {
        $userModel->toggleRole($uid);
        flash('success', 'Đã đổi quyền người dùng.');
    } elseif ($action === 'delete') {
        $userModel->delete($uid);
        flash('success', 'Đã xóa người dùng.');
    }
    header('Location: admin-users.php'); exit;
}

$users = $userModel->getAll();
$pageTitle = 'Quản lý người dùng';
include __DIR__ . '/includes/header.php';
?>
  <main class="container my-4 flex-grow-1">
    <h2 class="mb-3">Trang quản trị</h2>
    <ul class="nav nav-tabs mb-3">
      <li class="nav-item"><a class="nav-link" href="admin-products.php">Sản phẩm</a></li>
      <li class="nav-item"><a class="nav-link active" href="admin-users.php">Người dùng</a></li>
    </ul>
    <div class="table-responsive">
      <table class="table table-bordered align-middle bg-white">
        <thead class="table-light"><tr><th>ID</th><th>Họ tên</th><th>Email</th><th>Vai trò</th><th>Ngày tạo</th><th>Thao tác</th></tr></thead>
        <tbody>
        <?php foreach ($users as $u): ?>
          <tr>
            <td><?= $u['id'] ?></td>
            <td><?= htmlspecialchars($u['fullname']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td><span class="badge <?= $u['role'] === 'admin' ? 'bg-danger' : 'bg-secondary' ?>"><?= htmlspecialchars($u['role']) ?></span></td>
            <td><?= htmlspecialchars(substr($u['created_at'], 0, 10)) ?></td>
            <td class="text-nowrap">
              <?php if ((int)$u['id'] !== $meId): ?>
              <form method="post" class="d-inline" onsubmit="return confirm('Xác nhận thao tác?')">
                <input type="hidden" name="id" value="<?= $u['id'] ?>">
                <button name="action" value="role" class="btn btn-sm btn-warning">Đổi quyền</button>
                <button name="action" value="delete" class="btn btn-sm btn-danger">Xóa</button>
              </form>
              <?php else: ?><span class="text-muted">(bạn)</span><?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </main>
<?php include __DIR__ . '/includes/footer.php'; ?>

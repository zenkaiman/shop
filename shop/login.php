<?php
require_once __DIR__ . '/includes/init.php';
if (isset($_SESSION['user'])) { header('Location: index.php'); exit; }

// Chỉ cho phép chuyển hướng tới trang nội bộ dạng ten-trang.php
$redirect = $_GET['redirect'] ?? $_POST['redirect'] ?? '';
if (!preg_match('/^[a-z0-9\-]+\.php$/i', $redirect)) $redirect = 'index.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = (new User())->login(trim($_POST['email'] ?? ''), $_POST['password'] ?? '');
    if ($user) {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => (int)$user['id'], 'fullname' => $user['fullname'],
            'email' => $user['email'], 'role' => $user['role'],
        ];
        header('Location: ' . $redirect); exit;
    }
    $error = 'Email hoặc mật khẩu không đúng.';
}

$pageTitle = 'Đăng nhập';
include __DIR__ . '/includes/header.php';
?>
  <main class="container my-4 flex-grow-1">
    <div class="row justify-content-center"><div class="col-md-5"><div class="card shadow-sm"><div class="card-body p-4">
      <h3 class="mb-3 text-center">Đăng nhập</h3>
      <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
      <form method="post">
        <input type="hidden" name="redirect" value="<?= htmlspecialchars($redirect) ?>">
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Mật khẩu</label>
          <input type="password" name="password" class="form-control" required>
        </div>
        <button class="btn btn-primary w-100">Đăng nhập</button>
      </form>
      <p class="text-center mt-3 mb-0">Chưa có tài khoản? <a href="register.php">Đăng ký</a></p>
    </div></div></div></div>
  </main>
<?php include __DIR__ . '/includes/footer.php'; ?>

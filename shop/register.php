<?php
require_once __DIR__ . '/includes/init.php';
if (isset($_SESSION['user'])) { header('Location: index.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $pw       = $_POST['password'] ?? '';
    $pw2      = $_POST['password2'] ?? '';
    $userModel = new User();

    if ($fullname === '' || $email === '') {
        $error = 'Vui lòng nhập đầy đủ thông tin.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Email không hợp lệ.';
    } elseif (strlen($pw) < 6) {
        $error = 'Mật khẩu phải có ít nhất 6 ký tự.';
    } elseif ($pw !== $pw2) {
        $error = 'Mật khẩu nhập lại không khớp.';
    } elseif ($userModel->findByEmail($email)) {
        $error = 'Email này đã được đăng ký.';
    } else {
        $userModel->register($fullname, $email, $pw);
        flash('success', 'Đăng ký thành công! Hãy đăng nhập.');
        header('Location: login.php'); exit;
    }
}

$pageTitle = 'Đăng ký';
include __DIR__ . '/includes/header.php';
?>
  <main class="container my-4 flex-grow-1">
    <div class="row justify-content-center"><div class="col-md-5"><div class="card shadow-sm"><div class="card-body p-4">
      <h3 class="mb-3 text-center">Đăng ký</h3>
      <?php if ($error): ?><div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div><?php endif; ?>
      <form method="post">
        <div class="mb-3">
          <label class="form-label">Họ tên</label>
          <input type="text" name="fullname" class="form-control" value="<?= htmlspecialchars($_POST['fullname'] ?? '') ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Mật khẩu</label>
          <input type="password" name="password" class="form-control" minlength="6" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Nhập lại mật khẩu</label>
          <input type="password" name="password2" class="form-control" required>
        </div>
        <button class="btn btn-success w-100">Đăng ký</button>
      </form>
    </div></div></div></div>
  </main>
<?php include __DIR__ . '/includes/footer.php'; ?>

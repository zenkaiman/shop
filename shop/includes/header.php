<?php
$pageTitle = $pageTitle ?? 'Trang chủ';
$navCategories = (new Category())->getAll();
$navUser = $_SESSION['user'] ?? null;
?>
<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= htmlspecialchars($pageTitle) ?> - <?= htmlspecialchars(SITE_NAME) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>

<body class="bg-light d-flex flex-column min-vh-100">

  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand fw-bold" href="index.php">🛒 <?= htmlspecialchars(SITE_NAME) ?></a>
      <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
      <div class="collapse navbar-collapse" id="nav">
        <ul class="navbar-nav me-auto">
          <li class="nav-item"><a class="nav-link" href="index.php">Trang chủ</a></li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Danh mục</a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="products.php">Tất cả</a></li>
              <?php foreach ($navCategories as $c): ?>
                <li><a class="dropdown-item" href="products.php?cat=<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></a></li>
              <?php endforeach; ?>
            </ul>
          </li>
          <?php if (($navUser['role'] ?? '') === 'admin'): ?>
            <li class="nav-item"><a class="nav-link text-warning" href="admin-products.php">Quản trị</a></li>
          <?php endif; ?>
        </ul>
        <!-- Form tìm kiếm -->
        <form action="searchresult.php" method="GET"
          class="input-group" style="max-width: 440px;">
          <input type="text" name="keyword" class="form-control"
            placeholder="Nhập tên cần tìm">
          <button type="submit" class="btn btn-primary">Tìm</button>
        </form>
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link" href="cart.php">Giỏ hàng <span class="badge bg-danger"><?= array_sum($_SESSION['cart'] ?? []) ?></span></a></li>
          <?php if ($navUser): ?>
            <li class="nav-item"><span class="nav-link text-white">Xin chào, <?= htmlspecialchars($navUser['fullname']) ?></span></li>
            <li class="nav-item"><a class="nav-link" href="logout.php">Đăng xuất</a></li>
          <?php else: ?>
            <li class="nav-item"><a class="nav-link" href="login.php">Đăng nhập</a></li>
            <li class="nav-item"><a class="nav-link" href="register.php">Đăng ký</a></li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>
  <?php showFlash(); ?>
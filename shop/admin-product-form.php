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

$currentImage = $product['image'];
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product = [
        'name'        => trim($_POST['name'] ?? ''),
        'price'       => (int)($_POST['price'] ?? 0),
        'stock'       => max(0, (int)($_POST['stock'] ?? 0)),
        'image'       => $currentImage,
        'description' => trim($_POST['description'] ?? ''),
    ];
    $selected = array_map('intval', $_POST['cats'] ?? []);

    if ($product['name'] === '') {
        $error = 'Vui lòng nhập tên sản phẩm.';
    } elseif ($product['price'] < 0) {
        $error = 'Giá không hợp lệ.';
    } elseif (isset($_FILES['product_image']) && $_FILES['product_image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $file = $_FILES['product_image'];

        // 1. Kiểm tra lỗi upload.
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $uploadErrors = [
                UPLOAD_ERR_INI_SIZE => 'Ảnh vượt quá dung lượng PHP cho phép. Vui lòng chọn ảnh nhỏ hơn 2MB hoặc tăng upload_max_filesize trong php.ini.',
                UPLOAD_ERR_FORM_SIZE => 'Ảnh vượt quá dung lượng cho phép. Vui lòng chọn ảnh nhỏ hơn 2MB.',
                UPLOAD_ERR_PARTIAL => 'Ảnh chỉ được tải lên một phần. Vui lòng thử lại.',
                UPLOAD_ERR_NO_FILE => 'Vui lòng chọn ảnh trước khi lưu.',
                UPLOAD_ERR_NO_TMP_DIR => 'Server thiếu thư mục tạm để nhận ảnh.',
                UPLOAD_ERR_CANT_WRITE => 'Server không thể ghi ảnh. Vui lòng kiểm tra quyền thư mục uploads.',
                UPLOAD_ERR_EXTENSION => 'Quá trình tải ảnh bị chặn bởi extension của PHP.',
            ];
            $error = $uploadErrors[$file['error']] ?? ('Tải ảnh thất bại (mã lỗi ' . (int)$file['error'] . '). Vui lòng thử lại.');
        } else {
            $maxSize = 2 * 1024 * 1024; // 2MB
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $fileName = basename($file['name']);
            $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            $uploadDir = __DIR__ . '/uploads';

            // 2. Giới hạn kích thước file.
            if ($file['size'] <= 0 || $file['size'] > $maxSize) {
                $error = 'Ảnh phải có dung lượng lớn hơn 0 và không vượt quá 2MB.';
            // 3. Kiểm tra file upload thực sự do PHP gửi lên.
            } elseif (!is_uploaded_file($file['tmp_name'])) {
                $error = 'Tệp tải lên không hợp lệ.';
            // 4. Giới hạn phần mở rộng file.
            } elseif (!in_array($extension, $allowedExtensions, true)) {
                $error = 'Chỉ chấp nhận ảnh JPG, JPEG, PNG, GIF hoặc WEBP.';
            } else {
                $imageInfo = @getimagesize($file['tmp_name']);
                $mimeType = function_exists('mime_content_type')
                    ? mime_content_type($file['tmp_name'])
                    : ($imageInfo['mime'] ?? '');

                // 5. Kiểm tra MIME và xác nhận tệp thực sự là ảnh.
                if (!$imageInfo
                    || !in_array($mimeType, $allowedMimeTypes, true)
                    || !in_array($imageInfo['mime'], $allowedMimeTypes, true)) {
                    $error = 'Nội dung file không phải ảnh hợp lệ.';
                // 6. Kiểm tra thư mục lưu trữ.
                } elseif (!is_dir($uploadDir) && !@mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
                    $error = 'Không thể tạo thư mục lưu ảnh.';
                } elseif (!is_writable($uploadDir)) {
                    $error = 'Thư mục lưu ảnh không có quyền ghi.';
                } else {
                    // 7. Tạo tên mới và kiểm tra file đã tồn tại để tránh ghi đè.
                    do {
                        $newName = 'product_' . date('Ymd_His') . '_' . bin2hex(random_bytes(8)) . '.' . $extension;
                        $targetFile = $uploadDir . '/' . $newName;
                    } while (file_exists($targetFile));

                    // 8. Lưu file vào thư mục uploads.
                    if (!@move_uploaded_file($file['tmp_name'], $targetFile)) {
                        $error = 'Không thể lưu ảnh. Vui lòng thử lại.';
                    } else {
                        $product['image'] = 'uploads/' . $newName;
                    }
                }
            }
        }
    } elseif (isset($_POST['remove_image'])) {
        $product['image'] = '';
    }

    if ($error === '') {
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
      <form method="post" enctype="multipart/form-data" class="row g-3">
        <div class="col-md-6"><label class="form-label">Tên sản phẩm</label><input name="name" class="form-control" value="<?= htmlspecialchars($product['name']) ?>" required></div>
        <div class="col-md-3"><label class="form-label">Giá (₫)</label><input type="number" name="price" min="0" class="form-control" value="<?= htmlspecialchars($product['price']) ?>" required></div>
        <div class="col-md-3"><label class="form-label">Tồn kho</label><input type="number" name="stock" min="0" class="form-control" value="<?= htmlspecialchars($product['stock']) ?>"></div>
        <div class="col-12">
          <label class="form-label" for="product_image">Tải ảnh lên</label>
          <input type="hidden" name="MAX_FILE_SIZE" value="2097152">
          <input type="file" name="product_image" id="product_image" class="form-control" accept="image/jpeg,image/png,image/gif,image/webp" aria-describedby="imageHelp">
          <div class="form-text" id="imageHelp">JPG, JPEG, PNG, GIF hoặc WEBP, tối đa 2MB. Ảnh được lưu vào thư mục uploads.</div>
          <div class="product-image-preview-wrap">
            <img id="productImagePreview" <?= $product['image'] !== '' ? 'src="' . htmlspecialchars($product['image']) . '"' : '' ?> alt="Ảnh sản phẩm hiện tại" class="product-image-preview" <?= $product['image'] === '' ? 'hidden' : '' ?>>
            <label for="remove_image" class="product-image-remove" <?= $product['image'] === '' ? 'hidden' : '' ?>>
              <input type="checkbox" name="remove_image" value="1" id="remove_image">
              Xóa ảnh hiện tại
            </label>
          </div>
        </div>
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
  <script>
    const imageInput = document.getElementById('product_image');
    const imagePreview = document.getElementById('productImagePreview');
    const removeImageOption = document.querySelector('.product-image-remove');
    const removeImage = document.getElementById('remove_image');
    const originalImage = imagePreview.getAttribute('src') || '';
    const maxImageSize = 2 * 1024 * 1024;
    let selectedImageUrl = '';

    function showImage(src) {
      imagePreview.src = src;
      imagePreview.hidden = !src;
      removeImageOption.hidden = !src;
    }

    imageInput.addEventListener('change', () => {
      if (selectedImageUrl) {
        URL.revokeObjectURL(selectedImageUrl);
        selectedImageUrl = '';
      }

      const file = imageInput.files[0];
      if (file && file.size > maxImageSize) {
        imageInput.setCustomValidity('Ảnh không được vượt quá 2MB. Vui lòng chọn ảnh nhỏ hơn.');
        imageInput.reportValidity();
        showImage(originalImage);
        return;
      }

      imageInput.setCustomValidity('');
      if (file && file.type.startsWith('image/')) {
        selectedImageUrl = URL.createObjectURL(file);
        showImage(selectedImageUrl);
        removeImage.checked = false;
      } else {
        showImage(originalImage);
        removeImage.checked = false;
      }
    });

    removeImage.addEventListener('change', () => {
      if (removeImage.checked) {
        imagePreview.hidden = true;
      } else {
        showImage(selectedImageUrl || originalImage);
      }
    });

    window.addEventListener('beforeunload', () => {
      if (selectedImageUrl) URL.revokeObjectURL(selectedImageUrl);
    });
  </script>
<?php include __DIR__ . '/includes/footer.php'; ?>

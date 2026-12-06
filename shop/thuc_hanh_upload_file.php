<?php
$message = '';
$messageType = 'info';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_FILES['fileUpload']) || $_FILES['fileUpload']['error'] === UPLOAD_ERR_NO_FILE) {
        $message = 'Vui lòng chọn file trước khi upload.';
        $messageType = 'warning';
    } else {
        $file = $_FILES['fileUpload'];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $message = 'Có lỗi xảy ra khi upload file. Mã lỗi: ' . (int)$file['error'];
            $messageType = 'danger';
        } else {
            $targetDir = __DIR__ . '/uploads';
            $fileName = basename($file['name']);
            $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            $allowedExtensions = ['jpg', 'jpeg', 'png'];
            $allowedMimeTypes = ['image/jpeg', 'image/png'];
            $maxSize = 2 * 1024 * 1024; // 2MB

            if ($file['size'] <= 0 || $file['size'] > $maxSize) {
                $message = 'File vượt quá kích thước cho phép (tối đa 2MB).';
                $messageType = 'danger';
            } elseif (!is_uploaded_file($file['tmp_name'])) {
                $message = 'File upload không hợp lệ.';
                $messageType = 'danger';
            } elseif (!in_array($extension, $allowedExtensions, true)) {
                $message = 'Chỉ cho phép upload file JPG, JPEG hoặc PNG.';
                $messageType = 'danger';
            } else {
                $mimeType = function_exists('mime_content_type')
                    ? mime_content_type($file['tmp_name'])
                    : '';

                if (!in_array($mimeType, $allowedMimeTypes, true)) {
                    $message = 'Loại file không hợp lệ (MIME type bị cấm).';
                    $messageType = 'danger';
                } elseif (!is_dir($targetDir) && !@mkdir($targetDir, 0755, true) && !is_dir($targetDir)) {
                    $message = 'Không thể tạo thư mục uploads.';
                    $messageType = 'danger';
                } elseif (!is_writable($targetDir)) {
                    $message = 'Thư mục uploads không có quyền ghi.';
                    $messageType = 'danger';
                } else {
                    do {
                        $newName = date('Ymd_His') . '_' . bin2hex(random_bytes(8)) . '_' . $fileName;
                        $targetFile = $targetDir . '/' . $newName;
                    } while (file_exists($targetFile));

                    if (@move_uploaded_file($file['tmp_name'], $targetFile)) {
                        $message = 'Upload thành công! File được lưu với tên: ' . $newName;
                        $messageType = 'success';
                    } else {
                        $message = 'Không thể lưu file upload.';
                        $messageType = 'danger';
                    }
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Thực hành upload file</title>
</head>
<body>
  <h2>Thực hành upload file</h2>
  <?php if ($message !== ''): ?>
    <p style="color: <?= $messageType === 'success' ? 'green' : ($messageType === 'danger' ? 'red' : 'orange') ?>">
      <?= htmlspecialchars($message) ?>
    </p>
  <?php endif; ?>
  <form action="thuc_hanh_upload_file.php" method="POST" enctype="multipart/form-data">
    <label for="fileUpload">Chọn file:</label>
    <input type="file" name="fileUpload" id="fileUpload" accept="image/jpeg,image/png">
    <button type="submit">Upload</button>
  </form>
</body>
</html>

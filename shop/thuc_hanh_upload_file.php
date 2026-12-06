<form action="thuc_hanh_upload_file.php" method="POST" enctype="multipart/form-data">
<label>Chọn file:</label>
<input type="file" name="fileUpload"><br>
<button type="submit">Upload</button>
</form>

<?php
if (isset($_FILES['fileUpload'])) {
 $sourceFile = $_FILES['fileUpload']["tmp_name"];
$targetFile = "uploads/" . basename($_FILES['fileUpload']['name']);
if (move_uploaded_file($sourceFile, $targetFile)) {
echo "Tải lên thành công!";
} else {
echo "Tải lên thất bại!";
}
}
?>
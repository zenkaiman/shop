-- Chạy file này một lần trên CSDL shop_db đang sử dụng.
ALTER TABLE products
  ADD COLUMN image_data LONGBLOB NULL AFTER image,
  ADD COLUMN image_mime VARCHAR(50) NULL AFTER image_data;

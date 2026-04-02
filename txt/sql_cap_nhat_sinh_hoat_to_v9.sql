-- Chạy file SQL này trước khi dùng bản mã nguồn v9
-- Mục đích:
-- 1) Bổ sung cột lưu chi tiết cho 2 nội dung sinh hoạt tổ có textbox đi kèm.
-- 2) Chuẩn hóa nội dung "Giải đáp..." trong danh mục.
-- 3) Thêm mới nội dung "Phổ biến chính sách và triển khai văn bản mới" nếu chưa có.

ALTER TABLE bao_cao_sinh_hoat_to
    ADD COLUMN IF NOT EXISTS nd_giai_dap_quy_dinh_vay TEXT NULL AFTER nd_doi_chieu_so_tien_chenh_lech,
    ADD COLUMN IF NOT EXISTS nd_pho_bien_chinh_sach_van_ban_moi TEXT NULL AFTER nd_giai_dap_quy_dinh_vay;

UPDATE noi_dung_sinh_hoat_to
SET noidung = 'Giải đáp thắc mắc về quy định cho vay của NHCSXH'
WHERE id = 4;

INSERT INTO noi_dung_sinh_hoat_to(noidung, hieuluc)
SELECT 'Phổ biến chính sách và triển khai văn bản mới', 'T'
WHERE NOT EXISTS (
    SELECT 1
    FROM noi_dung_sinh_hoat_to
    WHERE TRIM(LOWER(noidung)) = TRIM(LOWER('Phổ biến chính sách và triển khai văn bản mới'))
);

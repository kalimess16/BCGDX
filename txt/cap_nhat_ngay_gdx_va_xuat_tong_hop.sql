-- CẬP NHẬT NGÀY GIAO DỊCH XÃ, BẢNG BAO_CAO_GIAO_BAN VÀ CHỨC NĂNG XUẤT TỔNG HỢP
SET NAMES utf8mb4;

SET @co_cot_diem_ngay := (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'diem_gdx' AND COLUMN_NAME = 'ngay_gdx');
SET @sql_diem_ngay := IF(@co_cot_diem_ngay = 0, 'ALTER TABLE diem_gdx ADD COLUMN ngay_gdx TINYINT NOT NULL DEFAULT 1 AFTER xa_phuong', 'SELECT 1');
PREPARE stmt_diem_ngay FROM @sql_diem_ngay; EXECUTE stmt_diem_ngay; DEALLOCATE PREPARE stmt_diem_ngay;

SET @co_cot_bg_ma_xa := (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'bao_cao_giao_ban' AND COLUMN_NAME = 'ma_xa');
SET @sql_bg_ma_xa := IF(@co_cot_bg_ma_xa = 0, 'ALTER TABLE bao_cao_giao_ban ADD COLUMN ma_xa VARCHAR(50) DEFAULT '''' AFTER ten_pgd', 'SELECT 1');
PREPARE stmt_bg_ma_xa FROM @sql_bg_ma_xa; EXECUTE stmt_bg_ma_xa; DEALLOCATE PREPARE stmt_bg_ma_xa;

SET @co_cot_bg_ngay := (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'bao_cao_giao_ban' AND COLUMN_NAME = 'ngay_gdx');
SET @sql_bg_ngay := IF(@co_cot_bg_ngay = 0, 'ALTER TABLE bao_cao_giao_ban ADD COLUMN ngay_gdx DATE NULL AFTER xa_phuong', 'SELECT 1');
PREPARE stmt_bg_ngay FROM @sql_bg_ngay; EXECUTE stmt_bg_ngay; DEALLOCATE PREPARE stmt_bg_ngay;

UPDATE bao_cao_giao_ban bg
INNER JOIN diem_gdx dg ON dg.ma_diem_gdx = bg.ma_diem_gdx
SET bg.ma_xa = CASE WHEN COALESCE(bg.ma_xa,'') = '' THEN dg.ma_xa ELSE bg.ma_xa END,
    bg.ngay_gdx = CASE
        WHEN bg.ngay_gdx IS NULL OR bg.ngay_gdx = '0000-00-00' THEN STR_TO_DATE(CONCAT(LPAD(COALESCE(NULLIF(dg.ngay_gdx,0),1),2,'0'),'/', bg.thang_bao_cao), '%d/%m/%Y')
        ELSE bg.ngay_gdx
    END;

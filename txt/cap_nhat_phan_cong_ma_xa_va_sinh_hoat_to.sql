SET @co_cot_ma_xa := (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'phan_cong_can_bo'
      AND COLUMN_NAME = 'ma_xa'
);

SET @sql_add_ma_xa := IF(
    @co_cot_ma_xa = 0,
    'ALTER TABLE phan_cong_can_bo ADD COLUMN ma_xa VARCHAR(50) DEFAULT '''' AFTER ten_pgd',
    'SELECT 1'
);
PREPARE stmt_add_ma_xa FROM @sql_add_ma_xa;
EXECUTE stmt_add_ma_xa;
DEALLOCATE PREPARE stmt_add_ma_xa;

SET @co_index_ma_xa := (
    SELECT COUNT(*)
    FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'phan_cong_can_bo'
      AND INDEX_NAME = 'idx_pc_maxa'
);

SET @sql_add_index_ma_xa := IF(
    @co_index_ma_xa = 0,
    'CREATE INDEX idx_pc_maxa ON phan_cong_can_bo (ma_xa)',
    'SELECT 1'
);
PREPARE stmt_add_index_ma_xa FROM @sql_add_index_ma_xa;
EXECUTE stmt_add_index_ma_xa;
DEALLOCATE PREPARE stmt_add_index_ma_xa;

UPDATE phan_cong_can_bo pc
INNER JOIN diem_gdx dg ON dg.ma_diem_gdx = pc.ma_diem_gdx
SET pc.ma_xa = dg.ma_xa,
    pc.xa_phuong = dg.xa_phuong,
    pc.ma_pgd = dg.ma_pgd,
    pc.ten_pgd = dg.ten_pgd,
    pc.ten_diem_gdx = dg.ten_diem_gdx,
    pc.ngay_cap_nhat = NOW()
WHERE IFNULL(pc.ma_xa, '') = '' OR IFNULL(pc.xa_phuong, '') = '';

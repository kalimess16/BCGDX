-- CẬP NHẬT DANH MỤC ĐIỂM GIAO DỊCH XÃ TỪ FILE diem_gdx.xlsx
-- File nguồn hiện không có cột ngày giao dịch, nên script tạo sẵn cột ngay_gdx và gán mặc định = 1.
-- Có thể chỉnh lại ngày tại menu Danh mục Điểm GDX sau khi cập nhật.

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE IF NOT EXISTS danh_muc_pos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ma_pos VARCHAR(30) NOT NULL UNIQUE,
    ten_pos VARCHAR(255) NOT NULL,
    trang_thai TINYINT NOT NULL DEFAULT 1,
    ngay_tao DATETIME NULL,
    ngay_cap_nhat DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS diem_gdx (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ma_diem_gdx VARCHAR(50) NOT NULL UNIQUE,
    ten_diem_gdx VARCHAR(255) NOT NULL,
    ma_pgd VARCHAR(30) DEFAULT '',
    ten_pgd VARCHAR(255) DEFAULT '',
    ma_xa VARCHAR(50) DEFAULT '',
    xa_phuong VARCHAR(255) DEFAULT '',
    ngay_gdx TINYINT NOT NULL DEFAULT 1,
    trang_thai TINYINT NOT NULL DEFAULT 1,
    ngay_tao DATETIME NULL,
    ngay_cap_nhat DATETIME NULL,
    INDEX idx_diem_pgd (ma_pgd),
    INDEX idx_diem_maxa (ma_xa),
    INDEX idx_diem_xa (xa_phuong)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS bao_cao_giao_ban (
    id INT AUTO_INCREMENT PRIMARY KEY,
    thang_bao_cao VARCHAR(7) NOT NULL,
    ma_pgd VARCHAR(30) DEFAULT '',
    ten_pgd VARCHAR(255) DEFAULT '',
    ma_xa VARCHAR(50) DEFAULT '',
    ma_diem_gdx VARCHAR(50) NOT NULL,
    ten_diem_gdx VARCHAR(255) DEFAULT '',
    xa_phuong VARCHAR(255) DEFAULT '',
    ngay_gdx DATE NULL,
    id_nguoi_nhap INT NOT NULL,
    ten_dang_nhap VARCHAR(100) DEFAULT '',
    ho_ten_nguoi_nhap VARCHAR(255) DEFAULT '',
    trang_thai_phe_duyet VARCHAR(30) DEFAULT 'cho_phe_duyet',
    ngay_tao DATETIME NULL,
    ngay_cap_nhat DATETIME NULL,
    UNIQUE KEY uq_giao_ban_thang_diem (thang_bao_cao, ma_diem_gdx)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

SET @co_cot_ma_xa := (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'diem_gdx' AND COLUMN_NAME = 'ma_xa'
);
SET @sql_them_ma_xa := IF(@co_cot_ma_xa = 0, 'ALTER TABLE diem_gdx ADD COLUMN ma_xa VARCHAR(50) DEFAULT '''' AFTER ten_pgd', 'SELECT 1');
PREPARE stmt_them_ma_xa FROM @sql_them_ma_xa; EXECUTE stmt_them_ma_xa; DEALLOCATE PREPARE stmt_them_ma_xa;

SET @co_cot_xa_phuong := (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'diem_gdx' AND COLUMN_NAME = 'xa_phuong'
);
SET @sql_them_xa_phuong := IF(@co_cot_xa_phuong = 0, 'ALTER TABLE diem_gdx ADD COLUMN xa_phuong VARCHAR(255) DEFAULT '''' AFTER ma_xa', 'SELECT 1');
PREPARE stmt_them_xa_phuong FROM @sql_them_xa_phuong; EXECUTE stmt_them_xa_phuong; DEALLOCATE PREPARE stmt_them_xa_phuong;

SET @co_cot_ngay_gdx := (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'diem_gdx' AND COLUMN_NAME = 'ngay_gdx'
);
SET @sql_them_ngay_gdx := IF(@co_cot_ngay_gdx = 0, 'ALTER TABLE diem_gdx ADD COLUMN ngay_gdx TINYINT NOT NULL DEFAULT 1 AFTER xa_phuong', 'SELECT 1');
PREPARE stmt_them_ngay_gdx FROM @sql_them_ngay_gdx; EXECUTE stmt_them_ngay_gdx; DEALLOCATE PREPARE stmt_them_ngay_gdx;

SET @co_cot_bg_ma_xa := (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'bao_cao_giao_ban' AND COLUMN_NAME = 'ma_xa'
);
SET @sql_them_bg_ma_xa := IF(@co_cot_bg_ma_xa = 0, 'ALTER TABLE bao_cao_giao_ban ADD COLUMN ma_xa VARCHAR(50) DEFAULT '''' AFTER ten_pgd', 'SELECT 1');
PREPARE stmt_them_bg_ma_xa FROM @sql_them_bg_ma_xa; EXECUTE stmt_them_bg_ma_xa; DEALLOCATE PREPARE stmt_them_bg_ma_xa;

SET @co_cot_bg_ngay_gdx := (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'bao_cao_giao_ban' AND COLUMN_NAME = 'ngay_gdx'
);
SET @sql_them_bg_ngay_gdx := IF(@co_cot_bg_ngay_gdx = 0, 'ALTER TABLE bao_cao_giao_ban ADD COLUMN ngay_gdx DATE NULL AFTER xa_phuong', 'SELECT 1');
PREPARE stmt_them_bg_ngay_gdx FROM @sql_them_bg_ngay_gdx; EXECUTE stmt_them_bg_ngay_gdx; DEALLOCATE PREPARE stmt_them_bg_ngay_gdx;

DELETE FROM danh_muc_pos;
ALTER TABLE danh_muc_pos AUTO_INCREMENT = 1;
INSERT INTO danh_muc_pos(ma_pos, ten_pos, trang_thai, ngay_tao, ngay_cap_nhat) VALUES
('003320','PGD Phú Ninh',1,NOW(),NOW()),
('003321','PGD Tây Giang',1,NOW(),NOW()),
('003322','PGD Nam Trà My',1,NOW(),NOW()),
('003323','PGD Điện Bàn',1,NOW(),NOW()),
('003324','PGD Duy Xuyên',1,NOW(),NOW()),
('003325','PGD Thăng Bình',1,NOW(),NOW()),
('003326','PGD Quế Sơn',1,NOW(),NOW()),
('003327','PGD Bắc Trà My',1,NOW(),NOW()),
('003328','PGD Đại Lộc',1,NOW(),NOW()),
('003329','PGD Núi Thành',1,NOW(),NOW()),
('003330','PGD Quảng Nam',1,NOW(),NOW()),
('003331','PGD Tiên Phước',1,NOW(),NOW()),
('003332','PGD Hội An',1,NOW(),NOW()),
('003333','PGD Nam Giang',1,NOW(),NOW()),
('003334','PGD Phước Sơn',1,NOW(),NOW()),
('003335','PGD Hiệp Đức',1,NOW(),NOW()),
('003336','PGD Đông Giang',1,NOW(),NOW()),
('003401','Hội sở CN Đà Nẵng',1,NOW(),NOW()),
('003420','PGD Thanh Khê',1,NOW(),NOW()),
('003430','PGD Liên Chiểu',1,NOW(),NOW()),
('003440','PGD Sơn Trà',1,NOW(),NOW()),
('003450','PGD Ngũ Hành Sơn',1,NOW(),NOW()),
('003460','PGD Hòa Vang',1,NOW(),NOW()),
('003470','PGD Cẩm Lệ',1,NOW(),NOW());

DROP TEMPORARY TABLE IF EXISTS tmp_diem_gdx_import;
CREATE TEMPORARY TABLE tmp_diem_gdx_import (
    ma_diem_gdx VARCHAR(50) NOT NULL,
    ten_diem_gdx VARCHAR(255) NOT NULL,
    ma_pgd VARCHAR(30) DEFAULT '',
    ten_pgd VARCHAR(255) DEFAULT '',
    ma_xa VARCHAR(50) DEFAULT '',
    xa_phuong VARCHAR(255) DEFAULT '',
    ngay_gdx TINYINT NOT NULL DEFAULT 1,
    trang_thai TINYINT NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO tmp_diem_gdx_import(ma_diem_gdx, ten_diem_gdx, ma_pgd, ten_pgd, ma_xa, xa_phuong, ngay_gdx, trang_thai) VALUES
('TXN0342202','Ch ơm','003321','PGD Tây Giang','340022','Hùng Sơn',1,1,NOW(),NOW()),
('TXN0348001','Tây Giang','003321','PGD Tây Giang','340080','Tây Giang',1,1,NOW(),NOW()),
('TXN0347201','Trà Nam','003322','PGD Nam Trà My','340072','Trà Linh',1,1,NOW(),NOW()),
('TXN0340601','An Thắng','003323','PGD Điện Bàn','340006','An Thắng',1,1,NOW(),NOW()),
('TXN0348802','Điện Nam Đông','003323','PGD Điện Bàn','340088','Điện Bàn Đông',1,1,NOW(),NOW()),
('TXN0348804','Điện Bàn Đông','003323','PGD Điện Bàn','340088','Điện Bàn Đông',1,1,NOW(),NOW()),
('TXN0348805','Điện Nam Bắc','003323','PGD Điện Bàn','340088','Điện Bàn Đông',1,1,NOW(),NOW()),
('TXN0340201','Duy Vinh','003324','PGD Duy Xuyên','340002','Nam phước',1,1,NOW(),NOW()),
('TXN0346105','Bình Triều','003325','PGD Thăng Bình','340061','Thăng An',1,1,NOW(),NOW()),
('TXN0349201','Bình Định','003325','PGD Thăng Bình','340092','Đồng Dương',1,1,NOW(),NOW()),
('TXN0349202','Bình Lãnh','003325','PGD Thăng Bình','340092','Đồng Dương',1,1,NOW(),NOW()),
('TXN0348402','Quế Xuân 1','003326','PGD Quế Sơn','340084','Xuân Phú',1,1,NOW(),NOW()),
('TXN0344702','Quế Lâm','003326','PGD Quế Sơn','340047','Quế Phước',1,1,NOW(),NOW()),
('TXN0347501','Trà Tân','003327','PGD Bắc Trà My','340075','Trà Tân',1,1,NOW(),NOW()),
('TXN0344010','Đại Tân','003328','PGD Đại Lộc','340040','Phú Thuận',1,1,NOW(),NOW()),
('TXN0346603','Đại Hưng','003328','PGD Đại Lộc','340066','Thượng Đức',1,1,NOW(),NOW()),
('TXN0349003','Đại Nghĩa','003328','PGD Đại Lộc','340090','Đại Lộc',1,1,NOW(),NOW()),
('TXN0345403','Tam Anh Bắc','003329','PGD Núi Thành','340054','Tam Anh',1,1,NOW(),NOW()),
('TXN0345601','Tam Kỳ','003330','PGD Quảng Nam','340056','Tam Kỳ',1,1,NOW(),NOW()),
('TXN0344601','An Phú','003330','PGD Quảng Nam','340046','Quảng Phú',1,1,NOW(),NOW()),
('TXN0342301','Hương Trà','003330','PGD Quảng Nam','340023','Hương Trà',1,1,NOW(),NOW()),
('TXN0340802','Tam Thăng','003330','PGD Quảng Nam','340008','Bàn Thạch',1,1,NOW(),NOW()),
('TXN0345201','Tiên Hà','003331','PGD Tiên Phước','340052','Sơn Cẩm Hà',1,1,NOW(),NOW()),
('TXN0342802','Cẩm Thanh','003332','PGD Hội An','340028','Hội An Đông',1,1,NOW(),NOW()),
('TXN0347901','Tân Hiệp','003332','PGD Hội An','340079','Tân Hiệp',1,1,NOW(),NOW()),
('TXN0343102','Chơ Chun','003333','PGD Nam Giang','340031','La Êê',1,1,NOW(),NOW()),
('TXN0343402','Zuôih','003333','PGD Nam Giang','340034','Nam Giang',1,1,NOW(),NOW()),
('TXN0341502','Quế Tân','003335','PGD Hiệp Đức','340015','Hiệp Đức',1,1,NOW(),NOW()),
('TXN0345005','Sông Kôn 1','003336','PGD Đông Giang','340050','Sông Kôn',1,1,NOW(),NOW()),
('TXN0345905','Thanh Khê Đông','003420','PGD Thanh Khê','340059','Thanh Khê',1,1,NOW(),NOW()),
('TXN0340403','An Hải','003440','PGD Sơn Trà','340004','An Hải',1,1,NOW(),NOW()),
('TXN0345302','Nại Hiên Đông','003440','PGD Sơn Trà','340053','Sơn Trà',1,1,NOW(),NOW()),
('TXN0343601','Mỹ An','003450','PGD Ngũ Hành Sơn','340036','Ngũ Hành Sơn',1,1,NOW(),NOW()),
('TXN0340301','A Vương 1','003321','PGD Tây Giang','340003','A Vương',1,1,NOW(),NOW()),
('TXN0340603','Điện Thắng Nam','003323','PGD Điện Bàn','340006','An Thắng',1,1,NOW(),NOW()),
('TXN0348602','Điện Bàn Bắc','003323','PGD Điện Bàn','340086','Điện Bàn Bắc',1,1,NOW(),NOW()),
('TXN0348701','Điện Hồng','003323','PGD Điện Bàn','340087','Điện Bàn Tây',1,1,NOW(),NOW()),
('TXN0348703','Điện Phước','003323','PGD Điện Bàn','340087','Điện Bàn Tây',1,1,NOW(),NOW()),
('TXN0341302','Duy Sơn','003324','PGD Duy Xuyên','340013','Duy Xuyên',1,1,NOW(),NOW()),
('TXN0341303','Duy Trinh','003324','PGD Duy Xuyên','340013','Duy Xuyên',1,1,NOW(),NOW()),
('TXN0346001','Duy Châu','003324','PGD Duy Xuyên','340060','Thu Bồn',1,1,NOW(),NOW()),
('TXN0346203','Bình Quý','003325','PGD Thăng Bình','340062','Thăng Bình',1,1,NOW(),NOW()),
('TXN0346502','Thăng Điền','003325','PGD Thăng Bình','340065','Thăng Điền',1,1,NOW(),NOW()),
('TXN0348401','Xuân Phú','003326','PGD Quế Sơn','340084','Xuân Phú',1,1,NOW(),NOW()),
('TXN0343701','Quế Lộc','003326','PGD Quế Sơn','340037','Nông Sơn',1,1,NOW(),NOW()),
('TXN0344802','Quế Minh','003326','PGD Quế Sơn','340048','Quế Sơn',1,1,NOW(),NOW()),
('TXN0344803','Quế An','003326','PGD Quế Sơn','340048','Quế Sơn',1,1,NOW(),NOW()),
('TXN0344901','Quế Mỹ','003326','PGD Quế Sơn','340049','Quế Sơn Trung',1,1,NOW(),NOW()),
('TXN0344902','Quế Châu','003326','PGD Quế Sơn','340049','Quế Sơn Trung',1,1,NOW(),NOW()),
('TXN0344904','Quế Sơn Trung','003326','PGD Quế Sơn','340049','Quế Sơn Trung',1,1,NOW(),NOW()),
('TXN0347302','Trà Liên','003327','PGD Bắc Trà My','340073','Trà Liên',1,1,NOW(),NOW()),
('TXN0347801','Trà Đốc','003327','PGD Bắc Trà My','340078','Trà Đốc',1,1,NOW(),NOW()),
('TXN0344008','Phú Thuận','003328','PGD Đại Lộc','340040','Phú Thuận',1,1,NOW(),NOW()),
('TXN0349005','Đại An','003328','PGD Đại Lộc','340090','Đại Lộc',1,1,NOW(),NOW()),
('TXN0345501','Tam Hải','003329','PGD Núi Thành','340055','Tam Hải',1,1,NOW(),NOW()),
('TXN0343802','Núi Thành','003329','PGD Núi Thành','340038','Núi Thành',1,1,NOW(),NOW()),
('TXN0342302','Hoà Hương','003330','PGD Quảng Nam','340023','Hương Trà',1,1,NOW(),NOW()),
('TXN0342303','Tam Ngọc','003330','PGD Quảng Nam','340023','Hương Trà',1,1,NOW(),NOW()),
('TXN0346901','Tiên Thọ','003331','PGD Tiên Phước','340069','Tiên Phước',1,1,NOW(),NOW()),
('TXN0342601','Minh An','003332','PGD Hội An','340026','Hội An',1,1,NOW(),NOW()),
('TXN0342703','Cẩm An','003332','PGD Hội An','340027','Hội An Tây',1,1,NOW(),NOW()),
('TXN0342803','Cửa Đại','003332','PGD Hội An','340028','Hội An Đông',1,1,NOW(),NOW()),
('TXN0340903','Tà Pơơ','003333','PGD Nam Giang','340009','Bến Giằng',1,1,NOW(),NOW()),
('TXN0342902','Phước Xuân','003334','PGD Phước Sơn','340029','Khâm Đức',1,1,NOW(),NOW()),
('TXN0344201','Phước Hiệp','003334','PGD Phước Sơn','340042','Phước Hiệp',1,1,NOW(),NOW()),
('TXN0345102','Tư','003336','PGD Đông Giang','340051','Sông Vàng',1,1,NOW(),NOW()),
('TXN0348901','Đông Giang','003336','PGD Đông Giang','340089','Đông Giang',1,1,NOW(),NOW()),
('TXN0345903','Thanh Khê','003420','PGD Thanh Khê','340059','Thanh Khê',1,1,NOW(),NOW()),
('TXN0343202','Hòa Liên','003430','PGD Liên Chiểu','340032','Liên Chiểu',1,1,NOW(),NOW()),
('TXN0342503','Hòa Bắc','003430','PGD Liên Chiểu','340025','Hải Vân',1,1,NOW(),NOW()),
('TXN0341202','Hòa Thọ Tây','003470','PGD Cẩm Lệ','340012','Cẩm Lệ',1,1,NOW(),NOW()),
('TXN0341203','Hòa Thọ Đông','003470','PGD Cẩm Lệ','340012','Cẩm Lệ',1,1,NOW(),NOW()),
('TXN0348101','Tây Hồ','003320','PGD Phú Ninh','340081','Tây Hồ',1,1,NOW(),NOW()),
('TXN0341101','Tam Thái','003320','PGD Phú Ninh','340011','Chiên Đàn',1,1,NOW(),NOW()),
('TXN0341102','Tam Đàn','003320','PGD Phú Ninh','340011','Chiên Đàn',1,1,NOW(),NOW()),
('TXN0341103','Chiên Đàn','003320','PGD Phú Ninh','340011','Chiên Đàn',1,1,NOW(),NOW()),
('TXN0348601','Điện Tiến','003323','PGD Điện Bàn','340086','Điện Bàn Bắc',1,1,NOW(),NOW()),
('TXN0340114','Duy Thành','003324','PGD Duy Xuyên','340001','Duy Nghĩa',1,1,NOW(),NOW()),
('TXN0346101','Bình Đào','003325','PGD Thăng Bình','340061','Thăng An',1,1,NOW(),NOW()),
('TXN0346103','Bình Giang','003325','PGD Thăng Bình','340061','Thăng An',1,1,NOW(),NOW()),
('TXN0346104','Bình Minh','003325','PGD Thăng Bình','340061','Thăng An',1,1,NOW(),NOW()),
('TXN0348301','Vu Gia','003328','PGD Đại Lộc','340083','Vu Gia',1,1,NOW(),NOW()),
('TXN0349002','Đại Hòa','003328','PGD Đại Lộc','340090','Đại Lộc',1,1,NOW(),NOW()),
('TXN0345703','Tam Mỹ','003329','PGD Núi Thành','340057','Tam Mỹ',1,1,NOW(),NOW()),
('TXN0343805','Tam Giang','003329','PGD Núi Thành','340038','Núi Thành',1,1,NOW(),NOW()),
('TXN0349301','Đức Phú','003329','PGD Núi Thành','340093','Đức Phú',1,1,NOW(),NOW()),
('TXN0343302','Tiên Lãnh','003331','PGD Tiên Phước','340033','Lãnh Ngọc',1,1,NOW(),NOW()),
('TXN0342602','Cẩm Phô','003332','PGD Hội An','340026','Hội An',1,1,NOW(),NOW()),
('TXN0342701','Cẩm Hà','003332','PGD Hội An','340027','Hội An Tây',1,1,NOW(),NOW()),
('TXN0343010','La Dêê','003333','PGD Nam Giang','340030','La Dêê',1,1,NOW(),NOW()),
('TXN0343011','Đắc Tôi','003333','PGD Nam Giang','340030','La Dêê',1,1,NOW(),NOW()),
('TXN0343401','Nam Giang','003333','PGD Nam Giang','340034','Nam Giang',1,1,NOW(),NOW()),
('TXN0344403','Phước Lộc','003334','PGD Phước Sơn','340044','Phước Thành',1,1,NOW(),NOW()),
('TXN0345007','Sông Kôn','003336','PGD Đông Giang','340050','Sông Kôn',1,1,NOW(),NOW()),
('TXN0341008','Bến Hiên','003336','PGD Đông Giang','340010','Bến Hiên',1,1,NOW(),NOW()),
('TXN0348903','A Rooi','003336','PGD Đông Giang','340089','Đông Giang',1,1,NOW(),NOW()),
('TXN0348904','Zà Hung','003336','PGD Đông Giang','340089','Đông Giang',1,1,NOW(),NOW()),
('TXN0345901','Thạc Gián','003420','PGD Thanh Khê','340059','Thanh Khê',1,1,NOW(),NOW()),
('TXN0340402','An Hải Nam','003440','PGD Sơn Trà','340004','An Hải',1,1,NOW(),NOW()),
('TXN0343604','Ngũ Hành Sơn','003450','PGD Ngũ Hành Sơn','340036','Ngũ Hành Sơn',1,1,NOW(),NOW()),
('TXN0340701','Bà Nà','003460','PGD Hòa Vang','340007','Bà Nà',1,1,NOW(),NOW()),
('TXN0340702','Hoà Ninh','003460','PGD Hòa Vang','340007','Bà Nà',1,1,NOW(),NOW()),
('TXN0343901','Phú Ninh','003320','PGD Phú Ninh','340039','Phú Ninh',1,1,NOW(),NOW()),
('TXN0348102','Tam Lộc','003320','PGD Phú Ninh','340081','Tây Hồ',1,1,NOW(),NOW()),
('TXN0340302','A Vương','003321','PGD Tây Giang','340003','A Vương',1,1,NOW(),NOW()),
('TXN0348004','Dang','003321','PGD Tây Giang','340080','Tây Giang',1,1,NOW(),NOW()),
('TXN0347601','Trà Tập','003322','PGD Nam Trà My','340076','Trà Tập',1,1,NOW(),NOW()),
('TXN0347602','Trà Cang','003322','PGD Nam Trà My','340076','Trà Tập',1,1,NOW(),NOW()),
('TXN0348603','Điện Thắng Bắc','003323','PGD Điện Bàn','340086','Điện Bàn Bắc',1,1,NOW(),NOW()),
('TXN0348803','Điện Ngọc','003323','PGD Điện Bàn','340088','Điện Bàn Đông',1,1,NOW(),NOW()),
('TXN0340113','Duy Nghĩa','003324','PGD Duy Xuyên','340001','Duy Nghĩa',1,1,NOW(),NOW()),
('TXN0340202','Duy Phước','003324','PGD Duy Xuyên','340002','Nam phước',1,1,NOW(),NOW()),
('TXN0346002','Thu Bồn','003324','PGD Duy Xuyên','340060','Thu Bồn',1,1,NOW(),NOW()),
('TXN0346004','Duy Phú','003324','PGD Duy Xuyên','340060','Thu Bồn',1,1,NOW(),NOW()),
('TXN0346007','Duy Tân','003324','PGD Duy Xuyên','340060','Thu Bồn',1,1,NOW(),NOW()),
('TXN0346201','Bình Nguyên','003325','PGD Thăng Bình','340062','Thăng Bình',1,1,NOW(),NOW()),
('TXN0346202','Bình Phục','003325','PGD Thăng Bình','340062','Thăng Bình',1,1,NOW(),NOW()),
('TXN0346204','Thăng Bình','003325','PGD Thăng Bình','340062','Thăng Bình',1,1,NOW(),NOW()),
('TXN0346401','Bình Hải','003325','PGD Thăng Bình','340064','Thăng Trường',1,1,NOW(),NOW()),
('TXN0346402','Bình Nam','003325','PGD Thăng Bình','340064','Thăng Trường',1,1,NOW(),NOW()),
('TXN0348403','Quế Xuân 2','003326','PGD Quế Sơn','340084','Xuân Phú',1,1,NOW(),NOW()),
('TXN0344701','Ninh Phước','003326','PGD Quế Sơn','340047','Quế Phước',1,1,NOW(),NOW()),
('TXN0347403','Trà Giang','003327','PGD Bắc Trà My','340074','Trà My',1,1,NOW(),NOW()),
('TXN0349001','Đại Lộc','003328','PGD Đại Lộc','340090','Đại Lộc',1,1,NOW(),NOW()),
('TXN0349004','Đại Hiệp','003328','PGD Đại Lộc','340090','Đại Lộc',1,1,NOW(),NOW()),
('TXN0345701','Tam Mỹ Đông','003329','PGD Núi Thành','340057','Tam Mỹ',1,1,NOW(),NOW()),
('TXN0345602','An Xuân','003330','PGD Quảng Nam','340056','Tam Kỳ',1,1,NOW(),NOW()),
('TXN0345603','Trường Xuân','003330','PGD Quảng Nam','340056','Tam Kỳ',1,1,NOW(),NOW()),
('TXN0343301','Tiên Ngọc','003331','PGD Tiên Phước','340033','Lãnh Ngọc',1,1,NOW(),NOW()),
('TXN0343303','Lãnh Ngọc','003331','PGD Tiên Phước','340033','Lãnh Ngọc',1,1,NOW(),NOW()),
('TXN0345202','Sơn Cẩm Hà','003331','PGD Tiên Phước','340052','Sơn Cẩm Hà',1,1,NOW(),NOW()),
('TXN0345203','Tiên Châu','003331','PGD Tiên Phước','340052','Sơn Cẩm Hà',1,1,NOW(),NOW()),
('TXN0340901','Cà Dy','003333','PGD Nam Giang','340009','Bến Giằng',1,1,NOW(),NOW()),
('TXN0340902','Bến Giằng','003333','PGD Nam Giang','340009','Bến Giằng',1,1,NOW(),NOW()),
('TXN0344202','Phước Hòa','003334','PGD Phước Sơn','340042','Phước Hiệp',1,1,NOW(),NOW()),
('TXN0348203','Bình Sơn','003335','PGD Hiệp Đức','340082','Việt An',1,1,NOW(),NOW()),
('TXN0341501','Hiệp Đức','003335','PGD Hiệp Đức','340015','Hiệp Đức',1,1,NOW(),NOW()),
('TXN0345006','A Ting','003336','PGD Đông Giang','340050','Sông Kôn',1,1,NOW(),NOW()),
('TXN0341703','Hoà Cường','003401','Hội sở CN Đà Nẵng','340017','Hòa Cường',1,1,NOW(),NOW()),
('TXN0345902','Thanh Khê Tây','003420','PGD Thanh Khê','340059','Thanh Khê',1,1,NOW(),NOW()),
('TXN0345904','Chính Gián','003420','PGD Thanh Khê','340059','Thanh Khê',1,1,NOW(),NOW()),
('TXN0341801','Hòa Khánh','003430','PGD Liên Chiểu','340018','Hòa Khánh',1,1,NOW(),NOW()),
('TXN0341802','Hòa Minh','003430','PGD Liên Chiểu','340018','Hòa Khánh',1,1,NOW(),NOW()),
('TXN0341803','Hòa Sơn','003430','PGD Liên Chiểu','340018','Hòa Khánh',1,1,NOW(),NOW()),
('TXN0343602','Hòa Hải','003450','PGD Ngũ Hành Sơn','340036','Ngũ Hành Sơn',1,1,NOW(),NOW()),
('TXN0342002','Hoà Vang','003460','PGD Hòa Vang','340020','Hòa Vang',1,1,NOW(),NOW()),
('TXN0342103','Hòa Xuân','003470','PGD Cẩm Lệ','340021','Hòa Xuân',1,1,NOW(),NOW()),
('TXN0342101','Hòa Châu','003470','PGD Cẩm Lệ','340021','Hòa Xuân',1,1,NOW(),NOW()),
('TXN0348104','Tam Thành','003320','PGD Phú Ninh','340081','Tây Hồ',1,1,NOW(),NOW()),
('TXN0343902','Tam Đại','003320','PGD Phú Ninh','340039','Phú Ninh',1,1,NOW(),NOW()),
('TXN0342204','Hùng Sơn','003321','PGD Tây Giang','340022','Hùng Sơn',1,1,NOW(),NOW()),
('TXN0347101','Trà Leng','003322','PGD Nam Trà My','340071','Trà Leng',1,1,NOW(),NOW()),
('TXN0347102','Trà Leng 1','003322','PGD Nam Trà My','340071','Trà Leng',1,1,NOW(),NOW()),
('TXN0347202','Trà Linh','003322','PGD Nam Trà My','340072','Trà Linh',1,1,NOW(),NOW()),
('TXN0348501','Điện Bàn','003323','PGD Điện Bàn','340085','Điện Bàn',1,1,NOW(),NOW()),
('TXN0341402','Điện Quang','003323','PGD Điện Bàn','340014','Gò Nổi',1,1,NOW(),NOW()),
('TXN0348503','Điện Minh','003323','PGD Điện Bàn','340085','Điện Bàn',1,1,NOW(),NOW()),
('TXN0346501','Bình An','003325','PGD Thăng Bình','340065','Thăng Điền',1,1,NOW(),NOW()),
('TXN0343702','Nông Sơn','003326','PGD Quế Sơn','340037','Nông Sơn',1,1,NOW(),NOW()),
('TXN0344801','Quế Phong','003326','PGD Quế Sơn','340048','Quế Sơn',1,1,NOW(),NOW()),
('TXN0344805','Quế Long','003326','PGD Quế Sơn','340048','Quế Sơn',1,1,NOW(),NOW()),
('TXN0347004','Trà Ka','003327','PGD Bắc Trà My','340070','Trà Giáp',1,1,NOW(),NOW()),
('TXN0347404','Trà Sơn','003327','PGD Bắc Trà My','340074','Trà My',1,1,NOW(),NOW()),
('TXN0341603','Đại Hồng','003328','PGD Đại Lộc','340016','Hà Nha',1,1,NOW(),NOW()),
('TXN0346601','Thượng Đức','003328','PGD Đại Lộc','340066','Thượng Đức',1,1,NOW(),NOW()),
('TXN0346602','Đại Sơn','003328','PGD Đại Lộc','340066','Thượng Đức',1,1,NOW(),NOW()),
('TXN0343801','Tam Hiệp','003329','PGD Núi Thành','340038','Núi Thành',1,1,NOW(),NOW()),
('TXN0343804','Tam Quang','003329','PGD Núi Thành','340038','Núi Thành',1,1,NOW(),NOW()),
('TXN0349302','Tam Thạnh','003329','PGD Núi Thành','340093','Đức Phú',1,1,NOW(),NOW()),
('TXN0344602','Quảng Phú','003330','PGD Quảng Nam','340046','Quảng Phú',1,1,NOW(),NOW()),
('TXN0349401','Tam Xuân 1','003330','PGD Quảng Nam','340094','Tam Xuân',1,1,NOW(),NOW()),
('TXN0346904','Tiên Phước','003331','PGD Tiên Phước','340069','Tiên Phước',1,1,NOW(),NOW()),
('TXN0342604','Cẩm Kim','003332','PGD Hội An','340026','Hội An',1,1,NOW(),NOW()),
('TXN0344301','Phước Đức','003334','PGD Phước Sơn','340043','Phước Năng',1,1,NOW(),NOW()),
('TXN0341503','Quế Lưu','003335','PGD Hiệp Đức','340015','Hiệp Đức',1,1,NOW(),NOW()),
('TXN0344501','Trà Nô','003335','PGD Hiệp Đức','340045','Phước Trà',1,1,NOW(),NOW()),
('TXN0341015','Kà Dăng','003336','PGD Đông Giang','340010','Bến Hiên',1,1,NOW(),NOW()),
('TXN0342404','Thanh Bình','003401','Hội sở CN Đà Nẵng','340024','Hải Châu',1,1,NOW(),NOW()),
('TXN0343201','Liên Chiểu','003430','PGD Liên Chiểu','340032','Liên Chiểu',1,1,NOW(),NOW()),
('TXN0340503','Hòa An','003470','PGD Cẩm Lệ','340005','An Khê',1,1,NOW(),NOW()),
('TXN0348003','Lăng','003321','PGD Tây Giang','340080','Tây Giang',1,1,NOW(),NOW()),
('TXN0343501','Nam Trà My','003322','PGD Nam Trà My','340035','Nam Trà My',1,1,NOW(),NOW()),
('TXN0343502','Trà Don','003322','PGD Nam Trà My','340035','Nam Trà My',1,1,NOW(),NOW()),
('TXN0347702','Trà Vân','003322','PGD Nam Trà My','340077','Trà Vân',1,1,NOW(),NOW()),
('TXN0341401','Điện Phong','003323','PGD Điện Bàn','340014','Gò Nổi',1,1,NOW(),NOW()),
('TXN0341403','Gò Nổi','003323','PGD Điện Bàn','340014','Gò Nổi',1,1,NOW(),NOW()),
('TXN0340203','Nam Phước','003324','PGD Duy Xuyên','340002','Nam phước',1,1,NOW(),NOW()),
('TXN0346102','Thăng An','003325','PGD Thăng Bình','340061','Thăng An',1,1,NOW(),NOW()),
('TXN0346503','Bình Tú','003325','PGD Thăng Bình','340065','Thăng Điền',1,1,NOW(),NOW()),
('TXN0344804','Quế Sơn','003326','PGD Quế Sơn','340048','Quế Sơn',1,1,NOW(),NOW()),
('TXN0347005','Trà Giáp','003327','PGD Bắc Trà My','340070','Trà Giáp',1,1,NOW(),NOW()),
('TXN0347301','Trà Kót','003327','PGD Bắc Trà My','340073','Trà Liên',1,1,NOW(),NOW()),
('TXN0347502','Trà Giác','003327','PGD Bắc Trà My','340075','Trà Tân',1,1,NOW(),NOW()),
('TXN0348302','Đại Cường','003328','PGD Đại Lộc','340083','Vu Gia',1,1,NOW(),NOW()),
('TXN0345401','Tam Anh','003329','PGD Núi Thành','340054','Tam Anh',1,1,NOW(),NOW()),
('TXN0345702','Tam Trà','003329','PGD Núi Thành','340057','Tam Mỹ',1,1,NOW(),NOW()),
('TXN0340801','Tân Thạnh','003330','PGD Quảng Nam','340008','Bàn Thạch',1,1,NOW(),NOW()),
('TXN0349402','Tam Xuân','003330','PGD Quảng Nam','340094','Tam Xuân',1,1,NOW(),NOW()),
('TXN0346701','Thạnh Bình','003331','PGD Tiên Phước','340067','Thạnh Bình',1,1,NOW(),NOW()),
('TXN0346903','Tiên Phong','003331','PGD Tiên Phước','340069','Tiên Phước',1,1,NOW(),NOW()),
('TXN0342605','Cẩm Nam','003332','PGD Hội An','340026','Hội An',1,1,NOW(),NOW()),
('TXN0349101','Đắc Pring 1','003333','PGD Nam Giang','340091','Đắc Pring',1,1,NOW(),NOW()),
('TXN0344303','Phước Mỹ','003334','PGD Phước Sơn','340043','Phước Năng',1,1,NOW(),NOW()),
('TXN0344402','Phước Thành','003334','PGD Phước Sơn','340044','Phước Thành',1,1,NOW(),NOW()),
('TXN0348202','Thăng Phước','003335','PGD Hiệp Đức','340082','Việt An',1,1,NOW(),NOW()),
('TXN0348204','Việt An','003335','PGD Hiệp Đức','340082','Việt An',1,1,NOW(),NOW()),
('TXN0345101','Sông Vàng','003336','PGD Đông Giang','340051','Sông Vàng',1,1,NOW(),NOW()),
('TXN0348902','Tà Lu','003336','PGD Đông Giang','340089','Đông Giang',1,1,NOW(),NOW()),
('TXN0342402','Hải Châu','003401','Hội sở CN Đà Nẵng','340024','Hải Châu',1,1,NOW(),NOW()),
('TXN0341701','Bình Thuận','003401','Hội sở CN Đà Nẵng','340017','Hòa Cường',1,1,NOW(),NOW()),
('TXN0345301','Mân Thái','003440','PGD Sơn Trà','340053','Sơn Trà',1,1,NOW(),NOW()),
('TXN0342001','Hoà Phú','003460','PGD Hòa Vang','340020','Hòa Vang',1,1,NOW(),NOW()),
('TXN0340502','An Khê','003470','PGD Cẩm Lệ','340005','An Khê',1,1,NOW(),NOW()),
('TXN0340501','An Khê 1','003470','PGD Cẩm Lệ','340005','An Khê',1,1,NOW(),NOW()),
('TXN0342102','Hòa Phước','003470','PGD Cẩm Lệ','340021','Hòa Xuân',1,1,NOW(),NOW()),
('TXN0348103','Tam An','003320','PGD Phú Ninh','340081','Tây Hồ',1,1,NOW(),NOW()),
('TXN0342201','Tr hy','003321','PGD Tây Giang','340022','Hùng Sơn',1,1,NOW(),NOW()),
('TXN0342203','Gari','003321','PGD Tây Giang','340022','Hùng Sơn',1,1,NOW(),NOW()),
('TXN0347701','Trà Vinh','003322','PGD Nam Trà My','340077','Trà Vân',1,1,NOW(),NOW()),
('TXN0340602','Điện Thắng Trung','003323','PGD Điện Bàn','340006','An Thắng',1,1,NOW(),NOW()),
('TXN0340112','Duy Hải','003324','PGD Duy Xuyên','340001','Duy Nghĩa',1,1,NOW(),NOW()),
('TXN0346302','Bình Quế','003325','PGD Thăng Bình','340063','Thăng Phú',1,1,NOW(),NOW()),
('TXN0346403','Thăng Trường','003325','PGD Thăng Bình','340064','Thăng Trường',1,1,NOW(),NOW()),
('TXN0348404','Hương An','003326','PGD Quế Sơn','340084','Xuân Phú',1,1,NOW(),NOW()),
('TXN0344903','Quế Hiệp','003326','PGD Quế Sơn','340049','Quế Sơn Trung',1,1,NOW(),NOW()),
('TXN0347401','Trà Dương','003327','PGD Bắc Trà My','340074','Trà My',1,1,NOW(),NOW()),
('TXN0347402','Trà My','003327','PGD Bắc Trà My','340074','Trà My',1,1,NOW(),NOW()),
('TXN0347802','Trà Bui','003327','PGD Bắc Trà My','340078','Trà Đốc',1,1,NOW(),NOW()),
('TXN0348303','Đại Phong','003328','PGD Đại Lộc','340083','Vu Gia',1,1,NOW(),NOW()),
('TXN0341601','Hà Nha','003328','PGD Đại Lộc','340016','Hà Nha',1,1,NOW(),NOW()),
('TXN0344009','Đại Thạnh','003328','PGD Đại Lộc','340040','Phú Thuận',1,1,NOW(),NOW()),
('TXN0344603','Tam Thanh','003330','PGD Quảng Nam','340046','Quảng Phú',1,1,NOW(),NOW()),
('TXN0340803','Bàn Thạch','003330','PGD Quảng Nam','340008','Bàn Thạch',1,1,NOW(),NOW()),
('TXN0349403','Tam Tiến','003330','PGD Quảng Nam','340094','Tam Xuân',1,1,NOW(),NOW()),
('TXN0346703','Tiên Lộc','003331','PGD Tiên Phước','340067','Thạnh Bình',1,1,NOW(),NOW()),
('TXN0342704','Hội An Tây','003332','PGD Hội An','340027','Hội An Tây',1,1,NOW(),NOW()),
('TXN0342901','Khâm Đức','003334','PGD Phước Sơn','340029','Khâm Đức',1,1,NOW(),NOW()),
('TXN0344401','Phước Kim','003334','PGD Phước Sơn','340044','Phước Thành',1,1,NOW(),NOW()),
('TXN0348201','Quế Thọ','003335','PGD Hiệp Đức','340082','Việt An',1,1,NOW(),NOW()),
('TXN0344502','Phước Trà','003335','PGD Hiệp Đức','340045','Phước Trà',1,1,NOW(),NOW()),
('TXN0341702','Hòa Thuận Tây','003401','Hội sở CN Đà Nẵng','340017','Hòa Cường',1,1,NOW(),NOW()),
('TXN0342401','Hải Châu 1','003401','Hội sở CN Đà Nẵng','340024','Hải Châu',1,1,NOW(),NOW()),
('TXN0342502','Hải Vân','003430','PGD Liên Chiểu','340025','Hải Vân',1,1,NOW(),NOW()),
('TXN0345303','Sơn Trà','003440','PGD Sơn Trà','340053','Sơn Trà',1,1,NOW(),NOW()),
('TXN0340401','An Hải Bắc','003440','PGD Sơn Trà','340004','An Hải',1,1,NOW(),NOW()),
('TXN0341902','Hoà Tiến 1','003460','PGD Hòa Vang','340019','Hòa Tiến',1,1,NOW(),NOW()),
('TXN0341201','Cẩm Lệ','003470','PGD Cẩm Lệ','340012','Cẩm Lệ',1,1,NOW(),NOW()),
('TXN0343903','Tam Lãnh','003320','PGD Phú Ninh','340039','Phú Ninh',1,1,NOW(),NOW()),
('TXN0348002','A nông','003321','PGD Tây Giang','340080','Tây Giang',1,1,NOW(),NOW()),
('TXN0348502','Điện Phương','003323','PGD Điện Bàn','340085','Điện Bàn',1,1,NOW(),NOW()),
('TXN0348702','Điện Bàn Tây','003323','PGD Điện Bàn','340087','Điện Bàn Tây',1,1,NOW(),NOW()),
('TXN0348801','Điện Dương','003323','PGD Điện Bàn','340088','Điện Bàn Đông',1,1,NOW(),NOW()),
('TXN0341301','Duy Xuyên','003324','PGD Duy Xuyên','340013','Duy Xuyên',1,1,NOW(),NOW()),
('TXN0346301','Thăng Phú','003325','PGD Thăng Bình','340063','Thăng Phú',1,1,NOW(),NOW()),
('TXN0349203','Đồng Dương','003325','PGD Thăng Bình','340092','Đồng Dương',1,1,NOW(),NOW()),
('TXN0344703','Quế Phước','003326','PGD Quế Sơn','340047','Quế Phước',1,1,NOW(),NOW()),
('TXN0347303','Trà Nú','003327','PGD Bắc Trà My','340073','Trà Liên',1,1,NOW(),NOW()),
('TXN0341602','Đại Quang','003328','PGD Đại Lộc','340016','Hà Nha',1,1,NOW(),NOW()),
('TXN0344003','Đại Chánh','003328','PGD Đại Lộc','340040','Phú Thuận',1,1,NOW(),NOW()),
('TXN0345402','Tam Hoà','003329','PGD Núi Thành','340054','Tam Anh',1,1,NOW(),NOW()),
('TXN0343803','Tam Nghĩa','003329','PGD Núi Thành','340038','Núi Thành',1,1,NOW(),NOW()),
('TXN0346702','Tiên An','003331','PGD Tiên Phước','340067','Thạnh Bình',1,1,NOW(),NOW()),
('TXN0346704','Tiên Lập','003331','PGD Tiên Phước','340067','Thạnh Bình',1,1,NOW(),NOW()),
('TXN0346902','Tiên Mỹ','003331','PGD Tiên Phước','340069','Tiên Phước',1,1,NOW(),NOW()),
('TXN0342603','Hội An','003332','PGD Hội An','340026','Hội An',1,1,NOW(),NOW()),
('TXN0342702','Thanh Hà','003332','PGD Hội An','340027','Hội An Tây',1,1,NOW(),NOW()),
('TXN0342801','Hội An Đông','003332','PGD Hội An','340028','Hội An Đông',1,1,NOW(),NOW()),
('TXN0343101','La Êê','003333','PGD Nam Giang','340031','La Êê',1,1,NOW(),NOW()),
('TXN0346801','Thạnh Mỹ','003333','PGD Nam Giang','340068','Thạnh Mỹ',1,1,NOW(),NOW()),
('TXN0349102','Đắc Pring','003333','PGD Nam Giang','340091','Đắc Pring',1,1,NOW(),NOW()),
('TXN0344101','Phước Chánh','003334','PGD Phước Sơn','340041','Phước Chánh',1,1,NOW(),NOW()),
('TXN0344102','Phước Công','003334','PGD Phước Sơn','340041','Phước Chánh',1,1,NOW(),NOW()),
('TXN0344302','Phước Năng','003334','PGD Phước Sơn','340043','Phước Năng',1,1,NOW(),NOW()),
('TXN0344503','Phước Gia','003335','PGD Hiệp Đức','340045','Phước Trà',1,1,NOW(),NOW()),
('TXN0342403','Thạch Thang','003401','Hội sở CN Đà Nẵng','340024','Hải Châu',1,1,NOW(),NOW()),
('TXN0342405','Thuận Phước','003401','Hội sở CN Đà Nẵng','340024','Hải Châu',1,1,NOW(),NOW()),
('TXN0341704','Hoà Cường Nam','003401','Hội sở CN Đà Nẵng','340017','Hòa Cường',1,1,NOW(),NOW()),
('TXN0342501','Hòa Hiệp Nam','003430','PGD Liên Chiểu','340025','Hải Vân',1,1,NOW(),NOW()),
('TXN0343603','Hòa Quý','003450','PGD Ngũ Hành Sơn','340036','Ngũ Hành Sơn',1,1,NOW(),NOW()),
('TXN0341901','Hoà Tiến','003460','PGD Hòa Vang','340019','Hòa Tiến',1,1,NOW(),NOW());

UPDATE tmp_diem_gdx_import tmp
LEFT JOIN diem_gdx cu ON cu.ma_diem_gdx = tmp.ma_diem_gdx
SET tmp.ma_xa = CASE
    WHEN COALESCE(tmp.ma_xa, '') <> '' THEN tmp.ma_xa
    WHEN COALESCE(cu.ma_xa, '') <> '' THEN cu.ma_xa
    ELSE tmp.ma_xa
END,
    tmp.ngay_gdx = CASE
        WHEN COALESCE(cu.ngay_gdx, 0) BETWEEN 1 AND 31 THEN cu.ngay_gdx
        ELSE tmp.ngay_gdx
    END;

DELETE FROM diem_gdx;
ALTER TABLE diem_gdx AUTO_INCREMENT = 1;
INSERT INTO diem_gdx(ma_diem_gdx, ten_diem_gdx, ma_pgd, ten_pgd, ma_xa, xa_phuong, ngay_gdx, trang_thai, ngay_tao, ngay_cap_nhat)
SELECT ma_diem_gdx, ten_diem_gdx, ma_pgd, ten_pgd, ma_xa, xa_phuong, ngay_gdx, trang_thai, NOW(), NOW()
FROM tmp_diem_gdx_import
ORDER BY ma_pgd, ten_diem_gdx, ma_diem_gdx;

UPDATE bao_cao_giao_ban bg
INNER JOIN diem_gdx dg ON dg.ma_diem_gdx = bg.ma_diem_gdx
SET bg.ma_xa = dg.ma_xa,
    bg.ngay_gdx = CASE
        WHEN bg.ngay_gdx IS NULL OR bg.ngay_gdx = '0000-00-00' THEN STR_TO_DATE(CONCAT(LPAD(COALESCE(NULLIF(dg.ngay_gdx,0),1),2,'0'),'/', bg.thang_bao_cao), '%d/%m/%Y')
        ELSE bg.ngay_gdx
    END;

SET FOREIGN_KEY_CHECKS = 1;

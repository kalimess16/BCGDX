-- BỔ SUNG BẢNG DANH_MUC_POS VÀ NẠP TOÀN BỘ POS TẠI CHI NHÁNH
START TRANSACTION;

CREATE TABLE IF NOT EXISTS danh_muc_pos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ma_pos VARCHAR(30) NOT NULL UNIQUE,
    ten_pos VARCHAR(255) NOT NULL,
    trang_thai TINYINT NOT NULL DEFAULT 1,
    ngay_tao DATETIME NULL,
    ngay_cap_nhat DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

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

COMMIT;

-- BỔ SUNG CỘT CHO BÁO CÁO GIAO BAN VÀ CẬP NHẬT GIAO DIỆN NHẬP LIỆU
ALTER TABLE bao_cao_giao_ban
    ADD COLUMN IF NOT EXISTS thanh_vien_bdd_ho_ten VARCHAR(255) DEFAULT '' AFTER thanh_vien_bdd_tham_gia,
    ADD COLUMN IF NOT EXISTS dia_diem_khac_chi_tiet VARCHAR(255) DEFAULT '' AFTER dia_diem_giao_dich;

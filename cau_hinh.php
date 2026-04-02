<?php
/**
 * Cấu hình chung cho chương trình BÁO CÁO GDX
 */

date_default_timezone_set('Asia/Ho_Chi_Minh');

// Cấu hình kết nối MySQL bằng mysqli
$may_chu_mysql = 'localhost';
$ten_dang_nhap_mysql = 'root';
$mat_khau_mysql = '';
$ten_co_so_du_lieu = 'bcgdx';
$cong_mysql = 3306;

// Cấu hình Oracle để thực thi câu lệnh SQL đồng bộ dữ liệu
$may_chu_oracle = '10.64.0.56';
$cong_oracle = '1521';
$service_oracle = 'IMSREPORT';
$ten_dang_nhap_oracle = 'intellect';
$mat_khau_oracle = 'intellect';



$duong_dan_soffice = '';

// Tên chương trình
$tieu_de_chuong_trinh = 'BÁO CÁO HOẠT ĐỘNG GDX';
$ten_file_icon = 'icon_diem_gdx.svg';
?>
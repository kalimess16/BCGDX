<?php
require_once __DIR__ . '/ham_dung_chung.php';

$thong_tin_nguoi_dung = lay_nguoi_dung_dang_nhap();
if ($thong_tin_nguoi_dung) {
    ghi_nhat_ky('dang_xuat', 'nguoi_dung', (int)$thong_tin_nguoi_dung['id'], 'Đăng xuất khỏi chương trình');
}
session_destroy();
session_start();
dat_thong_bao('thanh_cong', 'Bạn đã đăng xuất khỏi chương trình.');
header('Location: index.php');
exit;
?>
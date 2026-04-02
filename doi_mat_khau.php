<?php
require_once __DIR__ . '/ham_dung_chung.php';
bat_buoc_dang_nhap();

$thong_tin_nguoi_dung = lay_nguoi_dung_dang_nhap();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hanh_dong_doi_mat_khau'])) {
    $mat_khau_cu = isset($_POST['mat_khau_cu']) ? $_POST['mat_khau_cu'] : '';
    $mat_khau_moi = isset($_POST['mat_khau_moi']) ? $_POST['mat_khau_moi'] : '';
    $xac_nhan_mat_khau_moi = isset($_POST['xac_nhan_mat_khau_moi']) ? $_POST['xac_nhan_mat_khau_moi'] : '';

    $ket_noi = ket_noi_csdl();
    $id_nguoi_dung = (int)$thong_tin_nguoi_dung['id'];
    $sql = "SELECT * FROM nguoi_dung WHERE id = $id_nguoi_dung LIMIT 1";
    $ket_qua = mysqli_query($ket_noi, $sql);
    $nguoi_dung = $ket_qua ? mysqli_fetch_assoc($ket_qua) : null;

    if (!$nguoi_dung || !password_verify($mat_khau_cu, $nguoi_dung['mat_khau_ma_hoa'])) {
        dat_thong_bao('loi', 'Mật khẩu cũ không chính xác.');
    } elseif ($mat_khau_moi === '' || strlen($mat_khau_moi) < 6) {
        dat_thong_bao('loi', 'Mật khẩu mới phải có ít nhất 6 ký tự.');
    } elseif ($mat_khau_moi !== $xac_nhan_mat_khau_moi) {
        dat_thong_bao('loi', 'Xác nhận mật khẩu mới chưa khớp.');
    } else {
        $mat_khau_ma_hoa = mysqli_real_escape_string($ket_noi, password_hash($mat_khau_moi, PASSWORD_DEFAULT));
        mysqli_query($ket_noi, "UPDATE nguoi_dung SET mat_khau_ma_hoa = '$mat_khau_ma_hoa', ngay_cap_nhat = NOW() WHERE id = $id_nguoi_dung");
        ghi_nhat_ky('doi_mat_khau', 'nguoi_dung', $id_nguoi_dung, 'Đổi mật khẩu');
        dat_thong_bao('thanh_cong', 'Đổi mật khẩu thành công.');
    }
    mysqli_close($ket_noi);
    header('Location: doi_mat_khau.php');
    exit;
}

hien_thi_dau_trang('Đổi mật khẩu - BÁO CÁO GDX');
?>
<section class="khung-bieu-mau">
    <div class="tieu-de-khoi">
        <h2>Đổi mật khẩu</h2>
        <p>Người dùng: <?= an_toan_html($thong_tin_nguoi_dung['ho_ten']) ?></p>
    </div>

    <form method="post" class="bieu-mau-doc">
        <input type="hidden" name="hanh_dong_doi_mat_khau" value="1">
        <div class="nhom-truong">
            <label for="mat_khau_cu">Mật khẩu cũ</label>
            <input type="password" id="mat_khau_cu" name="mat_khau_cu" required>
        </div>
        <div class="nhom-truong">
            <label for="mat_khau_moi">Mật khẩu mới</label>
            <input type="password" id="mat_khau_moi" name="mat_khau_moi" required>
        </div>
        <div class="nhom-truong">
            <label for="xac_nhan_mat_khau_moi">Xác nhận mật khẩu mới</label>
            <input type="password" id="xac_nhan_mat_khau_moi" name="xac_nhan_mat_khau_moi" required>
        </div>
        <button type="submit" class="nut-chinh">Lưu mật khẩu mới</button>
    </form>
</section>
<?php
hien_thi_cuoi_trang();
?>
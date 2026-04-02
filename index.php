<?php
require_once __DIR__ . '/ham_dung_chung.php';

$thong_tin_nguoi_dung = lay_nguoi_dung_dang_nhap();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hanh_dong_dang_nhap'])) {
    $ten_dang_nhap = trim(isset($_POST['ten_dang_nhap']) ? $_POST['ten_dang_nhap'] : '');
    $mat_khau = isset($_POST['mat_khau']) ? $_POST['mat_khau'] : '';

    $ket_noi = ket_noi_csdl();
    $ten_dang_nhap_an_toan = mysqli_real_escape_string($ket_noi, $ten_dang_nhap);

    $sql = "SELECT * FROM nguoi_dung WHERE ten_dang_nhap = '$ten_dang_nhap_an_toan' LIMIT 1";
    $ket_qua = mysqli_query($ket_noi, $sql);
    $nguoi_dung = $ket_qua ? mysqli_fetch_assoc($ket_qua) : null;

    if ($nguoi_dung && (int)$nguoi_dung['trang_thai'] === 1 && password_verify($mat_khau, $nguoi_dung['mat_khau_ma_hoa'])) {
        unset($nguoi_dung['mat_khau_ma_hoa']);
        if (isset($nguoi_dung['cap_do'])) {
            $nguoi_dung['cap_do'] = chuan_hoa_cap_do_nguoi_dung($nguoi_dung['cap_do']);
        }
        $_SESSION['nguoi_dung_dang_nhap'] = $nguoi_dung;
        ghi_nhat_ky('dang_nhap', 'nguoi_dung', (int)$nguoi_dung['id'], 'Đăng nhập thành công');
        dat_thong_bao('thanh_cong', 'Đăng nhập thành công.');
        header('Location: index.php');
        exit;
    } else {
        dat_thong_bao('loi', 'Tên đăng nhập hoặc mật khẩu không đúng, hoặc tài khoản đang bị khóa.');
        header('Location: index.php');
        exit;
    }
}

if (!$thong_tin_nguoi_dung) {
    hien_thi_dau_trang('Đăng nhập - BÁO CÁO GDX');
    ?>
    <section class="khung-dang-nhap">
        <div class="the-dang-nhap">
            <div class="the-dang-nhap-tren">
                <img src="icon_diem_gdx.svg" alt="Biểu tượng điểm giao dịch xã">
                <div>
                    <h2>BÁO CÁO HOẠT ĐỘNG GDX</h2>
                </div>
            </div>

            <form method="post" class="bieu-mau-doc">
                <input type="hidden" name="hanh_dong_dang_nhap" value="1">
                <div class="nhom-truong">
                    <label for="ten_dang_nhap">Tên đăng nhập</label>
                    <input type="text" id="ten_dang_nhap" name="ten_dang_nhap" required autofocus>
                </div>
                <div class="nhom-truong">
                    <label for="mat_khau">Mật khẩu</label>
                    <input type="password" id="mat_khau" name="mat_khau" required>
                </div>
                <button type="submit" class="nut-chinh">Đăng nhập</button>
            </form>

            <div class="ghi-chu-khoi">
                <p><strong>Liên hệ phòng Tin học để được cấp tài khoản</strong></p>
            </div>
        </div>
    </section>
    <?php
    hien_thi_cuoi_trang();
    exit;
}

hien_thi_dau_trang('Trang chủ - BÁO CÁO GDX');

$ket_noi = ket_noi_csdl();
$id_nguoi_dung = (int)$thong_tin_nguoi_dung['id'];
$ma_pgd_nguoi_dung = mysqli_real_escape_string($ket_noi, $thong_tin_nguoi_dung['ma_pgd']);

$so_giao_ban_cho_duyet = 0;
$so_sinh_hoat_cho_duyet = 0;
$so_giao_ban_da_duyet = 0;
$so_sinh_hoat_da_duyet = 0;

if (la_quan_tri_cao_nhat($thong_tin_nguoi_dung)) {
    $dong = mysqli_fetch_assoc(mysqli_query($ket_noi, "SELECT COUNT(*) AS tong FROM bao_cao_giao_ban WHERE trang_thai_phe_duyet = 'cho_phe_duyet'"));
    $so_giao_ban_cho_duyet = $dong ? (int)$dong['tong'] : 0;
    $dong = mysqli_fetch_assoc(mysqli_query($ket_noi, "SELECT COUNT(*) AS tong FROM bao_cao_sinh_hoat_to WHERE trang_thai_phe_duyet = 'cho_phe_duyet'"));
    $so_sinh_hoat_cho_duyet = $dong ? (int)$dong['tong'] : 0;
    $dong = mysqli_fetch_assoc(mysqli_query($ket_noi, "SELECT COUNT(*) AS tong FROM bao_cao_giao_ban WHERE trang_thai_phe_duyet = 'da_phe_duyet'"));
    $so_giao_ban_da_duyet = $dong ? (int)$dong['tong'] : 0;
    $dong = mysqli_fetch_assoc(mysqli_query($ket_noi, "SELECT COUNT(*) AS tong FROM bao_cao_sinh_hoat_to WHERE trang_thai_phe_duyet = 'da_phe_duyet'"));
    $so_sinh_hoat_da_duyet = $dong ? (int)$dong['tong'] : 0;
} elseif ($thong_tin_nguoi_dung['cap_do'] === 'cap_1') {
    $dong = mysqli_fetch_assoc(mysqli_query($ket_noi, "SELECT COUNT(*) AS tong FROM bao_cao_giao_ban WHERE id_nguoi_nhap = $id_nguoi_dung"));
    $so_giao_ban_da_duyet = $dong ? (int)$dong['tong'] : 0;
    $dong = mysqli_fetch_assoc(mysqli_query($ket_noi, "SELECT COUNT(*) AS tong FROM bao_cao_sinh_hoat_to WHERE id_nguoi_nhap = $id_nguoi_dung"));
    $so_sinh_hoat_da_duyet = $dong ? (int)$dong['tong'] : 0;
} else {
    $dong = mysqli_fetch_assoc(mysqli_query($ket_noi, "SELECT COUNT(*) AS tong FROM bao_cao_giao_ban WHERE ma_pgd = '$ma_pgd_nguoi_dung' AND trang_thai_phe_duyet = 'cho_phe_duyet'"));
    $so_giao_ban_cho_duyet = $dong ? (int)$dong['tong'] : 0;
    $dong = mysqli_fetch_assoc(mysqli_query($ket_noi, "SELECT COUNT(*) AS tong FROM bao_cao_sinh_hoat_to WHERE ma_pgd = '$ma_pgd_nguoi_dung' AND trang_thai_phe_duyet = 'cho_phe_duyet'"));
    $so_sinh_hoat_cho_duyet = $dong ? (int)$dong['tong'] : 0;
    $dong = mysqli_fetch_assoc(mysqli_query($ket_noi, "SELECT COUNT(*) AS tong FROM bao_cao_giao_ban WHERE ma_pgd = '$ma_pgd_nguoi_dung' AND trang_thai_phe_duyet = 'da_phe_duyet'"));
    $so_giao_ban_da_duyet = $dong ? (int)$dong['tong'] : 0;
    $dong = mysqli_fetch_assoc(mysqli_query($ket_noi, "SELECT COUNT(*) AS tong FROM bao_cao_sinh_hoat_to WHERE ma_pgd = '$ma_pgd_nguoi_dung' AND trang_thai_phe_duyet = 'da_phe_duyet'"));
    $so_sinh_hoat_da_duyet = $dong ? (int)$dong['tong'] : 0;
}
mysqli_close($ket_noi);
?>
<section class="khung-noi-bat">
    <div class="the-thong-tin">
        <h3>Thông tin người dùng</h3>
        <p><strong>Họ tên:</strong> <?= an_toan_html($thong_tin_nguoi_dung['ho_ten']) ?></p>
        <p><strong>Tên đăng nhập:</strong> <?= an_toan_html($thong_tin_nguoi_dung['ten_dang_nhap']) ?></p>
        <p><strong>Cấp tài khoản:</strong> <?= an_toan_html(strtoupper($thong_tin_nguoi_dung['cap_do'])) ?></p>
        <p><strong>Mã PGD:</strong> <?= an_toan_html($thong_tin_nguoi_dung['ma_pgd']) ?></p>
        <p><strong>Tên PGD:</strong> <?= an_toan_html($thong_tin_nguoi_dung['ten_pgd']) ?></p>
    </div>

    <div class="the-thong-tin">
        <h3>Chức năng chính</h3>
        <div class="danh-sach-buoc">
            <?php if (co_quyen_menu('nhap_bao_cao', $thong_tin_nguoi_dung) || la_quan_tri_cao_nhat($thong_tin_nguoi_dung)): ?>
                <a class="the-lien-ket" href="nhap_giao_ban.php">Nhập báo cáo giao ban</a>
                <a class="the-lien-ket" href="nhap_sinh_hoat_to.php">Nhập báo cáo sinh hoạt tổ</a>
            <?php endif; ?>
            <?php if (co_quyen_menu('phe_duyet_bao_cao', $thong_tin_nguoi_dung) || la_quan_tri_cao_nhat($thong_tin_nguoi_dung)): ?>
                <a class="the-lien-ket" href="phe_duyet_giao_ban.php">Phê duyệt giao ban</a>
                <a class="the-lien-ket" href="phe_duyet_sinh_hoat_to.php">Phê duyệt sinh hoạt tổ</a>
            <?php endif; ?>
            <?php if (co_quyen_menu('tong_hop_pgd', $thong_tin_nguoi_dung) || la_quan_tri_cao_nhat($thong_tin_nguoi_dung)): ?>
                <a class="the-lien-ket" href="tong_hop_pgd.php">Tổng hợp cấp PGD</a>
            <?php endif; ?>
            <?php if (co_quyen_menu('tong_hop_tp', $thong_tin_nguoi_dung) || la_quan_tri_cao_nhat($thong_tin_nguoi_dung)): ?>
                <a class="the-lien-ket" href="tong_hop_tp.php">Tổng hợp cấp TP</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="luoi-the">
    <div class="the-so-lieu">
        <span class="tieu-de">Giao ban chờ duyệt</span>
        <strong><?= $so_giao_ban_cho_duyet ?></strong>
    </div>
    <div class="the-so-lieu">
        <span class="tieu-de">Sinh hoạt tổ chờ duyệt</span>
        <strong><?= $so_sinh_hoat_cho_duyet ?></strong>
    </div>
    <div class="the-so-lieu">
        <span class="tieu-de">Giao ban đã lưu</span>
        <strong><?= $so_giao_ban_da_duyet ?></strong>
    </div>
    <div class="the-so-lieu">
        <span class="tieu-de">Sinh hoạt tổ đã lưu</span>
        <strong><?= $so_sinh_hoat_da_duyet ?></strong>
    </div>
</section>


<?php
hien_thi_cuoi_trang();
?>
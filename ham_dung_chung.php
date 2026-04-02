<?php
require_once __DIR__ . '/cau_hinh.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Kết nối cơ sở dữ liệu MySQL bằng mysqli.
 */
function ket_noi_csdl() {
    global $may_chu_mysql, $ten_dang_nhap_mysql, $mat_khau_mysql, $ten_co_so_du_lieu, $cong_mysql;
    $ket_noi = mysqli_connect($may_chu_mysql, $ten_dang_nhap_mysql, $mat_khau_mysql, $ten_co_so_du_lieu, $cong_mysql);
    if (!$ket_noi) {
        die('Không kết nối được MySQL: ' . mysqli_connect_error());
    }
    mysqli_set_charset($ket_noi, 'utf8mb4');
    return $ket_noi;
}

/**
 * Trả về chuỗi an toàn để hiển thị HTML.
 */
function an_toan_html($gia_tri) {
    return htmlspecialchars((string)$gia_tri, ENT_QUOTES, 'UTF-8');
}

/**
 * Chuyển tháng báo cáo về định dạng mm/yyyy.
 */
function chuan_hoa_thang_bao_cao($thang_bao_cao) {
    $thang_bao_cao = trim((string)$thang_bao_cao);
    if (preg_match('/^(0[1-9]|1[0-2])\/\d{4}$/', $thang_bao_cao)) {
        return $thang_bao_cao;
    }
    return '';
}

/**
 * Chuyển mm/yyyy sang mốc đầu tháng và cuối tháng.
 */
function tach_moc_thang($thang_bao_cao) {
    $thang_bao_cao = chuan_hoa_thang_bao_cao($thang_bao_cao);
    if ($thang_bao_cao === '') {
        return array('', '');
    }
    list($thang_so, $nam_so) = explode('/', $thang_bao_cao);
    $ngay_dau_thang = $nam_so . '-' . $thang_so . '-01';
    $ngay_cuoi_thang = date('Y-m-t', strtotime($ngay_dau_thang));
    return array($ngay_dau_thang, $ngay_cuoi_thang);
}


/**
 * Chuẩn hóa ngày tháng sang định dạng Y-m-d để lưu CSDL.
 */
function chuan_hoa_ngay_mysql($ngay) {
    $ngay = trim((string)$ngay);
    if ($ngay === '') {
        return '';
    }
    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $ngay)) {
        $moc = strtotime($ngay);
        return $moc ? date('Y-m-d', $moc) : '';
    }
    if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $ngay)) {
        list($d, $m, $y) = explode('/', $ngay);
        if (checkdate((int)$m, (int)$d, (int)$y)) {
            return sprintf('%04d-%02d-%02d', (int)$y, (int)$m, (int)$d);
        }
    }
    return '';
}

/**
 * Định dạng ngày sang dd/mm/yyyy để hiển thị.
 */
function dinh_dang_ngay_vn($ngay, $co_gio = false) {
    $ngay = trim((string)$ngay);
    if ($ngay === '' || $ngay === '0000-00-00' || $ngay === '0000-00-00 00:00:00') {
        return '';
    }
    $moc = strtotime($ngay);
    if (!$moc) {
        return $ngay;
    }
    return date($co_gio ? 'd/m/Y H:i' : 'd/m/Y', $moc);
}

/**
 * Chuẩn hóa ngày giao dịch xã trong tháng báo cáo.
 */
function tao_ngay_giao_dich_mac_dinh($ngay_trong_thang, $thang_bao_cao = '') {
    $ngay_trong_thang = (int)$ngay_trong_thang;
    if ($ngay_trong_thang <= 0) {
        $ngay_trong_thang = 1;
    }
    if ($ngay_trong_thang > 31) {
        $ngay_trong_thang = 31;
    }
    list($ngay_dau_thang, $ngay_cuoi_thang) = tach_moc_thang($thang_bao_cao);
    if ($ngay_dau_thang === '') {
        $ngay_dau_thang = date('Y-m-01');
        $ngay_cuoi_thang = date('Y-m-t');
    }
    $so_ngay_toi_da = (int)date('t', strtotime($ngay_dau_thang));
    if ($ngay_trong_thang > $so_ngay_toi_da) {
        $ngay_trong_thang = $so_ngay_toi_da;
    }
    return date('Y-m-', strtotime($ngay_dau_thang)) . sprintf('%02d', $ngay_trong_thang);
}

/**
 * Gán thông báo ngắn để hiển thị sau khi chuyển trang.
 */
function dat_thong_bao($loai_thong_bao, $noi_dung_thong_bao) {
    $_SESSION['thong_bao_he_thong'] = array(
        'loai' => $loai_thong_bao,
        'noi_dung' => $noi_dung_thong_bao
    );
}

/**
 * Lấy và xóa thông báo trong phiên làm việc.
 */
function lay_thong_bao() {
    $thong_bao = isset($_SESSION['thong_bao_he_thong']) ? $_SESSION['thong_bao_he_thong'] : null;
    unset($_SESSION['thong_bao_he_thong']);
    return $thong_bao;
}

/**
 * Lấy thông tin người dùng đang đăng nhập.
 */
function chuan_hoa_cap_do_nguoi_dung($cap_do) {
    return strtolower(trim((string)$cap_do));
}

function lay_nguoi_dung_dang_nhap() {
    if (!isset($_SESSION['nguoi_dung_dang_nhap'])) {
        return null;
    }
    $thong_tin_nguoi_dung = $_SESSION['nguoi_dung_dang_nhap'];
    if (isset($thong_tin_nguoi_dung['cap_do'])) {
        $thong_tin_nguoi_dung['cap_do'] = chuan_hoa_cap_do_nguoi_dung($thong_tin_nguoi_dung['cap_do']);
        $_SESSION['nguoi_dung_dang_nhap']['cap_do'] = $thong_tin_nguoi_dung['cap_do'];
    }
    return $thong_tin_nguoi_dung;
}

/**
 * Kiểm tra phiên đăng nhập.
 */
function bat_buoc_dang_nhap() {
    if (!lay_nguoi_dung_dang_nhap()) {
        header('Location: index.php');
        exit;
    }
}

/**
 * Kiểm tra người dùng có phải quản trị cao nhất không.
 */
function la_quan_tri_cao_nhat($thong_tin_nguoi_dung = null) {
    if ($thong_tin_nguoi_dung === null) {
        $thong_tin_nguoi_dung = lay_nguoi_dung_dang_nhap();
    }
    if (!$thong_tin_nguoi_dung) {
        return false;
    }
    $cap_do = chuan_hoa_cap_do_nguoi_dung(isset($thong_tin_nguoi_dung['cap_do']) ? $thong_tin_nguoi_dung['cap_do'] : '');
    return in_array($cap_do, array('admin', 'supermod'), true);
}

/**
 * Kiểm tra quyền truy cập trang.
 */
function kiem_tra_quyen($danh_sach_cap_duoc_phep = array(), $cho_phep_quan_tri = true) {
    $thong_tin_nguoi_dung = lay_nguoi_dung_dang_nhap();
    if (!$thong_tin_nguoi_dung) {
        header('Location: index.php');
        exit;
    }
    if ($cho_phep_quan_tri && la_quan_tri_cao_nhat($thong_tin_nguoi_dung)) {
        return true;
    }
    $cap_do_hien_tai = chuan_hoa_cap_do_nguoi_dung(isset($thong_tin_nguoi_dung['cap_do']) ? $thong_tin_nguoi_dung['cap_do'] : '');
    $danh_sach_cap_duoc_phep = array_map('chuan_hoa_cap_do_nguoi_dung', $danh_sach_cap_duoc_phep);
    if (!in_array($cap_do_hien_tai, $danh_sach_cap_duoc_phep, true)) {
        dat_thong_bao('loi', 'Bạn không có quyền truy cập chức năng này.');
        header('Location: index.php');
        exit;
    }
    return true;
}

/**
 * Ghi nhật ký hệ thống để lưu lịch sử thao tác.
 */
function ghi_nhat_ky($hanh_dong, $bang_du_lieu, $ma_ban_ghi, $noi_dung) {
    $thong_tin_nguoi_dung = lay_nguoi_dung_dang_nhap();
    $ma_nguoi_dung = $thong_tin_nguoi_dung ? (int)$thong_tin_nguoi_dung['id'] : 0;
    $ho_ten_nguoi_dung = $thong_tin_nguoi_dung ? $thong_tin_nguoi_dung['ho_ten'] : 'Hệ thống';
    $dia_chi_ip = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '';
    $trinh_duyet = isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : '';

    $ket_noi = ket_noi_csdl();
    $hanh_dong = mysqli_real_escape_string($ket_noi, $hanh_dong);
    $bang_du_lieu = mysqli_real_escape_string($ket_noi, $bang_du_lieu);
    $noi_dung = mysqli_real_escape_string($ket_noi, $noi_dung);
    $ho_ten_nguoi_dung = mysqli_real_escape_string($ket_noi, $ho_ten_nguoi_dung);
    $dia_chi_ip = mysqli_real_escape_string($ket_noi, $dia_chi_ip);
    $trinh_duyet = mysqli_real_escape_string($ket_noi, $trinh_duyet);

    $sql = "INSERT INTO nhat_ky_he_thong(ma_nguoi_dung, ho_ten_nguoi_dung, hanh_dong, bang_du_lieu, ma_ban_ghi, noi_dung, dia_chi_ip, trinh_duyet, ngay_tao)
            VALUES($ma_nguoi_dung, '$ho_ten_nguoi_dung', '$hanh_dong', '$bang_du_lieu', " . (int)$ma_ban_ghi . ", '$noi_dung', '$dia_chi_ip', '$trinh_duyet', NOW())";
    mysqli_query($ket_noi, $sql);
    mysqli_close($ket_noi);
}

/**
 * Thực hiện truy vấn và trả về 1 dòng dữ liệu.
 */
function lay_mot_dong($sql) {
    $ket_noi = ket_noi_csdl();
    $ket_qua = mysqli_query($ket_noi, $sql);
    $du_lieu = $ket_qua ? mysqli_fetch_assoc($ket_qua) : null;
    mysqli_close($ket_noi);
    return $du_lieu;
}

/**
 * Thực hiện truy vấn và trả về nhiều dòng dữ liệu.
 */
function lay_nhieu_dong($sql) {
    $ket_noi = ket_noi_csdl();
    $ket_qua = mysqli_query($ket_noi, $sql);
    $danh_sach = array();
    if ($ket_qua) {
        while ($dong = mysqli_fetch_assoc($ket_qua)) {
            $danh_sach[] = $dong;
        }
    }
    mysqli_close($ket_noi);
    return $danh_sach;
}

/**
 * Lấy tên hội đoàn thể quản lý từ mã.
 */
function lay_ten_hdtut($ma_hdtut) {
    switch ((string)$ma_hdtut) {
        case '11':
            return 'Hội Nông dân';
        case '12':
            return 'Hội Liên hiệp Phụ nữ';
        case '13':
            return 'Hội Cựu chiến binh';
        case '14':
            return 'Đoàn Thanh niên';
        default:
            return 'Chưa xác định';
    }
}


/**
 * Danh mục chi tiết hội đoàn thể tham dự sinh hoạt tổ.
 */
function danh_muc_hoi_doan_the_sinh_hoat_to() {
    return array(
        'hoi_pn' => 'Hội PN',
        'hoi_nd' => 'Hội ND',
        'hoi_ccb' => 'Hội CCB',
        'doan_tn' => 'Đoàn TN',
    );
}

/**
 * Chuẩn hóa danh sách hội đoàn thể tham dự sinh hoạt tổ.
 */
function chuan_hoa_chi_tiet_hoi_doan_the_sinh_hoat_to($gia_tri) {
    $danh_muc = danh_muc_hoi_doan_the_sinh_hoat_to();
    $ket_qua = array();

    if (is_array($gia_tri)) {
        $danh_sach = $gia_tri;
    } else {
        $gia_tri = trim((string)$gia_tri);
        $danh_sach = $gia_tri === '' ? array() : explode(',', $gia_tri);
    }

    foreach ($danh_sach as $ma) {
        $ma = trim((string)$ma);
        if ($ma !== '' && isset($danh_muc[$ma])) {
            $ket_qua[$ma] = $ma;
        }
    }
    return array_values($ket_qua);
}

/**
 * Hiển thị chi tiết hội đoàn thể tham dự sinh hoạt tổ.
 */
function hien_thi_chi_tiet_hoi_doan_the_sinh_hoat_to($gia_tri) {
    $danh_muc = danh_muc_hoi_doan_the_sinh_hoat_to();
    $danh_sach_ma = chuan_hoa_chi_tiet_hoi_doan_the_sinh_hoat_to($gia_tri);
    $danh_sach_nhan = array();
    foreach ($danh_sach_ma as $ma) {
        if (isset($danh_muc[$ma])) {
            $danh_sach_nhan[] = $danh_muc[$ma];
        }
    }
    return implode(', ', $danh_sach_nhan);
}

/**
 * Hiển thị giá trị tham dự trong báo cáo sinh hoạt tổ.
 */
function hien_thi_tham_du_sinh_hoat_to($gia_tri, $chi_tiet_hoi_doan_the = '') {
    $gia_tri = trim((string)$gia_tri);
    if ($gia_tri === 'co_tham_du') {
        $chi_tiet = hien_thi_chi_tiet_hoi_doan_the_sinh_hoat_to($chi_tiet_hoi_doan_the);
        return $chi_tiet !== '' ? 'Có tham dự (' . $chi_tiet . ')' : 'Có tham dự';
    }
    if ($gia_tri === 'khong_tham_du') {
        return 'Không tham dự';
    }
    return '';
}

/**
 * Lấy danh sách điểm giao dịch xã đang được phân công cho người dùng.
 */
function lay_diem_duoc_phan_cong($id_nguoi_dung, $thang_bao_cao = '', $loai_bao_cao = 'giao_ban') {
    list($ngay_dau_thang, $ngay_cuoi_thang) = tach_moc_thang($thang_bao_cao);
    if ($ngay_dau_thang === '') {
        $ngay_dau_thang = date('Y-m-01');
        $ngay_cuoi_thang = date('Y-m-t');
        $thang_bao_cao = date('m/Y');
    }
    $ket_noi = ket_noi_csdl();
    $thang_bao_cao_an_toan = mysqli_real_escape_string($ket_noi, $thang_bao_cao);
    $ngay_dau_thang_an_toan = mysqli_real_escape_string($ket_noi, $ngay_dau_thang);
    $ngay_cuoi_thang_an_toan = mysqli_real_escape_string($ket_noi, $ngay_cuoi_thang);

    $sql = "SELECT DISTINCT diem_gdx.*,
                   COALESCE(diem_gdx.ngay_gdx, 1) AS ngay_gdx,
                   (SELECT COUNT(*) FROM totruong WHERE totruong.ma_diem_gdx = diem_gdx.ma_diem_gdx) AS so_to_tkvv
            FROM phan_cong_can_bo
            INNER JOIN diem_gdx ON diem_gdx.ma_diem_gdx = phan_cong_can_bo.ma_diem_gdx
            WHERE phan_cong_can_bo.id_nguoi_dung = " . (int)$id_nguoi_dung . "
              AND phan_cong_can_bo.trang_thai = 1
              AND diem_gdx.trang_thai = 1
              AND phan_cong_can_bo.ngay_hieu_luc_tu <= '$ngay_cuoi_thang_an_toan'
              AND (phan_cong_can_bo.ngay_hieu_luc_den IS NULL OR phan_cong_can_bo.ngay_hieu_luc_den = '' OR phan_cong_can_bo.ngay_hieu_luc_den >= '$ngay_dau_thang_an_toan')";

    if ($loai_bao_cao === 'giao_ban') {
        $sql .= " AND NOT EXISTS (
                    SELECT 1 FROM bao_cao_giao_ban bao_cao
                    WHERE bao_cao.thang_bao_cao = '$thang_bao_cao_an_toan'
                      AND bao_cao.ma_diem_gdx = diem_gdx.ma_diem_gdx
                      AND bao_cao.trang_thai_phe_duyet <> 'tu_choi'
                 )";
    }

    $sql .= " ORDER BY diem_gdx.ten_diem_gdx ASC";
    $ket_qua = mysqli_query($ket_noi, $sql);
    $danh_sach = array();
    if ($ket_qua) {
        while ($dong = mysqli_fetch_assoc($ket_qua)) {
            $danh_sach[] = $dong;
        }
    }
    mysqli_close($ket_noi);
    return $danh_sach;
}

/**
 * Lấy danh sách xã/phường mà cán bộ đang phụ trách.
 */
function lay_xa_duoc_phan_cong($id_nguoi_dung, $thang_bao_cao = '') {
    list($ngay_dau_thang, $ngay_cuoi_thang) = tach_moc_thang($thang_bao_cao);
    if ($ngay_dau_thang === '') {
        $ngay_dau_thang = date('Y-m-01');
        $ngay_cuoi_thang = date('Y-m-t');
    }

    $ket_noi = ket_noi_csdl();
    $ngay_dau_thang_an_toan = mysqli_real_escape_string($ket_noi, $ngay_dau_thang);
    $ngay_cuoi_thang_an_toan = mysqli_real_escape_string($ket_noi, $ngay_cuoi_thang);

    $sql = "SELECT DISTINCT ma_xa, xa_phuong
            FROM phan_cong_can_bo
            WHERE id_nguoi_dung = " . (int)$id_nguoi_dung . "
              AND trang_thai = 1
              AND ma_xa IS NOT NULL
              AND ma_xa <> ''
              AND ngay_hieu_luc_tu <= '$ngay_cuoi_thang_an_toan'
              AND (ngay_hieu_luc_den IS NULL OR ngay_hieu_luc_den = '' OR ngay_hieu_luc_den >= '$ngay_dau_thang_an_toan')
            ORDER BY xa_phuong ASC, ma_xa ASC";
    $ket_qua = mysqli_query($ket_noi, $sql);
    $danh_sach = array();
    if ($ket_qua) {
        while ($dong = mysqli_fetch_assoc($ket_qua)) {
            $danh_sach[] = $dong;
        }
    }
    mysqli_close($ket_noi);
    return $danh_sach;
}

/**
 * Kiểm tra menu hiển thị theo cấp người dùng.
 */
function co_quyen_menu($ma_menu, $thong_tin_nguoi_dung) {
    $cap_do = chuan_hoa_cap_do_nguoi_dung(isset($thong_tin_nguoi_dung['cap_do']) ? $thong_tin_nguoi_dung['cap_do'] : '');
    if (la_quan_tri_cao_nhat($thong_tin_nguoi_dung)) {
        return true;
    }
    $phan_quyen = array(
        'nhap_bao_cao' => array('cap_1'),
        'phe_duyet_bao_cao' => array('cap_2'),
        'tong_hop_pgd' => array('cap_1', 'cap_2'),
        'tong_hop_tp' => array('cap_3'),
        'he_thong' => array('cap_2', 'cap_3'),
        'phan_cong_can_bo' => array('cap_2', 'cap_3')
    );
    return isset($phan_quyen[$ma_menu]) ? in_array($cap_do, $phan_quyen[$ma_menu], true) : false;
}

/**
 * Hiển thị phần đầu trang với menu trên cùng.
 */
function hien_thi_dau_trang($tieu_de_trang = 'BÁO CÁO GDX') {
    global $tieu_de_chuong_trinh, $ten_file_icon;
    $thong_tin_nguoi_dung = lay_nguoi_dung_dang_nhap();
    $ten_file_hien_tai = basename($_SERVER['PHP_SELF']);
    ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= an_toan_html($tieu_de_chuong_trinh) ?></title>
    <link rel="icon" type="image/svg+xml" href="<?= an_toan_html($ten_file_icon) ?>">
    <link rel="stylesheet" href="style.css">
    <script src="app.js" defer></script>
</head>
<body>
<div class="khung-trang">
    <?php if ($thong_tin_nguoi_dung): ?>
    <header class="dau-trang">
        <a class="thuong-hieu-lien-ket" href="index.php" title="Về trang chủ">
            <div class="thuong-hieu">
                <img src="<?= an_toan_html($ten_file_icon) ?>" alt="Biểu tượng điểm giao dịch xã">
                <div>
                    <h1><?= an_toan_html($tieu_de_chuong_trinh) ?></h1>
                    <p>Chi nhánh Ngân hàng Chính sách Xã hội TP Đà Nẵng - Báo cáo giao dịch xã và sinh hoạt Tổ TK&VV</p>
                </div>
            </div>
        </a>

        <nav class="thanh-menu">
            <?php if (co_quyen_menu('nhap_bao_cao', $thong_tin_nguoi_dung)): ?>
            <div class="menu-cha">
                <button type="button">Nhập báo cáo</button>
                <div class="menu-con">
                    <a href="nhap_giao_ban.php">Báo cáo giao ban tại điểm giao dịch xã</a>
                    <a href="nhap_sinh_hoat_to.php">Báo cáo sinh hoạt Tổ TK&VV</a>
                </div>
            </div>
            <?php endif; ?>

            <?php if (co_quyen_menu('phe_duyet_bao_cao', $thong_tin_nguoi_dung)): ?>
            <div class="menu-cha">
                <button type="button">Phê duyệt báo cáo</button>
                <div class="menu-con">
                    <a href="phe_duyet_giao_ban.php">Phê duyệt báo cáo giao ban tại điểm giao dịch xã</a>
                    <a href="phe_duyet_sinh_hoat_to.php">Phê duyệt báo cáo sinh hoạt Tổ TK&VV</a>
                </div>
            </div>
            <?php endif; ?>

            <?php if (co_quyen_menu('tong_hop_pgd', $thong_tin_nguoi_dung) || co_quyen_menu('tong_hop_tp', $thong_tin_nguoi_dung)): ?>
            <div class="menu-cha">
                <button type="button">Tổng hợp báo cáo</button>
                <div class="menu-con">
                    <?php if (co_quyen_menu('tong_hop_pgd', $thong_tin_nguoi_dung) || la_quan_tri_cao_nhat($thong_tin_nguoi_dung)): ?>
                        <a href="tong_hop_pgd.php">Tổng hợp báo cáo cấp PGD</a>
                    <?php endif; ?>
                    <?php if (co_quyen_menu('tong_hop_tp', $thong_tin_nguoi_dung) || la_quan_tri_cao_nhat($thong_tin_nguoi_dung)): ?>
                        <a href="tong_hop_tp.php">Tổng hợp báo cáo cấp TP</a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

            <?php if (la_quan_tri_cao_nhat($thong_tin_nguoi_dung) || co_quyen_menu('he_thong', $thong_tin_nguoi_dung) || co_quyen_menu('phan_cong_can_bo', $thong_tin_nguoi_dung)): ?>
            <div class="menu-cha">
                <button type="button">Hệ thống</button>
                <div class="menu-con">
                    <?php if (la_quan_tri_cao_nhat($thong_tin_nguoi_dung)): ?>
                        <a href="nguoi_dung.php">Danh mục User</a>
                        <a href="diem_gdx.php">Danh mục Điểm GDX</a>
                    <?php endif; ?>
                    <?php if (la_quan_tri_cao_nhat($thong_tin_nguoi_dung) || co_quyen_menu('phan_cong_can_bo', $thong_tin_nguoi_dung)): ?>
                        <a href="phan_cong_can_bo.php">Phân công CB phụ trách ĐGDX</a>
                    <?php endif; ?>
                    <?php if (la_quan_tri_cao_nhat($thong_tin_nguoi_dung) || chuan_hoa_cap_do_nguoi_dung(isset($thong_tin_nguoi_dung['cap_do']) ? $thong_tin_nguoi_dung['cap_do'] : '') === 'cap_3'): ?>
                        <a href="noi_dung_sinh_hoat_to.php">Danh mục Nội dung sinh hoạt tổ</a>
                    <?php endif; ?>
                    <?php if (la_quan_tri_cao_nhat($thong_tin_nguoi_dung)): ?>
                        <a href="thuc_thi_sql.php">Thực thi câu lệnh SQL</a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

            <div class="menu-cha">
                <button type="button"><?= an_toan_html($thong_tin_nguoi_dung['ho_ten']) ?></button>
                <div class="menu-con">
                    <a href="doi_mat_khau.php">Đổi mật khẩu</a>
                    <a href="dang_xuat.php">Thoát</a>
                </div>
            </div>
        </nav>
    </header>
    <?php endif; ?>

    <main class="noi-dung-chinh">
        <?php
        $thong_bao = lay_thong_bao();
        if ($thong_bao) {
            echo '<div class="thong-bao ' . an_toan_html($thong_bao['loai']) . '">' . an_toan_html($thong_bao['noi_dung']) . '</div>';
        }
        ?>
    <?php
}

/**
 * Hiển thị cuối trang.
 */
function hien_thi_cuoi_trang() {
    ?>
    </main>
    <footer class="cuoi-trang">
        <p>© 2026 VBSP - Chi nhánh TP Đà Nẵng - Chương trình BÁO CÁO HOẠT ĐỘNG GDX.</p>
    </footer>
</div>
</body>
</html>
<?php
}

/**
 * Xuất bảng HTML ra định dạng Excel đơn giản.
 */
function xuat_tap_tin_excel_html($ten_tap_tin, $noi_dung_html) {
    header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
    header('Content-Disposition: attachment; filename="' . $ten_tap_tin . '"');
    echo "\xEF\xBB\xBF";
    echo $noi_dung_html;
    exit;
}

/**
 * Lấy danh sách POS tại chi nhánh.
 */
function lay_danh_sach_pos() {
    return lay_nhieu_dong("SELECT ma_pos AS ma_pgd, ten_pos AS ten_pgd FROM danh_muc_pos WHERE trang_thai = 1 ORDER BY ma_pos ASC");
}

/**
 * Lấy danh sách PGD/POS để dùng lại ở các màn hình tổng hợp.
 */
function lay_danh_sach_pgd() {
    return lay_danh_sach_pos();
}
?>
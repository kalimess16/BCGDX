<?php
require_once __DIR__ . '/ham_dung_chung.php';
bat_buoc_dang_nhap();

header('Content-Type: application/json; charset=UTF-8');

$thong_tin_nguoi_dung = lay_nguoi_dung_dang_nhap();
$id_nguoi_dung = (int)$thong_tin_nguoi_dung['id'];
$hanh_dong = isset($_GET['hanh_dong']) ? trim($_GET['hanh_dong']) : '';
$ket_noi = ket_noi_csdl();

function lay_moc_thang_an_toan($ket_noi, $thang_bao_cao) {
    list($ngay_dau_thang, $ngay_cuoi_thang) = tach_moc_thang($thang_bao_cao);
    if ($ngay_dau_thang === '') {
        $ngay_dau_thang = date('Y-m-01');
        $ngay_cuoi_thang = date('Y-m-t');
    }
    return array(
        mysqli_real_escape_string($ket_noi, $ngay_dau_thang),
        mysqli_real_escape_string($ket_noi, $ngay_cuoi_thang)
    );
}

if ($hanh_dong === 'lay_diem_theo_xa') {
    $ma_xa = mysqli_real_escape_string($ket_noi, trim(isset($_GET['ma_xa']) ? $_GET['ma_xa'] : ''));
    $thang_bao_cao = chuan_hoa_thang_bao_cao(isset($_GET['thang_bao_cao']) ? $_GET['thang_bao_cao'] : '');
    list($ngay_dau_thang, $ngay_cuoi_thang) = lay_moc_thang_an_toan($ket_noi, $thang_bao_cao);

    $sql = "SELECT DISTINCT ma_diem_gdx, ten_diem_gdx, ma_xa, xa_phuong
            FROM phan_cong_can_bo
            WHERE id_nguoi_dung = $id_nguoi_dung
              AND trang_thai = 1
              AND ma_xa = '$ma_xa'
              AND ngay_hieu_luc_tu <= '$ngay_cuoi_thang'
              AND (ngay_hieu_luc_den IS NULL OR ngay_hieu_luc_den = '' OR ngay_hieu_luc_den >= '$ngay_dau_thang')
            ORDER BY ten_diem_gdx ASC";
    $ket_qua = mysqli_query($ket_noi, $sql);
    $du_lieu = array();
    if ($ket_qua) {
        while ($dong = mysqli_fetch_assoc($ket_qua)) {
            $du_lieu[] = $dong;
        }
    }
    echo json_encode($du_lieu);
    mysqli_close($ket_noi);
    exit;
}

if ($hanh_dong === 'lay_to_theo_diem') {
    $ma_diem_gdx = mysqli_real_escape_string($ket_noi, trim(isset($_GET['ma_diem_gdx']) ? $_GET['ma_diem_gdx'] : ''));
    $thang_bao_cao = chuan_hoa_thang_bao_cao(isset($_GET['thang_bao_cao']) ? $_GET['thang_bao_cao'] : '');
    list($ngay_dau_thang, $ngay_cuoi_thang) = lay_moc_thang_an_toan($ket_noi, $thang_bao_cao);
    $thang_bao_cao_an_toan = mysqli_real_escape_string($ket_noi, $thang_bao_cao);

    $sql = "SELECT totruong.ma_to, totruong.ho_ten_to_truong
            FROM totruong
            WHERE totruong.ma_diem_gdx = '$ma_diem_gdx'
              AND EXISTS (
                    SELECT 1
                    FROM phan_cong_can_bo
                    WHERE phan_cong_can_bo.id_nguoi_dung = $id_nguoi_dung
                      AND phan_cong_can_bo.trang_thai = 1
                      AND phan_cong_can_bo.ma_diem_gdx = totruong.ma_diem_gdx
                      AND phan_cong_can_bo.ngay_hieu_luc_tu <= '$ngay_cuoi_thang'
                      AND (phan_cong_can_bo.ngay_hieu_luc_den IS NULL OR phan_cong_can_bo.ngay_hieu_luc_den = '' OR phan_cong_can_bo.ngay_hieu_luc_den >= '$ngay_dau_thang')
              )
              AND NOT EXISTS (
                    SELECT 1 FROM bao_cao_sinh_hoat_to
                    WHERE bao_cao_sinh_hoat_to.thang_bao_cao = '$thang_bao_cao_an_toan'
                      AND bao_cao_sinh_hoat_to.ma_to = totruong.ma_to
                      AND bao_cao_sinh_hoat_to.ma_diem_gdx = totruong.ma_diem_gdx
                      AND bao_cao_sinh_hoat_to.trang_thai_phe_duyet <> 'tu_choi'
              )
            ORDER BY totruong.ho_ten_to_truong ASC";
    $ket_qua = mysqli_query($ket_noi, $sql);
    $du_lieu = array();
    if ($ket_qua) {
        while ($dong = mysqli_fetch_assoc($ket_qua)) {
            $du_lieu[] = $dong;
        }
    }
    echo json_encode($du_lieu);
    mysqli_close($ket_noi);
    exit;
}

if ($hanh_dong === 'lay_thong_tin_to') {
    $ma_diem_gdx = mysqli_real_escape_string($ket_noi, trim(isset($_GET['ma_diem_gdx']) ? $_GET['ma_diem_gdx'] : ''));
    $ma_to = mysqli_real_escape_string($ket_noi, trim(isset($_GET['ma_to']) ? $_GET['ma_to'] : ''));
    $thang_bao_cao = chuan_hoa_thang_bao_cao(isset($_GET['thang_bao_cao']) ? $_GET['thang_bao_cao'] : '');
    list($ngay_dau_thang, $ngay_cuoi_thang) = lay_moc_thang_an_toan($ket_noi, $thang_bao_cao);

    $sql = "SELECT *
            FROM totruong
            WHERE ma_diem_gdx = '$ma_diem_gdx'
              AND ma_to = '$ma_to'
              AND EXISTS (
                    SELECT 1
                    FROM phan_cong_can_bo
                    WHERE phan_cong_can_bo.id_nguoi_dung = $id_nguoi_dung
                      AND phan_cong_can_bo.trang_thai = 1
                      AND phan_cong_can_bo.ma_diem_gdx = totruong.ma_diem_gdx
                      AND phan_cong_can_bo.ngay_hieu_luc_tu <= '$ngay_cuoi_thang'
                      AND (phan_cong_can_bo.ngay_hieu_luc_den IS NULL OR phan_cong_can_bo.ngay_hieu_luc_den = '' OR phan_cong_can_bo.ngay_hieu_luc_den >= '$ngay_dau_thang')
              )
            LIMIT 1";
    $ket_qua = mysqli_query($ket_noi, $sql);
    $dong = $ket_qua ? mysqli_fetch_assoc($ket_qua) : null;
    if ($dong) {
        $dong['ten_hdtut'] = lay_ten_hdtut($dong['ma_hdtut']);
    }
    echo json_encode($dong);
    mysqli_close($ket_noi);
    exit;
}

echo json_encode(array('loi' => 'Không đúng hành động'));
mysqli_close($ket_noi);
?>

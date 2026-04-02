<?php
require_once __DIR__ . '/ham_dung_chung.php';
bat_buoc_dang_nhap();
kiem_tra_quyen(array('cap_1'), true);

const ND_SHTO_KET_NAP = 1;
const ND_SHTO_BINH_XET = 2;
const ND_SHTO_THAY_DOI_BAN_QL = 3;
const ND_SHTO_GIAI_DAP = 4;
const ND_SHTO_DOI_CHIEU_NO = 5;
const ND_SHTO_NOI_DUNG_KHAC = 6;

function shto_mb_strtolower($gia_tri) {
    return function_exists('mb_strtolower') ? mb_strtolower($gia_tri, 'UTF-8') : strtolower($gia_tri);
}

function shto_mb_strpos($chuoi, $can_tim) {
    return function_exists('mb_strpos') ? mb_strpos($chuoi, $can_tim, 0, 'UTF-8') : strpos($chuoi, $can_tim);
}

function shto_nhan_dang_loai_dac_thu($id, $nhan = '') {
    $id = (int)$id;
    if ($id === ND_SHTO_KET_NAP) {
        return 'so_ho_so_tien_ket_nap';
    }
    if ($id === ND_SHTO_BINH_XET) {
        return 'so_ho_so_tien_binh_xet';
    }
    if ($id === ND_SHTO_DOI_CHIEU_NO) {
        return 'doi_chieu';
    }
    if ($id === ND_SHTO_NOI_DUNG_KHAC) {
        return 'noi_dung_khac';
    }
    if ($id === ND_SHTO_GIAI_DAP) {
        return 'giai_dap_quy_dinh_vay';
    }

    $nhan_thuong = shto_mb_strtolower(trim((string)$nhan));
    if ($nhan_thuong !== '') {
        if (shto_mb_strpos($nhan_thuong, 'phổ biến chính sách và triển khai văn bản mới') !== false) {
            return 'pho_bien_van_ban_moi';
        }
        if (shto_mb_strpos($nhan_thuong, 'giải đáp thắc mắc về quy định cho vay của nhcsxh') !== false) {
            return 'giai_dap_quy_dinh_vay';
        }
    }

    return '';
}

function shto_so_tien_hien_thi($gia_tri) {
    $gia_tri = (float)$gia_tri;
    if (abs($gia_tri) < 0.0000001) {
        return '0';
    }
    $so_chu_so_thap_phan = abs($gia_tri - round($gia_tri)) < 0.0000001 ? 0 : 2;
    $ket_qua = number_format($gia_tri, $so_chu_so_thap_phan, ',', '.');
    if ($so_chu_so_thap_phan > 0) {
        $ket_qua = rtrim(rtrim($ket_qua, '0'), ',');
    }
    return $ket_qua;
}

function shto_noi_dung_dac_thu($id, $nhan = '') {
    $loai = shto_nhan_dang_loai_dac_thu($id, $nhan);
    return $loai !== '' ? array('loai' => $loai) : null;
}

function shto_tao_noi_dung_luu($danh_sach_noi_dung_theo_id, $danh_sach_id_duoc_chon, $chi_tiet) {
    $dong_text = array();
    $id_csv = array();
    foreach ($danh_sach_id_duoc_chon as $id) {
        $id = (int)$id;
        if (!isset($danh_sach_noi_dung_theo_id[$id])) {
            continue;
        }
        $nhan = trim($danh_sach_noi_dung_theo_id[$id]);
        $id_csv[] = $id;
        $loai_dac_thu = shto_nhan_dang_loai_dac_thu($id, $nhan);
        if ($loai_dac_thu === 'so_ho_so_tien_ket_nap') {
            $dong_text[] = $nhan . ': Số hộ ' . (int)$chi_tiet['ket_nap_so_ho'] . ', số tiền ' . shto_so_tien_hien_thi($chi_tiet['ket_nap_so_tien']);
        } elseif ($loai_dac_thu === 'so_ho_so_tien_binh_xet') {
            $dong_text[] = $nhan . ': Số hộ ' . (int)$chi_tiet['binh_xet_so_ho'] . ', số tiền ' . shto_so_tien_hien_thi($chi_tiet['binh_xet_so_tien']);
        } elseif ($loai_dac_thu === 'doi_chieu') {
            $dong_text[] = $nhan . ': Số hộ ' . (int)$chi_tiet['doi_chieu_so_ho'] . ', số tiền ' . shto_so_tien_hien_thi($chi_tiet['doi_chieu_so_tien']) . ', số hộ chênh lệch ' . (int)$chi_tiet['doi_chieu_so_ho_chenh_lech'] . ', số tiền chênh lệch ' . shto_so_tien_hien_thi($chi_tiet['doi_chieu_so_tien_chenh_lech']);
        } elseif ($loai_dac_thu === 'giai_dap_quy_dinh_vay') {
            $dong_text[] = $nhan . ': ' . trim((string)$chi_tiet['giai_dap_quy_dinh_vay_text']);
        } elseif ($loai_dac_thu === 'pho_bien_van_ban_moi') {
            $dong_text[] = $nhan . ': ' . trim((string)$chi_tiet['pho_bien_van_ban_moi_text']);
        } elseif ($loai_dac_thu === 'noi_dung_khac') {
            $dong_text[] = $nhan . ': ' . trim((string)$chi_tiet['noi_dung_khac_text']);
        } else {
            $dong_text[] = $nhan;
        }
    }
    return array(implode("\n", $dong_text), implode(',', $id_csv));
}

$thong_tin_nguoi_dung = lay_nguoi_dung_dang_nhap();
$thang_bao_cao = chuan_hoa_thang_bao_cao(isset($_REQUEST['thang_bao_cao']) ? $_REQUEST['thang_bao_cao'] : date('m/Y'));
$danh_sach_xa_phuong = lay_xa_duoc_phan_cong((int)$thong_tin_nguoi_dung['id'], $thang_bao_cao);
$danh_sach_noi_dung_sinh_hoat = lay_nhieu_dong("SELECT id, noidung, hieuluc FROM noi_dung_sinh_hoat_to WHERE hieuluc = 'T' ORDER BY CASE WHEN id = " . ND_SHTO_NOI_DUNG_KHAC . " THEN 1 ELSE 0 END ASC, id ASC");
$danh_sach_noi_dung_theo_id = array();
foreach ($danh_sach_noi_dung_sinh_hoat as $dong_noi_dung) {
    $danh_sach_noi_dung_theo_id[(int)$dong_noi_dung['id']] = $dong_noi_dung['noidung'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hanh_dong_luu_sinh_hoat_to'])) {
    $ket_noi = ket_noi_csdl();

    $thang_bao_cao = chuan_hoa_thang_bao_cao(isset($_POST['thang_bao_cao']) ? $_POST['thang_bao_cao'] : '');
    $ma_xa = trim(isset($_POST['ma_xa']) ? $_POST['ma_xa'] : '');
    $ma_diem_gdx = trim(isset($_POST['ma_diem_gdx']) ? $_POST['ma_diem_gdx'] : '');
    $ma_to = trim(isset($_POST['ma_to']) ? $_POST['ma_to'] : '');
    $so_to_vien_tham_gia = (int)(isset($_POST['so_to_vien_tham_gia']) ? $_POST['so_to_vien_tham_gia'] : 0);
    $so_thanh_vien_ket_nap_moi = (int)(isset($_POST['so_thanh_vien_ket_nap_moi']) ? $_POST['so_thanh_vien_ket_nap_moi'] : 0);
    $so_thanh_vien_da_doi_chieu = (int)(isset($_POST['so_thanh_vien_da_doi_chieu']) ? $_POST['so_thanh_vien_da_doi_chieu'] : 0);
    $thanh_phan_khac_tham_gia = trim(isset($_POST['thanh_phan_khac_tham_gia']) ? $_POST['thanh_phan_khac_tham_gia'] : '');
    $danh_sach_noi_dung_duoc_chon = isset($_POST['noi_dung_sinh_hoat_ids']) && is_array($_POST['noi_dung_sinh_hoat_ids']) ? $_POST['noi_dung_sinh_hoat_ids'] : array();

    $tham_du_hoi_doan_the = isset($_POST['tham_du_hoi_doan_the']) && $_POST['tham_du_hoi_doan_the'] === 'co_tham_du' ? 'co_tham_du' : 'khong_tham_du';
    $tham_du_hoi_doan_the_chi_tiet = chuan_hoa_chi_tiet_hoi_doan_the_sinh_hoat_to(isset($_POST['tham_du_hoi_doan_the_chi_tiet']) ? $_POST['tham_du_hoi_doan_the_chi_tiet'] : array());
    $tham_du_mat_tran_to_quoc = isset($_POST['tham_du_mat_tran_to_quoc']) && $_POST['tham_du_mat_tran_to_quoc'] === 'co_tham_du' ? 'co_tham_du' : 'khong_tham_du';
    $tham_du_bi_thu_chi_bo = isset($_POST['tham_du_bi_thu_chi_bo']) && $_POST['tham_du_bi_thu_chi_bo'] === 'co_tham_du' ? 'co_tham_du' : 'khong_tham_du';
    $tham_du_to_truong_tdp = isset($_POST['tham_du_to_truong_tdp']) && $_POST['tham_du_to_truong_tdp'] === 'co_tham_du' ? 'co_tham_du' : 'khong_tham_du';
    $tham_du_can_bo_tin_dung = isset($_POST['tham_du_can_bo_tin_dung']) && $_POST['tham_du_can_bo_tin_dung'] === 'co_tham_du' ? 'co_tham_du' : 'khong_tham_du';
    $tham_du_lanh_dao_ngan_hang = isset($_POST['tham_du_lanh_dao_ngan_hang']) && $_POST['tham_du_lanh_dao_ngan_hang'] === 'co_tham_du' ? 'co_tham_du' : 'khong_tham_du';
    $tham_du_lanh_dao_ubnd = isset($_POST['tham_du_lanh_dao_ubnd']) && $_POST['tham_du_lanh_dao_ubnd'] === 'co_tham_du' ? 'co_tham_du' : 'khong_tham_du';

    $chi_tiet_noi_dung = array(
        'ket_nap_so_ho' => (int)(isset($_POST['ket_nap_so_ho']) ? $_POST['ket_nap_so_ho'] : 0),
        'ket_nap_so_tien' => (float)(isset($_POST['ket_nap_so_tien']) ? $_POST['ket_nap_so_tien'] : 0),
        'binh_xet_so_ho' => (int)(isset($_POST['binh_xet_so_ho']) ? $_POST['binh_xet_so_ho'] : 0),
        'binh_xet_so_tien' => (float)(isset($_POST['binh_xet_so_tien']) ? $_POST['binh_xet_so_tien'] : 0),
        'doi_chieu_so_ho' => (int)(isset($_POST['doi_chieu_so_ho']) ? $_POST['doi_chieu_so_ho'] : 0),
        'doi_chieu_so_tien' => (float)(isset($_POST['doi_chieu_so_tien']) ? $_POST['doi_chieu_so_tien'] : 0),
        'doi_chieu_so_ho_chenh_lech' => (int)(isset($_POST['doi_chieu_so_ho_chenh_lech']) ? $_POST['doi_chieu_so_ho_chenh_lech'] : 0),
        'doi_chieu_so_tien_chenh_lech' => (float)(isset($_POST['doi_chieu_so_tien_chenh_lech']) ? $_POST['doi_chieu_so_tien_chenh_lech'] : 0),
        'giai_dap_quy_dinh_vay_text' => trim(isset($_POST['giai_dap_quy_dinh_vay_text']) ? $_POST['giai_dap_quy_dinh_vay_text'] : ''),
        'pho_bien_van_ban_moi_text' => trim(isset($_POST['pho_bien_van_ban_moi_text']) ? $_POST['pho_bien_van_ban_moi_text'] : ''),
        'noi_dung_khac_text' => trim(isset($_POST['noi_dung_khac_text']) ? $_POST['noi_dung_khac_text'] : ''),
    );

    $canh_bao_so_to_vien = '';
    $danh_sach_loi = array();
    if ($thang_bao_cao === '') {
        $danh_sach_loi[] = 'Tháng báo cáo không đúng định dạng mm/yyyy.';
    }
    if ($ma_xa === '' || $ma_diem_gdx === '' || $ma_to === '') {
        $danh_sach_loi[] = 'Vui lòng chọn xã/phường, điểm giao dịch và Tổ TK&VV.';
    }
    if (empty($danh_sach_noi_dung_duoc_chon)) {
        $danh_sach_loi[] = 'Bạn chưa chọn nội dung sinh hoạt tổ.';
    }
    if ($tham_du_hoi_doan_the === 'co_tham_du' && empty($tham_du_hoi_doan_the_chi_tiet)) {
        $danh_sach_loi[] = 'Bạn đã chọn Hội đoàn thể có tham dự nhưng chưa chọn đơn vị tham dự cụ thể.';
    }
    if ($so_to_vien_tham_gia < 0 || $so_thanh_vien_ket_nap_moi < 0 || $so_thanh_vien_da_doi_chieu < 0) {
        $danh_sach_loi[] = 'Các số liệu nhập vào không được nhỏ hơn 0.';
    }

    $danh_sach_id_noi_dung_hop_le = array();
    foreach ($danh_sach_noi_dung_duoc_chon as $id_noi_dung) {
        $id_noi_dung = (int)$id_noi_dung;
        if ($id_noi_dung > 0 && isset($danh_sach_noi_dung_theo_id[$id_noi_dung])) {
            $danh_sach_id_noi_dung_hop_le[] = $id_noi_dung;
        }
    }
    $danh_sach_id_noi_dung_hop_le = array_values(array_unique($danh_sach_id_noi_dung_hop_le));
    if (empty($danh_sach_id_noi_dung_hop_le)) {
        $danh_sach_loi[] = 'Không có nội dung sinh hoạt tổ hợp lệ được chọn.';
    }
    if (in_array(ND_SHTO_NOI_DUNG_KHAC, $danh_sach_id_noi_dung_hop_le, true) && $chi_tiet_noi_dung['noi_dung_khac_text'] === '') {
        $danh_sach_loi[] = 'Bạn đã chọn Nội dung khác nhưng chưa nhập nội dung cụ thể.';
    }
    foreach ($danh_sach_id_noi_dung_hop_le as $id_noi_dung_hop_le) {
        $nhan_noi_dung = isset($danh_sach_noi_dung_theo_id[$id_noi_dung_hop_le]) ? $danh_sach_noi_dung_theo_id[$id_noi_dung_hop_le] : '';
        $loai_dac_thu = shto_nhan_dang_loai_dac_thu($id_noi_dung_hop_le, $nhan_noi_dung);
        if ($loai_dac_thu === 'giai_dap_quy_dinh_vay' && $chi_tiet_noi_dung['giai_dap_quy_dinh_vay_text'] === '') {
            $danh_sach_loi[] = 'Bạn đã chọn Giải đáp thắc mắc về quy định cho vay của NHCSXH nhưng chưa nhập nội dung cụ thể.';
        }
        if ($loai_dac_thu === 'pho_bien_van_ban_moi' && $chi_tiet_noi_dung['pho_bien_van_ban_moi_text'] === '') {
            $danh_sach_loi[] = 'Bạn đã chọn Phổ biến chính sách và triển khai văn bản mới nhưng chưa nhập nội dung cụ thể.';
        }
    }

    list($ngay_dau_thang, $ngay_cuoi_thang) = tach_moc_thang($thang_bao_cao);
    $ma_xa_an_toan = mysqli_real_escape_string($ket_noi, $ma_xa);
    $ma_diem_gdx_an_toan = mysqli_real_escape_string($ket_noi, $ma_diem_gdx);
    $ma_to_an_toan = mysqli_real_escape_string($ket_noi, $ma_to);
    $ngay_dau_thang_an_toan = mysqli_real_escape_string($ket_noi, $ngay_dau_thang);
    $ngay_cuoi_thang_an_toan = mysqli_real_escape_string($ket_noi, $ngay_cuoi_thang);

    $sql_phan_cong = "SELECT *
                     FROM phan_cong_can_bo
                     WHERE id_nguoi_dung = " . (int)$thong_tin_nguoi_dung['id'] . "
                       AND trang_thai = 1
                       AND ma_xa = '$ma_xa_an_toan'
                       AND ma_diem_gdx = '$ma_diem_gdx_an_toan'
                       AND ngay_hieu_luc_tu <= '$ngay_cuoi_thang_an_toan'
                       AND (ngay_hieu_luc_den IS NULL OR ngay_hieu_luc_den = '' OR ngay_hieu_luc_den >= '$ngay_dau_thang_an_toan')
                     LIMIT 1";
    $ket_qua_phan_cong = mysqli_query($ket_noi, $sql_phan_cong);
    $thong_tin_phan_cong = $ket_qua_phan_cong ? mysqli_fetch_assoc($ket_qua_phan_cong) : null;
    if (!$thong_tin_phan_cong) {
        $danh_sach_loi[] = 'Điểm giao dịch đã chọn không thuộc danh sách phân công hiệu lực của người dùng trong xã/phường này.';
    }

    $ket_qua_to = mysqli_query($ket_noi, "SELECT * FROM totruong WHERE ma_diem_gdx = '$ma_diem_gdx_an_toan' AND ma_to = '$ma_to_an_toan' LIMIT 1");
    $thong_tin_to = $ket_qua_to ? mysqli_fetch_assoc($ket_qua_to) : null;
    if (!$thong_tin_to) {
        $danh_sach_loi[] = 'Không tìm thấy thông tin tổ đã chọn trong bảng totruong.';
    } else {
        $so_to_vien_con_du_no = (int)$thong_tin_to['so_to_vien'];
        if ($so_to_vien_tham_gia > $so_to_vien_con_du_no) {
            $canh_bao_so_to_vien = 'Cảnh báo: Số tổ viên sinh hoạt tổ lớn hơn số tổ viên còn dư nợ của tổ này, nhưng hệ thống vẫn cho phép lưu theo yêu cầu.';
        }
        if ($so_thanh_vien_da_doi_chieu > $so_to_vien_con_du_no) {
            $danh_sach_loi[] = 'Số thành viên đã đối chiếu không được lớn hơn số tổ viên còn dư nợ trong tổ.';
        }
        if (($so_thanh_vien_ket_nap_moi + $so_to_vien_con_du_no) > 60) {
            $danh_sach_loi[] = 'Số thành viên kết nạp mới cộng số tổ viên còn dư nợ đang lớn hơn 60 nên không được lưu.';
        }
    }

    list($noi_dung_sinh_hoat, $noi_dung_sinh_hoat_id_csv) = shto_tao_noi_dung_luu($danh_sach_noi_dung_theo_id, $danh_sach_id_noi_dung_hop_le, $chi_tiet_noi_dung);
    $thang_bao_cao_an_toan = mysqli_real_escape_string($ket_noi, $thang_bao_cao);
    $bao_cao_hien_co = null;
    $kiem_tra_trung = mysqli_query($ket_noi, "SELECT * FROM bao_cao_sinh_hoat_to WHERE thang_bao_cao = '$thang_bao_cao_an_toan' AND ma_diem_gdx = '$ma_diem_gdx_an_toan' AND ma_to = '$ma_to_an_toan' LIMIT 1");
    if ($kiem_tra_trung && mysqli_num_rows($kiem_tra_trung) > 0) {
        $bao_cao_hien_co = mysqli_fetch_assoc($kiem_tra_trung);
        if ($bao_cao_hien_co['trang_thai_phe_duyet'] !== 'tu_choi') {
            $danh_sach_loi[] = 'Tổ này đã nhập báo cáo sinh hoạt trong tháng báo cáo đã chọn.';
        }
    }

    if (empty($danh_sach_loi)) {
        $id_nguoi_nhap = (int)$thong_tin_nguoi_dung['id'];
        $ten_dang_nhap = mysqli_real_escape_string($ket_noi, $thong_tin_nguoi_dung['ten_dang_nhap']);
        $ho_ten_nguoi_nhap = mysqli_real_escape_string($ket_noi, $thong_tin_nguoi_dung['ho_ten']);
        $ma_pgd = mysqli_real_escape_string($ket_noi, $thong_tin_phan_cong['ma_pgd']);
        $ten_pgd = mysqli_real_escape_string($ket_noi, $thong_tin_phan_cong['ten_pgd']);
        $ten_diem_gdx = mysqli_real_escape_string($ket_noi, $thong_tin_phan_cong['ten_diem_gdx']);
        $xa_phuong_an_toan = mysqli_real_escape_string($ket_noi, $thong_tin_phan_cong['xa_phuong']);
        $ho_ten_to_truong = mysqli_real_escape_string($ket_noi, $thong_tin_to['ho_ten_to_truong']);
        $ma_hdtut = mysqli_real_escape_string($ket_noi, $thong_tin_to['ma_hdtut']);
        $ten_hdtut = mysqli_real_escape_string($ket_noi, lay_ten_hdtut($thong_tin_to['ma_hdtut']));
        $ma_thon = mysqli_real_escape_string($ket_noi, $thong_tin_to['ma_thon']);
        $ten_thon = mysqli_real_escape_string($ket_noi, $thong_tin_to['ten_thon']);
        $so_to_vien_con_du_no = (int)$thong_tin_to['so_to_vien'];
        $ty_le_tham_gia = $so_to_vien_con_du_no > 0 ? round(($so_to_vien_tham_gia / $so_to_vien_con_du_no) * 100, 2) : 0;
        $thanh_phan_khac_tham_gia_an_toan = mysqli_real_escape_string($ket_noi, $thanh_phan_khac_tham_gia);
        $tham_du_hoi_doan_the_chi_tiet_an_toan = mysqli_real_escape_string($ket_noi, implode(',', $tham_du_hoi_doan_the_chi_tiet));
        $noi_dung_sinh_hoat_an_toan = mysqli_real_escape_string($ket_noi, $noi_dung_sinh_hoat);
        $noi_dung_sinh_hoat_id_csv_an_toan = mysqli_real_escape_string($ket_noi, $noi_dung_sinh_hoat_id_csv);
        $giai_dap_quy_dinh_vay_text_an_toan = mysqli_real_escape_string($ket_noi, $chi_tiet_noi_dung['giai_dap_quy_dinh_vay_text']);
        $pho_bien_van_ban_moi_text_an_toan = mysqli_real_escape_string($ket_noi, $chi_tiet_noi_dung['pho_bien_van_ban_moi_text']);
        $noi_dung_khac_text_an_toan = mysqli_real_escape_string($ket_noi, $chi_tiet_noi_dung['noi_dung_khac_text']);

        $sql_chung = "
                        ma_pgd = '$ma_pgd',
                        ten_pgd = '$ten_pgd',
                        xa_phuong = '$xa_phuong_an_toan',
                        ten_diem_gdx = '$ten_diem_gdx',
                        ho_ten_to_truong = '$ho_ten_to_truong',
                        ma_hdtut = '$ma_hdtut',
                        ten_hdtut = '$ten_hdtut',
                        ma_thon = '$ma_thon',
                        ten_thon = '$ten_thon',
                        id_nguoi_nhap = $id_nguoi_nhap,
                        ten_dang_nhap = '$ten_dang_nhap',
                        ho_ten_nguoi_nhap = '$ho_ten_nguoi_nhap',
                        so_to_vien_con_du_no = $so_to_vien_con_du_no,
                        so_to_vien_tham_gia = $so_to_vien_tham_gia,
                        so_thanh_vien_ket_nap_moi = $so_thanh_vien_ket_nap_moi,
                        so_thanh_vien_da_doi_chieu = $so_thanh_vien_da_doi_chieu,
                        ty_le_tham_gia = $ty_le_tham_gia,
                        thanh_phan_khac_tham_gia = '$thanh_phan_khac_tham_gia_an_toan',
                        tham_du_hoi_doan_the = '$tham_du_hoi_doan_the',
                        tham_du_hoi_doan_the_chi_tiet = '$tham_du_hoi_doan_the_chi_tiet_an_toan',
                        tham_du_mat_tran_to_quoc = '$tham_du_mat_tran_to_quoc',
                        tham_du_bi_thu_chi_bo = '$tham_du_bi_thu_chi_bo',
                        tham_du_to_truong_tdp = '$tham_du_to_truong_tdp',
                        tham_du_can_bo_tin_dung = '$tham_du_can_bo_tin_dung',
                        tham_du_lanh_dao_ngan_hang = '$tham_du_lanh_dao_ngan_hang',
                        tham_du_lanh_dao_ubnd = '$tham_du_lanh_dao_ubnd',
                        nd_ket_nap_so_ho = " . (int)$chi_tiet_noi_dung['ket_nap_so_ho'] . ",
                        nd_ket_nap_so_tien = " . (float)$chi_tiet_noi_dung['ket_nap_so_tien'] . ",
                        nd_binh_xet_so_ho = " . (int)$chi_tiet_noi_dung['binh_xet_so_ho'] . ",
                        nd_binh_xet_so_tien = " . (float)$chi_tiet_noi_dung['binh_xet_so_tien'] . ",
                        nd_doi_chieu_so_ho = " . (int)$chi_tiet_noi_dung['doi_chieu_so_ho'] . ",
                        nd_doi_chieu_so_tien = " . (float)$chi_tiet_noi_dung['doi_chieu_so_tien'] . ",
                        nd_doi_chieu_so_ho_chenh_lech = " . (int)$chi_tiet_noi_dung['doi_chieu_so_ho_chenh_lech'] . ",
                        nd_doi_chieu_so_tien_chenh_lech = " . (float)$chi_tiet_noi_dung['doi_chieu_so_tien_chenh_lech'] . ",
                        nd_giai_dap_quy_dinh_vay = '$giai_dap_quy_dinh_vay_text_an_toan',
                        nd_pho_bien_chinh_sach_van_ban_moi = '$pho_bien_van_ban_moi_text_an_toan',
                        nd_noi_dung_khac = '$noi_dung_khac_text_an_toan',
                        noi_dung_sinh_hoat = '$noi_dung_sinh_hoat_an_toan',
                        noi_dung_sinh_hoat_id_csv = '$noi_dung_sinh_hoat_id_csv_an_toan'";

        if ($bao_cao_hien_co && $bao_cao_hien_co['trang_thai_phe_duyet'] === 'tu_choi') {
            $id_cap_nhat = (int)$bao_cao_hien_co['id'];
            $sql = "UPDATE bao_cao_sinh_hoat_to SET
                        $sql_chung,
                        trang_thai_phe_duyet = 'cho_phe_duyet',
                        ly_do_tu_choi = '',
                        id_nguoi_phe_duyet = NULL,
                        ho_ten_nguoi_phe_duyet = '',
                        thoi_gian_phe_duyet = NULL,
                        ngay_cap_nhat = NOW()
                    WHERE id = $id_cap_nhat";
            mysqli_query($ket_noi, $sql);
            ghi_nhat_ky('cap_nhat', 'bao_cao_sinh_hoat_to', $id_cap_nhat, 'Nhập lại báo cáo sinh hoạt tổ bị từ chối');
            $thong_diep_thanh_cong = 'Đã lưu lại báo cáo sinh hoạt tổ bị từ chối và chuyển trạng thái chờ phê duyệt.';
        } else {
            $sql = "INSERT INTO bao_cao_sinh_hoat_to(
                        thang_bao_cao, ma_pgd, ten_pgd, xa_phuong,
                        ma_diem_gdx, ten_diem_gdx,
                        ma_to, ho_ten_to_truong, ma_hdtut, ten_hdtut, ma_thon, ten_thon,
                        id_nguoi_nhap, ten_dang_nhap, ho_ten_nguoi_nhap,
                        so_to_vien_con_du_no, so_to_vien_tham_gia, so_thanh_vien_ket_nap_moi, so_thanh_vien_da_doi_chieu, ty_le_tham_gia,
                        thanh_phan_khac_tham_gia,
                        tham_du_hoi_doan_the, tham_du_hoi_doan_the_chi_tiet, tham_du_mat_tran_to_quoc, tham_du_bi_thu_chi_bo, tham_du_to_truong_tdp,
                        tham_du_can_bo_tin_dung, tham_du_lanh_dao_ngan_hang, tham_du_lanh_dao_ubnd,
                        nd_ket_nap_so_ho, nd_ket_nap_so_tien, nd_binh_xet_so_ho, nd_binh_xet_so_tien,
                        nd_doi_chieu_so_ho, nd_doi_chieu_so_tien, nd_doi_chieu_so_ho_chenh_lech, nd_doi_chieu_so_tien_chenh_lech,
                        nd_giai_dap_quy_dinh_vay, nd_pho_bien_chinh_sach_van_ban_moi, nd_noi_dung_khac, noi_dung_sinh_hoat, noi_dung_sinh_hoat_id_csv,
                        trang_thai_phe_duyet, ngay_tao, ngay_cap_nhat
                    ) VALUES (
                        '$thang_bao_cao_an_toan', '$ma_pgd', '$ten_pgd', '$xa_phuong_an_toan',
                        '$ma_diem_gdx_an_toan', '$ten_diem_gdx',
                        '$ma_to_an_toan', '$ho_ten_to_truong', '$ma_hdtut', '$ten_hdtut', '$ma_thon', '$ten_thon',
                        $id_nguoi_nhap, '$ten_dang_nhap', '$ho_ten_nguoi_nhap',
                        $so_to_vien_con_du_no, $so_to_vien_tham_gia, $so_thanh_vien_ket_nap_moi, $so_thanh_vien_da_doi_chieu, $ty_le_tham_gia,
                        '$thanh_phan_khac_tham_gia_an_toan',
                        '$tham_du_hoi_doan_the', '$tham_du_hoi_doan_the_chi_tiet_an_toan', '$tham_du_mat_tran_to_quoc', '$tham_du_bi_thu_chi_bo', '$tham_du_to_truong_tdp',
                        '$tham_du_can_bo_tin_dung', '$tham_du_lanh_dao_ngan_hang', '$tham_du_lanh_dao_ubnd',
                        " . (int)$chi_tiet_noi_dung['ket_nap_so_ho'] . ", " . (float)$chi_tiet_noi_dung['ket_nap_so_tien'] . ", " . (int)$chi_tiet_noi_dung['binh_xet_so_ho'] . ", " . (float)$chi_tiet_noi_dung['binh_xet_so_tien'] . ",
                        " . (int)$chi_tiet_noi_dung['doi_chieu_so_ho'] . ", " . (float)$chi_tiet_noi_dung['doi_chieu_so_tien'] . ", " . (int)$chi_tiet_noi_dung['doi_chieu_so_ho_chenh_lech'] . ", " . (float)$chi_tiet_noi_dung['doi_chieu_so_tien_chenh_lech'] . ",
                        '$giai_dap_quy_dinh_vay_text_an_toan', '$pho_bien_van_ban_moi_text_an_toan', '$noi_dung_khac_text_an_toan', '$noi_dung_sinh_hoat_an_toan', '$noi_dung_sinh_hoat_id_csv_an_toan',
                        'cho_phe_duyet', NOW(), NOW()
                    )";
            mysqli_query($ket_noi, $sql);
            $id_moi = mysqli_insert_id($ket_noi);
            ghi_nhat_ky('them_moi', 'bao_cao_sinh_hoat_to', $id_moi, 'Nhập báo cáo sinh hoạt tổ');
            $thong_diep_thanh_cong = 'Đã lưu báo cáo sinh hoạt tổ và chuyển trạng thái chờ phê duyệt.';
        }

        if ($canh_bao_so_to_vien !== '') {
            $thong_diep_thanh_cong .= ' ' . $canh_bao_so_to_vien;
            dat_thong_bao('canh_bao', $thong_diep_thanh_cong);
        } else {
            dat_thong_bao('thanh_cong', $thong_diep_thanh_cong);
        }
        mysqli_close($ket_noi);
        header('Location: nhap_sinh_hoat_to.php?thang_bao_cao=' . urlencode($thang_bao_cao));
        exit;
    }

    dat_thong_bao('loi', implode(' ', $danh_sach_loi));
    mysqli_close($ket_noi);
    header('Location: nhap_sinh_hoat_to.php?thang_bao_cao=' . urlencode($thang_bao_cao));
    exit;
}

hien_thi_dau_trang('BÁO CÁO GDX');
?>
<section class="khung-bieu-mau">
    <div class="tieu-de-khoi">
        <h2>Nhập báo cáo sinh hoạt Tổ TK&amp;VV</h2>
    </div>

    <form method="post" class="bieu-mau-doc" id="bieu_mau_sinh_hoat_to">
        <input type="hidden" name="hanh_dong_luu_sinh_hoat_to" value="1">

        <div class="bieu-mau-luoi-2">
            <div class="nhom-truong">
                <label for="thang_bao_cao">Tháng báo cáo (mm/yyyy)</label>
                <input type="text" id="thang_bao_cao" name="thang_bao_cao" value="<?= an_toan_html($thang_bao_cao) ?>" required placeholder="03/2026">
            </div>

            <div class="nhom-truong">
                <label for="ma_xa">Xã / Phường</label>
                <select id="ma_xa" name="ma_xa" required>
                    <option value="">-- Chọn xã / phường --</option>
                    <?php foreach ($danh_sach_xa_phuong as $dong_xa): ?>
                        <option value="<?= an_toan_html($dong_xa['ma_xa']) ?>"><?= an_toan_html($dong_xa['ma_xa'] . ' - ' . $dong_xa['xa_phuong']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="nhom-truong">
                <label for="ma_diem_gdx">Điểm GDX</label>
                <select id="ma_diem_gdx" name="ma_diem_gdx" required>
                    <option value="">-- Chọn điểm GDX --</option>
                </select>
            </div>

            <div class="nhom-truong">
                <label for="ma_to">Tổ TK&amp;VV</label>
                <select id="ma_to" name="ma_to" required>
                    <option value="">-- Chọn Tổ TK&amp;VV --</option>
                </select>
            </div>
        </div>

        <div class="khung-con">
            <div class="bieu-mau-luoi-2">
                <div class="nhom-truong">
                    <label for="thon_hien_thi">Thôn / Tổ dân phố</label>
                    <input type="text" id="thon_hien_thi" readonly>
                </div>
                <div class="nhom-truong">
                    <label for="hdtut_hien_thi">Hội đoàn thể quản lý</label>
                    <input type="text" id="hdtut_hien_thi" readonly>
                </div>
                <div class="nhom-truong">
                    <label for="so_to_vien_con_du_no_hien_thi">Số tổ viên còn dư nợ</label>
                    <input type="number" id="so_to_vien_con_du_no_hien_thi" readonly>
                </div>
                <div class="nhom-truong">
                    <label for="ty_le_tham_gia_hien_thi">Tỷ lệ tổ viên tham gia (%)</label>
                    <input type="text" id="ty_le_tham_gia_hien_thi" readonly value="0.00">
                </div>
            </div>
        </div>

        <div class="bieu-mau-luoi-2">
            <div class="nhom-truong">
                <label for="so_to_vien_tham_gia">Số tổ viên sinh hoạt tổ</label>
                <input type="number" min="0" id="so_to_vien_tham_gia" name="so_to_vien_tham_gia" required value="0">
                <div id="canh_bao_so_to_vien" class="ghi_chu_canh_bao" style="display:none;">Cảnh báo: Số tổ viên sinh hoạt tổ đang lớn hơn số tổ viên còn dư nợ. Bạn vẫn có thể tiếp tục các bước tiếp theo và lưu dữ liệu bình thường.</div>
            </div>

            <div class="nhom-truong">
                <label for="so_thanh_vien_ket_nap_moi">Số thành viên kết nạp mới</label>
                <input type="number" min="0" id="so_thanh_vien_ket_nap_moi" name="so_thanh_vien_ket_nap_moi" required value="0">
                <div id="canh_bao_ket_nap_moi" class="ghi_chu_canh_bao" style="display:none;">Cảnh báo: Số thành viên kết nạp mới cộng số tổ viên còn dư nợ đang lớn hơn 60 nên không được lưu.</div>
            </div>

            <div class="nhom-truong">
                <label for="so_thanh_vien_da_doi_chieu">Số thành viên đã đối chiếu</label>
                <input type="number" min="0" id="so_thanh_vien_da_doi_chieu" name="so_thanh_vien_da_doi_chieu" required value="0">
                <div id="canh_bao_da_doi_chieu" class="ghi_chu_canh_bao" style="display:none;">Cảnh báo: Số thành viên đã đối chiếu không được lớn hơn số tổ viên còn dư nợ trong tổ.</div>
            </div>

            <div class="nhom-truong">
                <label for="thanh_phan_khac_tham_gia">Các thành phần khác tham gia</label>
                <input type="text" id="thanh_phan_khac_tham_gia" name="thanh_phan_khac_tham_gia">
            </div>
        </div>

        <div class="khung-con">
            <h3>Thành phần tham dự</h3>
            <div class="bieu-mau-luoi-2">
                <?php
                $cac_truong_tham_du = array(
                    'tham_du_hoi_doan_the' => 'Hội đoàn thể',
                    'tham_du_mat_tran_to_quoc' => 'Mặt trận tổ quốc',
                    'tham_du_bi_thu_chi_bo' => 'Bí thư chi bộ',
                    'tham_du_to_truong_tdp' => 'Tổ trưởng Tổ dân phố',
                    'tham_du_can_bo_tin_dung' => 'Cán bộ tín dụng',
                    'tham_du_lanh_dao_ngan_hang' => 'Lãnh đạo Ngân hàng',
                    'tham_du_lanh_dao_ubnd' => 'Lãnh đạo UBND',
                );
                foreach ($cac_truong_tham_du as $ten_truong => $nhan): ?>
                <div class="nhom-truong nhom-tham-du"<?= $ten_truong === 'tham_du_hoi_doan_the' ? ' id="nhom_tham_du_hoi_doan_the"' : '' ?>>
                    <label><?= an_toan_html($nhan) ?></label>
                    <div class="cum-radio-tham-du">
                        <label><input type="radio" name="<?= an_toan_html($ten_truong) ?>" value="co_tham_du"<?= $ten_truong === 'tham_du_hoi_doan_the' ? ' data-radio-hoi-doan-the="1"' : '' ?>> Có tham dự</label>
                        <label><input type="radio" name="<?= an_toan_html($ten_truong) ?>" value="khong_tham_du" checked<?= $ten_truong === 'tham_du_hoi_doan_the' ? ' data-radio-hoi-doan-the="1"' : '' ?>> Không tham dự</label>
                    </div>
                    <?php if ($ten_truong === 'tham_du_hoi_doan_the'): ?>
                    <div class="khung-chi-tiet-hoi-doan-the" id="khung_chi_tiet_hoi_doan_the" style="display:none;">
                        <div class="ghi-chu-khoi">Chọn một hoặc nhiều hội đoàn thể tham dự.</div>
                        <div class="cum-checkbox-hoi-doan-the">
                            <?php foreach (danh_muc_hoi_doan_the_sinh_hoat_to() as $ma_chi_tiet => $ten_chi_tiet): ?>
                                <label><input type="checkbox" name="tham_du_hoi_doan_the_chi_tiet[]" value="<?= an_toan_html($ma_chi_tiet) ?>"> <?= an_toan_html($ten_chi_tiet) ?></label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="nhom-truong">
            <label>Nội dung sinh hoạt tổ</label>
            <div class="khung-checkbox-noi-dung khung-checkbox-noi-dung-rong">
                <?php foreach ($danh_sach_noi_dung_sinh_hoat as $dong_noi_dung):
                    $id_nd = (int)$dong_noi_dung['id'];
                    $dac_thu = shto_noi_dung_dac_thu($id_nd, $dong_noi_dung['noidung']);
                ?>
                    <div class="dong-noi-dung-phuc-hop">
                        <label class="dong-checkbox-noi-dung">
                            <span class="cot-checkbox-noi-dung">
                                <input type="checkbox" class="checkbox-noi-dung-shto" data-noi-dung-id="<?= $id_nd ?>"<?= $dac_thu ? " data-loai-dac-thu=\"" . an_toan_html($dac_thu['loai']) . "\"" : "" ?> name="noi_dung_sinh_hoat_ids[]" value="<?= $id_nd ?>">
                            </span>
                            <span class="chu-noi-dung-sinh-hoat"><?= an_toan_html($dong_noi_dung['noidung']) ?></span>
                        </label>

                        <?php if ($dac_thu && $dac_thu['loai'] === 'so_ho_so_tien_ket_nap'): ?>
                            <div class="khung-chi-tiet-noi-dung" data-chi-tiet-noi-dung="<?= $id_nd ?>" style="display:none;">
                                <div class="luoi-chi-tiet-noi-dung-2cot">
                                    <div class="nhom-truong"><label>Số hộ</label><input type="number" min="0" name="ket_nap_so_ho" value="0"></div>
                                    <div class="nhom-truong"><label>Số tiền</label><input type="number" min="0" step="0.01" name="ket_nap_so_tien" value="0"></div>
                                </div>
                            </div>
                        <?php elseif ($dac_thu && $dac_thu['loai'] === 'so_ho_so_tien_binh_xet'): ?>
                            <div class="khung-chi-tiet-noi-dung" data-chi-tiet-noi-dung="<?= $id_nd ?>" style="display:none;">
                                <div class="luoi-chi-tiet-noi-dung-2cot">
                                    <div class="nhom-truong"><label>Số hộ</label><input type="number" min="0" name="binh_xet_so_ho" value="0"></div>
                                    <div class="nhom-truong"><label>Số tiền</label><input type="number" min="0" step="0.01" name="binh_xet_so_tien" value="0"></div>
                                </div>
                            </div>
                        <?php elseif ($dac_thu && $dac_thu['loai'] === 'doi_chieu'): ?>
                            <div class="khung-chi-tiet-noi-dung" data-chi-tiet-noi-dung="<?= $id_nd ?>" style="display:none;">
                                <div class="luoi-chi-tiet-noi-dung-4cot">
                                    <div class="nhom-truong"><label>Số hộ</label><input type="number" min="0" name="doi_chieu_so_ho" value="0"></div>
                                    <div class="nhom-truong"><label>Số tiền</label><input type="number" min="0" step="0.01" name="doi_chieu_so_tien" value="0"></div>
                                    <div class="nhom-truong"><label>Số hộ chênh lệch</label><input type="number" min="0" name="doi_chieu_so_ho_chenh_lech" value="0"></div>
                                    <div class="nhom-truong"><label>Số tiền chênh lệch</label><input type="number" min="0" step="0.01" name="doi_chieu_so_tien_chenh_lech" value="0"></div>
                                </div>
                            </div>
                        <?php elseif ($dac_thu && $dac_thu['loai'] === 'giai_dap_quy_dinh_vay'): ?>
                            <div class="khung-chi-tiet-noi-dung" data-chi-tiet-noi-dung="<?= $id_nd ?>" style="display:none;">
                                <div class="nhom-truong"><label>Nội dung giải đáp</label><input type="text" name="giai_dap_quy_dinh_vay_text"></div>
                            </div>
                        <?php elseif ($dac_thu && $dac_thu['loai'] === 'pho_bien_van_ban_moi'): ?>
                            <div class="khung-chi-tiet-noi-dung" data-chi-tiet-noi-dung="<?= $id_nd ?>" style="display:none;">
                                <div class="nhom-truong"><label>Nội dung phổ biến chính sách và triển khai văn bản mới</label><input type="text" name="pho_bien_van_ban_moi_text"></div>
                            </div>
                        <?php elseif ($dac_thu && $dac_thu['loai'] === 'noi_dung_khac'): ?>
                            <div class="khung-chi-tiet-noi-dung" data-chi-tiet-noi-dung="<?= $id_nd ?>" style="display:none;">
                                <div class="nhom-truong"><label>Nội dung khác</label><input type="text" name="noi_dung_khac_text"></div>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
                <?php if (empty($danh_sach_noi_dung_sinh_hoat)): ?>
                    <div class="ghi-chu-khoi">Chưa có nội dung sinh hoạt tổ nào đang có hiệu lực trong danh mục.</div>
                <?php endif; ?>
            </div>
        </div>

        <button type="submit" class="nut-chinh">Lưu dữ liệu</button>
    </form>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const truongXa = document.getElementById('ma_xa');
    const truongDiem = document.getElementById('ma_diem_gdx');
    const truongTo = document.getElementById('ma_to');
    const truongThang = document.getElementById('thang_bao_cao');
    const truongSoToVienConDuNo = document.getElementById('so_to_vien_con_du_no_hien_thi');
    const truongSoToVienThamGia = document.getElementById('so_to_vien_tham_gia');
    const truongSoKetNapMoi = document.getElementById('so_thanh_vien_ket_nap_moi');
    const truongSoDaDoiChieu = document.getElementById('so_thanh_vien_da_doi_chieu');
    const truongTyLe = document.getElementById('ty_le_tham_gia_hien_thi');
    const truongThon = document.getElementById('thon_hien_thi');
    const truongHdtut = document.getElementById('hdtut_hien_thi');
    const canhBaoSoToVien = document.getElementById('canh_bao_so_to_vien');
    const canhBaoKetNapMoi = document.getElementById('canh_bao_ket_nap_moi');
    const canhBaoDaDoiChieu = document.getElementById('canh_bao_da_doi_chieu');
    const bieuMau = document.getElementById('bieu_mau_sinh_hoat_to');
    const khungChiTietHoiDoanThe = document.getElementById('khung_chi_tiet_hoi_doan_the');

    function xoaThongTinTo() {
        truongThon.value = '';
        truongHdtut.value = '';
        truongSoToVienConDuNo.value = '';
        truongTyLe.value = '0.00';
        capNhatCanhBaoSoToVien();
        capNhatCanhBaoKetNapMoi();
        capNhatCanhBaoDaDoiChieu();
    }

    function capNhatCanhBaoSoToVien() {
        const tong = parseInt(truongSoToVienConDuNo.value || '0', 10);
        const thamGia = parseInt(truongSoToVienThamGia.value || '0', 10);
        canhBaoSoToVien.style.display = (tong >= 0 && thamGia > tong) ? 'block' : 'none';
    }

    function capNhatCanhBaoKetNapMoi() {
        const tong = parseInt(truongSoToVienConDuNo.value || '0', 10);
        const ketNap = parseInt(truongSoKetNapMoi.value || '0', 10);
        canhBaoKetNapMoi.style.display = ((tong + ketNap) > 60) ? 'block' : 'none';
    }

    function capNhatCanhBaoDaDoiChieu() {
        const tong = parseInt(truongSoToVienConDuNo.value || '0', 10);
        const daDoiChieu = parseInt(truongSoDaDoiChieu.value || '0', 10);
        canhBaoDaDoiChieu.style.display = (daDoiChieu > tong) ? 'block' : 'none';
    }

    function tinhTyLe() {
        const tong = parseInt(truongSoToVienConDuNo.value || '0', 10);
        const thamGia = parseInt(truongSoToVienThamGia.value || '0', 10);
        let tyLe = 0;
        if (tong > 0) {
            tyLe = (thamGia / tong) * 100;
        }
        truongTyLe.value = tyLe.toFixed(2);
        capNhatCanhBaoSoToVien();
        capNhatCanhBaoKetNapMoi();
        capNhatCanhBaoDaDoiChieu();
    }

    function capNhatKhungChiTietHoiDoanThe() {
        const radioCo = document.querySelector('input[name="tham_du_hoi_doan_the"][value="co_tham_du"]');
        const coThamDu = !!(radioCo && radioCo.checked);
        if (!khungChiTietHoiDoanThe) {
            return;
        }
        khungChiTietHoiDoanThe.style.display = coThamDu ? 'block' : 'none';
        if (!coThamDu) {
            khungChiTietHoiDoanThe.querySelectorAll('input[type="checkbox"]').forEach(function (checkbox) {
                checkbox.checked = false;
            });
        }
    }

    function capNhatNoiDungDacThu() {
        document.querySelectorAll('.checkbox-noi-dung-shto').forEach(function (checkbox) {
            const id = checkbox.getAttribute('data-noi-dung-id');
            const khung = document.querySelector('[data-chi-tiet-noi-dung="' + id + '"]');
            if (khung) {
                khung.style.display = checkbox.checked ? 'block' : 'none';
            }
        });
    }

    function napDiemTheoXa() {
        truongDiem.innerHTML = '<option value="">-- Chọn điểm GDX --</option>';
        truongTo.innerHTML = '<option value="">-- Chọn Tổ TK&VV --</option>';
        xoaThongTinTo();
        if (!truongXa.value) {
            return;
        }
        fetch('tai_du_lieu.php?hanh_dong=lay_diem_theo_xa&ma_xa=' + encodeURIComponent(truongXa.value) + '&thang_bao_cao=' + encodeURIComponent(truongThang.value))
            .then(phanHoi => phanHoi.json())
            .then(duLieu => {
                duLieu.forEach(dong => {
                    const tuyChon = document.createElement('option');
                    tuyChon.value = dong.ma_diem_gdx;
                    tuyChon.textContent = dong.ma_diem_gdx + ' - ' + dong.ten_diem_gdx;
                    truongDiem.appendChild(tuyChon);
                });
            });
    }

    function napToTheoDiem() {
        truongTo.innerHTML = '<option value="">-- Chọn Tổ TK&VV --</option>';
        xoaThongTinTo();
        if (!truongDiem.value) {
            return;
        }
        fetch('tai_du_lieu.php?hanh_dong=lay_to_theo_diem&ma_diem_gdx=' + encodeURIComponent(truongDiem.value) + '&thang_bao_cao=' + encodeURIComponent(truongThang.value))
            .then(phanHoi => phanHoi.json())
            .then(duLieu => {
                duLieu.forEach(dong => {
                    const tuyChon = document.createElement('option');
                    tuyChon.value = dong.ma_to;
                    tuyChon.textContent = dong.ma_to + ' - ' + dong.ho_ten_to_truong;
                    truongTo.appendChild(tuyChon);
                });
            });
    }

    function napThongTinTo() {
        xoaThongTinTo();
        if (!truongDiem.value || !truongTo.value) {
            return;
        }
        fetch('tai_du_lieu.php?hanh_dong=lay_thong_tin_to&ma_diem_gdx=' + encodeURIComponent(truongDiem.value) + '&ma_to=' + encodeURIComponent(truongTo.value) + '&thang_bao_cao=' + encodeURIComponent(truongThang.value))
            .then(phanHoi => phanHoi.json())
            .then(dong => {
                if (!dong) {
                    return;
                }
                truongThon.value = (dong.ma_thon || '') + ' - ' + (dong.ten_thon || '');
                truongHdtut.value = dong.ten_hdtut || '';
                truongSoToVienConDuNo.value = dong.so_to_vien || 0;
                tinhTyLe();
            });
    }

    truongXa.addEventListener('change', napDiemTheoXa);
    truongDiem.addEventListener('change', napToTheoDiem);
    truongTo.addEventListener('change', napThongTinTo);
    truongThang.addEventListener('change', function () {
        truongXa.selectedIndex = 0;
        napDiemTheoXa();
    });
    truongSoToVienThamGia.addEventListener('input', tinhTyLe);
    truongSoKetNapMoi.addEventListener('input', capNhatCanhBaoKetNapMoi);
    truongSoDaDoiChieu.addEventListener('input', capNhatCanhBaoDaDoiChieu);
    document.querySelectorAll('input[data-radio-hoi-doan-the="1"]').forEach(function (radio) {
        radio.addEventListener('change', capNhatKhungChiTietHoiDoanThe);
    });
    document.querySelectorAll('.checkbox-noi-dung-shto').forEach(function (checkbox) {
        checkbox.addEventListener('change', capNhatNoiDungDacThu);
    });
    capNhatNoiDungDacThu();
    capNhatKhungChiTietHoiDoanThe();

    bieuMau.addEventListener('submit', function (suKien) {
        const coNoiDungDuocChon = document.querySelectorAll('input[name="noi_dung_sinh_hoat_ids[]"]:checked').length > 0;
        if (!coNoiDungDuocChon) {
            suKien.preventDefault();
            alert('Vui lòng chọn ít nhất 01 nội dung sinh hoạt tổ.');
            return;
        }
        const tong = parseInt(truongSoToVienConDuNo.value || '0', 10);
        const ketNap = parseInt(truongSoKetNapMoi.value || '0', 10);
        const daDoiChieu = parseInt(truongSoDaDoiChieu.value || '0', 10);
        if ((tong + ketNap) > 60) {
            suKien.preventDefault();
            alert('Số thành viên kết nạp mới cộng số tổ viên còn dư nợ đang lớn hơn 60 nên không được lưu.');
            return;
        }
        if (daDoiChieu > tong) {
            suKien.preventDefault();
            alert('Số thành viên đã đối chiếu không được lớn hơn số tổ viên còn dư nợ trong tổ.');
            return;
        }
        const radioHoiDoanTheCo = document.querySelector('input[name="tham_du_hoi_doan_the"][value="co_tham_du"]');
        const soHoiDoanTheDuocChon = document.querySelectorAll('input[name="tham_du_hoi_doan_the_chi_tiet[]"]:checked').length;
        if (radioHoiDoanTheCo && radioHoiDoanTheCo.checked && soHoiDoanTheDuocChon === 0) {
            suKien.preventDefault();
            alert('Bạn đã chọn Hội đoàn thể có tham dự nhưng chưa chọn đơn vị tham dự cụ thể.');
            return;
        }
        const cbNoiDungKhac = document.querySelector('input.checkbox-noi-dung-shto[data-noi-dung-id="<?= ND_SHTO_NOI_DUNG_KHAC ?>"]');
        const txtNoiDungKhac = document.querySelector('input[name="noi_dung_khac_text"]');
        if (cbNoiDungKhac && cbNoiDungKhac.checked && txtNoiDungKhac && txtNoiDungKhac.value.trim() === '') {
            suKien.preventDefault();
            alert('Bạn đã chọn Nội dung khác nhưng chưa nhập nội dung cụ thể.');
            return;
        }
        const cbGiaiDap = document.querySelector('input.checkbox-noi-dung-shto[data-loai-dac-thu="giai_dap_quy_dinh_vay"]');
        const txtGiaiDap = document.querySelector('input[name="giai_dap_quy_dinh_vay_text"]');
        if (cbGiaiDap && cbGiaiDap.checked && txtGiaiDap && txtGiaiDap.value.trim() === '') {
            suKien.preventDefault();
            alert('Bạn đã chọn Giải đáp thắc mắc về quy định cho vay của NHCSXH nhưng chưa nhập nội dung cụ thể.');
            return;
        }
        const cbPhoBien = document.querySelector('input.checkbox-noi-dung-shto[data-loai-dac-thu="pho_bien_van_ban_moi"]');
        const txtPhoBien = document.querySelector('input[name="pho_bien_van_ban_moi_text"]');
        if (cbPhoBien && cbPhoBien.checked && txtPhoBien && txtPhoBien.value.trim() === '') {
            suKien.preventDefault();
            alert('Bạn đã chọn Phổ biến chính sách và triển khai văn bản mới nhưng chưa nhập nội dung cụ thể.');
            return;
        }
    });
});
</script>
<?php
hien_thi_cuoi_trang();
?>

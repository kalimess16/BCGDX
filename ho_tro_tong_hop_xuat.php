<?php
require_once __DIR__ . '/ham_dung_chung.php';

function tong_hop_lay_du_lieu($pham_vi, $loai_bao_cao, $thang_bao_cao, $ma_pgd_loc, $thong_tin_nguoi_dung) {
    $ket_noi = ket_noi_csdl();
    $pham_vi = $pham_vi === 'tp' ? 'tp' : 'pgd';
    $loai_bao_cao = $loai_bao_cao === 'sinh_hoat_to' ? 'sinh_hoat_to' : 'giao_ban';
    $thang_bao_cao = chuan_hoa_thang_bao_cao($thang_bao_cao);
    $ma_pgd_loc = trim((string)$ma_pgd_loc);

    $sql = $loai_bao_cao === 'giao_ban'
        ? "SELECT * FROM bao_cao_giao_ban WHERE trang_thai_phe_duyet = 'da_phe_duyet'"
        : "SELECT * FROM bao_cao_sinh_hoat_to WHERE trang_thai_phe_duyet = 'da_phe_duyet'";

    if ($thang_bao_cao !== '') {
        $sql .= " AND thang_bao_cao = '" . mysqli_real_escape_string($ket_noi, $thang_bao_cao) . "'";
    }
    if ($ma_pgd_loc !== '') {
        $sql .= " AND ma_pgd = '" . mysqli_real_escape_string($ket_noi, $ma_pgd_loc) . "'";
    }
    if ($pham_vi === 'pgd' && $thong_tin_nguoi_dung['cap_do'] === 'cap_1' && !la_quan_tri_cao_nhat($thong_tin_nguoi_dung)) {
        $sql .= " AND id_nguoi_nhap = " . (int)$thong_tin_nguoi_dung['id'];
    }

    $sql .= $loai_bao_cao === 'giao_ban'
        ? " ORDER BY ma_pgd ASC, ten_diem_gdx ASC"
        : " ORDER BY ma_pgd ASC, ten_diem_gdx ASC, ma_to ASC";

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

function tong_hop_lay_mau_xuat($pham_vi, $loai_bao_cao) {
    $pham_vi = $pham_vi === 'tp' ? 'tp' : 'pgd';
    $loai_bao_cao = $loai_bao_cao === 'sinh_hoat_to' ? 'sinh_hoat_to' : 'giao_ban';
    $du_lieu = array(
        'pgd' => array(
            'giao_ban' => array('mau' => __DIR__ . '/mau_bieu/giaobangdx_PGD.xlsx', 'ten_tap_tin' => 'tong_hop_pgd_giao_ban'),
            'sinh_hoat_to' => array('mau' => __DIR__ . '/mau_bieu/sinhhoatto_PGD.xlsx', 'ten_tap_tin' => 'tong_hop_pgd_sinh_hoat_to'),
        ),
        'tp' => array(
            'giao_ban' => array('mau' => __DIR__ . '/mau_bieu/giaobangdx_TONGHOP.xlsx', 'ten_tap_tin' => 'tong_hop_tp_giao_ban'),
            'sinh_hoat_to' => array('mau' => __DIR__ . '/mau_bieu/sinhhoatto_TONGHOP.xlsx', 'ten_tap_tin' => 'tong_hop_tp_sinh_hoat_to'),
        )
    );
    return $du_lieu[$pham_vi][$loai_bao_cao];
}

function tong_hop_hien_thi_vai_tro_doan_the($gia_tri) {
    $gia_tri = trim((string)$gia_tri);
    $danh_sach = array(
        'chu_tich' => 'Chủ tịch',
        'pho_chu_tich' => 'Phó chủ tịch',
        'uvbtv' => 'UVBTV',
        'khong_dung_diem' => 'Không đứng điểm',
        'hdt_khong_dung_diem' => 'Không đứng điểm',
        'khong_tham_gia' => 'Không tham gia'
    );
    if ($gia_tri === '') {
        return '';
    }
    return isset($danh_sach[$gia_tri]) ? $danh_sach[$gia_tri] : $gia_tri;
}

function tong_hop_hien_thi_tham_du_sinh_hoat($gia_tri, $chi_tiet_hoi_doan_the = '') {
    return hien_thi_tham_du_sinh_hoat_to($gia_tri, $chi_tiet_hoi_doan_the);
}

function tong_hop_sach_chuoi_xuat($gia_tri) {
    $chuoi = trim((string)$gia_tri);
    $chuoi = preg_replace("/\r\n|\r|\n/u", ' ', $chuoi);
    $chuoi = preg_replace('/\s+/u', ' ', $chuoi);
    return trim($chuoi);
}

function tong_hop_dinh_dang_so_tien_sinh_hoat($gia_tri) {
    $gia_tri = trim((string)$gia_tri);
    if ($gia_tri === '') {
        return '';
    }
    $gia_tri = str_replace(' ', '', $gia_tri);
    $gia_tri = str_replace(',', '.', $gia_tri);
    if (!is_numeric($gia_tri)) {
        return $gia_tri;
    }
    $so = (float)$gia_tri;
    if (abs($so) < 0.0000001) {
        return '0';
    }
    $so_chu_so_thap_phan = abs($so - round($so)) < 0.0000001 ? 0 : 2;
    $ket_qua = number_format($so, $so_chu_so_thap_phan, ',', '.');
    if ($so_chu_so_thap_phan > 0) {
        $ket_qua = rtrim(rtrim($ket_qua, '0'), ',');
    }
    return $ket_qua;
}

function tong_hop_dinh_dang_noi_dung_sinh_hoat($gia_tri) {
    $chuoi = trim((string)$gia_tri);
    if ($chuoi === '') {
        return '';
    }
    $chuoi = preg_replace("/\r\n|\r/u", "
", $chuoi);
    $danh_sach_dong = preg_split('/
+/u', $chuoi);
    $ket_qua = array();
    foreach ($danh_sach_dong as $dong) {
        $dong = preg_replace('/\s+/u', ' ', trim((string)$dong));
        if ($dong === '') {
            continue;
        }
        $dong = preg_replace_callback('/(số tiền(?: chênh lệch)?\s+)([-+]?\d+(?:[.,]\d+)?)/iu', function ($khop) {
            return $khop[1] . tong_hop_dinh_dang_so_tien_sinh_hoat($khop[2]);
        }, $dong);
        $dong = preg_replace('/\s*([.;:,-])+\s*$/u', '', $dong);
        $ket_qua[] = $dong . '.';
    }
    return implode(' ', $ket_qua);
}

function tong_hop_ngay_giao_dich_hien_thi($dong, $thang_bao_cao_mac_dinh = '') {
    $ngay = isset($dong['ngay_gdx']) ? trim((string)$dong['ngay_gdx']) : '';
    if ($ngay !== '') {
        return dinh_dang_ngay_vn($ngay);
    }
    $ngay_trong_thang = isset($dong['ngay_gdx_trong_thang']) ? (int)$dong['ngay_gdx_trong_thang'] : 0;
    if ($ngay_trong_thang > 0) {
        return dinh_dang_ngay_vn(tao_ngay_giao_dich_mac_dinh($ngay_trong_thang, $thang_bao_cao_mac_dinh));
    }
    return '';
}

function tong_hop_tao_du_lieu_xuat($pham_vi, $loai_bao_cao, $danh_sach_du_lieu, $thang_bao_cao = '') {
    $pham_vi = $pham_vi === 'tp' ? 'tp' : 'pgd';
    $loai_bao_cao = $loai_bao_cao === 'sinh_hoat_to' ? 'sinh_hoat_to' : 'giao_ban';
    $danh_sach = array();

    foreach ($danh_sach_du_lieu as $chi_so => $dong) {
        if ($loai_bao_cao === 'giao_ban') {
            $hang = array(array('value' => $chi_so + 1, 'type' => 'n'));
            if ($pham_vi === 'tp') {
                $hang[] = array('value' => tong_hop_sach_chuoi_xuat($dong['ma_pgd']), 'type' => 's');
                $hang[] = array('value' => tong_hop_sach_chuoi_xuat($dong['ten_pgd']), 'type' => 's');
            }
            $hang[] = array('value' => tong_hop_sach_chuoi_xuat($dong['ma_diem_gdx']), 'type' => 's');
            $hang[] = array('value' => tong_hop_sach_chuoi_xuat($dong['ten_diem_gdx']), 'type' => 's');
            $hang[] = array('value' => tong_hop_ngay_giao_dich_hien_thi($dong, $thang_bao_cao), 'type' => 's');
            $hang[] = array('value' => tong_hop_sach_chuoi_xuat($dong['ho_ten_nguoi_nhap']), 'type' => 's');
            $hang[] = array('value' => tong_hop_hien_thi_vai_tro_doan_the($dong['vai_tro_hnd']), 'type' => 's');
            $hang[] = array('value' => tong_hop_hien_thi_vai_tro_doan_the($dong['vai_tro_hpn']), 'type' => 's');
            $hang[] = array('value' => tong_hop_hien_thi_vai_tro_doan_the($dong['vai_tro_hccb']), 'type' => 's');
            $hang[] = array('value' => tong_hop_hien_thi_vai_tro_doan_the($dong['vai_tro_dtn']), 'type' => 's');
            $hang[] = array('value' => (int)$dong['so_to_tkvv'], 'type' => 'n');
            $hang[] = array('value' => tong_hop_sach_chuoi_xuat($dong['cong_an_ho_ten']), 'type' => 's');
            $hang[] = array('value' => tong_hop_sach_chuoi_xuat($dong['cong_an_chuc_vu']), 'type' => 's');
            $danh_sach[] = $hang;
        } else {
            $hang = array(array('value' => $chi_so + 1, 'type' => 'n'));
            if ($pham_vi === 'tp') {
                $hang[] = array('value' => tong_hop_sach_chuoi_xuat($dong['ma_pgd']), 'type' => 's');
                $hang[] = array('value' => tong_hop_sach_chuoi_xuat($dong['ten_pgd']), 'type' => 's');
            }
            $hang[] = array('value' => tong_hop_sach_chuoi_xuat($dong['ho_ten_nguoi_nhap']), 'type' => 's');
            $hang[] = array('value' => tong_hop_sach_chuoi_xuat($dong['ma_to']), 'type' => 's');
            $hang[] = array('value' => tong_hop_sach_chuoi_xuat($dong['ho_ten_to_truong']), 'type' => 's');
            $hang[] = array('value' => tong_hop_sach_chuoi_xuat($dong['ma_diem_gdx']), 'type' => 's');
            $hang[] = array('value' => tong_hop_sach_chuoi_xuat($dong['ten_diem_gdx']), 'type' => 's');
            $hang[] = array('value' => tong_hop_sach_chuoi_xuat($dong['ten_hdtut']), 'type' => 's');
            $hang[] = array('value' => tong_hop_hien_thi_tham_du_sinh_hoat(isset($dong['tham_du_hoi_doan_the']) ? $dong['tham_du_hoi_doan_the'] : '', isset($dong['tham_du_hoi_doan_the_chi_tiet']) ? $dong['tham_du_hoi_doan_the_chi_tiet'] : ''), 'type' => 's');
            $hang[] = array('value' => tong_hop_hien_thi_tham_du_sinh_hoat(isset($dong['tham_du_mat_tran_to_quoc']) ? $dong['tham_du_mat_tran_to_quoc'] : ''), 'type' => 's');
            $hang[] = array('value' => tong_hop_hien_thi_tham_du_sinh_hoat(isset($dong['tham_du_bi_thu_chi_bo']) ? $dong['tham_du_bi_thu_chi_bo'] : ''), 'type' => 's');
            $hang[] = array('value' => tong_hop_hien_thi_tham_du_sinh_hoat(isset($dong['tham_du_to_truong_tdp']) ? $dong['tham_du_to_truong_tdp'] : ''), 'type' => 's');
            $hang[] = array('value' => tong_hop_hien_thi_tham_du_sinh_hoat(isset($dong['tham_du_can_bo_tin_dung']) ? $dong['tham_du_can_bo_tin_dung'] : ''), 'type' => 's');
            $hang[] = array('value' => tong_hop_hien_thi_tham_du_sinh_hoat(isset($dong['tham_du_lanh_dao_ngan_hang']) ? $dong['tham_du_lanh_dao_ngan_hang'] : ''), 'type' => 's');
            $hang[] = array('value' => tong_hop_hien_thi_tham_du_sinh_hoat(isset($dong['tham_du_lanh_dao_ubnd']) ? $dong['tham_du_lanh_dao_ubnd'] : ''), 'type' => 's');
            $hang[] = array('value' => (int)$dong['so_to_vien_tham_gia'], 'type' => 'n');
            $hang[] = array('value' => (string)$dong['ty_le_tham_gia'], 'type' => 's');
            $hang[] = array('value' => tong_hop_dinh_dang_noi_dung_sinh_hoat(isset($dong['noi_dung_sinh_hoat']) ? $dong['noi_dung_sinh_hoat'] : ''), 'type' => 's');
            $danh_sach[] = $hang;
        }
    }
    return $danh_sach;
}

function xml_excel_escape($chuoi) {
    return htmlspecialchars((string)$chuoi, ENT_XML1 | ENT_QUOTES, 'UTF-8');
}

function cot_excel_theo_so($chi_so) {
    $chi_so = (int)$chi_so;
    $chuoi = '';
    while ($chi_so > 0) {
        $du = ($chi_so - 1) % 26;
        $chuoi = chr(65 + $du) . $chuoi;
        $chi_so = (int)(($chi_so - $du - 1) / 26);
    }
    return $chuoi;
}

function tao_o_excel_xml($dia_chi_o, $style_id, $gia_tri, $kieu_du_lieu) {
    $xml = '<c r="' . $dia_chi_o . '"';
    if ($style_id !== '') {
        $xml .= ' s="' . $style_id . '"';
    }
    if ($gia_tri === null || $gia_tri === '') {
        $xml .= '/>';
        return $xml;
    }
    if ($kieu_du_lieu === 'n' && is_numeric($gia_tri)) {
        return $xml . '><v>' . str_replace(',', '.', (string)$gia_tri) . '</v></c>';
    }
    $chuoi = (string)$gia_tri;
    $xml .= ' t="inlineStr"><is><t';
    if (preg_match('/^\s|\s$/u', $chuoi)) {
        $xml .= ' xml:space="preserve"';
    }
    $xml .= '>' . xml_excel_escape($chuoi) . '</t></is></c>';
    return $xml;
}

function tao_dong_excel_xml($so_dong, $so_cot, $du_lieu_hang, $mau_hang_goc) {
    if (!preg_match('/<row\b([^>]*)>(.*?)<\/row>/s', $mau_hang_goc, $khop_hang)) {
        return '';
    }
    $thuoc_tinh_hang = trim($khop_hang[1]);
    $thuoc_tinh_hang = preg_replace('/(^|\s)r="\d+"/i', ' ', $thuoc_tinh_hang);
    $thuoc_tinh_hang = preg_replace('/(^|\s)spans="[^"]*"/i', ' ', $thuoc_tinh_hang);
    $thuoc_tinh_hang = trim($thuoc_tinh_hang);
    $thuoc_tinh_hang = ' r="' . $so_dong . '" spans="1:' . $so_cot . '"' . ($thuoc_tinh_hang !== '' ? ' ' . $thuoc_tinh_hang : '');

    preg_match_all('/<c\b([^>]*)r="([A-Z]+)\d+"([^>]*)\/?>(?:.*?<\/c>)?/s', $khop_hang[2], $khop_o, PREG_SET_ORDER);
    $style_ids = array();
    foreach ($khop_o as $chi_so => $o) {
        $style_id = '';
        if (preg_match('/\ss="(\d+)"/', $o[0], $khop_style)) {
            $style_id = $khop_style[1];
        }
        $style_ids[$chi_so] = $style_id;
    }

    $noi_dung_cot = '';
    for ($cot = 1; $cot <= $so_cot; $cot++) {
        $dia_chi = cot_excel_theo_so($cot) . $so_dong;
        $style_id = isset($style_ids[$cot - 1]) ? $style_ids[$cot - 1] : '';
        $gia_tri = isset($du_lieu_hang[$cot - 1]['value']) ? $du_lieu_hang[$cot - 1]['value'] : '';
        $kieu = isset($du_lieu_hang[$cot - 1]['type']) ? $du_lieu_hang[$cot - 1]['type'] : 's';
        $noi_dung_cot .= tao_o_excel_xml($dia_chi, $style_id, $gia_tri, $kieu);
    }

    return '<row' . $thuoc_tinh_hang . '>' . $noi_dung_cot . '</row>';
}

function xlsx_hang_co_noi_dung($hang_xml) {
    return preg_match('/<(?:v|t)\b/i', (string)$hang_xml) === 1;
}

function xlsx_cap_nhat_so_dong_xml($hang_xml, $so_dong_moi) {
    $so_dong_moi = (int)$so_dong_moi;
    $hang_xml = preg_replace('/<row\b([^>]*)r="\d+"([^>]*)>/i', '<row$1r="' . $so_dong_moi . '"$2>', $hang_xml, 1);
    $hang_xml = preg_replace_callback('/<c\b([^>]*)r="([A-Z]+)\d+"([^>]*)/i', function ($khop) use ($so_dong_moi) {
        return '<c' . $khop[1] . 'r="' . $khop[2] . $so_dong_moi . '"' . $khop[3];
    }, $hang_xml);
    return $hang_xml;
}

function xlsx_mo_tap_tin($duong_dan_tap_tin) {
    if (class_exists('ZipArchive')) {
        $zip = new ZipArchive();
        if ($zip->open($duong_dan_tap_tin) === true) {
            return array('driver' => 'ziparchive', 'handle' => $zip);
        }
    }
    if (class_exists('PharData')) {
        try {
            $phar = new PharData($duong_dan_tap_tin);
            return array('driver' => 'phardata', 'handle' => $phar);
        } catch (Throwable $e) {
        }
    }
    return null;
}

function xlsx_doc_doc_noi_dung($tai_nguyen, $duong_dan_noi_bo) {
    if ($tai_nguyen['driver'] === 'ziparchive') {
        return $tai_nguyen['handle']->getFromName($duong_dan_noi_bo);
    }
    if ($tai_nguyen['driver'] === 'phardata') {
        $duong_dan = 'phar://' . $tai_nguyen['handle']->getPath() . '/' . $duong_dan_noi_bo;
        return file_exists($duong_dan) ? file_get_contents($duong_dan) : false;
    }
    return false;
}

function xlsx_doc_ghi_noi_dung($tai_nguyen, $duong_dan_noi_bo, $noi_dung) {
    if ($tai_nguyen['driver'] === 'ziparchive') {
        return $tai_nguyen['handle']->addFromString($duong_dan_noi_bo, $noi_dung);
    }
    if ($tai_nguyen['driver'] === 'phardata') {
        $tai_nguyen['handle'][$duong_dan_noi_bo] = $noi_dung;
        return true;
    }
    return false;
}

function xlsx_doc_dong($tai_nguyen) {
    if ($tai_nguyen && $tai_nguyen['driver'] === 'ziparchive') {
        $tai_nguyen['handle']->close();
    }
}

function tao_xlsx_tu_mau($duong_dan_mau, $duong_dan_dich, $danh_sach_hang) {
    if (!file_exists($duong_dan_mau)) {
        return array(false, 'Không tìm thấy file mẫu Excel: ' . $duong_dan_mau);
    }
    if (!copy($duong_dan_mau, $duong_dan_dich)) {
        return array(false, 'Không sao chép được file mẫu Excel sang file đích.');
    }

    $tai_nguyen = xlsx_mo_tap_tin($duong_dan_dich);
    if (!$tai_nguyen) {
        return array(false, 'Máy chủ chưa hỗ trợ mở file .xlsx để ghi dữ liệu (cần ZipArchive hoặc PharData).');
    }

    $sheet_xml = xlsx_doc_doc_noi_dung($tai_nguyen, 'xl/worksheets/sheet1.xml');
    if ($sheet_xml === false) {
        xlsx_doc_dong($tai_nguyen);
        return array(false, 'Không đọc được sheet1.xml trong file mẫu Excel.');
    }
    if (!preg_match('/<sheetData>(.*)<\/sheetData>/sU', $sheet_xml, $khop_sheet_data)) {
        xlsx_doc_dong($tai_nguyen);
        return array(false, 'Không nhận diện được vùng dữ liệu của file mẫu Excel.');
    }

    $sheet_data_goc = $khop_sheet_data[1];
    preg_match_all('/<row\b[^>]*r="(\d+)"[^>]*>.*?<\/row>/s', $sheet_data_goc, $khop_tat_ca_hang);
    $tat_ca_hang = isset($khop_tat_ca_hang[0]) ? $khop_tat_ca_hang[0] : array();

    $hang_tieu_de_goc = array();
    $hang_mau_du_lieu = '';
    foreach ($tat_ca_hang as $hang_xml) {
        if (preg_match('/<row\b[^>]*r="(\d+)"/s', $hang_xml, $khop_so_dong)) {
            $so_dong = (int)$khop_so_dong[1];
            if ($so_dong <= 2) {
                $hang_tieu_de_goc[] = $hang_xml;
            } elseif ($hang_mau_du_lieu === '') {
                $hang_mau_du_lieu = $hang_xml;
            }
        }
    }
    $hang_tieu_de = array_values(array_filter($hang_tieu_de_goc, 'xlsx_hang_co_noi_dung'));
    if (empty($hang_tieu_de)) {
        $hang_tieu_de = $hang_tieu_de_goc;
    }
    if ($hang_mau_du_lieu === '') {
        xlsx_doc_dong($tai_nguyen);
        return array(false, 'Không tìm thấy dòng mẫu dữ liệu trong file Excel.');
    }
    if (empty($danh_sach_hang)) {
        $danh_sach_hang = array(array());
    }

    $so_cot = 0;
    foreach ($danh_sach_hang as $hang) {
        $so_cot = max($so_cot, count($hang));
    }
    if ($so_cot <= 0 && preg_match_all('/<c\b[^>]*r="([A-Z]+)\d+"/s', $hang_mau_du_lieu, $khop_cot)) {
        $so_cot = count($khop_cot[0]);
    }

    $sheet_data_moi = '';
    $dong_hien_tai = 1;
    foreach ($hang_tieu_de as $hang_xml) {
        $sheet_data_moi .= xlsx_cap_nhat_so_dong_xml($hang_xml, $dong_hien_tai);
        $dong_hien_tai++;
    }
    foreach ($danh_sach_hang as $hang) {
        $sheet_data_moi .= tao_dong_excel_xml($dong_hien_tai, $so_cot, $hang, $hang_mau_du_lieu);
        $dong_hien_tai++;
    }

    $sheet_xml = preg_replace('/<sheetData>.*<\/sheetData>/sU', '<sheetData>' . $sheet_data_moi . '</sheetData>', $sheet_xml, 1);
    $dong_cuoi = max(2, $dong_hien_tai - 1);
    $cot_cuoi = cot_excel_theo_so(max(1, $so_cot));
    $sheet_xml = preg_replace('/<dimension ref="[^"]+"\/>/i', '<dimension ref="A1:' . $cot_cuoi . $dong_cuoi . '"/>', $sheet_xml, 1);

    xlsx_doc_ghi_noi_dung($tai_nguyen, 'xl/worksheets/sheet1.xml', $sheet_xml);
    xlsx_doc_dong($tai_nguyen);
    return array(true, $duong_dan_dich);
}

function tao_thu_muc_tam_xuat_bao_cao() {
    $thu_muc = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'bcgdx_xuat_' . date('Ymd');
    if (!is_dir($thu_muc)) {
        @mkdir($thu_muc, 0777, true);
    }
    return $thu_muc;
}

function ten_file_an_toan($ten) {
    $ten = preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $ten);
    $ten = preg_replace('/_+/', '_', $ten);
    return trim($ten, '_');
}

function xuat_file_nhi_phan($duong_dan_tap_tin, $ten_tap_tin_tai_ve, $content_type) {
    if (!file_exists($duong_dan_tap_tin)) {
        header('Content-Type: text/plain; charset=UTF-8');
        echo 'Không tìm thấy tập tin cần tải về.';
        exit;
    }
    header('Content-Type: ' . $content_type);
    header('Content-Disposition: attachment; filename="' . $ten_tap_tin_tai_ve . '"');
    header('Content-Length: ' . filesize($duong_dan_tap_tin));
    header('Cache-Control: max-age=0, must-revalidate, private');
    header('Pragma: public');
    readfile($duong_dan_tap_tin);
    @unlink($duong_dan_tap_tin);
    exit;
}

function bcgdx_pdf_font_family($font_style = '') {
    $font_style = strtoupper((string)$font_style);
    if ($font_style === 'B' || $font_style === 'BI' || $font_style === 'IB') {
        return 'timesvnb';
    }
    return 'timesvn';
}

function bcgdx_pdf_set_font($pdf, $font_style = '', $font_size = 10) {
    $pdf->SetFont(bcgdx_pdf_font_family($font_style), '', $font_size);
}

function bcgdx_pdf_lay_ten_don_vi($pham_vi, $ma_pgd_loc, $danh_sach_du_lieu) {
    $pham_vi = $pham_vi === 'tp' ? 'tp' : 'pgd';
    $ma_pgd_loc = trim((string)$ma_pgd_loc);
    if ($ma_pgd_loc !== '') {
        foreach ($danh_sach_du_lieu as $dong) {
            if (isset($dong['ma_pgd']) && $dong['ma_pgd'] === $ma_pgd_loc) {
                $ten = trim((string)(isset($dong['ten_pgd']) ? $dong['ten_pgd'] : ''));
                return $ten !== '' ? ($ma_pgd_loc . ' - ' . $ten) : $ma_pgd_loc;
            }
        }
        return $ma_pgd_loc;
    }
    if ($pham_vi === 'tp') {
        return 'TOÀN CHI NHÁNH';
    }
    foreach ($danh_sach_du_lieu as $dong) {
        $ma = trim((string)(isset($dong['ma_pgd']) ? $dong['ma_pgd'] : ''));
        $ten = trim((string)(isset($dong['ten_pgd']) ? $dong['ten_pgd'] : ''));
        if ($ma !== '' || $ten !== '') {
            return trim($ma . ($ten !== '' ? ' - ' . $ten : ''));
        }
    }
    return '................';
}

function bcgdx_pdf_tao_file($pham_vi, $loai_bao_cao, $thang_bao_cao, $ma_pgd_loc, $danh_sach_du_lieu, $duong_dan_pdf, $ten_hien_thi) {
    require_once __DIR__ . '/tcpdf/tcpdf.php';

    $pham_vi = $pham_vi === 'tp' ? 'tp' : 'pgd';
    $loai_bao_cao = $loai_bao_cao === 'sinh_hoat_to' ? 'sinh_hoat_to' : 'giao_ban';

    $pdf = new TCPDF('L', 'mm', 'A4', true, 'UTF-8');
    $pdf->SetCreator('BÁO CÁO GDX');
    $pdf->SetAuthor('VBSP - Chi nhánh TP Đà Nẵng');
    $pdf->SetTitle($ten_hien_thi);
    $pdf->SetSubject($ten_hien_thi);
    $pdf->setPrintHeader(false);
    $pdf->setPrintFooter(false);
    $pdf->SetMargins(8, 8, 8);
    $pdf->SetAutoPageBreak(true, 12);
    $pdf->SetLineWidth(0.15);
    $pdf->SetDrawColor(0, 0, 0);
    $pdf->SetTextColor(0, 0, 0);

    if ($loai_bao_cao === 'giao_ban') {
        bcgdx_pdf_ve_giao_ban($pdf, $pham_vi, $thang_bao_cao, $ma_pgd_loc, $danh_sach_du_lieu);
    } else {
        bcgdx_pdf_ve_sinh_hoat_to($pdf, $pham_vi, $thang_bao_cao, $ma_pgd_loc, $danh_sach_du_lieu);
    }

    $pdf->Output($duong_dan_pdf, 'F');
    return array(true, $duong_dan_pdf);
}

function bcgdx_pdf_ve_tieu_de_trang($pdf, $pham_vi, $thang_bao_cao, $ma_pgd_loc, $danh_sach_du_lieu, $tieu_de, $khoang_cach_sau_tieu_de = 2) {
    $don_vi = bcgdx_pdf_lay_ten_don_vi($pham_vi, $ma_pgd_loc, $danh_sach_du_lieu);
    $inner_w = $pdf->GetPageWidth() - 16;

    bcgdx_pdf_set_font($pdf, 'B', 11);
    $pdf->SetXY(8, 8);
    $pdf->Cell(95, 6, 'CHI NHÁNH NHCSXH THÀNH PHỐ ĐÀ NẴNG', 0, 1, 'L');

    bcgdx_pdf_set_font($pdf, '', 10);
    $pdf->SetX(8);
    $pdf->Cell(115, 6, 'ĐƠN VỊ/PGD: ' . $don_vi, 0, 1, 'L');

    $pdf->Ln(1);
    bcgdx_pdf_set_font($pdf, 'B', 13);
    $pdf->SetX(8);
    $pdf->Cell($inner_w, 7, $tieu_de, 0, 1, 'C');

    bcgdx_pdf_set_font($pdf, '', 11);
    $pdf->SetX(8);
    $pdf->Cell($inner_w, 6, 'Tháng ' . $thang_bao_cao, 0, 1, 'C');
    $pdf->Ln($khoang_cach_sau_tieu_de);
}


function bcgdx_pdf_do_cao_hang($pdf, $widths, $values, $font_size, $line_height, $font_style = '') {
    bcgdx_pdf_set_font($pdf, $font_style, $font_size);
    $max_h = $line_height;
    foreach ($values as $i => $value) {
        $w = isset($widths[$i]) ? (float)$widths[$i] : 20;
        $txt = (string)$value;
        $h = $pdf->getStringHeight($w, $txt);
        if ($h > $max_h) {
            $max_h = $h;
        }
    }
    return max($line_height, $max_h + 0.2);
}

function bcgdx_pdf_sach_noi_dung_o($value, $giu_xuong_dong = false) {
    $text = trim((string)$value);
    if ($giu_xuong_dong) {
        $text = preg_replace('/[ 	]+/u', ' ', $text);
        $text = preg_replace("/\r\n|\r|\n/u", "
", $text);
        $text = preg_replace('/
{2,}/u', "
", $text);
        return trim($text);
    }
    $text = preg_replace("/\r\n|\r|\n/u", ' ', $text);
    $text = preg_replace('/\s+/u', ' ', $text);
    return trim($text);
}

function bcgdx_pdf_ve_hang($pdf, $widths, $values, $aligns = array(), $font_style = '', $font_size = 10, $line_height = 4.6, $giu_xuong_dong = false) {
    $du_lieu_sach = array();
    foreach ($values as $value) {
        $du_lieu_sach[] = bcgdx_pdf_sach_noi_dung_o($value, $giu_xuong_dong);
    }

    if (method_exists($pdf, 'setCellPaddings')) {
        $pdf->setCellPaddings(0.7, 0.45, 0.7, 0.35);
    }
    $height = bcgdx_pdf_do_cao_hang($pdf, $widths, $du_lieu_sach, $font_size, $line_height, $font_style);
    bcgdx_pdf_set_font($pdf, $font_style, $font_size);
    foreach ($du_lieu_sach as $i => $value) {
        $w = isset($widths[$i]) ? (float)$widths[$i] : 20;
        $align = isset($aligns[$i]) ? $aligns[$i] : 'C';
        $pdf->MultiCell($w, $line_height, (string)$value, 1, $align, false, 0, '', '', true, 0, false, true, $height, 'T');
    }
    $pdf->Ln($height);
    if (method_exists($pdf, 'setCellPaddings')) {
        $pdf->setCellPaddings(1, 1, 1, 1);
    }
    return $height;
}

function bcgdx_pdf_can_trang_moi($pdf, $chieu_cao) {
    return ($pdf->GetY() + $chieu_cao) > ($pdf->GetPageHeight() - 12);
}

function bcgdx_pdf_header_giao_ban($pdf, $pham_vi) {
    $y = $pdf->GetY();
    $x = 8;
    $pdf->SetXY($x, $y);
    bcgdx_pdf_set_font($pdf, 'B', 9);
    $h1 = 6;
    $h2 = 6;
    $h = $h1 + $h2;

    if ($pham_vi === 'tp') {
        $w = array(8, 16, 28, 18, 30, 18, 28, 12, 12, 12, 12, 16, 20, 18);
        $pdf->Cell($w[0], $h, 'STT', 1, 0, 'C');
        $pdf->Cell($w[1], $h, 'Mã PGD', 1, 0, 'C');
        $pdf->Cell($w[2], $h, 'Tên PGD', 1, 0, 'C');
        $pdf->Cell($w[3], $h, 'Mã điểm GDX', 1, 0, 'C');
        $pdf->Cell($w[4], $h, 'Tên điểm GDX', 1, 0, 'C');
        $pdf->Cell($w[5], $h, 'Ngày GD', 1, 0, 'C');
        $pdf->Cell($w[6], $h, 'CB tín dụng', 1, 0, 'C');
        $pdf->Cell($w[7] + $w[8] + $w[9] + $w[10] + $w[11], $h1, 'HĐT tham gia họp giao ban', 1, 0, 'C');
        $pdf->Cell($w[12] + $w[13], $h1, 'Trực an ninh', 1, 1, 'C');
        $pdf->SetXY($x + $w[0] + $w[1] + $w[2] + $w[3] + $w[4] + $w[5] + $w[6], $y + $h1);
        $pdf->Cell($w[7], $h2, 'HND', 1, 0, 'C');
        $pdf->Cell($w[8], $h2, 'HPN', 1, 0, 'C');
        $pdf->Cell($w[9], $h2, 'CCB', 1, 0, 'C');
        $pdf->Cell($w[10], $h2, 'ĐTN', 1, 0, 'C');
        $pdf->Cell($w[11], $h2, 'Số tổ', 1, 0, 'C');
        $pdf->Cell($w[12], $h2, 'Họ tên', 1, 0, 'C');
        $pdf->Cell($w[13], $h2, 'Chức vụ', 1, 1, 'C');
    } else {
        $w = array(10, 30, 38, 20, 34, 14, 14, 14, 14, 18, 30, 24);
        $pdf->Cell($w[0], $h, 'STT', 1, 0, 'C');
        $pdf->Cell($w[1], $h, 'Mã điểm GDX', 1, 0, 'C');
        $pdf->Cell($w[2], $h, 'Tên điểm GDX', 1, 0, 'C');
        $pdf->Cell($w[3], $h, 'Ngày GD', 1, 0, 'C');
        $pdf->Cell($w[4], $h, 'CB tín dụng', 1, 0, 'C');
        $pdf->Cell($w[5] + $w[6] + $w[7] + $w[8] + $w[9], $h1, 'HĐT tham gia họp giao ban', 1, 0, 'C');
        $pdf->Cell($w[10] + $w[11], $h1, 'Trực an ninh', 1, 1, 'C');
        $pdf->SetXY($x + $w[0] + $w[1] + $w[2] + $w[3] + $w[4], $y + $h1);
        $pdf->Cell($w[5], $h2, 'HND', 1, 0, 'C');
        $pdf->Cell($w[6], $h2, 'HPN', 1, 0, 'C');
        $pdf->Cell($w[7], $h2, 'CCB', 1, 0, 'C');
        $pdf->Cell($w[8], $h2, 'ĐTN', 1, 0, 'C');
        $pdf->Cell($w[9], $h2, 'Số tổ', 1, 0, 'C');
        $pdf->Cell($w[10], $h2, 'Họ tên', 1, 0, 'C');
        $pdf->Cell($w[11], $h2, 'Chức vụ', 1, 1, 'C');
    }
    return $w;
}

function bcgdx_pdf_header_sinh_hoat($pdf, $pham_vi) {
    bcgdx_pdf_set_font($pdf, 'B', 6.0);
    $pdf->SetX(8);
    if ($pham_vi === 'tp') {
        $w = array(6, 8, 11, 17, 11, 21, 19, 21, 16, 18, 11, 15, 18, 18, 14, 13, 8, 8, 28);
        $headers = array('STT', 'MÃ PGD', 'TÊN PGD', 'CB TÍN DỤNG', 'MÃ TỔ', 'HỌ TÊN TỔ TRƯỞNG', 'MÃ ĐIỂM GDX', 'TÊN ĐIỂM GDX', 'HĐT QUẢN LÝ', 'HỘI ĐOÀN THỂ', 'UBMTTQ', 'BT CHI BỘ', 'TỔ TRƯỞNG TDP', 'CB TÍN DỤNG', 'LĐ NH', 'LĐ UBND', 'SỐ TV', 'TỶ LỆ', 'NỘI DUNG SINH HOẠT TỔ');
    } else {
        $w = array(6, 18, 12, 22, 19, 22, 16, 18, 11, 15, 18, 18, 15, 14, 9, 9, 39);
        $headers = array('STT', 'CB TÍN DỤNG', 'MÃ TỔ', 'HỌ TÊN TỔ TRƯỞNG', 'MÃ ĐIỂM GDX', 'TÊN ĐIỂM GDX', 'HĐT QUẢN LÝ', 'HỘI ĐOÀN THỂ', 'UBMTTQ', 'BT CHI BỘ', 'TỔ TRƯỞNG TDP', 'CB TÍN DỤNG', 'LĐ NH', 'LĐ UBND', 'SỐ TV', 'TỶ LỆ', 'NỘI DUNG SINH HOẠT TỔ');
    }
    foreach ($headers as $i => $header) {
        $pdf->Cell($w[$i], 6.2, $header, 1, 0, 'C', false, '', 1, false, 'M', 'M');
    }
    $pdf->Ln(6.2);
    return $w;
}

function bcgdx_pdf_ve_chu_ky($pdf) {
    $chieu_cao = 26;
    if (bcgdx_pdf_can_trang_moi($pdf, $chieu_cao)) {
        $pdf->AddPage('L', 'A4');
    }
    $pdf->Ln(4);
    $tong_rong = $pdf->GetPageWidth() - 16;
    $rong = ($tong_rong - 20) / 2;
    $x = 8;
    $y = $pdf->GetY();

    bcgdx_pdf_set_font($pdf, 'B', 11);
    $pdf->SetXY($x, $y);
    $pdf->Cell($rong, 7, 'LẬP BẢNG', 0, 0, 'C');
    $pdf->SetXY($x + $rong + 20, $y);
    $pdf->Cell($rong, 7, 'KIỂM SOÁT', 0, 1, 'C');

    bcgdx_pdf_set_font($pdf, '', 10);
    $pdf->SetX($x);
    $pdf->Cell($rong, 5, '(Ký, ghi rõ họ tên)', 0, 0, 'C');
    $pdf->SetX($x + $rong + 20);
    $pdf->Cell($rong, 5, '(Ký, ghi rõ họ tên)', 0, 1, 'C');
    $pdf->Ln(14);
}

function bcgdx_pdf_ve_giao_ban($pdf, $pham_vi, $thang_bao_cao, $ma_pgd_loc, $danh_sach_du_lieu) {
    $title = 'BÁO CÁO TỔNG HỢP HỌP GIAO BAN ĐIỂM GIAO DỊCH XÃ';
    $pdf->AddPage('L', 'A4');
    bcgdx_pdf_ve_tieu_de_trang($pdf, $pham_vi, $thang_bao_cao, $ma_pgd_loc, $danh_sach_du_lieu, $title, 2);
    $widths = bcgdx_pdf_header_giao_ban($pdf, $pham_vi);
    $aligns = array_fill(0, count($widths), 'C');
    $aligns[count($widths) - 2] = 'L';
    $aligns[count($widths) - 1] = 'L';
    if ($pham_vi === 'pgd') {
        $aligns[2] = 'L';
        $aligns[4] = 'L';
    } else {
        $aligns[2] = 'L';
        $aligns[4] = 'L';
        $aligns[6] = 'L';
        $aligns[12] = 'L';
        $aligns[13] = 'L';
    }

    if (empty($danh_sach_du_lieu)) {
        bcgdx_pdf_set_font($pdf, '', 10);
        $pdf->Cell(array_sum($widths), 8, 'Không có dữ liệu phù hợp.', 1, 1, 'C');
        bcgdx_pdf_ve_chu_ky($pdf);
        return;
    }

    foreach ($danh_sach_du_lieu as $chi_so => $dong) {
        $row = array($chi_so + 1);
        if ($pham_vi === 'tp') {
            $row[] = tong_hop_sach_chuoi_xuat($dong['ma_pgd']);
            $row[] = tong_hop_sach_chuoi_xuat($dong['ten_pgd']);
        }
        $row[] = tong_hop_sach_chuoi_xuat($dong['ma_diem_gdx']);
        $row[] = tong_hop_sach_chuoi_xuat($dong['ten_diem_gdx']);
        $row[] = tong_hop_ngay_giao_dich_hien_thi($dong, $thang_bao_cao);
        $row[] = tong_hop_sach_chuoi_xuat($dong['ho_ten_nguoi_nhap']);
        $row[] = tong_hop_hien_thi_vai_tro_doan_the($dong['vai_tro_hnd']);
        $row[] = tong_hop_hien_thi_vai_tro_doan_the($dong['vai_tro_hpn']);
        $row[] = tong_hop_hien_thi_vai_tro_doan_the($dong['vai_tro_hccb']);
        $row[] = tong_hop_hien_thi_vai_tro_doan_the($dong['vai_tro_dtn']);
        $row[] = (string)$dong['so_to_tkvv'];
        $row[] = tong_hop_sach_chuoi_xuat($dong['cong_an_ho_ten']);
        $row[] = tong_hop_sach_chuoi_xuat($dong['cong_an_chuc_vu']);

        $need_h = bcgdx_pdf_do_cao_hang($pdf, $widths, $row, 9, 4.5);
        if (bcgdx_pdf_can_trang_moi($pdf, $need_h + 20)) {
            $pdf->AddPage('L', 'A4');
            bcgdx_pdf_ve_tieu_de_trang($pdf, $pham_vi, $thang_bao_cao, $ma_pgd_loc, $danh_sach_du_lieu, $title, 2);
            $widths = bcgdx_pdf_header_giao_ban($pdf, $pham_vi);
        }
        bcgdx_pdf_ve_hang($pdf, $widths, $row, $aligns, '', 9, 4.5);
    }
    bcgdx_pdf_ve_chu_ky($pdf);
}

function bcgdx_pdf_ve_sinh_hoat_to($pdf, $pham_vi, $thang_bao_cao, $ma_pgd_loc, $danh_sach_du_lieu) {
    $title = 'BÁO CÁO TỔNG HỢP SINH HOẠT TỔ TK&VV';
    $pdf->AddPage('L', 'A4');
    bcgdx_pdf_ve_tieu_de_trang($pdf, $pham_vi, $thang_bao_cao, $ma_pgd_loc, $danh_sach_du_lieu, $title, 0);
    $widths = bcgdx_pdf_header_sinh_hoat($pdf, $pham_vi);
    $aligns = array_fill(0, count($widths), 'C');
    if ($pham_vi === 'tp') {
        foreach (array(2, 3, 5, 7, 8, 18) as $idx) { $aligns[$idx] = 'L'; }
    } else {
        foreach (array(1, 3, 5, 6, 16) as $idx) { $aligns[$idx] = 'L'; }
    }

    if (empty($danh_sach_du_lieu)) {
        bcgdx_pdf_set_font($pdf, '', 10);
        $pdf->Cell(array_sum($widths), 8, 'Không có dữ liệu phù hợp.', 1, 1, 'C');
        bcgdx_pdf_ve_chu_ky($pdf);
        return;
    }

    foreach ($danh_sach_du_lieu as $chi_so => $dong) {
        $row = array($chi_so + 1);
        if ($pham_vi === 'tp') {
            $row[] = tong_hop_sach_chuoi_xuat($dong['ma_pgd']);
            $row[] = tong_hop_sach_chuoi_xuat($dong['ten_pgd']);
        }
        $row[] = tong_hop_sach_chuoi_xuat($dong['ho_ten_nguoi_nhap']);
        $row[] = tong_hop_sach_chuoi_xuat($dong['ma_to']);
        $row[] = tong_hop_sach_chuoi_xuat($dong['ho_ten_to_truong']);
        $row[] = tong_hop_sach_chuoi_xuat($dong['ma_diem_gdx']);
        $row[] = tong_hop_sach_chuoi_xuat($dong['ten_diem_gdx']);
        $row[] = tong_hop_sach_chuoi_xuat($dong['ten_hdtut']);
        $row[] = tong_hop_hien_thi_tham_du_sinh_hoat(isset($dong['tham_du_hoi_doan_the']) ? $dong['tham_du_hoi_doan_the'] : '', isset($dong['tham_du_hoi_doan_the_chi_tiet']) ? $dong['tham_du_hoi_doan_the_chi_tiet'] : '');
        $row[] = tong_hop_hien_thi_tham_du_sinh_hoat(isset($dong['tham_du_mat_tran_to_quoc']) ? $dong['tham_du_mat_tran_to_quoc'] : '');
        $row[] = tong_hop_hien_thi_tham_du_sinh_hoat(isset($dong['tham_du_bi_thu_chi_bo']) ? $dong['tham_du_bi_thu_chi_bo'] : '');
        $row[] = tong_hop_hien_thi_tham_du_sinh_hoat(isset($dong['tham_du_to_truong_tdp']) ? $dong['tham_du_to_truong_tdp'] : '');
        $row[] = tong_hop_hien_thi_tham_du_sinh_hoat(isset($dong['tham_du_can_bo_tin_dung']) ? $dong['tham_du_can_bo_tin_dung'] : '');
        $row[] = tong_hop_hien_thi_tham_du_sinh_hoat(isset($dong['tham_du_lanh_dao_ngan_hang']) ? $dong['tham_du_lanh_dao_ngan_hang'] : '');
        $row[] = tong_hop_hien_thi_tham_du_sinh_hoat(isset($dong['tham_du_lanh_dao_ubnd']) ? $dong['tham_du_lanh_dao_ubnd'] : '');
        $row[] = (string)$dong['so_to_vien_tham_gia'];
        $row[] = trim((string)$dong['ty_le_tham_gia']) === '' ? '' : ((string)$dong['ty_le_tham_gia'] . '%');
        $row[] = tong_hop_dinh_dang_noi_dung_sinh_hoat(isset($dong['noi_dung_sinh_hoat']) ? $dong['noi_dung_sinh_hoat'] : '');

        $row = array_map(function ($v) { return bcgdx_pdf_sach_noi_dung_o($v, false); }, $row);
        $need_h = bcgdx_pdf_do_cao_hang($pdf, $widths, $row, 7.6, 3.4);
        if (bcgdx_pdf_can_trang_moi($pdf, $need_h + 20)) {
            $pdf->AddPage('L', 'A4');
            bcgdx_pdf_ve_tieu_de_trang($pdf, $pham_vi, $thang_bao_cao, $ma_pgd_loc, $danh_sach_du_lieu, $title, 0);
            $widths = bcgdx_pdf_header_sinh_hoat($pdf, $pham_vi);
        }
        bcgdx_pdf_ve_hang($pdf, $widths, $row, $aligns, '', 7.6, 3.4, false);
    }
    bcgdx_pdf_ve_chu_ky($pdf);
}

function xuat_tong_hop_theo_mau($pham_vi, $loai_bao_cao, $thang_bao_cao, $ma_pgd_loc, $thong_tin_nguoi_dung, $dinh_dang) {
    $danh_sach_du_lieu = tong_hop_lay_du_lieu($pham_vi, $loai_bao_cao, $thang_bao_cao, $ma_pgd_loc, $thong_tin_nguoi_dung);
    $du_lieu_xuat = tong_hop_tao_du_lieu_xuat($pham_vi, $loai_bao_cao, $danh_sach_du_lieu, $thang_bao_cao);
    $mau = tong_hop_lay_mau_xuat($pham_vi, $loai_bao_cao);

    $ten_co_ban = $mau['ten_tap_tin'] . '_' . ($thang_bao_cao !== '' ? str_replace('/', '_', $thang_bao_cao) : date('m_Y'));
    if ($ma_pgd_loc !== '') {
        $ten_co_ban .= '_' . ten_file_an_toan($ma_pgd_loc);
    }
    $ten_co_ban .= '_' . date('Ymd_His');

    $thu_muc_tam = tao_thu_muc_tam_xuat_bao_cao();

    if ($dinh_dang === 'pdf') {
        $duong_dan_pdf = $thu_muc_tam . DIRECTORY_SEPARATOR . $ten_co_ban . '.pdf';
        list($ok_pdf, $ket_qua_pdf) = bcgdx_pdf_tao_file($pham_vi, $loai_bao_cao, $thang_bao_cao, $ma_pgd_loc, $danh_sach_du_lieu, $duong_dan_pdf, $ten_co_ban);
        if (!$ok_pdf) {
            header('Content-Type: text/plain; charset=UTF-8');
            echo $ket_qua_pdf;
            exit;
        }
        xuat_file_nhi_phan($duong_dan_pdf, $ten_co_ban . '.pdf', 'application/pdf');
    }

    $duong_dan_xlsx = $thu_muc_tam . DIRECTORY_SEPARATOR . $ten_co_ban . '.xlsx';
    list($thanh_cong, $ket_qua) = tao_xlsx_tu_mau($mau['mau'], $duong_dan_xlsx, $du_lieu_xuat);
    if (!$thanh_cong) {
        header('Content-Type: text/plain; charset=UTF-8');
        echo $ket_qua;
        exit;
    }
    xuat_file_nhi_phan($duong_dan_xlsx, $ten_co_ban . '.xlsx', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
}
?>

<?php
require_once __DIR__ . '/ham_dung_chung.php';
bat_buoc_dang_nhap();
kiem_tra_quyen(array('cap_1'), true);

$thong_tin_nguoi_dung = lay_nguoi_dung_dang_nhap();
$thang_bao_cao = chuan_hoa_thang_bao_cao(isset($_REQUEST['thang_bao_cao']) ? $_REQUEST['thang_bao_cao'] : date('m/Y'));

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hanh_dong_luu_giao_ban'])) {
    $ket_noi = ket_noi_csdl();

    $thang_bao_cao = chuan_hoa_thang_bao_cao(isset($_POST['thang_bao_cao']) ? $_POST['thang_bao_cao'] : '');
    $ma_diem_gdx = trim(isset($_POST['ma_diem_gdx']) ? $_POST['ma_diem_gdx'] : '');
    $ngay_gdx = chuan_hoa_ngay_mysql(isset($_POST['ngay_gdx']) ? $_POST['ngay_gdx'] : '');
    $ubnd_tham_gia = isset($_POST['ubnd_tham_gia']) ? $_POST['ubnd_tham_gia'] : '';
    $ubnd_chuc_danh = isset($_POST['ubnd_chuc_danh']) ? $_POST['ubnd_chuc_danh'] : '';
    $thanh_vien_bdd_tham_gia = isset($_POST['thanh_vien_bdd_tham_gia']) ? $_POST['thanh_vien_bdd_tham_gia'] : '';
    $thanh_vien_bdd_ho_ten = trim(isset($_POST['thanh_vien_bdd_ho_ten']) ? $_POST['thanh_vien_bdd_ho_ten'] : '');
    $vai_tro_hpn = isset($_POST['vai_tro_hpn']) ? $_POST['vai_tro_hpn'] : '';
    $vai_tro_hnd = isset($_POST['vai_tro_hnd']) ? $_POST['vai_tro_hnd'] : '';
    $vai_tro_hccb = isset($_POST['vai_tro_hccb']) ? $_POST['vai_tro_hccb'] : '';
    $vai_tro_dtn = isset($_POST['vai_tro_dtn']) ? $_POST['vai_tro_dtn'] : '';
    $cong_an_tham_gia = isset($_POST['cong_an_tham_gia']) ? $_POST['cong_an_tham_gia'] : '';
    $cong_an_ho_ten = trim(isset($_POST['cong_an_ho_ten']) ? $_POST['cong_an_ho_ten'] : '');
    $cong_an_chuc_vu = trim(isset($_POST['cong_an_chuc_vu']) ? $_POST['cong_an_chuc_vu'] : '');
    $dia_diem_giao_dich = isset($_POST['dia_diem_giao_dich']) ? $_POST['dia_diem_giao_dich'] : '';
    $dia_diem_khac_chi_tiet = trim(isset($_POST['dia_diem_khac_chi_tiet']) ? $_POST['dia_diem_khac_chi_tiet'] : '');
    $so_luong_13td_hnd = (int)(isset($_POST['so_luong_13td_hnd']) ? $_POST['so_luong_13td_hnd'] : 0);
    $so_luong_13td_hpn = (int)(isset($_POST['so_luong_13td_hpn']) ? $_POST['so_luong_13td_hpn'] : 0);
    $so_luong_13td_hccb = (int)(isset($_POST['so_luong_13td_hccb']) ? $_POST['so_luong_13td_hccb'] : 0);
    $so_luong_13td_dtn = (int)(isset($_POST['so_luong_13td_dtn']) ? $_POST['so_luong_13td_dtn'] : 0);

    $danh_sach_loi = array();
    if ($thang_bao_cao === '') {
        $danh_sach_loi[] = 'Tháng báo cáo không đúng định dạng mm/yyyy. Coi lại thím';
    }
    if ($ma_diem_gdx === '') {
        $danh_sach_loi[] = 'Chưa chọn điểm giao dịch xã.';
    }
    if ($ngay_gdx === '') {
        $danh_sach_loi[] = 'Chưa nhập ngày giao dịch xã.';
    }
    if (!in_array($ubnd_tham_gia, array('tham_gia', 'khong_tham_gia'), true)) {
        $danh_sach_loi[] = 'Chưa chọn UBND xã/phường.';
    }
    if ($ubnd_tham_gia === 'tham_gia' && !in_array($ubnd_chuc_danh, array('chu_tich', 'pho_chu_tich'), true)) {
        $danh_sach_loi[] = 'Khi UBND tham gia phải chọn Chủ tịch hoặc Phó Chủ tịch.';
    }
    if (!in_array($thanh_vien_bdd_tham_gia, array('tham_gia', 'khong_tham_gia'), true)) {
        $danh_sach_loi[] = 'Chưa chọn Thành viên BĐD thành phố đứng điểm.';
    }
    if ($thanh_vien_bdd_tham_gia === 'tham_gia' && $thanh_vien_bdd_ho_ten === '') {
        $danh_sach_loi[] = 'Khi Thành viên BĐD tham gia phải nhập họ tên thành viên.';
    }
    foreach (array($vai_tro_hpn, $vai_tro_hnd, $vai_tro_hccb, $vai_tro_dtn) as $gia_tri_vai_tro) {
        if (!in_array($gia_tri_vai_tro, array('chu_tich', 'pho_chu_tich', 'uvbtv', 'khong_dung_diem', 'khong_tham_gia'), true)) {
            $danh_sach_loi[] = 'Chọn đầy đủ vai trò của 4 hội đoàn thể nhé thím.';
            break;
        }
    }
    if (!in_array($cong_an_tham_gia, array('tham_gia', 'khong_tham_gia'), true)) {
        $danh_sach_loi[] = 'Chưa chọn trạng thái cán bộ công an.';
    }
    if ($cong_an_tham_gia === 'tham_gia' && ($cong_an_ho_ten === '' || $cong_an_chuc_vu === '')) {
        $danh_sach_loi[] = 'Khi công an tham gia phải nhập họ tên và chức vụ.';
    }
    if (!in_array($dia_diem_giao_dich, array('hoi_truong_lon', 'hoi_truong_nho', 'dia_diem_khac'), true)) {
        $danh_sach_loi[] = 'Chưa chọn địa điểm giao dịch.';
    }
    if ($dia_diem_giao_dich === 'dia_diem_khac' && $dia_diem_khac_chi_tiet === '') {
        $danh_sach_loi[] = 'Khi chọn địa điểm khác phải nhập mô tả địa điểm.';
    }

    $ma_diem_gdx_an_toan = mysqli_real_escape_string($ket_noi, $ma_diem_gdx);
    $ket_qua_diem = mysqli_query($ket_noi, "SELECT * FROM diem_gdx WHERE ma_diem_gdx = '$ma_diem_gdx_an_toan' LIMIT 1");
    $diem_gdx = $ket_qua_diem ? mysqli_fetch_assoc($ket_qua_diem) : null;
    if (!$diem_gdx) {
        $danh_sach_loi[] = 'Không tìm thấy điểm giao dịch đã chọn.';
    }

    $thang_bao_cao_an_toan = mysqli_real_escape_string($ket_noi, $thang_bao_cao);
    $bao_cao_hien_co = null;
    $kiem_tra_trung = mysqli_query($ket_noi, "SELECT * FROM bao_cao_giao_ban WHERE thang_bao_cao = '$thang_bao_cao_an_toan' AND ma_diem_gdx = '$ma_diem_gdx_an_toan' LIMIT 1");
    if ($kiem_tra_trung && mysqli_num_rows($kiem_tra_trung) > 0) {
        $bao_cao_hien_co = mysqli_fetch_assoc($kiem_tra_trung);
        if ($bao_cao_hien_co['trang_thai_phe_duyet'] !== 'tu_choi') {
            $danh_sach_loi[] = 'Điểm giao dịch này đã nhập báo cáo giao ban cho tháng đã chọn.';
        }
    }

    if (empty($danh_sach_loi)) {
        $id_nguoi_nhap = (int)$thong_tin_nguoi_dung['id'];
        $ho_ten_nguoi_nhap = mysqli_real_escape_string($ket_noi, $thong_tin_nguoi_dung['ho_ten']);
        $ten_dang_nhap = mysqli_real_escape_string($ket_noi, $thong_tin_nguoi_dung['ten_dang_nhap']);
        $ma_pgd = mysqli_real_escape_string($ket_noi, $diem_gdx['ma_pgd']);
        $ten_pgd = mysqli_real_escape_string($ket_noi, $diem_gdx['ten_pgd']);
        $ma_xa = mysqli_real_escape_string($ket_noi, isset($diem_gdx['ma_xa']) ? $diem_gdx['ma_xa'] : '');
        $ten_diem_gdx = mysqli_real_escape_string($ket_noi, $diem_gdx['ten_diem_gdx']);
        $xa_phuong = mysqli_real_escape_string($ket_noi, $diem_gdx['xa_phuong']);
        $ngay_gdx_an_toan = mysqli_real_escape_string($ket_noi, $ngay_gdx);
        $ubnd_tham_gia = mysqli_real_escape_string($ket_noi, $ubnd_tham_gia);
        $ubnd_chuc_danh = mysqli_real_escape_string($ket_noi, $ubnd_chuc_danh);
        $thanh_vien_bdd_tham_gia = mysqli_real_escape_string($ket_noi, $thanh_vien_bdd_tham_gia);
        $vai_tro_hpn = mysqli_real_escape_string($ket_noi, $vai_tro_hpn);
        $vai_tro_hnd = mysqli_real_escape_string($ket_noi, $vai_tro_hnd);
        $vai_tro_hccb = mysqli_real_escape_string($ket_noi, $vai_tro_hccb);
        $vai_tro_dtn = mysqli_real_escape_string($ket_noi, $vai_tro_dtn);
        $cong_an_tham_gia = mysqli_real_escape_string($ket_noi, $cong_an_tham_gia);
        $cong_an_ho_ten = mysqli_real_escape_string($ket_noi, $cong_an_ho_ten);
        $cong_an_chuc_vu = mysqli_real_escape_string($ket_noi, $cong_an_chuc_vu);
        $dia_diem_giao_dich = mysqli_real_escape_string($ket_noi, $dia_diem_giao_dich);

        $ket_qua_dem_to = mysqli_query($ket_noi, "SELECT COUNT(*) AS tong_to FROM totruong WHERE ma_diem_gdx = '$ma_diem_gdx_an_toan'");
        $dong_dem_to = $ket_qua_dem_to ? mysqli_fetch_assoc($ket_qua_dem_to) : array('tong_to' => 0);
        $so_to_tkvv = (int)$dong_dem_to['tong_to'];

        if ($so_luong_13td_hnd > $so_to_tkvv || $so_luong_13td_hpn > $so_to_tkvv || $so_luong_13td_hccb > $so_to_tkvv || $so_luong_13td_dtn > $so_to_tkvv) {
            $danh_sach_loi[] = 'Số lượng kiểm tra 13TD của từng hội đoàn thể không được lớn hơn số tổ TK&VV của điểm giao dịch xã.';
        }

        if (!empty($danh_sach_loi)) {
            dat_thong_bao('loi', implode(' ', $danh_sach_loi));
            mysqli_close($ket_noi);
            header('Location: nhap_giao_ban.php?thang_bao_cao=' . urlencode($thang_bao_cao));
            exit;
        }

        $thanh_vien_bdd_ho_ten = mysqli_real_escape_string($ket_noi, $thanh_vien_bdd_ho_ten);
        $dia_diem_khac_chi_tiet = mysqli_real_escape_string($ket_noi, $dia_diem_khac_chi_tiet);

        if ($bao_cao_hien_co && $bao_cao_hien_co['trang_thai_phe_duyet'] === 'tu_choi') {
            $id_cap_nhat = (int)$bao_cao_hien_co['id'];
            $sql = "UPDATE bao_cao_giao_ban SET
                        ma_pgd = '$ma_pgd',
                        ten_pgd = '$ten_pgd',
                        ma_xa = '$ma_xa',
                        ten_diem_gdx = '$ten_diem_gdx',
                        xa_phuong = '$xa_phuong',
                        ngay_gdx = '$ngay_gdx_an_toan',
                        id_nguoi_nhap = $id_nguoi_nhap,
                        ten_dang_nhap = '$ten_dang_nhap',
                        ho_ten_nguoi_nhap = '$ho_ten_nguoi_nhap',
                        ubnd_tham_gia = '$ubnd_tham_gia',
                        ubnd_chuc_danh = '$ubnd_chuc_danh',
                        thanh_vien_bdd_tham_gia = '$thanh_vien_bdd_tham_gia',
                        thanh_vien_bdd_ho_ten = '$thanh_vien_bdd_ho_ten',
                        vai_tro_hpn = '$vai_tro_hpn',
                        vai_tro_hnd = '$vai_tro_hnd',
                        vai_tro_hccb = '$vai_tro_hccb',
                        vai_tro_dtn = '$vai_tro_dtn',
                        cong_an_tham_gia = '$cong_an_tham_gia',
                        cong_an_ho_ten = '$cong_an_ho_ten',
                        cong_an_chuc_vu = '$cong_an_chuc_vu',
                        dia_diem_giao_dich = '$dia_diem_giao_dich',
                        dia_diem_khac_chi_tiet = '$dia_diem_khac_chi_tiet',
                        so_luong_13td_hnd = $so_luong_13td_hnd,
                        so_luong_13td_hpn = $so_luong_13td_hpn,
                        so_luong_13td_hccb = $so_luong_13td_hccb,
                        so_luong_13td_dtn = $so_luong_13td_dtn,
                        so_to_tkvv = $so_to_tkvv,
                        trang_thai_phe_duyet = 'cho_phe_duyet',
                        ly_do_tu_choi = '',
                        id_nguoi_phe_duyet = NULL,
                        ho_ten_nguoi_phe_duyet = '',
                        thoi_gian_phe_duyet = NULL,
                        ngay_cap_nhat = NOW()
                    WHERE id = $id_cap_nhat";
            mysqli_query($ket_noi, $sql);
            ghi_nhat_ky('cap_nhat', 'bao_cao_giao_ban', $id_cap_nhat, 'Nhập lại báo cáo giao ban bị từ chối tại điểm giao dịch xã');
            dat_thong_bao('thanh_cong', 'Đã lưu lại báo cáo giao ban bị từ chối và chuyển trạng thái chờ phê duyệt.');
        } else {
            $sql = "INSERT INTO bao_cao_giao_ban(
                        thang_bao_cao, ma_pgd, ten_pgd, ma_xa, ma_diem_gdx, ten_diem_gdx, xa_phuong, ngay_gdx,
                        id_nguoi_nhap, ten_dang_nhap, ho_ten_nguoi_nhap,
                        ubnd_tham_gia, ubnd_chuc_danh, thanh_vien_bdd_tham_gia, thanh_vien_bdd_ho_ten,
                        vai_tro_hpn, vai_tro_hnd, vai_tro_hccb, vai_tro_dtn,
                        cong_an_tham_gia, cong_an_ho_ten, cong_an_chuc_vu,
                        dia_diem_giao_dich, dia_diem_khac_chi_tiet,
                        so_luong_13td_hnd, so_luong_13td_hpn, so_luong_13td_hccb, so_luong_13td_dtn,
                        so_to_tkvv, trang_thai_phe_duyet, ngay_tao, ngay_cap_nhat
                    ) VALUES (
                        '$thang_bao_cao_an_toan', '$ma_pgd', '$ten_pgd', '$ma_xa', '$ma_diem_gdx_an_toan', '$ten_diem_gdx', '$xa_phuong', '$ngay_gdx_an_toan',
                        $id_nguoi_nhap, '$ten_dang_nhap', '$ho_ten_nguoi_nhap',
                        '$ubnd_tham_gia', '$ubnd_chuc_danh', '$thanh_vien_bdd_tham_gia', '$thanh_vien_bdd_ho_ten',
                        '$vai_tro_hpn', '$vai_tro_hnd', '$vai_tro_hccb', '$vai_tro_dtn',
                        '$cong_an_tham_gia', '$cong_an_ho_ten', '$cong_an_chuc_vu',
                        '$dia_diem_giao_dich', '$dia_diem_khac_chi_tiet',
                        $so_luong_13td_hnd, $so_luong_13td_hpn, $so_luong_13td_hccb, $so_luong_13td_dtn,
                        $so_to_tkvv, 'cho_phe_duyet', NOW(), NOW()
                    )";
            mysqli_query($ket_noi, $sql);
            $id_moi = mysqli_insert_id($ket_noi);
            ghi_nhat_ky('them_moi', 'bao_cao_giao_ban', $id_moi, 'Nhập báo cáo giao ban tại điểm giao dịch xã');
            dat_thong_bao('thanh_cong', 'Đã lưu báo cáo giao ban và chuyển trạng thái chờ phê duyệt.');
        }
        mysqli_close($ket_noi);
        header('Location: nhap_giao_ban.php?thang_bao_cao=' . urlencode($thang_bao_cao));
        exit;
    } else {
        dat_thong_bao('loi', implode(' ', $danh_sach_loi));
        mysqli_close($ket_noi);
        header('Location: nhap_giao_ban.php?thang_bao_cao=' . urlencode($thang_bao_cao));
        exit;
    }
}

$danh_sach_diem_duoc_phan_cong = lay_diem_duoc_phan_cong((int)$thong_tin_nguoi_dung['id'], $thang_bao_cao, 'giao_ban');

hien_thi_dau_trang('Nhập báo cáo giao ban - BÁO CÁO GDX');
?>
<section class="khung-bieu-mau">
    <div class="tieu-de-khoi">
        <h2>Nhập báo cáo giao ban tại điểm giao dịch xã</h2>
    </div>

    <form method="post" class="bieu-mau-doc">
        <input type="hidden" name="hanh_dong_luu_giao_ban" value="1">

        <div class="hang-truong-giao-ban-inline" style="display:flex; flex-wrap:nowrap; align-items:flex-end; gap:12px; overflow-x:auto; width:100%;">
            <div class="nhom-truong truong-thang-bao-cao-inline" style="flex:0 0 110px; min-width:200px;">
                <label for="thang_bao_cao" style="white-space:nowrap; font-size:13px;">Tháng báo cáo (mm/yyyy)</label>
                <input type="text" id="thang_bao_cao" name="thang_bao_cao" required value="<?= an_toan_html($thang_bao_cao) ?>" placeholder="03/2026" style="width:110px; min-width:110px;">
            </div>

            <div class="nhom-truong truong-diem-gdx-inline" style="flex:0 0 300px; min-width:300px;">
                <label for="ma_diem_gdx" style="white-space:nowrap; font-size:13px;">Điểm giao dịch xã được phụ trách</label>
                <select id="ma_diem_gdx" name="ma_diem_gdx" required style="width:300px; min-width:300px;">
                    <option value="">-- Chọn điểm giao dịch xã --</option>
                    <?php foreach ($danh_sach_diem_duoc_phan_cong as $diem_gdx): ?>
                        <option value="<?= an_toan_html($diem_gdx['ma_diem_gdx']) ?>" data-so-to-tkvv="<?= (int)$diem_gdx['so_to_tkvv'] ?>" data-ngay-gdx="<?= (int)(isset($diem_gdx['ngay_gdx']) ? $diem_gdx['ngay_gdx'] : 1) ?>">
                            <?= an_toan_html($diem_gdx['ten_diem_gdx'] . ' - ' . $diem_gdx['ma_diem_gdx'] . ' - ' . $diem_gdx['xa_phuong']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="nhom-truong truong-ngay-gdx-inline" style="flex:0 0 150px; min-width:150px;">
                <label for="ngay_gdx" style="white-space:nowrap; font-size:13px;">Ngày giao dịch xã</label>
                <input type="text" id="ngay_gdx" name="ngay_gdx" required placeholder="dd/mm/yyyy" inputmode="numeric" pattern="\d{2}/\d{2}/\d{4}" value="<?= an_toan_html($ngay_gdx ? dinh_dang_ngay_vn($ngay_gdx) : '') ?>" style="width:150px; min-width:150px;">
            </div>
        </div>

        <div class="khung-con">
            <h3>UBND xã / phường</h3>
            <div class="hang-lua-chon">
                <label class="nhan-checkbox"><input type="radio" name="ubnd_tham_gia" value="tham_gia" data-bat-ubnd="1"> Tham gia</label>
                <label class="nhan-checkbox"><input type="radio" name="ubnd_tham_gia" value="khong_tham_gia" data-bat-ubnd="0"> Không tham gia</label>
            </div>
            <div class="hang-lua-chon phu">
                <label class="nhan-checkbox"><input type="radio" name="ubnd_chuc_danh" value="chu_tich" id="ubnd_chu_tich" disabled> Chủ tịch xã/phường</label>
                <label class="nhan-checkbox"><input type="radio" name="ubnd_chuc_danh" value="pho_chu_tich" id="ubnd_pho_chu_tich" disabled> Phó Chủ tịch xã/phường</label>
            </div>
        </div>

        <div class="khung-con">
            <h3>Thành viên BĐD thành phố đứng điểm</h3>
            <div class="hang-lua-chon">
                <label class="nhan-checkbox"><input type="radio" name="thanh_vien_bdd_tham_gia" value="tham_gia"> Có tham gia</label>
                <label class="nhan-checkbox"><input type="radio" name="thanh_vien_bdd_tham_gia" value="khong_tham_gia"> Không tham gia</label>
            </div>
            <div class="nhom-truong">
                <label for="thanh_vien_bdd_ho_ten">Họ tên thành viên BĐD</label>
                <input type="text" id="thanh_vien_bdd_ho_ten" name="thanh_vien_bdd_ho_ten" disabled>
            </div>
        </div>

        <div class="khung-con">
            <h3>Hội đoàn thể tham gia họp giao ban</h3>
            <?php
            $danh_sach_hoi = array(
                'vai_tro_hpn' => 'Hội Phụ nữ',
                'vai_tro_hnd' => 'Hội Nông dân',
                'vai_tro_hccb' => 'Hội Cựu chiến binh',
                'vai_tro_dtn' => 'Đoàn Thanh niên'
            );
            foreach ($danh_sach_hoi as $ten_truong => $nhan):
            ?>
            <div class="dong-hoi">
                <span class="nhan-hoi"><?= an_toan_html($nhan) ?></span>
                <label class="nhan-checkbox"><input type="radio" name="<?= an_toan_html($ten_truong) ?>" value="chu_tich"> Chủ tịch</label>
                <label class="nhan-checkbox"><input type="radio" name="<?= an_toan_html($ten_truong) ?>" value="pho_chu_tich"> Phó Chủ tịch</label>
                <label class="nhan-checkbox"><input type="radio" name="<?= an_toan_html($ten_truong) ?>" value="uvbtv"> UVBTV</label>                
                <label class="nhan-checkbox"><input type="radio" name="<?= an_toan_html($ten_truong) ?>" value="khong_tham_gia"> Không tham gia</label>
				<label class="nhan-checkbox"><input type="radio" name="<?= an_toan_html($ten_truong) ?>" value="khong_dung_diem"> HĐT không đứng điểm</label>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="khung-con">
            <h3>Cán bộ công an tham gia trực</h3>
            <div class="hang-lua-chon">
                <label class="nhan-checkbox"><input type="radio" name="cong_an_tham_gia" value="tham_gia" data-bat-cong-an="1"> Tham gia</label>
                <label class="nhan-checkbox"><input type="radio" name="cong_an_tham_gia" value="khong_tham_gia" data-bat-cong-an="0"> Không tham gia</label>
            </div>
            <div class="bieu-mau-luoi-2">
                <div class="nhom-truong">
                    <label for="cong_an_ho_ten">Họ tên</label>
                    <input type="text" id="cong_an_ho_ten" name="cong_an_ho_ten" disabled>
                </div>
                <div class="nhom-truong">
                    <label for="cong_an_chuc_vu">Chức vụ</label>
                    <input type="text" id="cong_an_chuc_vu" name="cong_an_chuc_vu" disabled>
                </div>
            </div>
        </div>

        <div class="khung-con">
            <h3>Địa điểm giao dịch</h3>
            <div class="hang-lua-chon">
                <label class="nhan-checkbox"><input type="radio" name="dia_diem_giao_dich" value="hoi_truong_lon"> Hội trường lớn</label>
                <label class="nhan-checkbox"><input type="radio" name="dia_diem_giao_dich" value="hoi_truong_nho"> Hội trường nhỏ</label>
                <label class="nhan-checkbox"><input type="radio" name="dia_diem_giao_dich" value="dia_diem_khac"> Địa điểm khác</label>
            </div>
            <div class="nhom-truong">
                <label for="dia_diem_khac_chi_tiet">Địa điểm khác</label>
                <input type="text" id="dia_diem_khac_chi_tiet" name="dia_diem_khac_chi_tiet" disabled>
            </div>
        </div>

        <div class="khung-con">
            <h3>Số lượng kiểm tra 13TD</h3>
            <p class="thong-tin-nho" id="thong_tin_so_to_tkvv">Số tổ TK&VV của điểm giao dịch xã đã chọn: 0</p>
            <div id="canh_bao_13td" class="canh-bao-inline">Cảnh báo: Có hội đoàn thể nhập số lượng kiểm tra 13TD lớn hơn số tổ TK&VV của điểm giao dịch xã.</div>
            <div class="bieu-mau-luoi-2">
                <div class="nhom-truong">
                    <label for="so_luong_13td_hnd">Hội Nông dân kiểm tra 13TD</label>
                    <input type="number" min="0" id="so_luong_13td_hnd" name="so_luong_13td_hnd" value="0">
                </div>
                <div class="nhom-truong">
                    <label for="so_luong_13td_hpn">Hội Phụ nữ kiểm tra 13TD</label>
                    <input type="number" min="0" id="so_luong_13td_hpn" name="so_luong_13td_hpn" value="0">
                </div>
                <div class="nhom-truong">
                    <label for="so_luong_13td_hccb">Hội CCB kiểm tra 13TD</label>
                    <input type="number" min="0" id="so_luong_13td_hccb" name="so_luong_13td_hccb" value="0">
                </div>
                <div class="nhom-truong">
                    <label for="so_luong_13td_dtn">Đoàn Thanh niên kiểm tra 13TD</label>
                    <input type="number" min="0" id="so_luong_13td_dtn" name="so_luong_13td_dtn" value="0">
                </div>
            </div>
        </div>

        <button type="submit" class="nut-chinh">Lưu dữ liệu</button>
    </form>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const truongThangBaoCao = document.getElementById('thang_bao_cao');
    const truongDiemGdx = document.getElementById('ma_diem_gdx');
    const truongNgayGdx = document.getElementById('ngay_gdx');
    const truongThongTinSoTo = document.getElementById('thong_tin_so_to_tkvv');
    const khungCanhBao13td = document.getElementById('canh_bao_13td');
    const danhSachTruong13td = [
        document.getElementById('so_luong_13td_hnd'),
        document.getElementById('so_luong_13td_hpn'),
        document.getElementById('so_luong_13td_hccb'),
        document.getElementById('so_luong_13td_dtn')
    ];



    function taoNgayMacDinhTheoThang(dayOfMonth, thangBaoCao) {
        let month = new Date().getMonth() + 1;
        let year = new Date().getFullYear();
        const match = String(thangBaoCao || '').match(/^(\d{2})\/(\d{4})$/);
        if (match) {
            month = parseInt(match[1], 10);
            year = parseInt(match[2], 10);
        }
        let day = parseInt(dayOfMonth || '1', 10);
        if (!day || day < 1) {
            day = 1;
        }
        const lastDay = new Date(year, month, 0).getDate();
        if (day > lastDay) {
            day = lastDay;
        }
        return String(day).padStart(2, '0') + '/' + String(month).padStart(2, '0') + '/' + String(year);
    }


    function chuanHoaNgayGdxHienThi() {
        let giaTri = String(truongNgayGdx.value || '').trim().replace(/[^\d]/g, '');
        if (giaTri.length >= 2) {
            giaTri = giaTri.slice(0, 2) + (giaTri.length > 2 ? '/' + giaTri.slice(2) : '');
        }
        if (giaTri.length >= 5) {
            giaTri = giaTri.slice(0, 5) + (giaTri.length > 5 ? '/' + giaTri.slice(5, 9) : '');
        }
        truongNgayGdx.value = giaTri.slice(0, 10);
    }

    function capNhatNgayGiaoDichXa() {
        const tuyChon = truongDiemGdx.options[truongDiemGdx.selectedIndex];
        if (!tuyChon || !tuyChon.value) {
            truongNgayGdx.value = '';
            return;
        }
        truongNgayGdx.value = taoNgayMacDinhTheoThang(tuyChon.getAttribute('data-ngay-gdx') || '1', truongThangBaoCao.value || '');
    }

    function laySoToTkvvDangChon() {
        const tuyChon = truongDiemGdx.options[truongDiemGdx.selectedIndex];
        if (!tuyChon) {
            return 0;
        }
        return parseInt(tuyChon.getAttribute('data-so-to-tkvv') || '0', 10);
    }

    function capNhatThongTinSoToVaCanhBao() {
        const soToTkvv = laySoToTkvvDangChon();
        truongThongTinSoTo.textContent = 'Số tổ TK&VV của điểm giao dịch xã đã chọn: ' + soToTkvv;
        let coCanhBao = false;
        danhSachTruong13td.forEach(function (truongNhap) {
            const giaTri = parseInt(truongNhap.value || '0', 10);
            if (soToTkvv > 0 && giaTri > soToTkvv) {
                coCanhBao = true;
            }
        });
        khungCanhBao13td.style.display = coCanhBao ? 'block' : 'none';
    }

    function capNhatUBND() {
        const nutThamGia = document.querySelector('input[name="ubnd_tham_gia"][value="tham_gia"]');
        const duocBat = nutThamGia && nutThamGia.checked;
        document.getElementById('ubnd_chu_tich').disabled = !duocBat;
        document.getElementById('ubnd_pho_chu_tich').disabled = !duocBat;
        if (!duocBat) {
            document.getElementById('ubnd_chu_tich').checked = false;
            document.getElementById('ubnd_pho_chu_tich').checked = false;
        }
    }

    function capNhatThanhVienBdd() {
        const nutThamGia = document.querySelector('input[name="thanh_vien_bdd_tham_gia"][value="tham_gia"]');
        const truongHoTen = document.getElementById('thanh_vien_bdd_ho_ten');
        const duocBat = nutThamGia && nutThamGia.checked;
        truongHoTen.disabled = !duocBat;
        if (!duocBat) {
            truongHoTen.value = '';
        }
    }

    function capNhatCongAn() {
        const nutThamGia = document.querySelector('input[name="cong_an_tham_gia"][value="tham_gia"]');
        const duocBat = nutThamGia && nutThamGia.checked;
        document.getElementById('cong_an_ho_ten').disabled = !duocBat;
        document.getElementById('cong_an_chuc_vu').disabled = !duocBat;
        if (!duocBat) {
            document.getElementById('cong_an_ho_ten').value = '';
            document.getElementById('cong_an_chuc_vu').value = '';
        }
    }

    function capNhatDiaDiemKhac() {
        const nutDiaDiemKhac = document.querySelector('input[name="dia_diem_giao_dich"][value="dia_diem_khac"]');
        const truongDiaDiemKhac = document.getElementById('dia_diem_khac_chi_tiet');
        const duocBat = nutDiaDiemKhac && nutDiaDiemKhac.checked;
        truongDiaDiemKhac.disabled = !duocBat;
        if (!duocBat) {
            truongDiaDiemKhac.value = '';
        }
    }

    document.querySelectorAll('input[name="ubnd_tham_gia"]').forEach(function (nut) {
        nut.addEventListener('change', capNhatUBND);
    });
    document.querySelectorAll('input[name="thanh_vien_bdd_tham_gia"]').forEach(function (nut) {
        nut.addEventListener('change', capNhatThanhVienBdd);
    });
    document.querySelectorAll('input[name="cong_an_tham_gia"]').forEach(function (nut) {
        nut.addEventListener('change', capNhatCongAn);
    });
    document.querySelectorAll('input[name="dia_diem_giao_dich"]').forEach(function (nut) {
        nut.addEventListener('change', capNhatDiaDiemKhac);
    });
    danhSachTruong13td.forEach(function (truongNhap) {
        truongNhap.addEventListener('input', capNhatThongTinSoToVaCanhBao);
    });
    truongDiemGdx.addEventListener('change', function () {
        capNhatNgayGiaoDichXa();
        capNhatThongTinSoToVaCanhBao();
    });
    truongThangBaoCao.addEventListener('change', function () {
        capNhatNgayGiaoDichXa();
        if (truongThangBaoCao.value) {
            window.location = 'nhap_giao_ban.php?thang_bao_cao=' + encodeURIComponent(truongThangBaoCao.value);
        }
    });
    truongNgayGdx.addEventListener('input', chuanHoaNgayGdxHienThi);
    truongNgayGdx.addEventListener('blur', chuanHoaNgayGdxHienThi);

    capNhatUBND();
    capNhatThanhVienBdd();
    capNhatCongAn();
    capNhatDiaDiemKhac();
    capNhatNgayGiaoDichXa();
    chuanHoaNgayGdxHienThi();
    capNhatThongTinSoToVaCanhBao();
});
</script>
<?php
hien_thi_cuoi_trang();
?>
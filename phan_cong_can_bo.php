<?php
require_once __DIR__ . '/ham_dung_chung.php';
require_once __DIR__ . '/ho_tro_tong_hop_xuat.php';

bat_buoc_dang_nhap();
kiem_tra_quyen(array('cap_2', 'cap_3'), true);

function pc_nguoi_dung_trong_pham_vi($thong_tin_nguoi_dung, $dong) {
    if (la_quan_tri_cao_nhat($thong_tin_nguoi_dung)) {
        return true;
    }
    $cap_do = chuan_hoa_cap_do_nguoi_dung(isset($thong_tin_nguoi_dung['cap_do']) ? $thong_tin_nguoi_dung['cap_do'] : '');
    if ($cap_do === 'cap_3') {
        return true;
    }
    $ma_pgd = trim((string)(isset($thong_tin_nguoi_dung['ma_pgd']) ? $thong_tin_nguoi_dung['ma_pgd'] : ''));
    return $ma_pgd !== '' && trim((string)(isset($dong['ma_pgd']) ? $dong['ma_pgd'] : '')) === $ma_pgd;
}

function pc_tao_url_phan_cong($tham_so = array()) {
    $tham_so_hop_le = array();
    foreach ((array)$tham_so as $ten => $gia_tri) {
        if ($gia_tri === null || $gia_tri === '') {
            continue;
        }
        $tham_so_hop_le[$ten] = $gia_tri;
    }
    $chuoi = http_build_query($tham_so_hop_le);
    return 'phan_cong_can_bo.php' . ($chuoi !== '' ? '?' . $chuoi : '');
}

function pc_du_lieu_xuat_xlsx($danh_sach_phan_cong) {
    $du_lieu = array();
    foreach ($danh_sach_phan_cong as $phan_cong) {
        $du_lieu[] = array(
            array('value' => (int)$phan_cong['id'], 'type' => 'n'),
            array('value' => trim((string)$phan_cong['ho_ten_nguoi_dung']), 'type' => 's'),
            array('value' => trim((string)$phan_cong['ma_pgd']), 'type' => 's'),
            array('value' => trim((string)$phan_cong['ten_pgd']), 'type' => 's'),
            array('value' => trim((string)(isset($phan_cong['ma_xa']) ? $phan_cong['ma_xa'] : '')), 'type' => 's'),
            array('value' => trim((string)$phan_cong['xa_phuong']), 'type' => 's'),
            array('value' => trim((string)$phan_cong['ma_diem_gdx']), 'type' => 's'),
            array('value' => trim((string)$phan_cong['ten_diem_gdx']), 'type' => 's'),
            array('value' => dinh_dang_ngay_vn($phan_cong['ngay_hieu_luc_tu']), 'type' => 's'),
            array('value' => dinh_dang_ngay_vn($phan_cong['ngay_hieu_luc_den']), 'type' => 's'),
            array('value' => ((int)$phan_cong['trang_thai'] === 1 ? 'Đang hiệu lực' : 'Ngừng hiệu lực'), 'type' => 's')
        );
    }
    return $du_lieu;
}

function pc_xuat_excel($danh_sach_phan_cong, $ma_pgd_loc = '') {
    $duong_dan_mau = __DIR__ . '/mau_bieu/phan_cong_can_bo.xlsx';
    if (!file_exists($duong_dan_mau)) {
        header('Content-Type: text/plain; charset=UTF-8');
        echo 'Không tìm thấy file mẫu Excel: ' . basename($duong_dan_mau);
        exit;
    }

    $thu_muc_tam = tao_thu_muc_tam_xuat_bao_cao();
    $ten_co_ban = 'phan_cong_can_bo_diem_gdx';
    if ($ma_pgd_loc !== '') {
        $ten_co_ban .= '_' . ten_file_an_toan($ma_pgd_loc);
    }
    $ten_co_ban .= '_' . date('Ymd_His');
    $duong_dan_xlsx = $thu_muc_tam . DIRECTORY_SEPARATOR . $ten_co_ban . '.xlsx';
    list($thanh_cong, $ket_qua) = tao_xlsx_tu_mau($duong_dan_mau, $duong_dan_xlsx, pc_du_lieu_xuat_xlsx($danh_sach_phan_cong));
    if (!$thanh_cong) {
        header('Content-Type: text/plain; charset=UTF-8');
        echo $ket_qua;
        exit;
    }
    xuat_file_nhi_phan($duong_dan_xlsx, $ten_co_ban . '.xlsx', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
}

$thong_tin_nguoi_dung = lay_nguoi_dung_dang_nhap();
$cap_do_hien_tai = chuan_hoa_cap_do_nguoi_dung(isset($thong_tin_nguoi_dung['cap_do']) ? $thong_tin_nguoi_dung['cap_do'] : '');
$ma_pgd_hien_tai = trim((string)(isset($thong_tin_nguoi_dung['ma_pgd']) ? $thong_tin_nguoi_dung['ma_pgd'] : ''));

$ket_noi = ket_noi_csdl();
$id_sua = isset($_GET['id_sua']) ? (int)$_GET['id_sua'] : 0;
$du_lieu_sua = array(
    'id' => 0,
    'id_nguoi_dung' => 0,
    'ma_diem_gdx' => '',
    'ngay_hieu_luc_tu' => date('Y-m-d'),
    'ngay_hieu_luc_den' => '',
    'trang_thai' => 1
);

if (isset($_GET['id_xoa'])) {
    $id_xoa = (int)$_GET['id_xoa'];
    $ket_qua_tim_xoa = mysqli_query($ket_noi, "SELECT * FROM phan_cong_can_bo WHERE id = $id_xoa LIMIT 1");
    $ban_ghi_xoa = $ket_qua_tim_xoa ? mysqli_fetch_assoc($ket_qua_tim_xoa) : null;
    if (!$ban_ghi_xoa || !pc_nguoi_dung_trong_pham_vi($thong_tin_nguoi_dung, $ban_ghi_xoa)) {
        dat_thong_bao('loi', 'Bạn không có quyền xóa bản phân công này.');
    } else {
        mysqli_query($ket_noi, "DELETE FROM phan_cong_can_bo WHERE id = $id_xoa LIMIT 1");
        ghi_nhat_ky('xoa', 'phan_cong_can_bo', $id_xoa, 'Xóa phân công cán bộ phụ trách điểm giao dịch');
        dat_thong_bao('thanh_cong', 'Đã xóa phân công cán bộ.');
    }
    mysqli_close($ket_noi);
    header('Location: ' . pc_tao_url_phan_cong());
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hanh_dong_luu_phan_cong'])) {
    $id_ban_ghi = (int)(isset($_POST['id_ban_ghi']) ? $_POST['id_ban_ghi'] : 0);
    $id_nguoi_dung = (int)(isset($_POST['id_nguoi_dung']) ? $_POST['id_nguoi_dung'] : 0);
    $ma_diem_gdx = trim(isset($_POST['ma_diem_gdx']) ? $_POST['ma_diem_gdx'] : '');
    $ngay_hieu_luc_tu = trim(isset($_POST['ngay_hieu_luc_tu']) ? $_POST['ngay_hieu_luc_tu'] : '');
    $ngay_hieu_luc_den = trim(isset($_POST['ngay_hieu_luc_den']) ? $_POST['ngay_hieu_luc_den'] : '');
    $trang_thai = isset($_POST['trang_thai']) ? (int)$_POST['trang_thai'] : 1;
    if ($id_ban_ghi > 0) {
        $ket_qua_ban_ghi = mysqli_query($ket_noi, "SELECT * FROM phan_cong_can_bo WHERE id = $id_ban_ghi LIMIT 1");
        $ban_ghi_hien_tai = $ket_qua_ban_ghi ? mysqli_fetch_assoc($ket_qua_ban_ghi) : null;
        if (!$ban_ghi_hien_tai || !pc_nguoi_dung_trong_pham_vi($thong_tin_nguoi_dung, $ban_ghi_hien_tai)) {
            dat_thong_bao('loi', 'Bạn không có quyền cập nhật bản phân công này.');
            mysqli_close($ket_noi);
            header('Location: ' . pc_tao_url_phan_cong());
            exit;
        }
    }

    if ($id_nguoi_dung <= 0 || $ma_diem_gdx === '' || $ngay_hieu_luc_tu === '') {
        dat_thong_bao('loi', 'Vui lòng chọn cán bộ, điểm giao dịch và ngày hiệu lực từ.');
    } else {
        $sql_tim_nguoi_dung = "SELECT id, ho_ten, ma_pgd, ten_pgd FROM nguoi_dung WHERE id = $id_nguoi_dung AND LOWER(TRIM(cap_do)) = 'cap_1' AND trang_thai = 1";
        if ($cap_do_hien_tai === 'cap_2' && $ma_pgd_hien_tai !== '') {
            $sql_tim_nguoi_dung .= " AND ma_pgd = '" . mysqli_real_escape_string($ket_noi, $ma_pgd_hien_tai) . "'";
        }
        $sql_tim_nguoi_dung .= ' LIMIT 1';
        $ket_qua_nguoi_dung = mysqli_query($ket_noi, $sql_tim_nguoi_dung);
        $nguoi_dung = $ket_qua_nguoi_dung ? mysqli_fetch_assoc($ket_qua_nguoi_dung) : null;

        $ma_diem_gdx_an_toan = mysqli_real_escape_string($ket_noi, $ma_diem_gdx);
        $sql_tim_diem = "SELECT * FROM diem_gdx WHERE ma_diem_gdx = '$ma_diem_gdx_an_toan'";
        if ($cap_do_hien_tai === 'cap_2' && $ma_pgd_hien_tai !== '') {
            $sql_tim_diem .= " AND ma_pgd = '" . mysqli_real_escape_string($ket_noi, $ma_pgd_hien_tai) . "'";
        }
        $sql_tim_diem .= ' LIMIT 1';
        $ket_qua_diem = mysqli_query($ket_noi, $sql_tim_diem);
        $diem_gdx = $ket_qua_diem ? mysqli_fetch_assoc($ket_qua_diem) : null;

        if (!$nguoi_dung || !$diem_gdx) {
            dat_thong_bao('loi', 'Không tìm thấy người dùng hoặc điểm giao dịch trong phạm vi được phép.');
        } elseif (trim($nguoi_dung['ma_pgd']) === '' || trim($nguoi_dung['ma_pgd']) !== trim($diem_gdx['ma_pgd'])) {
            dat_thong_bao('loi', 'Điểm giao dịch được chọn không thuộc POS của cán bộ.');
        } else {
            $sql_kiem_tra_trung = "SELECT id FROM phan_cong_can_bo
                                  WHERE ma_diem_gdx = '$ma_diem_gdx_an_toan'
                                    AND trang_thai = 1
                                    AND (ngay_hieu_luc_den IS NULL OR ngay_hieu_luc_den = '' OR ngay_hieu_luc_den >= CURDATE())";
            if ($id_ban_ghi > 0) {
                $sql_kiem_tra_trung .= " AND id <> $id_ban_ghi";
            }
            $sql_kiem_tra_trung .= ' LIMIT 1';
            $ket_qua_kiem_tra_trung = mysqli_query($ket_noi, $sql_kiem_tra_trung);
            $phan_cong_trung = $ket_qua_kiem_tra_trung ? mysqli_fetch_assoc($ket_qua_kiem_tra_trung) : null;

            if ($phan_cong_trung) {
                dat_thong_bao('loi', 'Điểm giao dịch xã này đã được phân công cho cán bộ khác và không còn hiển thị trong danh sách chọn.');
            } else {
                $ho_ten_nguoi_dung = mysqli_real_escape_string($ket_noi, $nguoi_dung['ho_ten']);
                $ma_pgd = mysqli_real_escape_string($ket_noi, $diem_gdx['ma_pgd']);
                $ten_pgd = mysqli_real_escape_string($ket_noi, $diem_gdx['ten_pgd']);
                $ma_xa = mysqli_real_escape_string($ket_noi, $diem_gdx['ma_xa']);
                $ten_diem_gdx = mysqli_real_escape_string($ket_noi, $diem_gdx['ten_diem_gdx']);
                $xa_phuong = mysqli_real_escape_string($ket_noi, $diem_gdx['xa_phuong']);
                $ngay_hieu_luc_tu_sql = mysqli_real_escape_string($ket_noi, $ngay_hieu_luc_tu);
                $ngay_hieu_luc_den_sql = $ngay_hieu_luc_den !== '' ? "'" . mysqli_real_escape_string($ket_noi, $ngay_hieu_luc_den) . "'" : 'NULL';

                if ($id_ban_ghi > 0) {
                    $sql = "UPDATE phan_cong_can_bo
                            SET id_nguoi_dung = " . (int)$nguoi_dung['id'] . ",
                                ho_ten_nguoi_dung = '$ho_ten_nguoi_dung',
                                ma_pgd = '$ma_pgd',
                                ten_pgd = '$ten_pgd',
                                ma_xa = '$ma_xa',
                                ma_diem_gdx = '$ma_diem_gdx_an_toan',
                                ten_diem_gdx = '$ten_diem_gdx',
                                xa_phuong = '$xa_phuong',
                                ngay_hieu_luc_tu = '$ngay_hieu_luc_tu_sql',
                                ngay_hieu_luc_den = $ngay_hieu_luc_den_sql,
                                trang_thai = $trang_thai,
                                ngay_cap_nhat = NOW()
                            WHERE id = $id_ban_ghi";
                    mysqli_query($ket_noi, $sql);
                    ghi_nhat_ky('cap_nhat', 'phan_cong_can_bo', $id_ban_ghi, 'Cập nhật phân công cán bộ phụ trách điểm giao dịch');
                    dat_thong_bao('thanh_cong', 'Đã cập nhật phân công cán bộ.');
                } else {
                    $sql = "INSERT INTO phan_cong_can_bo(id_nguoi_dung, ho_ten_nguoi_dung, ma_pgd, ten_pgd, ma_xa, ma_diem_gdx, ten_diem_gdx, xa_phuong, ngay_hieu_luc_tu, ngay_hieu_luc_den, trang_thai, ngay_tao, ngay_cap_nhat)
                            VALUES(" . (int)$nguoi_dung['id'] . ", '$ho_ten_nguoi_dung', '$ma_pgd', '$ten_pgd', '$ma_xa', '$ma_diem_gdx_an_toan', '$ten_diem_gdx', '$xa_phuong', '$ngay_hieu_luc_tu_sql', $ngay_hieu_luc_den_sql, $trang_thai, NOW(), NOW())";
                    mysqli_query($ket_noi, $sql);
                    $id_moi = mysqli_insert_id($ket_noi);
                    ghi_nhat_ky('them_moi', 'phan_cong_can_bo', $id_moi, 'Phân công cán bộ phụ trách điểm giao dịch');
                    dat_thong_bao('thanh_cong', 'Đã lưu phân công cán bộ.');
                }
            }
        }
    }
    mysqli_close($ket_noi);
    header('Location: ' . pc_tao_url_phan_cong());
    exit;
}

if ($id_sua > 0) {
    $ket_qua_sua = mysqli_query($ket_noi, "SELECT * FROM phan_cong_can_bo WHERE id = $id_sua LIMIT 1");
    $dong_sua = $ket_qua_sua ? mysqli_fetch_assoc($ket_qua_sua) : null;
    if ($dong_sua && pc_nguoi_dung_trong_pham_vi($thong_tin_nguoi_dung, $dong_sua)) {
        $du_lieu_sua = $dong_sua;
    } else {
        $id_sua = 0;
    }
}

$danh_sach_can_bo = array();
$sql_can_bo = "SELECT id, ho_ten, ten_dang_nhap, ma_pgd, ten_pgd FROM nguoi_dung WHERE LOWER(TRIM(cap_do)) = 'cap_1' AND trang_thai = 1";
if ($cap_do_hien_tai === 'cap_2' && $ma_pgd_hien_tai !== '') {
    $sql_can_bo .= " AND ma_pgd = '" . mysqli_real_escape_string($ket_noi, $ma_pgd_hien_tai) . "'";
}
$sql_can_bo .= ' ORDER BY ho_ten ASC';
$ket_qua_can_bo = mysqli_query($ket_noi, $sql_can_bo);
if ($ket_qua_can_bo) {
    while ($dong = mysqli_fetch_assoc($ket_qua_can_bo)) {
        $danh_sach_can_bo[] = $dong;
    }
}

$danh_sach_ma_diem_da_phan_cong = array();
$sql_diem_da_phan_cong = "SELECT DISTINCT ma_diem_gdx FROM phan_cong_can_bo WHERE trang_thai = 1 AND (ngay_hieu_luc_den IS NULL OR ngay_hieu_luc_den = '' OR ngay_hieu_luc_den >= CURDATE())";
if ($id_sua > 0 && trim((string)$du_lieu_sua['ma_diem_gdx']) !== '') {
    $sql_diem_da_phan_cong .= " AND ma_diem_gdx <> '" . mysqli_real_escape_string($ket_noi, $du_lieu_sua['ma_diem_gdx']) . "'";
}
$ket_qua_diem_da_phan_cong = mysqli_query($ket_noi, $sql_diem_da_phan_cong);
if ($ket_qua_diem_da_phan_cong) {
    while ($dong = mysqli_fetch_assoc($ket_qua_diem_da_phan_cong)) {
        $danh_sach_ma_diem_da_phan_cong[] = trim($dong['ma_diem_gdx']);
    }
}

$danh_sach_diem = array();
$sql_diem = "SELECT ma_diem_gdx, ten_diem_gdx, ma_pgd, ten_pgd, ma_xa, xa_phuong FROM diem_gdx WHERE trang_thai = 1";
if ($cap_do_hien_tai === 'cap_2' && $ma_pgd_hien_tai !== '') {
    $sql_diem .= " AND ma_pgd = '" . mysqli_real_escape_string($ket_noi, $ma_pgd_hien_tai) . "'";
}
$sql_diem .= ' ORDER BY ten_diem_gdx ASC';
$ket_qua_diem = mysqli_query($ket_noi, $sql_diem);
if ($ket_qua_diem) {
    while ($dong = mysqli_fetch_assoc($ket_qua_diem)) {
        if (!in_array(trim($dong['ma_diem_gdx']), $danh_sach_ma_diem_da_phan_cong, true)) {
            $danh_sach_diem[] = $dong;
        }
    }
}

$danh_sach_phan_cong = array();
$sql_phan_cong = 'SELECT * FROM phan_cong_can_bo WHERE 1=1';
if ($cap_do_hien_tai === 'cap_2' && $ma_pgd_hien_tai !== '') {
    $sql_phan_cong .= " AND ma_pgd = '" . mysqli_real_escape_string($ket_noi, $ma_pgd_hien_tai) . "'";
}
$sql_phan_cong .= ' ORDER BY id DESC';
$ket_qua_phan_cong = mysqli_query($ket_noi, $sql_phan_cong);
if ($ket_qua_phan_cong) {
    while ($dong = mysqli_fetch_assoc($ket_qua_phan_cong)) {
        $danh_sach_phan_cong[] = $dong;
    }
}

if (isset($_GET['xuat']) && $_GET['xuat'] === 'excel') {
    pc_xuat_excel($danh_sach_phan_cong, $cap_do_hien_tai === 'cap_2' ? $ma_pgd_hien_tai : '');
}

mysqli_close($ket_noi);

$url_xuat_excel = pc_tao_url_phan_cong(array('xuat' => 'excel'));
$url_lam_moi = pc_tao_url_phan_cong();

hien_thi_dau_trang('Phân công CB phụ trách ĐGDX - BÁO CÁO GDX');
?>
<section class="khung-bieu-mau">
    <div class="tieu-de-khoi">
        <h2>Phân công CB phụ trách ĐGDX</h2>
        <p><?= $cap_do_hien_tai === 'cap_2' ? 'Người dùng cấp 2 phân công cán bộ phụ trách điểm GDX trong đơn vị mình.' : 'Người dùng cấp 3 phân công cán bộ phụ trách điểm GDX trong toàn chi nhánh.' ?></p>
    </div>

    <form method="post" class="bieu-mau-luoi-2">
        <input type="hidden" name="hanh_dong_luu_phan_cong" value="1">
        <input type="hidden" name="id_ban_ghi" value="<?= (int)$du_lieu_sua['id'] ?>">


        <div class="nhom-truong">
            <label for="id_nguoi_dung">Cán bộ cấp 1</label>
            <select id="id_nguoi_dung" name="id_nguoi_dung" required>
                <option value="">-- Chọn cán bộ --</option>
                <?php foreach ($danh_sach_can_bo as $can_bo): ?>
                    <option value="<?= (int)$can_bo['id'] ?>" data-ma-pos="<?= an_toan_html($can_bo['ma_pgd']) ?>" <?= (int)$du_lieu_sua['id_nguoi_dung'] === (int)$can_bo['id'] ? 'selected' : '' ?>>
                        <?= an_toan_html($can_bo['ho_ten'] . ' - ' . $can_bo['ten_dang_nhap'] . ' - ' . $can_bo['ma_pgd']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="nhom-truong">
            <label for="ma_diem_gdx">Điểm giao dịch xã</label>
            <select id="ma_diem_gdx" name="ma_diem_gdx" required>
                <option value="">-- Chọn điểm GDX --</option>
                <?php foreach ($danh_sach_diem as $diem_gdx): ?>
                    <option value="<?= an_toan_html($diem_gdx['ma_diem_gdx']) ?>" data-ma-pos="<?= an_toan_html($diem_gdx['ma_pgd']) ?>" data-ma-xa="<?= an_toan_html($diem_gdx['ma_xa']) ?>" <?= $du_lieu_sua['ma_diem_gdx'] === $diem_gdx['ma_diem_gdx'] ? 'selected' : '' ?>>
                        <?= an_toan_html($diem_gdx['ten_diem_gdx'] . ' - ' . $diem_gdx['ma_diem_gdx'] . ' - ' . $diem_gdx['ma_pgd'] . ' - ' . $diem_gdx['ma_xa'] . ' - ' . $diem_gdx['xa_phuong']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="nhom-truong">
            <label for="ngay_hieu_luc_tu">Ngày hiệu lực từ</label>
            <input type="date" id="ngay_hieu_luc_tu" name="ngay_hieu_luc_tu" value="<?= an_toan_html($du_lieu_sua['ngay_hieu_luc_tu']) ?>" required>
        </div>

        <div class="nhom-truong">
            <label for="ngay_hieu_luc_den">Ngày hiệu lực đến</label>
            <input type="date" id="ngay_hieu_luc_den" name="ngay_hieu_luc_den" value="<?= an_toan_html($du_lieu_sua['ngay_hieu_luc_den']) ?>">
        </div>

        <div class="nhom-truong">
            <label for="trang_thai">Trạng thái</label>
            <select id="trang_thai" name="trang_thai">
                <option value="1" <?= (int)$du_lieu_sua['trang_thai'] === 1 ? 'selected' : '' ?>>Đang hiệu lực</option>
                <option value="0" <?= (int)$du_lieu_sua['trang_thai'] === 0 ? 'selected' : '' ?>>Ngừng hiệu lực</option>
            </select>
        </div>

        <div class="nhom-truong rong-2-cot">
            <div class="nhom-nut-inline">
                <button type="submit" class="nut-chinh"><?= (int)$du_lieu_sua['id'] > 0 ? 'Cập nhật phân công' : 'Lưu phân công' ?></button>
                <?php if ((int)$du_lieu_sua['id'] > 0): ?>
                    <a href="<?= an_toan_html($url_lam_moi) ?>" class="nut-phu">Tạo mới</a>
                <?php endif; ?>
                <a href="<?= an_toan_html($url_xuat_excel) ?>" class="nut-phu">Xuất Excel</a>
            </div>
        </div>
    </form>
</section>

<section class="khung-bang">
    <div class="tieu-de-khoi">
        <h2>Danh sách phân công cán bộ</h2>
    </div>
    <div class="khung-bang-cuon">
        <table class="bang-du-lieu">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Cán bộ</th>
                    <th>Mã POS</th>
                    <th>Tên POS</th>
                    <th>Mã xã</th>
                    <th>Xã / Phường</th>
                    <th>Mã điểm GDX</th>
                    <th>Tên điểm GDX</th>
                    <th>Từ ngày</th>
                    <th>Đến ngày</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($danh_sach_phan_cong as $phan_cong): ?>
                <tr>
                    <td><?= (int)$phan_cong['id'] ?></td>
                    <td><?= an_toan_html($phan_cong['ho_ten_nguoi_dung']) ?></td>
                    <td><?= an_toan_html($phan_cong['ma_pgd']) ?></td>
                    <td><?= an_toan_html($phan_cong['ten_pgd']) ?></td>
                    <td><?= an_toan_html(isset($phan_cong['ma_xa']) ? $phan_cong['ma_xa'] : '') ?></td>
                    <td><?= an_toan_html($phan_cong['xa_phuong']) ?></td>
                    <td><?= an_toan_html($phan_cong['ma_diem_gdx']) ?></td>
                    <td><?= an_toan_html($phan_cong['ten_diem_gdx']) ?></td>
                    <td><?= an_toan_html(dinh_dang_ngay_vn($phan_cong['ngay_hieu_luc_tu'])) ?></td>
                    <td><?= an_toan_html(dinh_dang_ngay_vn($phan_cong['ngay_hieu_luc_den'])) ?></td>
                    <td><?= (int)$phan_cong['trang_thai'] === 1 ? 'Đang hiệu lực' : 'Ngừng hiệu lực' ?></td>
                    <td>
                        <div class="nhom-nut-inline">
                            <a class="nut-nho" href="<?= an_toan_html(pc_tao_url_phan_cong(array('id_sua' => (int)$phan_cong['id']))) ?>">Sửa</a>
                            <a class="nut-nho nut-xoa" href="<?= an_toan_html(pc_tao_url_phan_cong(array('id_xoa' => (int)$phan_cong['id']))) ?>" onclick="return confirm('Bạn có chắc chắn muốn xóa bản phân công này không?');">Xóa</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($danh_sach_phan_cong)): ?>
                <tr>
                    <td colspan="12" class="can-giua">Chưa có dữ liệu phân công cán bộ.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const truongCanBo = document.getElementById('id_nguoi_dung');
    const truongDiem = document.getElementById('ma_diem_gdx');
    const danhSachDiemGoc = Array.from(truongDiem.querySelectorAll('option'));

    function ganLaiGiaTri(selectEl, giaTri) {
        if (!giaTri) {
            selectEl.value = '';
            return;
        }
        const tonTai = Array.from(selectEl.options).some(function (opt) {
            return opt.value === giaTri;
        });
        selectEl.value = tonTai ? giaTri : '';
    }

    function locDiemTheoCanBo() {
        const tuyChonCanBo = truongCanBo.options[truongCanBo.selectedIndex];
        const maPosCanBo = tuyChonCanBo ? (tuyChonCanBo.getAttribute('data-ma-pos') || '') : '';
        const giaTriDangChon = truongDiem.value;
        truongDiem.innerHTML = '';
        danhSachDiemGoc.forEach(function (tuyChonGoc, viTri) {
            const banSao = tuyChonGoc.cloneNode(true);
            if (viTri === 0) {
                truongDiem.appendChild(banSao);
                return;
            }
            const maPosDiem = banSao.getAttribute('data-ma-pos') || '';
            if (maPosCanBo !== '' && maPosDiem === maPosCanBo) {
                truongDiem.appendChild(banSao);
            }
        });
        ganLaiGiaTri(truongDiem, giaTriDangChon);
    }

    truongCanBo.addEventListener('change', locDiemTheoCanBo);
    locDiemTheoCanBo();
});
</script>
<?php
hien_thi_cuoi_trang();
?>

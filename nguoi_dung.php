<?php
require_once __DIR__ . '/ham_dung_chung.php';
bat_buoc_dang_nhap();
kiem_tra_quyen(array(), true);

$ket_noi = ket_noi_csdl();
$danh_sach_pos = lay_danh_sach_pos();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hanh_dong_luu_nguoi_dung'])) {
    $id_ban_ghi = (int)(isset($_POST['id_ban_ghi']) ? $_POST['id_ban_ghi'] : 0);
    $ten_dang_nhap = trim(isset($_POST['ten_dang_nhap']) ? $_POST['ten_dang_nhap'] : '');
    $ho_ten = trim(isset($_POST['ho_ten']) ? $_POST['ho_ten'] : '');
    $cap_do = trim(isset($_POST['cap_do']) ? $_POST['cap_do'] : '');
    $ma_pgd = trim(isset($_POST['ma_pgd']) ? $_POST['ma_pgd'] : '');
    $ten_pgd = '';
    $trang_thai = isset($_POST['trang_thai']) ? (int)$_POST['trang_thai'] : 1;
    $mat_khau = isset($_POST['mat_khau']) ? $_POST['mat_khau'] : '';
    $dat_lai_mat_khau = isset($_POST['dat_lai_mat_khau']) ? 1 : 0;

    if ($ten_dang_nhap === '' || $ho_ten === '' || $cap_do === '') {
        dat_thong_bao('loi', 'Vui lòng nhập đầy đủ tên đăng nhập, họ tên và cấp tài khoản.');
    } else {
        if ($ma_pgd !== '') {
            $ma_pgd_tim = mysqli_real_escape_string($ket_noi, $ma_pgd);
            $ket_qua_pos = mysqli_query($ket_noi, "SELECT ma_pos, ten_pos FROM danh_muc_pos WHERE ma_pos = '$ma_pgd_tim' AND trang_thai = 1 LIMIT 1");
            $thong_tin_pos = $ket_qua_pos ? mysqli_fetch_assoc($ket_qua_pos) : null;
            if (!$thong_tin_pos) {
                dat_thong_bao('loi', 'Mã POS chọn cho người dùng không hợp lệ.');
                header('Location: nguoi_dung.php');
                exit;
            }
            $ten_pgd = $thong_tin_pos['ten_pos'];
        }

        $ten_dang_nhap_an_toan = mysqli_real_escape_string($ket_noi, $ten_dang_nhap);
        $ho_ten_an_toan = mysqli_real_escape_string($ket_noi, $ho_ten);
        $cap_do_an_toan = mysqli_real_escape_string($ket_noi, $cap_do);
        $ma_pgd_an_toan = mysqli_real_escape_string($ket_noi, $ma_pgd);
        $ten_pgd_an_toan = mysqli_real_escape_string($ket_noi, $ten_pgd);

        if ($id_ban_ghi > 0) {
            $sql = "UPDATE nguoi_dung
                    SET ten_dang_nhap = '$ten_dang_nhap_an_toan',
                        ho_ten = '$ho_ten_an_toan',
                        cap_do = '$cap_do_an_toan',
                        ma_pgd = '$ma_pgd_an_toan',
                        ten_pgd = '$ten_pgd_an_toan',
                        trang_thai = $trang_thai,
                        ngay_cap_nhat = NOW()";
            if ($dat_lai_mat_khau === 1) {
                $mat_khau_duoc_dat = $mat_khau !== '' ? $mat_khau : '123456';
                $mat_khau_ma_hoa = mysqli_real_escape_string($ket_noi, password_hash($mat_khau_duoc_dat, PASSWORD_DEFAULT));
                $sql .= ", mat_khau_ma_hoa = '$mat_khau_ma_hoa'";
            }
            $sql .= " WHERE id = $id_ban_ghi";
            mysqli_query($ket_noi, $sql);
            ghi_nhat_ky('cap_nhat', 'nguoi_dung', $id_ban_ghi, 'Cập nhật người dùng');
            dat_thong_bao('thanh_cong', 'Đã cập nhật người dùng.');
        } else {
            if ($mat_khau === '') {
                $mat_khau = '123456';
            }
            $mat_khau_ma_hoa = mysqli_real_escape_string($ket_noi, password_hash($mat_khau, PASSWORD_DEFAULT));
            $sql = "INSERT INTO nguoi_dung(ten_dang_nhap, mat_khau_ma_hoa, ho_ten, cap_do, ma_pgd, ten_pgd, trang_thai, ngay_tao, ngay_cap_nhat)
                    VALUES('$ten_dang_nhap_an_toan', '$mat_khau_ma_hoa', '$ho_ten_an_toan', '$cap_do_an_toan', '$ma_pgd_an_toan', '$ten_pgd_an_toan', $trang_thai, NOW(), NOW())";
            mysqli_query($ket_noi, $sql);
            $id_moi = mysqli_insert_id($ket_noi);
            ghi_nhat_ky('them_moi', 'nguoi_dung', $id_moi, 'Thêm người dùng');
            dat_thong_bao('thanh_cong', 'Đã thêm người dùng mới.');
        }
    }
    header('Location: nguoi_dung.php');
    exit;
}

$id_sua = isset($_GET['id_sua']) ? (int)$_GET['id_sua'] : 0;
$du_lieu_sua = array(
    'id' => 0,
    'ten_dang_nhap' => '',
    'ho_ten' => '',
    'cap_do' => 'cap_1',
    'ma_pgd' => '',
    'ten_pgd' => '',
    'trang_thai' => 1
);

if ($id_sua > 0) {
    $ket_qua_sua = mysqli_query($ket_noi, "SELECT * FROM nguoi_dung WHERE id = $id_sua LIMIT 1");
    $du_lieu_sua = $ket_qua_sua ? mysqli_fetch_assoc($ket_qua_sua) : $du_lieu_sua;
}

$danh_sach_nguoi_dung = array();
$ket_qua_danh_sach = mysqli_query($ket_noi, "SELECT * FROM nguoi_dung ORDER BY id DESC");
if ($ket_qua_danh_sach) {
    while ($dong = mysqli_fetch_assoc($ket_qua_danh_sach)) {
        $danh_sach_nguoi_dung[] = $dong;
    }
}
mysqli_close($ket_noi);

hien_thi_dau_trang('Danh mục User - BÁO CÁO HOẠT ĐỘNG GDX');
?>
<section class="khung-bieu-mau">
    <div class="tieu-de-khoi">
        <h2>Danh mục User</h2>
        <p>Tạo mới, cập nhật, khóa tài khoản và phân cấp sử dụng chương trình.</p>
    </div>

    <form method="post" class="bieu-mau-luoi-2">
        <input type="hidden" name="hanh_dong_luu_nguoi_dung" value="1">
        <input type="hidden" name="id_ban_ghi" value="<?= (int)$du_lieu_sua['id'] ?>">

        <div class="nhom-truong">
            <label for="ten_dang_nhap">Tên đăng nhập</label>
            <input type="text" id="ten_dang_nhap" name="ten_dang_nhap" required value="<?= an_toan_html($du_lieu_sua['ten_dang_nhap']) ?>">
        </div>

        <div class="nhom-truong">
            <label for="ho_ten">Họ tên</label>
            <input type="text" id="ho_ten" name="ho_ten" required value="<?= an_toan_html($du_lieu_sua['ho_ten']) ?>">
        </div>

        <div class="nhom-truong">
            <label for="cap_do">Cấp tài khoản</label>
            <select id="cap_do" name="cap_do" required>
                <?php foreach (array('cap_1' => 'Cấp 1', 'cap_2' => 'Cấp 2', 'cap_3' => 'Cấp 3', 'admin' => 'Admin', 'supermod' => 'Supermod') as $gia_tri => $nhan): ?>
                    <option value="<?= an_toan_html($gia_tri) ?>" <?= $du_lieu_sua['cap_do'] === $gia_tri ? 'selected' : '' ?>><?= an_toan_html($nhan) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="nhom-truong">
            <label for="trang_thai">Trạng thái</label>
            <select id="trang_thai" name="trang_thai">
                <option value="1" <?= (int)$du_lieu_sua['trang_thai'] === 1 ? 'selected' : '' ?>>Đang sử dụng</option>
                <option value="0" <?= (int)$du_lieu_sua['trang_thai'] === 0 ? 'selected' : '' ?>>Đang khóa</option>
            </select>
        </div>

        <div class="nhom-truong">
            <label for="ma_pgd">Mã POS (Mã PGD)</label>
            <select id="ma_pgd" name="ma_pgd">
                <option value="">-- Không gán POS --</option>
                <?php foreach ($danh_sach_pos as $pos): ?>
                    <option value="<?= an_toan_html($pos['ma_pgd']) ?>" data-ten-pos="<?= an_toan_html($pos['ten_pgd']) ?>" <?= $du_lieu_sua['ma_pgd'] === $pos['ma_pgd'] ? 'selected' : '' ?>>
                        <?= an_toan_html($pos['ma_pgd'] . ' - ' . $pos['ten_pgd']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="nhom-truong">
            <label for="ten_pgd">Tên POS</label>
            <input type="text" id="ten_pgd" name="ten_pgd" readonly value="<?= an_toan_html($du_lieu_sua['ten_pgd']) ?>">
        </div>

        <div class="nhom-truong">
            <label for="mat_khau">Mật khẩu <?= (int)$du_lieu_sua['id'] > 0 ? 'mới' : 'khởi tạo' ?></label>
            <input type="text" id="mat_khau" name="mat_khau" placeholder="<?= (int)$du_lieu_sua['id'] > 0 ? 'Bỏ trống nếu không đổi' : 'Bỏ trống sẽ dùng 123456' ?>">
        </div>

        <?php if ((int)$du_lieu_sua['id'] > 0): ?>
        <div class="nhom-truong">
            <label class="nhan-checkbox">
                <input type="checkbox" name="dat_lai_mat_khau" value="1">
                Đặt lại mật khẩu
            </label>
        </div>
        <?php endif; ?>

        <div class="nhom-truong rong-2-cot">
            <button type="submit" class="nut-chinh"><?= (int)$du_lieu_sua['id'] > 0 ? 'Cập nhật người dùng' : 'Thêm người dùng' ?></button>
            <?php if ((int)$du_lieu_sua['id'] > 0): ?>
                <a href="nguoi_dung.php" class="nut-phu">Tạo mới</a>
            <?php endif; ?>
        </div>
    </form>
</section>

<section class="khung-bang">
    <div class="tieu-de-khoi">
        <h2>Danh sách người dùng</h2>
    </div>
    <div class="khung-bang-cuon">
        <table class="bang-du-lieu">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên đăng nhập</th>
                    <th>Họ tên</th>
                    <th>Cấp</th>
                    <th>Mã POS</th>
                    <th>Tên POS</th>
                    <th>Trạng thái</th>
                    <th>Ngày cập nhật</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($danh_sach_nguoi_dung as $nguoi_dung): ?>
                <tr>
                    <td><?= (int)$nguoi_dung['id'] ?></td>
                    <td><?= an_toan_html($nguoi_dung['ten_dang_nhap']) ?></td>
                    <td><?= an_toan_html($nguoi_dung['ho_ten']) ?></td>
                    <td><?= an_toan_html($nguoi_dung['cap_do']) ?></td>
                    <td><?= an_toan_html($nguoi_dung['ma_pgd']) ?></td>
                    <td><?= an_toan_html($nguoi_dung['ten_pgd']) ?></td>
                    <td><?= (int)$nguoi_dung['trang_thai'] === 1 ? 'Đang sử dụng' : 'Đang khóa' ?></td>
                    <td><?= an_toan_html($nguoi_dung['ngay_cap_nhat']) ?></td>
                    <td><a class="nut-nho" href="nguoi_dung.php?id_sua=<?= (int)$nguoi_dung['id'] ?>">Sửa</a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const truongMaPos = document.getElementById('ma_pgd');
    const truongTenPos = document.getElementById('ten_pgd');
    function capNhatTenPos() {
        const tuyChon = truongMaPos.options[truongMaPos.selectedIndex];
        truongTenPos.value = tuyChon ? (tuyChon.getAttribute('data-ten-pos') || '') : '';
    }
    truongMaPos.addEventListener('change', capNhatTenPos);
    capNhatTenPos();
});
</script>
<?php
hien_thi_cuoi_trang();
?>
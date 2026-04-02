<?php
require_once __DIR__ . '/ham_dung_chung.php';
bat_buoc_dang_nhap();
kiem_tra_quyen(array(), true);

$ket_noi = ket_noi_csdl();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hanh_dong_luu_diem_gdx'])) {
    $id_ban_ghi = (int)(isset($_POST['id_ban_ghi']) ? $_POST['id_ban_ghi'] : 0);
    $ma_diem_gdx = trim(isset($_POST['ma_diem_gdx']) ? $_POST['ma_diem_gdx'] : '');
    $ten_diem_gdx = trim(isset($_POST['ten_diem_gdx']) ? $_POST['ten_diem_gdx'] : '');
    $ma_pgd = trim(isset($_POST['ma_pgd']) ? $_POST['ma_pgd'] : '');
    $ten_pgd = trim(isset($_POST['ten_pgd']) ? $_POST['ten_pgd'] : '');
    $ma_xa = trim(isset($_POST['ma_xa']) ? $_POST['ma_xa'] : '');
    $xa_phuong = trim(isset($_POST['xa_phuong']) ? $_POST['xa_phuong'] : '');
    $ngay_gdx = (int)(isset($_POST['ngay_gdx']) ? $_POST['ngay_gdx'] : 1);
    if ($ngay_gdx <= 0) { $ngay_gdx = 1; }
    if ($ngay_gdx > 31) { $ngay_gdx = 31; }
    $trang_thai = isset($_POST['trang_thai']) ? (int)$_POST['trang_thai'] : 1;

    if ($ma_diem_gdx === '' || $ten_diem_gdx === '') {
        dat_thong_bao('loi', 'Vui lòng nhập mã điểm giao dịch và tên điểm giao dịch.');
    } else {
        $ma_diem_gdx_an_toan = mysqli_real_escape_string($ket_noi, $ma_diem_gdx);
        $ten_diem_gdx_an_toan = mysqli_real_escape_string($ket_noi, $ten_diem_gdx);
        $ma_pgd_an_toan = mysqli_real_escape_string($ket_noi, $ma_pgd);
        $ten_pgd_an_toan = mysqli_real_escape_string($ket_noi, $ten_pgd);
        $ma_xa_an_toan = mysqli_real_escape_string($ket_noi, $ma_xa);
        $xa_phuong_an_toan = mysqli_real_escape_string($ket_noi, $xa_phuong);

        if ($id_ban_ghi > 0) {
            $sql = "UPDATE diem_gdx
                    SET ma_diem_gdx = '$ma_diem_gdx_an_toan',
                        ten_diem_gdx = '$ten_diem_gdx_an_toan',
                        ma_pgd = '$ma_pgd_an_toan',
                        ten_pgd = '$ten_pgd_an_toan',
                        ma_xa = '$ma_xa_an_toan',
                        xa_phuong = '$xa_phuong_an_toan',
                        ngay_gdx = $ngay_gdx,
                        trang_thai = $trang_thai,
                        ngay_cap_nhat = NOW()
                    WHERE id = $id_ban_ghi";
            mysqli_query($ket_noi, $sql);
            ghi_nhat_ky('cap_nhat', 'diem_gdx', $id_ban_ghi, 'Cập nhật điểm giao dịch');
            dat_thong_bao('thanh_cong', 'Đã cập nhật điểm giao dịch.');
        } else {
            $sql = "INSERT INTO diem_gdx(ma_diem_gdx, ten_diem_gdx, ma_pgd, ten_pgd, ma_xa, xa_phuong, ngay_gdx, trang_thai, ngay_tao, ngay_cap_nhat)
                    VALUES('$ma_diem_gdx_an_toan', '$ten_diem_gdx_an_toan', '$ma_pgd_an_toan', '$ten_pgd_an_toan', '$ma_xa_an_toan', '$xa_phuong_an_toan', $ngay_gdx, $trang_thai, NOW(), NOW())";
            mysqli_query($ket_noi, $sql);
            $id_moi = mysqli_insert_id($ket_noi);
            ghi_nhat_ky('them_moi', 'diem_gdx', $id_moi, 'Thêm điểm giao dịch');
            dat_thong_bao('thanh_cong', 'Đã thêm điểm giao dịch mới.');
        }
    }
    header('Location: diem_gdx.php');
    exit;
}

$id_sua = isset($_GET['id_sua']) ? (int)$_GET['id_sua'] : 0;
$du_lieu_sua = array(
    'id' => 0,
    'ma_diem_gdx' => '',
    'ten_diem_gdx' => '',
    'ma_pgd' => '',
    'ten_pgd' => '',
    'ma_xa' => '',
    'xa_phuong' => '',
    'ngay_gdx' => 1,
    'trang_thai' => 1
);

if ($id_sua > 0) {
    $ket_qua_sua = mysqli_query($ket_noi, "SELECT * FROM diem_gdx WHERE id = $id_sua LIMIT 1");
    $du_lieu_sua = $ket_qua_sua ? mysqli_fetch_assoc($ket_qua_sua) : $du_lieu_sua;
}

$danh_sach_diem_gdx = array();
$ket_qua_danh_sach = mysqli_query($ket_noi, "SELECT * FROM diem_gdx ORDER BY ma_pgd ASC, ten_diem_gdx ASC");
if ($ket_qua_danh_sach) {
    while ($dong = mysqli_fetch_assoc($ket_qua_danh_sach)) {
        $danh_sach_diem_gdx[] = $dong;
    }
}
mysqli_close($ket_noi);

hien_thi_dau_trang('Danh mục Điểm GDX - BÁO CÁO HOẠT ĐỘNG GDX');
?>
<section class="khung-bieu-mau">
    <div class="tieu-de-khoi">
        <h2>Danh mục Điểm GDX</h2>
        <p>Cập nhật mã điểm, tên điểm, mã PGD, tên PGD, mã xã, xã/phường và ngày giao dịch xã trong tháng.</p>
    </div>

    <form method="post" class="bieu-mau-luoi-2">
        <input type="hidden" name="hanh_dong_luu_diem_gdx" value="1">
        <input type="hidden" name="id_ban_ghi" value="<?= (int)$du_lieu_sua['id'] ?>">

        <div class="nhom-truong">
            <label for="ma_diem_gdx">Mã điểm GDX</label>
            <input type="text" id="ma_diem_gdx" name="ma_diem_gdx" required value="<?= an_toan_html($du_lieu_sua['ma_diem_gdx']) ?>">
        </div>
        <div class="nhom-truong">
            <label for="ten_diem_gdx">Tên điểm GDX</label>
            <input type="text" id="ten_diem_gdx" name="ten_diem_gdx" required value="<?= an_toan_html($du_lieu_sua['ten_diem_gdx']) ?>">
        </div>
        <div class="nhom-truong">
            <label for="ma_pgd">Mã PGD</label>
            <input type="text" id="ma_pgd" name="ma_pgd" value="<?= an_toan_html($du_lieu_sua['ma_pgd']) ?>">
        </div>
        <div class="nhom-truong">
            <label for="ten_pgd">Tên PGD</label>
            <input type="text" id="ten_pgd" name="ten_pgd" value="<?= an_toan_html($du_lieu_sua['ten_pgd']) ?>">
        </div>
        <div class="nhom-truong">
            <label for="ma_xa">Mã xã</label>
            <input type="text" id="ma_xa" name="ma_xa" value="<?= an_toan_html(isset($du_lieu_sua['ma_xa']) ? $du_lieu_sua['ma_xa'] : '') ?>">
        </div>
        <div class="nhom-truong">
            <label for="xa_phuong">Xã / Phường</label>
            <input type="text" id="xa_phuong" name="xa_phuong" value="<?= an_toan_html($du_lieu_sua['xa_phuong']) ?>">
        </div>
        <div class="nhom-truong">
            <label for="ngay_gdx">Ngày GDX trong tháng</label>
            <input type="number" min="1" max="31" id="ngay_gdx" name="ngay_gdx" value="<?= (int)(isset($du_lieu_sua['ngay_gdx']) ? $du_lieu_sua['ngay_gdx'] : 1) ?>">
        </div>
        <div class="nhom-truong">
            <label for="trang_thai">Trạng thái</label>
            <select id="trang_thai" name="trang_thai">
                <option value="1" <?= (int)$du_lieu_sua['trang_thai'] === 1 ? 'selected' : '' ?>>Đang sử dụng</option>
                <option value="0" <?= (int)$du_lieu_sua['trang_thai'] === 0 ? 'selected' : '' ?>>Ngừng sử dụng</option>
            </select>
        </div>
        <div class="nhom-truong rong-2-cot">
            <button type="submit" class="nut-chinh"><?= (int)$du_lieu_sua['id'] > 0 ? 'Cập nhật điểm GDX' : 'Thêm điểm GDX' ?></button>
            <?php if ((int)$du_lieu_sua['id'] > 0): ?>
                <a href="diem_gdx.php" class="nut-phu">Tạo mới</a>
            <?php endif; ?>
        </div>
    </form>
</section>

<section class="khung-bang">
    <div class="khung-bang-cuon">
        <table class="bang-du-lieu">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Mã PGD</th>
                    <th>Tên PGD</th>
                    <th>Mã điểm GDX</th>
                    <th>Tên điểm GDX</th>
                    <th>Mã xã</th>
                    <th>Xã / Phường</th>
                    <th>Ngày GDX</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($danh_sach_diem_gdx as $diem_gdx): ?>
                <tr>
                    <td><?= (int)$diem_gdx['id'] ?></td>
                    <td><?= an_toan_html($diem_gdx['ma_pgd']) ?></td>
                    <td><?= an_toan_html($diem_gdx['ten_pgd']) ?></td>
                    <td><?= an_toan_html($diem_gdx['ma_diem_gdx']) ?></td>
                    <td><?= an_toan_html($diem_gdx['ten_diem_gdx']) ?></td>
                    <td><?= an_toan_html(isset($diem_gdx['ma_xa']) ? $diem_gdx['ma_xa'] : '') ?></td>
                    <td><?= an_toan_html($diem_gdx['xa_phuong']) ?></td>
                    <td><?= (int)(isset($diem_gdx['ngay_gdx']) ? $diem_gdx['ngay_gdx'] : 1) ?></td>
                    <td><?= (int)$diem_gdx['trang_thai'] === 1 ? 'Đang sử dụng' : 'Ngừng sử dụng' ?></td>
                    <td><a class="nut-nho" href="diem_gdx.php?id_sua=<?= (int)$diem_gdx['id'] ?>">Sửa</a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php
hien_thi_cuoi_trang();
?>

<?php
require_once __DIR__ . '/ham_dung_chung.php';
bat_buoc_dang_nhap();
kiem_tra_quyen(array('cap_3'), true);

$ket_noi = ket_noi_csdl();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hanh_dong_luu_noi_dung_sinh_hoat_to'])) {
    $id_ban_ghi = (int)(isset($_POST['id_ban_ghi']) ? $_POST['id_ban_ghi'] : 0);
    $noi_dung = trim(isset($_POST['noi_dung']) ? $_POST['noi_dung'] : '');
    $hieu_luc = isset($_POST['hieu_luc']) && $_POST['hieu_luc'] === 'F' ? 'F' : 'T';

    if ($noi_dung === '') {
        dat_thong_bao('loi', 'Vui lòng nhập nội dung sinh hoạt tổ.');
    } else {
        $noi_dung_an_toan = mysqli_real_escape_string($ket_noi, $noi_dung);
        if ($id_ban_ghi > 0) {
            mysqli_query($ket_noi, "UPDATE noi_dung_sinh_hoat_to
                                    SET noidung = '$noi_dung_an_toan',
                                        hieuluc = '$hieu_luc'
                                    WHERE id = $id_ban_ghi");
            ghi_nhat_ky('cap_nhat', 'noi_dung_sinh_hoat_to', $id_ban_ghi, 'Cập nhật nội dung sinh hoạt tổ');
            dat_thong_bao('thanh_cong', 'Đã cập nhật nội dung sinh hoạt tổ.');
        } else {
            mysqli_query($ket_noi, "INSERT INTO noi_dung_sinh_hoat_to(noidung, hieuluc)
                                    VALUES('$noi_dung_an_toan', '$hieu_luc')");
            $id_moi = mysqli_insert_id($ket_noi);
            ghi_nhat_ky('them_moi', 'noi_dung_sinh_hoat_to', $id_moi, 'Thêm nội dung sinh hoạt tổ');
            dat_thong_bao('thanh_cong', 'Đã thêm nội dung sinh hoạt tổ mới.');
        }
    }
    mysqli_close($ket_noi);
    header('Location: noi_dung_sinh_hoat_to.php');
    exit;
}

$id_sua = isset($_GET['id_sua']) ? (int)$_GET['id_sua'] : 0;
$du_lieu_sua = array(
    'id' => 0,
    'noidung' => '',
    'hieuluc' => 'T'
);

if ($id_sua > 0) {
    $ket_qua_sua = mysqli_query($ket_noi, "SELECT * FROM noi_dung_sinh_hoat_to WHERE id = $id_sua LIMIT 1");
    $du_lieu_sua = $ket_qua_sua ? mysqli_fetch_assoc($ket_qua_sua) : $du_lieu_sua;
}

$danh_sach_noi_dung = array();
$ket_qua_danh_sach = mysqli_query($ket_noi, "SELECT * FROM noi_dung_sinh_hoat_to ORDER BY CASE WHEN id = 6 THEN 1 ELSE 0 END ASC, id ASC");
if ($ket_qua_danh_sach) {
    while ($dong = mysqli_fetch_assoc($ket_qua_danh_sach)) {
        $danh_sach_noi_dung[] = $dong;
    }
}
mysqli_close($ket_noi);

hien_thi_dau_trang('Danh mục Nội dung sinh hoạt tổ - BÁO CÁO GDX');
?>
<section class="khung-bieu-mau">
    <div class="tieu-de-khoi">
        <h2>Danh mục Nội dung sinh hoạt tổ</h2>
        <p>Cho phép thêm mới nội dung sinh hoạt tổ và bật/tắt hiệu lực để đưa vào màn nhập báo cáo.</p>
    </div>

    <form method="post" class="bieu-mau-doc">
        <input type="hidden" name="hanh_dong_luu_noi_dung_sinh_hoat_to" value="1">
        <input type="hidden" name="id_ban_ghi" value="<?= (int)$du_lieu_sua['id'] ?>">

        <div class="nhom-truong">
            <label for="noi_dung">Nội dung sinh hoạt tổ</label>
            <textarea id="noi_dung" name="noi_dung" rows="4" required><?= an_toan_html($du_lieu_sua['noidung']) ?></textarea>
        </div>

        <div class="nhom-truong">
            <label for="hieu_luc">Hiệu lực</label>
            <select id="hieu_luc" name="hieu_luc">
                <option value="T" <?= (isset($du_lieu_sua['hieuluc']) && $du_lieu_sua['hieuluc'] === 'T') ? 'selected' : '' ?>>T - Có hiệu lực</option>
                <option value="F" <?= (isset($du_lieu_sua['hieuluc']) && $du_lieu_sua['hieuluc'] === 'F') ? 'selected' : '' ?>>F - Không có hiệu lực</option>
            </select>
        </div>

        <div class="nhom-truong">
            <button type="submit" class="nut-chinh"><?= (int)$du_lieu_sua['id'] > 0 ? 'Cập nhật nội dung' : 'Thêm nội dung' ?></button>
            <?php if ((int)$du_lieu_sua['id'] > 0): ?>
                <a href="noi_dung_sinh_hoat_to.php" class="nut-phu">Tạo mới</a>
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
                    <th>Nội dung</th>
                    <th>Hiệu lực</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($danh_sach_noi_dung as $dong): ?>
                <tr>
                    <td><?= (int)$dong['id'] ?></td>
                    <td style="text-align:left;"><?= nl2br(an_toan_html($dong['noidung'])) ?></td>
                    <td><?= $dong['hieuluc'] === 'T' ? 'Có hiệu lực' : 'Không có hiệu lực' ?></td>
                    <td><a class="nut-nho" href="noi_dung_sinh_hoat_to.php?id_sua=<?= (int)$dong['id'] ?>">Sửa</a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php hien_thi_cuoi_trang(); ?>

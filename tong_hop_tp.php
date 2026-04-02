<?php
require_once __DIR__ . '/ham_dung_chung.php';
require_once __DIR__ . '/ho_tro_tong_hop_xuat.php';

bat_buoc_dang_nhap();
$thong_tin_nguoi_dung = lay_nguoi_dung_dang_nhap();
if (!la_quan_tri_cao_nhat($thong_tin_nguoi_dung)) {
    kiem_tra_quyen(array('cap_3'), true);
}

$thang_bao_cao = chuan_hoa_thang_bao_cao(isset($_GET['thang_bao_cao']) ? $_GET['thang_bao_cao'] : date('m/Y'));
$loai_bao_cao = isset($_GET['loai_bao_cao']) && $_GET['loai_bao_cao'] === 'sinh_hoat_to' ? 'sinh_hoat_to' : 'giao_ban';
$ma_pgd_loc = isset($_GET['ma_pgd']) ? trim($_GET['ma_pgd']) : '';

if (isset($_GET['xuat']) && in_array($_GET['xuat'], array('excel', 'pdf'), true)) {
    xuat_tong_hop_theo_mau('tp', $loai_bao_cao, $thang_bao_cao, $ma_pgd_loc, $thong_tin_nguoi_dung, $_GET['xuat']);
}

$danh_sach_pgd = lay_danh_sach_pgd();
$danh_sach_du_lieu = tong_hop_lay_du_lieu('tp', $loai_bao_cao, $thang_bao_cao, $ma_pgd_loc, $thong_tin_nguoi_dung);

hien_thi_dau_trang('Tổng hợp báo cáo cấp TP - BÁO CÁO GDX');
?>
<section class="khung-bieu-mau">
    <div class="tieu-de-khoi">
        <h2>Tổng hợp báo cáo cấp TP</h2>
    </div>
    <form method="get" class="bieu-mau-luoi-4">
        <div class="nhom-truong">
            <label for="thang_bao_cao">Tháng báo cáo</label>
            <input type="text" id="thang_bao_cao" name="thang_bao_cao" value="<?= an_toan_html($thang_bao_cao) ?>" placeholder="mm/yyyy">
        </div>
        <div class="nhom-truong">
            <label for="loai_bao_cao">Loại báo cáo</label>
            <select id="loai_bao_cao" name="loai_bao_cao">
                <option value="giao_ban" <?= $loai_bao_cao === 'giao_ban' ? 'selected' : '' ?>>Giao ban tại điểm GDX</option>
                <option value="sinh_hoat_to" <?= $loai_bao_cao === 'sinh_hoat_to' ? 'selected' : '' ?>>Sinh hoạt Tổ TK&VV</option>
            </select>
        </div>
        <div class="nhom-truong">
            <label for="ma_pgd">Mã PGD</label>
            <select id="ma_pgd" name="ma_pgd">
                <option value="">Tất cả PGD</option>
                <?php foreach ($danh_sach_pgd as $pgd): ?>
                    <option value="<?= an_toan_html($pgd['ma_pgd']) ?>" <?= $ma_pgd_loc === $pgd['ma_pgd'] ? 'selected' : '' ?>>
                        <?= an_toan_html($pgd['ma_pgd'] . ' - ' . $pgd['ten_pgd']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="nhom-truong">
            <label>&nbsp;</label>
            <?php $tham_so = array('thang_bao_cao' => $thang_bao_cao, 'loai_bao_cao' => $loai_bao_cao, 'ma_pgd' => $ma_pgd_loc); ?>
            <div class="cum-nut-ngang">
                <button type="submit" class="nut-chinh">Xem tổng hợp</button>
                <a class="nut-phu" href="?<?= an_toan_html(http_build_query($tham_so + array('xuat' => 'excel'))) ?>">Xuất Excel</a>
                <a class="nut-phu" href="?<?= an_toan_html(http_build_query($tham_so + array('xuat' => 'pdf'))) ?>">Xuất PDF</a>
            </div>
        </div>
    </form>
</section>

<section class="khung-bang">
    <div class="khung-bang-cuon">
        <?php if ($loai_bao_cao === 'giao_ban'): ?>
        <table class="bang-du-lieu">
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Mã PGD</th>
                    <th>Tên PGD</th>
                    <th>Mã điểm giao dịch</th>
                    <th>Tên điểm giao dịch</th>
                    <th>Ngày giao dịch</th>
                    <th>Cán bộ tín dụng</th>
                    <th>HND</th>
                    <th>HPN</th>
                    <th>CCB</th>
                    <th>ĐTN</th>
                    <th>Số tổ TKVV</th>
                    <th>Họ tên</th>
                    <th>Chức vụ</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($danh_sach_du_lieu as $chi_so => $dong): ?>
                <tr>
                    <td><?= $chi_so + 1 ?></td>
                    <td><?= an_toan_html($dong['ma_pgd']) ?></td>
                    <td><?= an_toan_html($dong['ten_pgd']) ?></td>
                    <td><?= an_toan_html($dong['ma_diem_gdx']) ?></td>
                    <td><?= an_toan_html($dong['ten_diem_gdx']) ?></td>
                    <td><?= an_toan_html(dinh_dang_ngay_vn(isset($dong['ngay_gdx']) ? $dong['ngay_gdx'] : '')) ?></td>
                    <td><?= an_toan_html($dong['ho_ten_nguoi_nhap']) ?></td>
                    <td><?= an_toan_html(tong_hop_hien_thi_vai_tro_doan_the($dong['vai_tro_hnd'])) ?></td>
                    <td><?= an_toan_html(tong_hop_hien_thi_vai_tro_doan_the($dong['vai_tro_hpn'])) ?></td>
                    <td><?= an_toan_html(tong_hop_hien_thi_vai_tro_doan_the($dong['vai_tro_hccb'])) ?></td>
                    <td><?= an_toan_html(tong_hop_hien_thi_vai_tro_doan_the($dong['vai_tro_dtn'])) ?></td>
                    <td><?= (int)$dong['so_to_tkvv'] ?></td>
                    <td><?= an_toan_html($dong['cong_an_ho_ten']) ?></td>
                    <td><?= an_toan_html($dong['cong_an_chuc_vu']) ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($danh_sach_du_lieu)): ?>
                <tr><td colspan="14">Không có dữ liệu phù hợp.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        <?php else: ?>
        <table class="bang-du-lieu">
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Mã PGD</th>
                    <th>Tên PGD</th>
                    <th>Cán bộ tín dụng</th>
                    <th>Mã Tổ TK&amp;VV</th>
                    <th>Họ tên tổ trưởng</th>
                    <th>Mã điểm giao dịch</th>
                    <th>Tên điểm giao dịch</th>
                    <th>HĐT quản lý</th>
                    <th>Hội đoàn thể</th>
                    <th>Mặt trận tổ quốc</th>
                    <th>Bí thư chi bộ</th>
                    <th>Tổ trưởng tổ dân phố</th>
                    <th>Cán bộ tín dụng</th>
                    <th>Lãnh đạo ngân hàng</th>
                    <th>Lãnh đạo UBND</th>
                    <th>Số tổ viên tham gia</th>
                    <th>Tỷ lệ</th>
                    <th>Nội dung sinh hoạt</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($danh_sach_du_lieu as $chi_so => $dong): ?>
                <tr>
                    <td><?= $chi_so + 1 ?></td>
                    <td><?= an_toan_html($dong['ma_pgd']) ?></td>
                    <td><?= an_toan_html($dong['ten_pgd']) ?></td>
                    <td><?= an_toan_html($dong['ho_ten_nguoi_nhap']) ?></td>
                    <td><?= an_toan_html($dong['ma_to']) ?></td>
                    <td><?= an_toan_html($dong['ho_ten_to_truong']) ?></td>
                    <td><?= an_toan_html($dong['ma_diem_gdx']) ?></td>
                    <td><?= an_toan_html($dong['ten_diem_gdx']) ?></td>
                    <td><?= an_toan_html($dong['ten_hdtut']) ?></td>
                    <td><?= an_toan_html(hien_thi_tham_du_sinh_hoat_to(isset($dong['tham_du_hoi_doan_the']) ? $dong['tham_du_hoi_doan_the'] : '', isset($dong['tham_du_hoi_doan_the_chi_tiet']) ? $dong['tham_du_hoi_doan_the_chi_tiet'] : '')) ?></td>
                    <td><?= an_toan_html(hien_thi_tham_du_sinh_hoat_to(isset($dong['tham_du_mat_tran_to_quoc']) ? $dong['tham_du_mat_tran_to_quoc'] : '')) ?></td>
                    <td><?= an_toan_html(hien_thi_tham_du_sinh_hoat_to(isset($dong['tham_du_bi_thu_chi_bo']) ? $dong['tham_du_bi_thu_chi_bo'] : '')) ?></td>
                    <td><?= an_toan_html(hien_thi_tham_du_sinh_hoat_to(isset($dong['tham_du_to_truong_tdp']) ? $dong['tham_du_to_truong_tdp'] : '')) ?></td>
                    <td><?= an_toan_html(hien_thi_tham_du_sinh_hoat_to(isset($dong['tham_du_can_bo_tin_dung']) ? $dong['tham_du_can_bo_tin_dung'] : '')) ?></td>
                    <td><?= an_toan_html(hien_thi_tham_du_sinh_hoat_to(isset($dong['tham_du_lanh_dao_ngan_hang']) ? $dong['tham_du_lanh_dao_ngan_hang'] : '')) ?></td>
                    <td><?= an_toan_html(hien_thi_tham_du_sinh_hoat_to(isset($dong['tham_du_lanh_dao_ubnd']) ? $dong['tham_du_lanh_dao_ubnd'] : '')) ?></td>
                    <td><?= (int)$dong['so_to_vien_tham_gia'] ?></td>
                    <td><?= an_toan_html($dong['ty_le_tham_gia']) ?>%</td>
                    <td><?= an_toan_html($dong['noi_dung_sinh_hoat']) ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($danh_sach_du_lieu)): ?>
                <tr><td colspan="19">Không có dữ liệu phù hợp.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</section>
<?php hien_thi_cuoi_trang(); ?>

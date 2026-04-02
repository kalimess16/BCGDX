<?php
require_once __DIR__ . '/ham_dung_chung.php';
bat_buoc_dang_nhap();
kiem_tra_quyen(array('cap_2'), true);

function nhan_trang_thai_phe_duyet_sinh_hoat($trang_thai) {
    switch ((string)$trang_thai) {
        case 'da_phe_duyet':
            return 'Đã phê duyệt';
        case 'tu_choi':
            return 'Từ chối';
        default:
            return 'Chờ phê duyệt';
    }
}

function lop_trang_thai_phe_duyet_sinh_hoat($trang_thai) {
    switch ((string)$trang_thai) {
        case 'da_phe_duyet':
            return 'da-phe-duyet';
        case 'tu_choi':
            return 'tu-choi';
        default:
            return 'cho-phe-duyet';
    }
}

function hien_thi_tien_shto($gia_tri) {
    $gia_tri = (float)$gia_tri;
    return $gia_tri == 0 ? '0' : number_format($gia_tri, 0, ',', '.');
}

$thong_tin_nguoi_dung = lay_nguoi_dung_dang_nhap();
$ket_noi = ket_noi_csdl();
$thang_bao_cao = chuan_hoa_thang_bao_cao(isset($_GET['thang_bao_cao']) ? $_GET['thang_bao_cao'] : date('m/Y'));
$trang_thai_loc = isset($_GET['trang_thai_loc']) ? trim($_GET['trang_thai_loc']) : 'cho_phe_duyet';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hanh_dong_phe_duyet'])) {
    $id_ban_ghi = (int)(isset($_POST['id_ban_ghi']) ? $_POST['id_ban_ghi'] : 0);
    $hanh_dong_xu_ly = isset($_POST['hanh_dong_xu_ly']) ? $_POST['hanh_dong_xu_ly'] : '';
    $ly_do_tu_choi = trim(isset($_POST['ly_do_tu_choi']) ? $_POST['ly_do_tu_choi'] : '');

    $sql_tim = "SELECT * FROM bao_cao_sinh_hoat_to WHERE id = $id_ban_ghi LIMIT 1";
    if (!la_quan_tri_cao_nhat($thong_tin_nguoi_dung)) {
        $ma_pgd = mysqli_real_escape_string($ket_noi, $thong_tin_nguoi_dung['ma_pgd']);
        $sql_tim = "SELECT * FROM bao_cao_sinh_hoat_to WHERE id = $id_ban_ghi AND ma_pgd = '$ma_pgd' LIMIT 1";
    }
    $ket_qua_tim = mysqli_query($ket_noi, $sql_tim);
    $bao_cao = $ket_qua_tim ? mysqli_fetch_assoc($ket_qua_tim) : null;

    if (!$bao_cao) {
        dat_thong_bao('loi', 'Không tìm thấy báo cáo cần xử lý.');
    } elseif ($bao_cao['trang_thai_phe_duyet'] === 'da_phe_duyet') {
        dat_thong_bao('loi', 'Báo cáo sinh hoạt tổ này đã được phê duyệt nên không thể xử lý lại.');
    } else {
        $id_nguoi_phe_duyet = (int)$thong_tin_nguoi_dung['id'];
        $ho_ten_nguoi_phe_duyet = mysqli_real_escape_string($ket_noi, $thong_tin_nguoi_dung['ho_ten']);
        if ($hanh_dong_xu_ly === 'phe_duyet') {
            mysqli_query($ket_noi, "UPDATE bao_cao_sinh_hoat_to
                                    SET trang_thai_phe_duyet = 'da_phe_duyet',
                                        ly_do_tu_choi = '',
                                        id_nguoi_phe_duyet = $id_nguoi_phe_duyet,
                                        ho_ten_nguoi_phe_duyet = '$ho_ten_nguoi_phe_duyet',
                                        thoi_gian_phe_duyet = NOW(),
                                        ngay_cap_nhat = NOW()
                                    WHERE id = $id_ban_ghi");
            ghi_nhat_ky('phe_duyet', 'bao_cao_sinh_hoat_to', $id_ban_ghi, 'Phê duyệt báo cáo sinh hoạt tổ');
            dat_thong_bao('thanh_cong', 'Đã phê duyệt báo cáo sinh hoạt tổ.');
        } elseif ($hanh_dong_xu_ly === 'tu_choi') {
            $ly_do_tu_choi_an_toan = mysqli_real_escape_string($ket_noi, $ly_do_tu_choi);
            mysqli_query($ket_noi, "UPDATE bao_cao_sinh_hoat_to
                                    SET trang_thai_phe_duyet = 'tu_choi',
                                        ly_do_tu_choi = '$ly_do_tu_choi_an_toan',
                                        id_nguoi_phe_duyet = $id_nguoi_phe_duyet,
                                        ho_ten_nguoi_phe_duyet = '$ho_ten_nguoi_phe_duyet',
                                        thoi_gian_phe_duyet = NOW(),
                                        ngay_cap_nhat = NOW()
                                    WHERE id = $id_ban_ghi");
            ghi_nhat_ky('tu_choi', 'bao_cao_sinh_hoat_to', $id_ban_ghi, 'Từ chối báo cáo sinh hoạt tổ');
            dat_thong_bao('thanh_cong', 'Đã từ chối báo cáo sinh hoạt tổ.');
        }
    }
    mysqli_close($ket_noi);
    header('Location: phe_duyet_sinh_hoat_to.php?thang_bao_cao=' . urlencode($thang_bao_cao) . '&trang_thai_loc=' . urlencode($trang_thai_loc));
    exit;
}

$sql_danh_sach = "SELECT * FROM bao_cao_sinh_hoat_to WHERE 1=1";
if ($thang_bao_cao !== '') {
    $thang_bao_cao_an_toan = mysqli_real_escape_string($ket_noi, $thang_bao_cao);
    $sql_danh_sach .= " AND thang_bao_cao = '$thang_bao_cao_an_toan'";
}
if ($trang_thai_loc !== '') {
    $trang_thai_loc_an_toan = mysqli_real_escape_string($ket_noi, $trang_thai_loc);
    $sql_danh_sach .= " AND trang_thai_phe_duyet = '$trang_thai_loc_an_toan'";
}
if (!la_quan_tri_cao_nhat($thong_tin_nguoi_dung)) {
    $ma_pgd_nguoi_dung = mysqli_real_escape_string($ket_noi, $thong_tin_nguoi_dung['ma_pgd']);
    $sql_danh_sach .= " AND ma_pgd = '$ma_pgd_nguoi_dung'";
}
$sql_danh_sach .= " ORDER BY id DESC";
$ket_qua_danh_sach = mysqli_query($ket_noi, $sql_danh_sach);
$danh_sach_bao_cao = array();
if ($ket_qua_danh_sach) {
    while ($dong = mysqli_fetch_assoc($ket_qua_danh_sach)) {
        $danh_sach_bao_cao[] = $dong;
    }
}
mysqli_close($ket_noi);

hien_thi_dau_trang('BÁO CÁO GDX');
?>
<section class="khung-bieu-mau">
    <div class="tieu-de-khoi">
        <h2>Phê duyệt báo cáo sinh hoạt Tổ TK&amp;VV</h2>
    </div>
    <form method="get" class="bieu-mau-luoi-3">
        <div class="nhom-truong">
            <label for="thang_bao_cao">Tháng báo cáo</label>
            <input type="text" id="thang_bao_cao" name="thang_bao_cao" value="<?= an_toan_html($thang_bao_cao) ?>">
        </div>
        <div class="nhom-truong">
            <label for="trang_thai_loc">Trạng thái</label>
            <select id="trang_thai_loc" name="trang_thai_loc">
                <option value="">Tất cả</option>
                <option value="cho_phe_duyet" <?= $trang_thai_loc === 'cho_phe_duyet' ? 'selected' : '' ?>>Chờ phê duyệt</option>
                <option value="da_phe_duyet" <?= $trang_thai_loc === 'da_phe_duyet' ? 'selected' : '' ?>>Đã phê duyệt</option>
                <option value="tu_choi" <?= $trang_thai_loc === 'tu_choi' ? 'selected' : '' ?>>Từ chối</option>
            </select>
        </div>
        <div class="nhom-truong">
            <label>&nbsp;</label>
            <button type="submit" class="nut-chinh">Lọc dữ liệu</button>
        </div>
    </form>
</section>

<section class="khung-bang">
    <div class="danh-sach-the-bao-cao">
        <?php foreach ($danh_sach_bao_cao as $bao_cao): ?>
            <article class="the-bao-cao-phe-duyet">
                <div class="the-bao-cao-dau">
                    <div>
                        <h3>Báo cáo sinh hoạt tổ #<?= (int)$bao_cao['id'] ?> - <?= an_toan_html($bao_cao['ma_to']) ?></h3>
                        <p>
                            Tháng <?= an_toan_html($bao_cao['thang_bao_cao']) ?> ·
                            <?= an_toan_html($bao_cao['ten_diem_gdx']) ?> ·
                            <?= an_toan_html($bao_cao['xa_phuong']) ?>
                        </p>
                    </div>
                    <div class="cum-trang-thai-bao-cao">
                        <span class="nhan-trang-thai <?= an_toan_html(lop_trang_thai_phe_duyet_sinh_hoat($bao_cao['trang_thai_phe_duyet'])) ?>">
                            <?= an_toan_html(nhan_trang_thai_phe_duyet_sinh_hoat($bao_cao['trang_thai_phe_duyet'])) ?>
                        </span>
                    </div>
                </div>

                <div class="bieu-mau-luoi-3 thong-tin-tong-quan-bao-cao">
                    <div class="o-thong-tin-bao-cao"><span class="nhan">PGD</span><strong><?= an_toan_html($bao_cao['ma_pgd'] . ' - ' . $bao_cao['ten_pgd']) ?></strong></div>
                    <div class="o-thong-tin-bao-cao"><span class="nhan">Mã điểm GDX</span><strong><?= an_toan_html($bao_cao['ma_diem_gdx']) ?></strong></div>
                    <div class="o-thong-tin-bao-cao"><span class="nhan">Tổ trưởng</span><strong><?= an_toan_html($bao_cao['ho_ten_to_truong']) ?></strong></div>
                    <div class="o-thong-tin-bao-cao"><span class="nhan">Người nhập</span><strong><?= an_toan_html($bao_cao['ho_ten_nguoi_nhap']) ?></strong></div>
                    <div class="o-thong-tin-bao-cao"><span class="nhan">Người phê duyệt</span><strong><?= an_toan_html($bao_cao['ho_ten_nguoi_phe_duyet'] !== '' ? $bao_cao['ho_ten_nguoi_phe_duyet'] : 'Chưa phê duyệt') ?></strong></div>
                    <div class="o-thong-tin-bao-cao"><span class="nhan">Thời gian phê duyệt</span><strong><?= an_toan_html($bao_cao['thoi_gian_phe_duyet'] !== null ? $bao_cao['thoi_gian_phe_duyet'] : '') ?></strong></div>
                </div>

                <div class="luoi-chi-tiet-bao-cao">
                    <section class="khung-con chi-tiet-bao-cao">
                        <h3>Thông tin tổ TK&amp;VV</h3>
                        <div class="bieu-mau-luoi-2">
                            <div class="o-thong-tin-bao-cao"><span class="nhan">Mã tổ</span><strong><?= an_toan_html($bao_cao['ma_to']) ?></strong></div>
                            <div class="o-thong-tin-bao-cao"><span class="nhan">Hội đoàn thể quản lý</span><strong><?= an_toan_html($bao_cao['ten_hdtut'] . ($bao_cao['ma_hdtut'] !== '' ? ' (' . $bao_cao['ma_hdtut'] . ')' : '')) ?></strong></div>
                            <div class="o-thong-tin-bao-cao"><span class="nhan">Mã thôn</span><strong><?= an_toan_html($bao_cao['ma_thon']) ?></strong></div>
                            <div class="o-thong-tin-bao-cao"><span class="nhan">Tên thôn / TDP</span><strong><?= an_toan_html($bao_cao['ten_thon']) ?></strong></div>
                        </div>
                    </section>

                    <section class="khung-con chi-tiet-bao-cao">
                        <h3>Số liệu tham gia sinh hoạt</h3>
                        <div class="bieu-mau-luoi-2">
                            <div class="o-thong-tin-bao-cao"><span class="nhan">Số tổ viên còn dư nợ</span><strong><?= (int)$bao_cao['so_to_vien_con_du_no'] ?></strong></div>
                            <div class="o-thong-tin-bao-cao"><span class="nhan">Số tổ viên tham gia</span><strong><?= (int)$bao_cao['so_to_vien_tham_gia'] ?></strong></div>
                            <div class="o-thong-tin-bao-cao"><span class="nhan">Tỷ lệ tham gia</span><strong><?= an_toan_html($bao_cao['ty_le_tham_gia']) ?>%</strong></div>
                            <div class="o-thong-tin-bao-cao"><span class="nhan">Ngày tạo</span><strong><?= an_toan_html($bao_cao['ngay_tao']) ?></strong></div>
                        </div>
                    </section>

                    <section class="khung-con chi-tiet-bao-cao rong-toan-bo">
                        <h3>Thành phần tham dự</h3>
                        <div class="bieu-mau-luoi-2">
                            <div class="o-thong-tin-bao-cao"><span class="nhan">Hội đoàn thể</span><strong><?= an_toan_html(hien_thi_tham_du_sinh_hoat_to(isset($bao_cao['tham_du_hoi_doan_the']) ? $bao_cao['tham_du_hoi_doan_the'] : '', isset($bao_cao['tham_du_hoi_doan_the_chi_tiet']) ? $bao_cao['tham_du_hoi_doan_the_chi_tiet'] : '')) ?></strong></div>
                            <div class="o-thong-tin-bao-cao"><span class="nhan">Mặt trận tổ quốc</span><strong><?= an_toan_html(hien_thi_tham_du_sinh_hoat_to(isset($bao_cao['tham_du_mat_tran_to_quoc']) ? $bao_cao['tham_du_mat_tran_to_quoc'] : '')) ?></strong></div>
                            <div class="o-thong-tin-bao-cao"><span class="nhan">Bí thư chi bộ</span><strong><?= an_toan_html(hien_thi_tham_du_sinh_hoat_to(isset($bao_cao['tham_du_bi_thu_chi_bo']) ? $bao_cao['tham_du_bi_thu_chi_bo'] : '')) ?></strong></div>
                            <div class="o-thong-tin-bao-cao"><span class="nhan">Tổ trưởng TDP</span><strong><?= an_toan_html(hien_thi_tham_du_sinh_hoat_to(isset($bao_cao['tham_du_to_truong_tdp']) ? $bao_cao['tham_du_to_truong_tdp'] : '')) ?></strong></div>
                            <div class="o-thong-tin-bao-cao"><span class="nhan">Cán bộ tín dụng</span><strong><?= an_toan_html(hien_thi_tham_du_sinh_hoat_to(isset($bao_cao['tham_du_can_bo_tin_dung']) ? $bao_cao['tham_du_can_bo_tin_dung'] : '')) ?></strong></div>
                            <div class="o-thong-tin-bao-cao"><span class="nhan">Lãnh đạo Ngân hàng</span><strong><?= an_toan_html(hien_thi_tham_du_sinh_hoat_to(isset($bao_cao['tham_du_lanh_dao_ngan_hang']) ? $bao_cao['tham_du_lanh_dao_ngan_hang'] : '')) ?></strong></div>
                            <div class="o-thong-tin-bao-cao"><span class="nhan">Lãnh đạo UBND</span><strong><?= an_toan_html(hien_thi_tham_du_sinh_hoat_to(isset($bao_cao['tham_du_lanh_dao_ubnd']) ? $bao_cao['tham_du_lanh_dao_ubnd'] : '')) ?></strong></div>
                        </div>
                    </section>

                    <section class="khung-con chi-tiet-bao-cao rong-toan-bo">
                        <h3>Thành phần khác tham gia</h3>
                        <div class="noi-dung-bao-cao-dai"><?= nl2br(an_toan_html($bao_cao['thanh_phan_khac_tham_gia'])) ?></div>
                    </section>

                    <section class="khung-con chi-tiet-bao-cao rong-toan-bo">
                        <h3>Nội dung sinh hoạt tổ</h3>
                        <div class="noi-dung-bao-cao-dai"><?= nl2br(an_toan_html($bao_cao['noi_dung_sinh_hoat'])) ?></div>
                        <div class="bieu-mau-luoi-2" style="margin-top:12px;">
                            <div class="o-thong-tin-bao-cao"><span class="nhan">Kết nạp / ra khỏi tổ</span><strong>Số hộ <?= (int)(isset($bao_cao['nd_ket_nap_so_ho']) ? $bao_cao['nd_ket_nap_so_ho'] : 0) ?> - Số tiền <?= an_toan_html(hien_thi_tien_shto(isset($bao_cao['nd_ket_nap_so_tien']) ? $bao_cao['nd_ket_nap_so_tien'] : 0)) ?></strong></div>
                            <div class="o-thong-tin-bao-cao"><span class="nhan">Bình xét cho vay</span><strong>Số hộ <?= (int)(isset($bao_cao['nd_binh_xet_so_ho']) ? $bao_cao['nd_binh_xet_so_ho'] : 0) ?> - Số tiền <?= an_toan_html(hien_thi_tien_shto(isset($bao_cao['nd_binh_xet_so_tien']) ? $bao_cao['nd_binh_xet_so_tien'] : 0)) ?></strong></div>
                            <div class="o-thong-tin-bao-cao"><span class="nhan">Đối chiếu nợ</span><strong>Số hộ <?= (int)(isset($bao_cao['nd_doi_chieu_so_ho']) ? $bao_cao['nd_doi_chieu_so_ho'] : 0) ?> - Số tiền <?= an_toan_html(hien_thi_tien_shto(isset($bao_cao['nd_doi_chieu_so_tien']) ? $bao_cao['nd_doi_chieu_so_tien'] : 0)) ?></strong></div>
                            <div class="o-thong-tin-bao-cao"><span class="nhan">Đối chiếu nợ chênh lệch</span><strong>Số hộ <?= (int)(isset($bao_cao['nd_doi_chieu_so_ho_chenh_lech']) ? $bao_cao['nd_doi_chieu_so_ho_chenh_lech'] : 0) ?> - Số tiền <?= an_toan_html(hien_thi_tien_shto(isset($bao_cao['nd_doi_chieu_so_tien_chenh_lech']) ? $bao_cao['nd_doi_chieu_so_tien_chenh_lech'] : 0)) ?></strong></div>
                            <div class="o-thong-tin-bao-cao rong-toan-bo"><span class="nhan">Nội dung khác</span><strong><?= an_toan_html(isset($bao_cao['nd_noi_dung_khac']) ? $bao_cao['nd_noi_dung_khac'] : '') ?></strong></div>
                        </div>
                    </section>
                </div>

                <?php if ($bao_cao['ly_do_tu_choi'] !== null && trim($bao_cao['ly_do_tu_choi']) !== ''): ?>
                    <div class="ghi-chu-khoi">
                        <strong>Lý do từ chối gần nhất:</strong> <?= an_toan_html($bao_cao['ly_do_tu_choi']) ?>
                    </div>
                <?php endif; ?>

                <?php if ($bao_cao['trang_thai_phe_duyet'] !== 'da_phe_duyet'): ?>
                    <form method="post" class="khung-con bieu-mau-doc khung-xu-ly-bao-cao">
                        <input type="hidden" name="hanh_dong_phe_duyet" value="1">
                        <input type="hidden" name="id_ban_ghi" value="<?= (int)$bao_cao['id'] ?>">
                        <div class="nhom-truong">
                            <label for="ly_do_tu_choi_<?= (int)$bao_cao['id'] ?>">Lý do từ chối</label>
                            <textarea id="ly_do_tu_choi_<?= (int)$bao_cao['id'] ?>" name="ly_do_tu_choi" rows="3" placeholder="Nhập lý do khi cần từ chối báo cáo"><?= an_toan_html($bao_cao['ly_do_tu_choi']) ?></textarea>
                        </div>
                        <div class="cum-nut-ngang">
                            <button type="submit" class="nut-chinh" name="hanh_dong_xu_ly" value="phe_duyet">Phê duyệt</button>
                            <button type="submit" class="nut-phu mau-do" name="hanh_dong_xu_ly" value="tu_choi">Từ chối</button>
                        </div>
                    </form>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>

        <?php if (empty($danh_sach_bao_cao)): ?>
            <div class="khung-con">Không có dữ liệu phù hợp.</div>
        <?php endif; ?>
    </div>
</section>
<?php
hien_thi_cuoi_trang();
?>

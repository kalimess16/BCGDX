<?php
require_once __DIR__ . '/ham_dung_chung.php';
bat_buoc_dang_nhap();
kiem_tra_quyen(array('cap_2'), true);

function nhan_trang_thai_phe_duyet_giao_ban($trang_thai) {
    switch ((string)$trang_thai) {
        case 'da_phe_duyet':
            return 'Đã phê duyệt';
        case 'tu_choi':
            return 'Từ chối';
        default:
            return 'Chờ phê duyệt';
    }
}

function lop_trang_thai_phe_duyet_giao_ban($trang_thai) {
    switch ((string)$trang_thai) {
        case 'da_phe_duyet':
            return 'da-phe-duyet';
        case 'tu_choi':
            return 'tu-choi';
        default:
            return 'cho-phe-duyet';
    }
}

function nhan_co_khong_giao_ban($gia_tri, $nhan_co = 'Có tham gia', $nhan_khong = 'Không tham gia') {
    return $gia_tri === 'tham_gia' ? $nhan_co : $nhan_khong;
}

function nhan_chuc_danh_ubnd($gia_tri) {
    return $gia_tri === 'chu_tich' ? 'Chủ tịch xã/phường' : ($gia_tri === 'pho_chu_tich' ? 'Phó Chủ tịch xã/phường' : '');
}

function nhan_vai_tro_doan_the($gia_tri) {
    switch ((string)$gia_tri) {
        case 'chu_tich':
            return 'Chủ tịch';
        case 'pho_chu_tich':
            return 'Phó Chủ tịch';
        case 'uvbtv':
            return 'UVBTV';
        case 'khong_dung_diem':
            return 'HĐT không đứng điểm';
        default:
            return 'Không tham gia';
    }
}

function nhan_dia_diem_giao_dich($gia_tri, $chi_tiet_khac = '') {
    switch ((string)$gia_tri) {
        case 'hoi_truong_lon':
            return 'Hội trường lớn';
        case 'hoi_truong_nho':
            return 'Hội trường nhỏ';
        case 'dia_diem_khac':
            return 'Địa điểm khác' . ($chi_tiet_khac !== '' ? ': ' . $chi_tiet_khac : '');
        default:
            return '';
    }
}

$thong_tin_nguoi_dung = lay_nguoi_dung_dang_nhap();
$ket_noi = ket_noi_csdl();
$thang_bao_cao = chuan_hoa_thang_bao_cao(isset($_GET['thang_bao_cao']) ? $_GET['thang_bao_cao'] : date('m/Y'));
$trang_thai_loc = isset($_GET['trang_thai_loc']) ? trim($_GET['trang_thai_loc']) : 'cho_phe_duyet';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hanh_dong_phe_duyet'])) {
    $id_ban_ghi = (int)(isset($_POST['id_ban_ghi']) ? $_POST['id_ban_ghi'] : 0);
    $hanh_dong_xu_ly = isset($_POST['hanh_dong_xu_ly']) ? $_POST['hanh_dong_xu_ly'] : '';
    $ly_do_tu_choi = trim(isset($_POST['ly_do_tu_choi']) ? $_POST['ly_do_tu_choi'] : '');

    $sql_tim = "SELECT * FROM bao_cao_giao_ban WHERE id = $id_ban_ghi LIMIT 1";
    if (!la_quan_tri_cao_nhat($thong_tin_nguoi_dung)) {
        $ma_pgd = mysqli_real_escape_string($ket_noi, $thong_tin_nguoi_dung['ma_pgd']);
        $sql_tim = "SELECT * FROM bao_cao_giao_ban WHERE id = $id_ban_ghi AND ma_pgd = '$ma_pgd' LIMIT 1";
    }
    $ket_qua_tim = mysqli_query($ket_noi, $sql_tim);
    $bao_cao = $ket_qua_tim ? mysqli_fetch_assoc($ket_qua_tim) : null;

    if (!$bao_cao) {
        dat_thong_bao('loi', 'Không tìm thấy báo cáo cần xử lý.');
    } elseif ($bao_cao['trang_thai_phe_duyet'] === 'da_phe_duyet') {
        dat_thong_bao('loi', 'Báo cáo giao ban này đã được phê duyệt nên không thể xử lý lại.');
    } else {
        $id_nguoi_phe_duyet = (int)$thong_tin_nguoi_dung['id'];
        $ho_ten_nguoi_phe_duyet = mysqli_real_escape_string($ket_noi, $thong_tin_nguoi_dung['ho_ten']);
        if ($hanh_dong_xu_ly === 'phe_duyet') {
            mysqli_query($ket_noi, "UPDATE bao_cao_giao_ban
                                    SET trang_thai_phe_duyet = 'da_phe_duyet',
                                        ly_do_tu_choi = '',
                                        id_nguoi_phe_duyet = $id_nguoi_phe_duyet,
                                        ho_ten_nguoi_phe_duyet = '$ho_ten_nguoi_phe_duyet',
                                        thoi_gian_phe_duyet = NOW(),
                                        ngay_cap_nhat = NOW()
                                    WHERE id = $id_ban_ghi");
            ghi_nhat_ky('phe_duyet', 'bao_cao_giao_ban', $id_ban_ghi, 'Phê duyệt báo cáo giao ban');
            dat_thong_bao('thanh_cong', 'Đã phê duyệt báo cáo giao ban.');
        } elseif ($hanh_dong_xu_ly === 'tu_choi') {
            $ly_do_tu_choi_an_toan = mysqli_real_escape_string($ket_noi, $ly_do_tu_choi);
            mysqli_query($ket_noi, "UPDATE bao_cao_giao_ban
                                    SET trang_thai_phe_duyet = 'tu_choi',
                                        ly_do_tu_choi = '$ly_do_tu_choi_an_toan',
                                        id_nguoi_phe_duyet = $id_nguoi_phe_duyet,
                                        ho_ten_nguoi_phe_duyet = '$ho_ten_nguoi_phe_duyet',
                                        thoi_gian_phe_duyet = NOW(),
                                        ngay_cap_nhat = NOW()
                                    WHERE id = $id_ban_ghi");
            ghi_nhat_ky('tu_choi', 'bao_cao_giao_ban', $id_ban_ghi, 'Từ chối báo cáo giao ban');
            dat_thong_bao('thanh_cong', 'Đã từ chối báo cáo giao ban.');
        }
    }
    mysqli_close($ket_noi);
    header('Location: phe_duyet_giao_ban.php?thang_bao_cao=' . urlencode($thang_bao_cao) . '&trang_thai_loc=' . urlencode($trang_thai_loc));
    exit;
}

$sql_danh_sach = "SELECT * FROM bao_cao_giao_ban WHERE 1=1";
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
        <h2>Phê duyệt báo cáo giao ban tại điểm giao dịch xã</h2>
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
                        <h3>Báo cáo giao ban #<?= (int)$bao_cao['id'] ?> - <?= an_toan_html($bao_cao['ten_diem_gdx']) ?></h3>
                        <p>
                            Tháng <?= an_toan_html($bao_cao['thang_bao_cao']) ?> ·
                            <?= an_toan_html($bao_cao['ma_pgd'] . ' - ' . $bao_cao['ten_pgd']) ?> ·
                            <?= an_toan_html($bao_cao['xa_phuong']) ?>
                        </p>
                    </div>
                    <div class="cum-trang-thai-bao-cao">
                        <span class="nhan-trang-thai <?= an_toan_html(lop_trang_thai_phe_duyet_giao_ban($bao_cao['trang_thai_phe_duyet'])) ?>">
                            <?= an_toan_html(nhan_trang_thai_phe_duyet_giao_ban($bao_cao['trang_thai_phe_duyet'])) ?>
                        </span>
                    </div>
                </div>

                <div class="bieu-mau-luoi-3 thong-tin-tong-quan-bao-cao">
                    <div class="o-thong-tin-bao-cao"><span class="nhan">Mã điểm GDX</span><strong><?= an_toan_html($bao_cao['ma_diem_gdx']) ?></strong></div>
                    <div class="o-thong-tin-bao-cao"><span class="nhan">Người nhập</span><strong><?= an_toan_html($bao_cao['ho_ten_nguoi_nhap']) ?></strong></div>
                    <div class="o-thong-tin-bao-cao"><span class="nhan">Tài khoản</span><strong><?= an_toan_html($bao_cao['ten_dang_nhap']) ?></strong></div>
                    <div class="o-thong-tin-bao-cao"><span class="nhan">Ngày giao dịch xã</span><strong><?= an_toan_html(dinh_dang_ngay_vn(isset($bao_cao['ngay_gdx']) ? $bao_cao['ngay_gdx'] : '')) ?></strong></div>
                    <div class="o-thong-tin-bao-cao"><span class="nhan">Ngày tạo</span><strong><?= an_toan_html($bao_cao['ngay_tao']) ?></strong></div>
                    <div class="o-thong-tin-bao-cao"><span class="nhan">Người phê duyệt</span><strong><?= an_toan_html($bao_cao['ho_ten_nguoi_phe_duyet'] !== '' ? $bao_cao['ho_ten_nguoi_phe_duyet'] : 'Chưa phê duyệt') ?></strong></div>
                    <div class="o-thong-tin-bao-cao"><span class="nhan">Thời gian phê duyệt</span><strong><?= an_toan_html($bao_cao['thoi_gian_phe_duyet'] !== null ? $bao_cao['thoi_gian_phe_duyet'] : '') ?></strong></div>
                </div>

                <div class="luoi-chi-tiet-bao-cao">
                    <section class="khung-con chi-tiet-bao-cao">
                        <h3>UBND xã / phường</h3>
                        <div class="bieu-mau-luoi-2">
                            <div class="o-thong-tin-bao-cao"><span class="nhan">Trạng thái tham gia</span><strong><?= an_toan_html(nhan_co_khong_giao_ban($bao_cao['ubnd_tham_gia'])) ?></strong></div>
                            <div class="o-thong-tin-bao-cao"><span class="nhan">Chức danh</span><strong><?= an_toan_html(nhan_chuc_danh_ubnd($bao_cao['ubnd_chuc_danh'])) ?></strong></div>
                        </div>
                    </section>

                    <section class="khung-con chi-tiet-bao-cao">
                        <h3>Thành viên BĐD thành phố đứng điểm</h3>
                        <div class="bieu-mau-luoi-2">
                            <div class="o-thong-tin-bao-cao"><span class="nhan">Tham gia</span><strong><?= an_toan_html(nhan_co_khong_giao_ban($bao_cao['thanh_vien_bdd_tham_gia'])) ?></strong></div>
                            <div class="o-thong-tin-bao-cao"><span class="nhan">Họ tên thành viên</span><strong><?= an_toan_html($bao_cao['thanh_vien_bdd_ho_ten']) ?></strong></div>
                        </div>
                    </section>

                    <section class="khung-con chi-tiet-bao-cao">
                        <h3>Hội đoàn thể tham gia họp giao ban</h3>
                        <div class="bieu-mau-luoi-2">
                            <div class="o-thong-tin-bao-cao"><span class="nhan">Hội Phụ nữ</span><strong><?= an_toan_html(nhan_vai_tro_doan_the($bao_cao['vai_tro_hpn'])) ?></strong></div>
                            <div class="o-thong-tin-bao-cao"><span class="nhan">Hội Nông dân</span><strong><?= an_toan_html(nhan_vai_tro_doan_the($bao_cao['vai_tro_hnd'])) ?></strong></div>
                            <div class="o-thong-tin-bao-cao"><span class="nhan">Hội Cựu chiến binh</span><strong><?= an_toan_html(nhan_vai_tro_doan_the($bao_cao['vai_tro_hccb'])) ?></strong></div>
                            <div class="o-thong-tin-bao-cao"><span class="nhan">Đoàn Thanh niên</span><strong><?= an_toan_html(nhan_vai_tro_doan_the($bao_cao['vai_tro_dtn'])) ?></strong></div>
                        </div>
                    </section>

                    <section class="khung-con chi-tiet-bao-cao">
                        <h3>Cán bộ công an tham gia trực</h3>
                        <div class="bieu-mau-luoi-2">
                            <div class="o-thong-tin-bao-cao"><span class="nhan">Tham gia</span><strong><?= an_toan_html(nhan_co_khong_giao_ban($bao_cao['cong_an_tham_gia'])) ?></strong></div>
                            <div class="o-thong-tin-bao-cao"><span class="nhan">Họ tên</span><strong><?= an_toan_html($bao_cao['cong_an_ho_ten']) ?></strong></div>
                            <div class="o-thong-tin-bao-cao"><span class="nhan">Chức vụ</span><strong><?= an_toan_html($bao_cao['cong_an_chuc_vu']) ?></strong></div>
                        </div>
                    </section>

                    <section class="khung-con chi-tiet-bao-cao">
                        <h3>Địa điểm giao dịch</h3>
                        <div class="bieu-mau-luoi-2">
                            <div class="o-thong-tin-bao-cao"><span class="nhan">Địa điểm</span><strong><?= an_toan_html(nhan_dia_diem_giao_dich($bao_cao['dia_diem_giao_dich'], $bao_cao['dia_diem_khac_chi_tiet'])) ?></strong></div>
                            <div class="o-thong-tin-bao-cao"><span class="nhan">Địa điểm khác</span><strong><?= an_toan_html($bao_cao['dia_diem_khac_chi_tiet']) ?></strong></div>
                        </div>
                    </section>

                    <section class="khung-con chi-tiet-bao-cao rong-toan-bo">
                        <h3>Số lượng kiểm tra 13TD</h3>
                        <div class="bieu-mau-luoi-4">
                            <div class="o-thong-tin-bao-cao"><span class="nhan">Hội Nông dân</span><strong><?= (int)$bao_cao['so_luong_13td_hnd'] ?></strong></div>
                            <div class="o-thong-tin-bao-cao"><span class="nhan">Hội Phụ nữ</span><strong><?= (int)$bao_cao['so_luong_13td_hpn'] ?></strong></div>
                            <div class="o-thong-tin-bao-cao"><span class="nhan">Hội CCB</span><strong><?= (int)$bao_cao['so_luong_13td_hccb'] ?></strong></div>
                            <div class="o-thong-tin-bao-cao"><span class="nhan">Đoàn Thanh niên</span><strong><?= (int)$bao_cao['so_luong_13td_dtn'] ?></strong></div>
                        </div>
                        <div class="o-thong-tin-bao-cao thong-tin-so-to">
                            <span class="nhan">Số tổ TK&amp;VV của điểm GDX</span>
                            <strong><?= (int)$bao_cao['so_to_tkvv'] ?></strong>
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

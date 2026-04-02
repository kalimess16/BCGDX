<?php
require_once __DIR__ . '/ham_dung_chung.php';
bat_buoc_dang_nhap();
kiem_tra_quyen(array(), true);

$ket_noi = ket_noi_csdl();
$danh_sach_bang = array();
$ket_qua_bang = mysqli_query($ket_noi, "SHOW TABLES where tables_in_bcgdx in ('diem_gdx','totruong')");
if ($ket_qua_bang) {
    while ($dong = mysqli_fetch_row($ket_qua_bang)) {
        $danh_sach_bang[] = $dong[0];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hanh_dong_thuc_thi_sql'])) {
    global $may_chu_oracle, $cong_oracle, $service_oracle, $ten_dang_nhap_oracle, $mat_khau_oracle;

    $cau_lenh_sql = trim(isset($_POST['cau_lenh_sql']) ? $_POST['cau_lenh_sql'] : '');
    $ngay_bao_cao = trim(isset($_POST['ngay_bao_cao']) ? $_POST['ngay_bao_cao'] : '');
    $ten_bang_du_lieu = trim(isset($_POST['ten_bang_du_lieu']) ? $_POST['ten_bang_du_lieu'] : '');

    if ($cau_lenh_sql === '' || $ngay_bao_cao === '' || $ten_bang_du_lieu === '') {
        dat_thong_bao('loi', 'Vui lòng nhập câu lệnh SQL, ngày báo cáo và chọn bảng ghi đè.');
        header('Location: thuc_thi_sql.php');
        exit;
    }

    if (!function_exists('oci_connect')) {
        dat_thong_bao('loi', 'Máy chủ PHP chưa bật extension OCI8 nên chưa thể kết nối Oracle.');
        header('Location: thuc_thi_sql.php');
        exit;
    }

    $chuoi_ket_noi_oracle = '//' . $may_chu_oracle . ':' . $cong_oracle . '/' . $service_oracle;
    $ket_noi_oracle = @oci_connect($ten_dang_nhap_oracle, $mat_khau_oracle, $chuoi_ket_noi_oracle, 'AL32UTF8');
    if (!$ket_noi_oracle) {
        dat_thong_bao('loi', 'Không kết nối được Oracle. Kiểm tra lại cấu hình trong file cau_hinh.php.');
        header('Location: thuc_thi_sql.php');
        exit;
    }

    $ngay_oracle = date('d/m/Y', strtotime($ngay_bao_cao));
    $cau_lenh_da_thay = str_replace('<ngaybaocao>', "TO_DATE('" . $ngay_oracle . "','DD/MM/YYYY')", $cau_lenh_sql);
    $lenh_oracle = oci_parse($ket_noi_oracle, $cau_lenh_da_thay);

    if (!@oci_execute($lenh_oracle)) {
        $loi = oci_error($lenh_oracle);
        dat_thong_bao('loi', 'Oracle báo lỗi: ' . (isset($loi['message']) ? $loi['message'] : 'Không xác định'));
        oci_close($ket_noi_oracle);
        header('Location: thuc_thi_sql.php');
        exit;
    }

    $danh_sach_cot_mysql = array();
    $ten_bang_du_lieu_an_toan = mysqli_real_escape_string($ket_noi, $ten_bang_du_lieu);
    $ket_qua_mo_ta = mysqli_query($ket_noi, "DESCRIBE `$ten_bang_du_lieu_an_toan`");
    if ($ket_qua_mo_ta) {
        while ($dong = mysqli_fetch_assoc($ket_qua_mo_ta)) {
            $danh_sach_cot_mysql[strtolower($dong['Field'])] = $dong['Field'];
        }
    }

    mysqli_begin_transaction($ket_noi);
    mysqli_query($ket_noi, "TRUNCATE TABLE `$ten_bang_du_lieu_an_toan`");
    $so_dong_ghi = 0;

    while (($dong_oracle = oci_fetch_assoc($lenh_oracle)) !== false) {
        $danh_sach_cot_ghi = array();
        $danh_sach_gia_tri_ghi = array();

        foreach ($dong_oracle as $ten_cot_oracle => $gia_tri_cot_oracle) {
            $ten_cot_thuong = strtolower($ten_cot_oracle);
            if (isset($danh_sach_cot_mysql[$ten_cot_thuong])) {
                $ten_cot_mysql = $danh_sach_cot_mysql[$ten_cot_thuong];
                $danh_sach_cot_ghi[] = "`" . $ten_cot_mysql . "`";
                if ($gia_tri_cot_oracle === null || $gia_tri_cot_oracle === '') {
                    $danh_sach_gia_tri_ghi[] = "NULL";
                } else {
                    $danh_sach_gia_tri_ghi[] = "'" . mysqli_real_escape_string($ket_noi, $gia_tri_cot_oracle) . "'";
                }
            }
        }

        if (!empty($danh_sach_cot_ghi)) {
            $sql_insert = "INSERT INTO `$ten_bang_du_lieu_an_toan`(" . implode(',', $danh_sach_cot_ghi) . ") VALUES(" . implode(',', $danh_sach_gia_tri_ghi) . ")";
            mysqli_query($ket_noi, $sql_insert);
            $so_dong_ghi++;
        }
    }

    mysqli_commit($ket_noi);
    oci_free_statement($lenh_oracle);
    oci_close($ket_noi_oracle);

    ghi_nhat_ky('thuc_thi_sql', $ten_bang_du_lieu, 0, 'Thực thi câu lệnh SQL Oracle và ghi đè dữ liệu');
    dat_thong_bao('thanh_cong', 'Đã thực thi SQL Oracle và ghi đè ' . $so_dong_ghi . ' dòng vào bảng ' . $ten_bang_du_lieu . '. Lưu ý: tên cột Oracle phải trùng tên cột MySQL.');
    header('Location: thuc_thi_sql.php');
    exit;
}

mysqli_close($ket_noi);

hien_thi_dau_trang('Thực thi câu lệnh SQL - BÁO CÁO GDX');
?>
<section class="khung-bieu-mau">
    <div class="tieu-de-khoi">
        <h2>Thực thi câu lệnh SQL Oracle cập nhật vào Database Mysql</h2>
        <p>Cho phép thay thế biến <strong>&lt;ngaybaocao&gt;</strong> bằng ngày đã chọn theo định dạng Oracle và ghi đè kết quả sang bảng MySQL được chọn.</p>
    </div>

    <form method="post" class="bieu-mau-doc">
        <input type="hidden" name="hanh_dong_thuc_thi_sql" value="1">

        <div class="nhom-truong">
            <label for="ngay_bao_cao">Ngày báo cáo</label>
            <input type="date" id="ngay_bao_cao" name="ngay_bao_cao" value="<?= date('Y-m-d') ?>" required>
        </div>

        <div class="nhom-truong">
            <label for="ten_bang_du_lieu">Bảng dữ liệu ghi đè trên Mysql</label>
            <select id="ten_bang_du_lieu" name="ten_bang_du_lieu" required>
                <option value="">-- Chọn bảng dữ liệu --</option>
                <?php foreach ($danh_sach_bang as $ten_bang): ?>
                    <option value="<?= an_toan_html($ten_bang) ?>"><?= an_toan_html($ten_bang) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="nhom-truong">
            <label for="cau_lenh_sql">Câu lệnh SQL Oracle</label>
            <textarea id="cau_lenh_sql" name="cau_lenh_sql" rows="12" required placeholder="Ví dụ: SELECT * FROM hscv_daily WHERE ku_ngaybc = <ngaybaocao>"></textarea>
        </div>

        <div class="ghi-chu-khoi">
            <p>- Chương trình thay thế <strong>&lt;ngaybaocao&gt;</strong> thành <strong>TO_DATE('dd/mm/yyyy','DD/MM/YYYY')</strong>.</p>
            <p>- Cột trong kết quả Oracle phải trùng tên cột trong bảng MySQL đích thì mới được ghi.</p>
            <p>- Khi bấm thực thi, chương trình sẽ <strong>TRUNCATE</strong> bảng đích trước khi ghi dữ liệu mới.</p>
        </div>

        <button type="submit" class="nut-chinh">Thực thi câu lệnh SQL</button>
    </form>
</section>
<?php
hien_thi_cuoi_trang();
?>
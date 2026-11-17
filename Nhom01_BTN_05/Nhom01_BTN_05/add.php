
<?php
require_once __DIR__ . '/DB.php';

// Khởi tạo thông báo
$thongbao = "";
$loaiThongBao = "";

// Giá trị mặc định của form
$nguoidung_id = "";
$tieude = "";
$mota = "";
$mucuutien = "Trung bình";
$trangthai = "Chưa làm";
$hanhoanthanh = "";

// Xử lý khi người dùng nhấn nút thêm
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Nhận dữ liệu từ form POST
    $nguoidung_id = trim($_POST["nguoidung_id"] ?? "");
    $tieude = trim($_POST["tieude"] ?? "");
    $mota = trim($_POST["mota"] ?? "");
    $mucuutien = $_POST["mucuutien"] ?? "Trung bình";
    $trangthai = $_POST["trangthai"] ?? "Chưa làm";
    $hanhoanthanh = $_POST["hanhoanthanh"] ?? "";

    // 1. VALIDATION - Kiểm tra dữ liệu
    if ($nguoidung_id == "" || $tieude == "") {

        $thongbao = "Vui lòng nhập đầy đủ ID người dùng và tiêu đề công việc!";
        $loaiThongBao = "error";

    } elseif (!ctype_digit($nguoidung_id) || (int)$nguoidung_id <= 0) {

        $thongbao = "ID người dùng phải là số nguyên dương!";
        $loaiThongBao = "error";

    } elseif (mb_strlen($tieude, "UTF-8") > 200) {

        $thongbao = "Tiêu đề không được vượt quá 200 ký tự!";
        $loaiThongBao = "error";

    } elseif (!in_array($mucuutien, ["Thấp", "Trung bình", "Cao"], true)) {

        $thongbao = "Mức độ ưu tiên không hợp lệ!";
        $loaiThongBao = "error";

    } elseif (!in_array($trangthai, ["Chưa làm", "Đang làm", "Hoàn thành"], true)) {

        $thongbao = "Trạng thái công việc không hợp lệ!";
        $loaiThongBao = "error";

    } else {

        // 2. Ngày bắt đầu tự động lấy thời gian hiện tại
        $ngaybatdau = date("Y-m-d H:i:s");

        // 3. Xử lý hạn hoàn thành
        $hanhoanthanh_db = null;

        if ($hanhoanthanh != "") {

            $ngay = DateTime::createFromFormat(
                'Y-m-d\TH:i',
                $hanhoanthanh
            );

            if (!$ngay || $ngay->format('Y-m-d\TH:i') !== $hanhoanthanh) {

                $thongbao = "Ngày hoàn thành không hợp lệ!";
                $loaiThongBao = "error";

            } else {

                $hanhoanthanh_db = $ngay->format("Y-m-d H:i:s");

                if ($hanhoanthanh_db < $ngaybatdau) {
                    $thongbao = "Hạn hoàn thành phải sau ngày bắt đầu!";
                    $loaiThongBao = "error";
                }
            }
        }

        // 4. INSERT bằng PREPARE nếu dữ liệu hợp lệ
        if ($loaiThongBao != "error") {

            $sql = "INSERT INTO congviec
                    (
                        nguoidung_id,
                        tieude,
                        mota,
                        mucuutien,
                        trangthai,
                        ngaybatdau,
                        hanhoanthanh
                    )
                    VALUES (?, ?, ?, ?, ?, ?, ?)";

            // Chuẩn bị câu lệnh SQL
            $stmt = $conn->prepare($sql);

            if ($stmt) {

                // Gắn tham số vào câu lệnh
                $stmt->bind_param(
                    "issssss",
                    $nguoidung_id,
                    $tieude,
                    $mota,
                    $mucuutien,
                    $trangthai,
                    $ngaybatdau,
                    $hanhoanthanh_db
                );

                // Thực thi câu lệnh
                if ($stmt->execute()) {

                    $thongbao = "Thêm công việc thành công!";
                    $loaiThongBao = "success";

                    // Xóa dữ liệu form sau khi thêm thành công
                    $nguoidung_id = "";
                    $tieude = "";
                    $mota = "";
                    $mucuutien = "Trung bình";
                    $trangthai = "Chưa làm";
                    $hanhoanthanh = "";

                } else {

                    $thongbao = "Không thể thêm công việc: " . $stmt->error;
                    $loaiThongBao = "error";
                }

                $stmt->close();

            } else {

                $thongbao = "Lỗi chuẩn bị câu lệnh SQL: " . $conn->error;
                $loaiThongBao = "error";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Thêm công việc</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f0f4f8;
            padding: 40px 15px;
            color: #263445;
        }

        .container {
            max-width: 750px;
            margin: auto;
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
        }

        h1 {
            text-align: center;
            color: #245be8;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input, textarea, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccd5e0;
            border-radius: 7px;
            font-size: 15px;
            outline: none;
        }

        input:focus, textarea:focus, select:focus {
            border-color: #245be8;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .note {
            font-size: 13px;
            color: #718096;
            margin-top: 6px;
        }

        .message {
            padding: 14px;
            border-radius: 7px;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .success {
            background: #d1fae5;
            color: #065f46;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        .buttons {
            display: flex;
            gap: 12px;
            margin-top: 25px;
        }

        button, .btn {
            flex: 1;
            text-align: center;
            padding: 14px;
            border: none;
            border-radius: 7px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
        }

        button {
            background: #245be8;
            color: white;
        }

        button:hover {
            background: #1745bd;
        }

        .btn {
            background: #64748b;
            color: white;
        }

        .required {
            color: red;
        }

        @media(max-width: 500px) {
            .container {
                padding: 20px;
            }

            .buttons {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h1>THÊM CÔNG VIỆC</h1>

    <?php if ($thongbao != ""): ?>
        <div class="message <?php echo $loaiThongBao; ?>">
            <?php echo htmlspecialchars($thongbao, ENT_QUOTES, "UTF-8"); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="add.php">

        <!-- ID người dùng -->
        <div class="form-group">
            <label>
                ID người dùng <span class="required">*</span>
            </label>

            <input
                type="number"
                name="nguoidung_id"
                min="1"
                value="<?php echo htmlspecialchars($nguoidung_id, ENT_QUOTES, 'UTF-8'); ?>"
                placeholder="Nhập ID người dùng"
                required
            >
        </div>

        <!-- Tiêu đề -->
        <div class="form-group">
            <label>
                Tiêu đề công việc <span class="required">*</span>
            </label>

            <input
                type="text"
                name="tieude"
                maxlength="200"
                value="<?php echo htmlspecialchars($tieude, ENT_QUOTES, 'UTF-8'); ?>"
                placeholder="Ví dụ: Học SQL"
                required
            >
        </div>

        <!-- Mô tả -->
        <div class="form-group">
            <label>Mô tả công việc</label>

            <textarea
                name="mota"
                placeholder="Nhập nội dung công việc..."
            ><?php echo htmlspecialchars($mota, ENT_QUOTES, 'UTF-8'); ?></textarea>
        </div>

        <!-- Mức độ ưu tiên -->
        <div class="form-group">
            <label>Mức độ ưu tiên</label>

            <select name="mucuutien">

                <option value="Thấp"
                    <?php echo $mucuutien == "Thấp" ? "selected" : ""; ?>>
                    Thấp
                </option>

                <option value="Trung bình"
                    <?php echo $mucuutien == "Trung bình" ? "selected" : ""; ?>>
                    Trung bình
                </option>

                <option value="Cao"
                    <?php echo $mucuutien == "Cao" ? "selected" : ""; ?>>
                    Cao
                </option>

            </select>
        </div>

        <!-- Trạng thái -->
        <div class="form-group">
            <label>Trạng thái công việc</label>

            <select name="trangthai">

                <option value="Chưa làm"
                    <?php echo $trangthai == "Chưa làm" ? "selected" : ""; ?>>
                    Chưa làm
                </option>

                <option value="Đang làm"
                    <?php echo $trangthai == "Đang làm" ? "selected" : ""; ?>>
                    Đang làm
                </option>

                <option value="Hoàn thành"
                    <?php echo $trangthai == "Hoàn thành" ? "selected" : ""; ?>>
                    Hoàn thành
                </option>

            </select>
        </div>

        <!-- Ngày bắt đầu -->
        <div class="form-group">
            <label>Ngày bắt đầu</label>

            <input
                type="text"
                value="<?php echo date('d/m/Y H:i:s'); ?>"
                readonly
            >

            <p class="note">
                Hệ thống tự động ghi nhận thời điểm thêm công việc.
            </p>
        </div>

        <!-- Hạn hoàn thành -->
        <div class="form-group">
            <label>Hạn hoàn thành</label>

            <input
                type="datetime-local"
                name="hanhoanthanh"
                value="<?php echo htmlspecialchars($hanhoanthanh, ENT_QUOTES, 'UTF-8'); ?>"
            >

            <p class="note">
                Bạn có thể để trống nếu chưa xác định thời hạn.
            </p>
        </div>

        <!-- Nút chức năng -->
        <div class="buttons">

            <button type="submit">
                + Thêm công việc
            </button>

            <a href="Home.php" class="btn">
                Trang chủ
            </a>

        </div>

    </form>

</div>

</body>
</html>

<?php 
session_start();
include '../includes/header.php';
include '../includes/functions.php';

$result = '';
$resultContent = '';
$studentInfo = '';

// Giữ giá trị form
$hoTen = $_POST['hoTen'] ?? 'Nguyễn Văn A';
$ngaySinh = $_POST['ngaySinh'] ?? '2000-01-15';
$queQuan = $_POST['queQuan'] ?? 'Hà Nội';
$lop = $_POST['lop'] ?? 'CNTT3';

if ($_POST['action'] ?? '' === 'create_student') {
    $hoTen = trim($_POST['hoTen']);
    $ngaySinh = $_POST['ngaySinh'];
    $queQuan = trim($_POST['queQuan']);
    $lop = trim($_POST['lop']);
    
    if (empty($hoTen) || empty($ngaySinh) || empty($queQuan) || empty($lop)) {
        $result = 'show';
        $resultContent = 'Vui lòng điền đầy đủ thông tin!';
    } else {
        // Tạo đối tượng sinh viên
        $sinhVien = new SinhVien($hoTen, $ngaySinh, $queQuan, $lop);
        $thongTin = $sinhVien->getThongTin();
        
        // Lưu thông tin vào session để hiển thị ở header
        $_SESSION['student_info'] = $thongTin;
        
        $result = 'show';
        $resultContent .= "Họ tên: " . $thongTin['hoTen'] . "\n";
        $resultContent .= "Ngày sinh: " . $thongTin['ngaySinh'] . "\n";
        $resultContent .= "Tuổi: " . $thongTin['tuoi'] . " tuổi\n";
        $resultContent .= "Quê quán: " . $thongTin['queQuan'] . "\n";
        $resultContent .= "Lớp: " . $thongTin['lop'] . "\n\n";
    }
}

// Hiển thị thông tin sinh viên ở header nếu có
if (isset($_SESSION['student_info'])) {
    $studentInfo = $_SESSION['student_info'];
}
?>

<div class="container">
    <?php include '../includes/sidebar_exercises.php'; ?>

    <div class="main-content">
        <div class="exercise-content active">
            <div class="exercise-title">Bài tập 10: Class PERSON và SINHVIEN</div>


            <form method="POST">
                <input type="hidden" name="action" value="create_student">
                <div class="input-group">
                    <label for="hoTen">Họ tên sinh viên:</label>
                    <input type="text" id="hoTen" name="hoTen" value="<?php echo htmlspecialchars($hoTen); ?>" required>
                </div>
                <div class="input-group">
                    <label for="ngaySinh">Ngày sinh:</label>
                    <input type="date" id="ngaySinh" name="ngaySinh" value="<?php echo htmlspecialchars($ngaySinh); ?>"
                        required>
                </div>
                <div class="input-group">
                    <label for="queQuan">Quê quán:</label>
                    <input type="text" id="queQuan" name="queQuan" value="<?php echo htmlspecialchars($queQuan); ?>"
                        required>
                </div>
                <div class="input-group">
                    <label for="lop">Lớp:</label>
                    <input type="text" id="lop" name="lop" value="<?php echo htmlspecialchars($lop); ?>" required>
                </div>
                <button type="submit" class="btn">Tạo sinh viên</button>
            </form>

            <?php if ($result): ?>
            <div class="result-box show">
                <div class="result-title">Thông tin sinh viên:</div>
                <div class="result-content"><?php echo nl2br(htmlspecialchars($resultContent)); ?></div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php 
// Hiển thị thông tin sinh viên ở header
if ($studentInfo): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    let studentInfo = document.getElementById('student-info');
    if (!studentInfo) {
        studentInfo = document.createElement('div');
        studentInfo.id = 'student-info';
        studentInfo.style.cssText = `
            position: absolute;
            top: 10px;
            right: 20px;
            background: rgba(255,255,255,0.9);
            padding: 10px;
            border-radius: 5px;
            font-size: 12px;
            color: #2c3e50;
            max-width: 200px;
        `;
        document.querySelector('.header').style.position = 'relative';
        document.querySelector('.header').appendChild(studentInfo);
    }

    studentInfo.innerHTML = `
        <strong>Thông tin sinh viên:</strong><br>
        Họ tên: <?php echo htmlspecialchars($studentInfo['hoTen']); ?><br>
        Lớp: <?php echo htmlspecialchars($studentInfo['lop']); ?>
    `;
});
</script>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
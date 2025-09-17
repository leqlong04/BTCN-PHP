<?php 
session_start();
include '../includes/header.php';
include '../includes/functions.php';

// Khởi tạo mảng số và trạng thái khóa nếu chưa có
if (!isset($_SESSION['numbers'])) {
    $_SESSION['numbers'] = [];
}
if (!isset($_SESSION['numbers_locked'])) {
    $_SESSION['numbers_locked'] = false;
}

$result = '';
$resultContent = '';

if (($_POST['action'] ?? '') === 'add_number' && $_SESSION['numbers_locked'] === false) {
    $number = (float)$_POST['number'];

    // Nếu nhập 0: không thêm vào danh sách, chỉ hiển thị thống kê hiện có
    if ($number == 0) {
        $result = 'show';
        $resultContent = "Đã nhập số 0. Chương trình dừng!\n\n";
        $resultContent .= "Danh sách số đã nhập:\n";
        $resultContent .= empty($_SESSION['numbers']) ? '(trống)' : implode(', ', $_SESSION['numbers']);
        // Không hiển thị tổng và trung bình theo yêu cầu

        // Khóa nhập cho đến khi reset
        $_SESSION['numbers_locked'] = true;
    } else {
        $_SESSION['numbers'][] = $number;
        $result = 'show';
        $resultContent = "Đã thêm số: $number\n\n";
        $resultContent .= "Danh sách số đã nhập:\n";
        $resultContent .= implode(', ', $_SESSION['numbers']);
        // Không hiển thị tổng và trung bình theo yêu cầu
    }
}

if (($_POST['action'] ?? '') === 'reset_numbers') {
    $_SESSION['numbers'] = [];
    $_SESSION['numbers_locked'] = false;
    $result = 'show';
    $resultContent = 'Đã reset danh sách số!';
}

// Hiển thị danh sách hiện tại
if (empty($result) && !empty($_SESSION['numbers'])) {
    $result = 'show';
    $resultContent = "Danh sách số đã nhập:\n";
    $resultContent .= implode(', ', $_SESSION['numbers']);
    // Không hiển thị tổng và trung bình theo yêu cầu
}
?>

<div class="container">
    <?php include '../includes/sidebar_exercises.php'; ?>

    <div class="main-content">
        <div class="exercise-content active">
            <div class="exercise-title">Bài tập 4: Nhập số cho đến khi nhập 0</div>

            <div class="formula">
                Nhập các số nguyên, nhập 0 để kết thúc
            </div>

            <form method="POST">
                <input type="hidden" name="action" value="add_number">
                <div class="input-group">
                    <label for="number">Nhập số (0 để kết thúc):</label>
                    <input type="number" id="number" name="number" step="1" required
                        <?php echo $_SESSION['numbers_locked'] ? 'disabled' : ''; ?>>
                </div>
                <button type="submit" class="btn" <?php echo $_SESSION['numbers_locked'] ? 'disabled' : ''; ?>>Thêm
                    số</button>
                <?php if ($_SESSION['numbers_locked']) : ?>
                <div class="exercise-description" style="margin-top:8px;color:#c0392b">Nhấn Reset để nhập lại.</div>
                <?php endif; ?>
            </form>

            <form method="POST" style="display: inline;">
                <input type="hidden" name="action" value="reset_numbers">
                <button type="submit" class="btn">Reset</button>
            </form>

            <?php if ($result): ?>
            <div class="result-box show">
                <div class="result-title">Kết quả:</div>
                <div class="result-content"><?php echo nl2br(htmlspecialchars($resultContent)); ?></div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
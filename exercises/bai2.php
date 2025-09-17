<?php 
include '../includes/header.php';
include '../includes/functions.php';

$result = '';
$resultContent = '';
$n1 = 10; // Giá trị mặc định cho phần a
$n2 = 10; // Giá trị mặc định cho phần b

// Xử lý phần a
if (isset($_POST['action']) && $_POST['action'] === 'calculate_series1') {
    $n1 = (int)($_POST['n1'] ?? 0);
    $result = 'show';
    
    if ($n1 < 1) {
        $resultContent = "a) Lỗi: Vui lòng nhập một số nguyên dương hợp lệ!";
    } else {
        $seriesResult = calculateSeries1($n1);
        $resultContent = "a) Tổng chuỗi với n = $n1:\n";
        $resultContent .= "T = " . number_format($seriesResult['sum'], 6);
    }
}

// Xử lý phần b
if (isset($_POST['action']) && $_POST['action'] === 'calculate_series2') {
    $n2 = (int)($_POST['n2'] ?? 0);
    $result = 'show';
    
    if ($n2 < 1) {
        $resultContent = "b) Lỗi: Vui lòng nhập một số nguyên dương hợp lệ!";
    } else {
        $seriesResult = calculateSeries2($n2);
        $resultContent = "b) Tổng chuỗi với n = $n2:\n";
        $resultContent .= "T = " . number_format($seriesResult['sum'], 8);
    }
}
?>

<div class="container">
    <?php include '../includes/sidebar_exercises.php'; ?>
    
    <div class="main-content">
        <div class="exercise-content active">
            <div class="exercise-title">Bài tập 2: Sử dụng vòng lặp không xác định</div>
            <div class="exercise-description">
                Viết chương trình tính tổng chuỗi số sau:
            </div>
            <div class="formula">
                a) T = 1/2 + 2/3 + 3/4 + ... + n/(n+1)<br>
                b) T = 1/2 + 1/4 + 1/6 + ... + 1/(n+2) với điều kiện: e = 1/(n+2) > 0.0001
            </div>
            
            <form method="POST">
                <input type="hidden" name="action" value="calculate_series1">
                <div class="input-group">
                    <label for="n1">Nhập giá trị n (cho phần a):</label>
                    <input type="number" id="n1" name="n1" min="1" max="1000" value="<?php echo htmlspecialchars($n1); ?>" required>
                </div>
                <button type="submit" class="btn">Tính phần a</button>
            </form>
            
            <form method="POST" style="margin-top: 10px;">
                <input type="hidden" name="action" value="calculate_series2">
                <div class="input-group">
                    <label for="n2">Nhập giá trị n (cho phần b):</label>
                    <input type="number" id="n2" name="n2" min="1" max="1000" value="<?php echo htmlspecialchars($n2); ?>" required>
                </div>
                <button type="submit" class="btn">Tính phần b</button>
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

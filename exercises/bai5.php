<?php 
include '../includes/header.php';
include '../includes/functions.php';

$result = '';
$resultContent = '';
$number = $_POST['number'] ?? 6;

if ($_POST['action'] ?? '' === 'check_perfect') {
    $number = (int)$_POST['number'];
    
    if ($number < 1) {
        $result = 'show';
        $resultContent = 'Vui lòng nhập một số nguyên dương!';
    } else {
        $perfectResult = isPerfectNumber($number);
        
        $result = 'show';
        $resultContent = "Kiểm tra số $number:\n\n";
        $resultContent .= "Các ước số thực sự: " . implode(', ', $perfectResult['divisors']) . "\n";
        $resultContent .= "Tổng các ước số: " . $perfectResult['sum'] . "\n\n";
        
        if ($perfectResult['isPerfect']) {
            $resultContent .= "✅ $number LÀ SỐ HOÀN HẢO";
        } else {
            $resultContent .= "❌ $number KHÔNG PHẢI SỐ HOÀN HẢO";
        }
    }
}
?>

<div class="container">
    <?php include '../includes/sidebar_exercises.php'; ?>

    <div class="main-content">
        <div class="exercise-content active">
            <div class="exercise-title">Bài tập 5: Kiểm tra số hoàn hảo</div>

            <div class="formula">
                Số hoàn hảo là số bằng tổng các ước số thực sự của nó
                <br>Ví dụ: 6 = 1 + 2 + 3 (các ước số thực sự của 6)
            </div>

            <form method="POST">
                <input type="hidden" name="action" value="check_perfect">
                <div class="input-group">
                    <label for="number">Nhập số cần kiểm tra:</label>
                    <input type="number" id="number" name="number" min="1" max="10000"
                        value="<?php echo htmlspecialchars($number); ?>" required>
                </div>
                <button type="submit" class="btn">Kiểm tra</button>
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
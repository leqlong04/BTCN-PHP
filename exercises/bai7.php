<?php 
include '../includes/header.php';
include '../includes/functions.php';

$result = '';
$resultContent = '';
$number = $_POST['number'] ?? 12;

if ($_POST['action'] ?? '' === 'find_divisors') {
    $number = (int)$_POST['number'];
    
    if ($number < 1) {
        $result = 'show';
        $resultContent = 'Vui lòng nhập một số nguyên dương!';
    } else {
        $divisors = findDivisors($number);
        
        $result = 'show';
        $resultContent = "Ước số của $number:\n\n";
        $resultContent .= "Các ước số: " . implode(', ', $divisors) . "\n";
        $resultContent .= "\nTổng cộng: " . count($divisors) . " ước số";
        $resultContent .= "\nTổng các ước số: " . array_sum($divisors);
    }
}
?>

<div class="container">
    <?php include '../includes/sidebar_exercises.php'; ?>

    <div class="main-content">
        <div class="exercise-content active">
            <div class="exercise-title">Bài tập 7: Liệt kê ước số</div>
            <div class="exercise-description">
                Liệt kê tất cả các ước số của số nguyên dương n
            </div>
            <div class="formula">
                Ước số của n là các số nguyên dương mà n chia hết cho chúng
                <br>Ví dụ: Ước số của 12 là: 1, 2, 3, 4, 6, 12
            </div>

            <form method="POST">
                <input type="hidden" name="action" value="find_divisors">
                <div class="input-group">
                    <label for="number">Nhập số nguyên dương n:</label>
                    <input type="number" id="number" name="number" min="1" max="10000"
                        value="<?php echo htmlspecialchars($number); ?>" required>
                </div>
                <button type="submit" class="btn">Tìm ước số</button>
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
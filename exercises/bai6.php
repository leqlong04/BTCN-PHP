<?php 
include '../includes/header.php';
include '../includes/functions.php';

$result = '';
$resultContent = '';
$n = $_POST['n'] ?? 5;

if ($_POST['action'] ?? '' === 'calculate_factorial') {
    $n = (int)$_POST['n'];
    
    if ($n < 0) {
        $result = 'show';
        $resultContent = 'Vui lòng nhập một số nguyên không âm!';
    } else {
        $factorial = factorial($n);
        $result = 'show';
        $resultContent = "$n! = $factorial";
    }
}
?>

<div class="container">
    <?php include '../includes/sidebar_exercises.php'; ?>
    
    <div class="main-content">
        <div class="exercise-content active">
            <div class="exercise-title">Bài tập 6: Tính giai thừa</div>
            <div class="exercise-description">
                Viết hàm tính giá trị của n giai thừa (n! = n(n-1)!)
            </div>
            <div class="formula">
                n! = n × (n-1) × (n-2) × ... × 2 × 1
                <br>Ví dụ: 5! = 5 × 4 × 3 × 2 × 1 = 120
            </div>
            
            <form method="POST">
                <input type="hidden" name="action" value="calculate_factorial">
                <div class="input-group">
                    <label for="n">Nhập số n:</label>
                    <input type="number" id="n" name="n" min="0" max="20" value="<?php echo htmlspecialchars($n); ?>" required>
                </div>
                <button type="submit" class="btn">Tính giai thừa</button>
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

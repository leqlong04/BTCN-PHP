<?php 
include '../includes/header.php';
include '../includes/functions.php';

$result = '';
$resultContent = '';
$x = $_POST['x'] ?? 2;
$n = $_POST['n'] ?? 5;

if ($_POST['action'] ?? '' === 'calculate_series3') {
    $x = (float)$_POST['x'];
    $n = (int)$_POST['n'];
    
    if ($n < 1) {
        $result = 'show';
        $resultContent = 'Vui lòng nhập giá trị hợp lệ!';
    } else {
        $seriesResult = calculateSeries($x, $n);
        
        $result = 'show';
        $resultContent = "Tính chuỗi S($x, $n):\n\n";
        $resultContent .= "S($x, $n) = $x + (${x}²/2!) + (${x}³/3!) + ... + (${x}^$n/$n!)\n\n";
        $resultContent .= "Các số hạng:\n";
        
        foreach ($seriesResult['terms'] as $term) {
            $resultContent .= $term['formula'] . " = " . number_format($term['value'], 6) . "\n";
        }
        
        $resultContent .= "\nTổng S($x, $n) = " . number_format($seriesResult['sum'], 6);
    }
}
?>

<div class="container">
    <?php include '../includes/sidebar_exercises.php'; ?>
    
    <div class="main-content">
        <div class="exercise-content active">
            <div class="exercise-title">Bài tập 3: Tính chuỗi S(x,n)</div>
            <div class="exercise-description">
                Nhập vào n. Tính giá trị biểu thức sau:
            </div>
            <div class="formula">
                S(x,n) = x + (x²/2!) + (x³/3!) + ... + (xⁿ/n!)
            </div>
            
            <form method="POST">
                <input type="hidden" name="action" value="calculate_series3">
                <div class="input-group">
                    <label for="x">Nhập giá trị x:</label>
                    <input type="number" id="x" name="x" step="0.1" value="<?php echo htmlspecialchars($x); ?>" required>
                </div>
                <div class="input-group">
                    <label for="n">Nhập giá trị n:</label>
                    <input type="number" id="n" name="n" min="1" max="20" value="<?php echo htmlspecialchars($n); ?>" required>
                </div>
                <button type="submit" class="btn">Tính toán</button>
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

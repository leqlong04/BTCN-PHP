<?php 
include 'includes/header.php';
include 'includes/functions.php';

$result = '';
$resultContent = '';

if ($_POST['action'] ?? '' === 'calculate_primes') {
    $sum = 0;
    $primes = [];
    
    for ($i = 1; $i <= 100; $i++) {
        if (isPrime($i)) {
            $sum += $i;
            $primes[] = $i;
        }
    }
    
    $result = 'show';
    $resultContent = "Tổng các số nguyên tố từ 1 đến 100: $sum\n\n";
    $resultContent .= "Các số nguyên tố tìm được (" . count($primes) . " số):\n";
    $resultContent .= implode(', ', $primes);
    $resultContent .= "\n\nTổng cộng: " . count($primes) . " số nguyên tố";
}
?>

<div class="container">
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="main-content">
        <div class="exercise-content active">
            <div class="exercise-title">Bài tập 1: Tính tổng các số nguyên tố từ 1 đến 100</div>
            <div class="exercise-description">
                Tính và in tổng các số nguyên tố từ 1 đến 100
            </div>
            <div class="formula">
                Tổng = Σ (các số nguyên tố từ 1 đến 100)
            </div>
            
            <form method="POST">
                <input type="hidden" name="action" value="calculate_primes">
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

<?php include 'includes/footer.php'; ?>
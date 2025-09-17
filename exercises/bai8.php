<?php 
session_start();
include '../includes/header.php';
include '../includes/functions.php';

$result = '';
$resultContent = '';

if ($_POST['action'] ?? '' === 'generate_array') {
    $_SESSION['current_array'] = generateRandomArray(10, -100, 100);
    $result = 'show';
    $resultContent = "Mảng đã tạo:\n";
    $resultContent .= "[" . implode(', ', $_SESSION['current_array']) . "]\n\n";
    $resultContent .= "Nhấn 'Phân tích mảng' để xem kết quả";
}

if ($_POST['action'] ?? '' === 'analyze_array') {
    if (!isset($_SESSION['current_array'])) {
        $result = 'show';
        $resultContent = 'Vui lòng tạo mảng trước!';
    } else {
        $analysis = analyzeArray($_SESSION['current_array']);
        
        $result = 'show';
        $resultContent = "Mảng: [" . implode(', ', $_SESSION['current_array']) . "]\n\n";
        $resultContent .= "Số dương (" . count($analysis['positive']) . " số): " . implode(', ', $analysis['positive']) . "\n";
        $resultContent .= "Số âm (" . count($analysis['negative']) . " số): " . implode(', ', $analysis['negative']) . "\n";
        $resultContent .= "Số 0 (" . count($analysis['zero']) . " số): " . implode(', ', $analysis['zero']) . "\n\n";
        $resultContent .= "Tổng: " . $analysis['sum'] . "\n";
        $resultContent .= "Trung bình: " . number_format($analysis['average'], 2);
    }
}
?>

<div class="container">
    <?php include '../includes/sidebar_exercises.php'; ?>
    
    <div class="main-content">
        <div class="exercise-content active">
            <div class="exercise-title">Bài tập 8: Mảng 10 phần tử</div>
           
            <div class="formula">
                Tạo mảng ngẫu nhiên 10 số nguyên, phân loại số dương và số âm
            </div>
            
            <form method="POST" style="display: inline;">
                <input type="hidden" name="action" value="generate_array">
                <button type="submit" class="btn">Tạo và phân tích mảng</button>
            </form>
            
           
            
            <?php if ($result): ?>
            <div class="result-box show">
                <div class="result-title">Kết quả:</div>
                <div class="result-content"><?php echo nl2br(htmlspecialchars($resultContent)); ?></div>
            </div>
            <?php else: ?>
            <div class="result-box show">
                <div class="result-title">Hướng dẫn:</div>
                <div class="result-content">Nhấn "Tạo mảng mới" để bắt đầu</div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

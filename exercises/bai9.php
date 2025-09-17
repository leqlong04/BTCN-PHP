<?php 
include '../includes/header.php';
include '../includes/functions.php';

$result = '';
$resultContent = '';
$seconds = $_POST['seconds'] ?? 3769;

if ($_POST['action'] ?? '' === 'convert_time') {
    $seconds = (int)$_POST['seconds'];
    
    if ($seconds < 0) {
        $result = 'show';
        $resultContent = 'Vui lòng nhập số giây hợp lệ!';
    } else {
        $timeResult = convertSecondsToTime($seconds);
        
        $result = 'show';
        $resultContent = "Chuyển đổi $seconds giây:\n\n";
        $resultContent .= "Tính toán:\n";
        $resultContent .= "- Giờ: $seconds ÷ 3600 = " . $timeResult['hours'] . " giờ\n";
        $resultContent .= "- Phút: ($seconds % 3600) ÷ 60 = " . $timeResult['minutes'] . " phút\n";
        $resultContent .= "- Giây: $seconds % 60 = " . $timeResult['seconds'] . " giây\n\n";
        $resultContent .= "Kết quả: " . $timeResult['formatted'];
    }
}
?>

<div class="container">
    <?php include '../includes/sidebar_exercises.php'; ?>
    
    <div class="main-content">
        <div class="exercise-content active">
            <div class="exercise-title">Bài tập 9: Chuyển đổi thời gian</div>
            <div class="exercise-description">
                Viết chương trình nhập vào một số giây sau đó in ra màn hình thời gian dưới dạng giờ:phút:giây
            </div>
            <div class="formula">
                Ví dụ nhập vào 3769 giây thì in ra màn hình dưới dạng: 01:02:49
                <br>1 giờ = 3600 giây, 1 phút = 60 giây
            </div>
            
            <form method="POST">
                <input type="hidden" name="action" value="convert_time">
                <div class="input-group">
                    <label for="seconds">Nhập số giây:</label>
                    <input type="number" id="seconds" name="seconds" min="0" max="86400" value="<?php echo htmlspecialchars($seconds); ?>" required>
                </div>
                <button type="submit" class="btn">Chuyển đổi</button>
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

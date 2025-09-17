<?php include '../includes/header.php'; ?>

<div class="container">
    <?php include '../includes/sidebar_exercises.php'; ?>
    
    <div class="main-content">
        <div class="exercise-content active">
            <div class="exercise-title">Bài tập 1: Tính tổng các số nguyên tố từ 1 đến 100</div>
            <div class="exercise-description">
                Tính và in tổng các số nguyên tố từ 1 đến 100
            </div>
            <div class="formula">
                Tổng = Σ (các số nguyên tố từ 1 đến 100)
            </div>
            <button class="btn" onclick="calculatePrimes()">Tính toán</button>
            <div class="result-box" id="result1">
                <div class="result-title">Kết quả:</div>
                <div class="result-content" id="resultContent1"></div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

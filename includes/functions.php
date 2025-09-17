<?php
// Hàm kiểm tra số nguyên tố
function isPrime($num) {
    if ($num < 2) return false;
    if ($num === 2) return true;
    if ($num % 2 === 0) return false;
    
    for ($i = 3; $i <= sqrt($num); $i += 2) {
        if ($num % $i === 0) return false;
    }
    return true;
}

// Hàm tính giai thừa
function factorial($n) {
    if ($n === 0 || $n === 1) return 1;
    $result = 1;
    for ($i = 2; $i <= $n; $i++) {
        $result *= $i;
    }
    return $result;
}

// Hàm kiểm tra số hoàn hảo
function isPerfectNumber($num) {
    $divisors = [];
    $sum = 0;
    
    for ($i = 1; $i < $num; $i++) {
        if ($num % $i === 0) {
            $divisors[] = $i;
            $sum += $i;
        }
    }
    
    return [
        'isPerfect' => ($sum === $num),
        'divisors' => $divisors,
        'sum' => $sum
    ];
}

// Hàm tìm tất cả ước số
function findDivisors($num) {
    $divisors = [];
    for ($i = 1; $i <= $num; $i++) {
        if ($num % $i === 0) {
            $divisors[] = $i;
        }
    }
    return $divisors;
}

// Hàm chuyển đổi giây thành HH:MM:SS
function convertSecondsToTime($totalSeconds) {
    $hours = floor($totalSeconds / 3600);
    $minutes = floor(($totalSeconds % 3600) / 60);
    $seconds = $totalSeconds % 60;
    
    return [
        'hours' => $hours,
        'minutes' => $minutes,
        'seconds' => $seconds,
        'formatted' => sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds)
    ];
}

// Hàm tạo mảng ngẫu nhiên
function generateRandomArray($size = 10, $min = -100, $max = 100) {
    $array = [];
    for ($i = 0; $i < $size; $i++) {
        $array[] = rand($min, $max);
    }
    return $array;
}

// Hàm phân tích mảng
function analyzeArray($array) {
    $positive = array_filter($array, function($x) { return $x > 0; });
    $negative = array_filter($array, function($x) { return $x < 0; });
    $zero = array_filter($array, function($x) { return $x === 0; });
    
    return [
        'positive' => array_values($positive),
        'negative' => array_values($negative),
        'zero' => array_values($zero),
        'sum' => array_sum($array),
        'average' => array_sum($array) / count($array)
    ];
}

// Hàm tính chuỗi S(x,n)
function calculateSeries($x, $n) {
    $sum = 0;
    $terms = [];
    
    for ($i = 1; $i <= $n; $i++) {
        $term = pow($x, $i) / factorial($i);
        $sum += $term;
        $terms[] = [
            'term' => $i,
            'formula' => "x^$i/$i!",
            'value' => $term
        ];
    }
    
    return [
        'sum' => $sum,
        'terms' => $terms
    ];
}

// Hàm tính tổng chuỗi n/(n+1)
function calculateSeries1($n) {
    $sum = 0;
    $terms = [];
    
    for ($i = 1; $i <= $n; $i++) {
        $term = $i / ($i + 1);
        $sum += $term;
        $terms[] = [
            'term' => $i,
            'formula' => "$i/" . ($i + 1),
            'value' => $term
        ];
    }
    
    return [
        'sum' => $sum,
        'terms' => $terms
    ];
}

// Hàm tính tổng chuỗi có điều kiện với n cho trước
function calculateSeries2($n) {
    $sum = 0;
    $terms = [];
    
    for ($i = 2; $i <= $n + 2; $i += 2) {
        $term = 1 / $i;
        $sum += $term;
        $terms[] = [
            'n' => $i,
            'formula' => "1/" . $i,
            'value' => $term
        ];
    }
    
    return [
        'sum' => $sum,
        'terms' => $terms
    ];
}

// Class PERSON
class Person {
    protected $hoTen;
    protected $ngaySinh;
    protected $queQuan;
    
    public function __construct($hoTen, $ngaySinh, $queQuan) {
        $this->hoTen = $hoTen;
        $this->ngaySinh = $ngaySinh;
        $this->queQuan = $queQuan;
    }
    
    public function getHoTen() {
        return $this->hoTen;
    }
    
    public function getNgaySinh() {
        return $this->ngaySinh;
    }
    
    public function getQueQuan() {
        return $this->queQuan;
    }
    
    public function getTuoi() {
        $birthDate = new DateTime($this->ngaySinh);
        $today = new DateTime();
        return $today->diff($birthDate)->y;
    }
    
    public function getThongTin() {
        return [
            'hoTen' => $this->hoTen,
            'ngaySinh' => $this->ngaySinh,
            'queQuan' => $this->queQuan,
            'tuoi' => $this->getTuoi()
        ];
    }
}

// Class SINHVIEN kế thừa từ PERSON
class SinhVien extends Person {
    private $lop;
    
    public function __construct($hoTen, $ngaySinh, $queQuan, $lop) {
        parent::__construct($hoTen, $ngaySinh, $queQuan);
        $this->lop = $lop;
    }
    
    public function getLop() {
        return $this->lop;
    }
    
    public function getThongTin() {
        $thongTin = parent::getThongTin();
        $thongTin['lop'] = $this->lop;
        return $thongTin;
    }
}
?>

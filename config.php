<?php
$conn = new mysqli("localhost", "root", "", "mizans_mansion");
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

session_start();

function check_login() {
    if (!isset($_SESSION['admin_id'])) {
        header("Location: index.php");
        exit;
    }
}

function e($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

function month_name_en($m) {
    $months = [
        1=>'January',2=>'February',3=>'March',4=>'April',5=>'May',6=>'June',
        7=>'July',8=>'August',9=>'September',10=>'October',11=>'November',12=>'December'
    ];
    return $months[(int)$m] ?? '';
}

function month_name_bn($m) {
    $months = [
        1=>'জানুয়ারি',2=>'ফেব্রুয়ারি',3=>'মার্চ',4=>'এপ্রিল',5=>'মে',6=>'জুন',
        7=>'জুলাই',8=>'আগস্ট',9=>'সেপ্টেম্বর',10=>'অক্টোবর',11=>'নভেম্বর',12=>'ডিসেম্বর'
    ];
    return $months[(int)$m] ?? '';
}

function calculate_electricity($prev, $curr) {
    $unit = max(0, $curr - $prev);
    $base = $unit * 8.5;
    $vat = $base * 0.05;
    $service = 110;
    $total = $base + $vat + $service;

    return [
        'unit_used' => round($unit, 2),
        'base' => round($base, 2),
        'vat' => round($vat, 2),
        'service' => round($service, 2),
        'total' => round($total, 2)
    ];
}

function get_previous_due($conn, $tenant_id) {
    $tenant_id = (int)$tenant_id;
    $sql = "SELECT due_amount 
            FROM bills 
            WHERE tenant_id = $tenant_id AND due_amount > 0
            ORDER BY bill_year DESC, bill_month DESC, id DESC
            LIMIT 1";
    $res = $conn->query($sql);
    if ($res && $row = $res->fetch_assoc()) {
        return (float)$row['due_amount'];
    }
    return 0;


}

function number_to_bangla_words($number) {

    if ($number == 0) return 'শূন্য';

    $words = [
        1=>'এক',2=>'দুই',3=>'তিন',4=>'চার',5=>'পাঁচ',6=>'ছয়',7=>'সাত',8=>'আট',9=>'নয়',
        10=>'দশ',11=>'এগারো',12=>'বারো',13=>'তেরো',14=>'চৌদ্দ',15=>'পনেরো',
        16=>'ষোল',17=>'সতেরো',18=>'আঠারো',19=>'উনিশ',20=>'বিশ',
        30=>'ত্রিশ',40=>'চল্লিশ',50=>'পঞ্চাশ',60=>'ষাট',70=>'সত্তর',
        80=>'আশি',90=>'নব্বই'
    ];

    $result = '';

    if ($number >= 1000) {
        $thousand = floor($number / 1000);
        $result .= number_to_bangla_words($thousand) . ' হাজার ';
        $number %= 1000;
    }

    if ($number >= 100) {
        $hundred = floor($number / 100);
        $result .= $words[$hundred] . ' শত ';
        $number %= 100;
    }

    if ($number > 20) {
        $tens = floor($number / 10) * 10;
        $result .= $words[$tens] . ' ';
        $number %= 10;
    }

    if ($number > 0) {
        $result .= $words[$number];
    }

    return trim($result);
}

function bn_number($num) {
    $en = ['0','1','2','3','4','5','6','7','8','9'];
    $bn = ['০','১','২','৩','৪','৫','৬','৭','৮','৯'];
    return str_replace($en, $bn, $num);
}
?>
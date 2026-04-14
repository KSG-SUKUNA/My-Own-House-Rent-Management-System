<?php
require_once 'config.php';
check_login();



$month = $_GET['month'] ?? date('n');
$year = $_GET['year'] ?? date('Y');

$res = $conn->query("
SELECT b.*, t.tenant_name, t.flat_no
FROM bills b
JOIN tenants t ON t.id = b.tenant_id
WHERE b.bill_month=$month AND b.bill_year=$year
ORDER BY t.flat_no ASC
");

$rows = [];
while($r = $res->fetch_assoc()){
    $rows[] = $r;
}

$page_title = "Invoice Print";
include 'layout_top.php';
?>

<style>

/* NORMAL VIEW */
.invoice-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
}

.invoice-box {
    border: 1px solid #000;
    padding: 8px;
    font-size: 12px;
    background: #fff;
}

.invoice-box p {
    margin: 2px 0;
}

h4 {
    text-align: center;
    margin: 4px 0;
    font-size: 14px;
}

/* PRINT MODE */
@media print {

    @page {
        size: A4 ;
        margin: 5mm;
    }

    body {
        margin: 0;
    }

    /* HIDE UI */
    .sidebar, .topbar, .no-print {
        display: none !important;
    }

    .content-wrap {
        margin: 0;
        padding: 0;
    }

    /* 🔥 1 ROW 6 COLUMN */
    .invoice-grid {
        grid-template-columns: repeat(3, 2fr);
        gap: 15px;
        page-break-after: always;
    }

    .invoice-box {
        font-size: 12px;
        padding: 5px;
    }

}

</style>

<div class="container-fluid">
<div class="row">

<?php include 'sidebar.php'; ?>

<div class="col-lg-10">
<div class="content-wrap">

<div class="topbar d-flex justify-content-between align-items-center no-print">

<h3>ইনভয়েস প্রিন্ট</h3>

<form class="d-flex gap-2">
    <select name="month" class="form-select" onchange="this.form.submit()">
        <?php for($m=1;$m<=12;$m++): ?>
        <option value="<?php echo $m; ?>" <?php if($m==$month) echo 'selected'; ?>>
            <?php echo month_name_en($m); ?>
        </option>
        <?php endfor; ?>
    </select>

    <input name="year" value="<?php echo $year; ?>" class="form-control" onchange="this.form.submit()">

    
    <button type="button" onclick="window.print()" class="btn btn-success">Print</button>
</form>

</div>

<!-- ========= INVOICE GRID ========= -->
<div class="invoice-grid">

<?php foreach($rows as $r): ?>

<div class="invoice-box">

<u><b><h4>বাড়ি ভাড়া আদায়ের রশিদ</h4></b></u>

<b><p>নাম: <?php echo $r['tenant_name']; ?></p></b>
<b><p>ফ্ল্যাট: <?php echo $r['flat_no']; ?></p></b>
<b><p>মাস: <?php echo month_name_bn($r['bill_month']) . ' ' . $r['bill_year']; ?></p></b>

<hr>

<b>বিদ্যুৎ</b><br>
বর্তমান: <?php echo $r['curr_reading']; ?> KWH<br>
পূর্ব: <?php echo $r['prev_reading']; ?> KWH<br>
ইউনিট: <?php echo $r['unit_used']; ?> UNIT<br>

ইউনিট মূল: <?php echo $r['electricity_base']; ?> TK <b>(Per Unit = 8.50 TK)<br></b>
ভ্যাট(5%): <?php echo $r['electricity_vat']; ?> TK<br>
অন্যান্য বৈদ্যুতিক চার্জ: 110 TK<br>

<b>মোট বিদ্যুৎ বিল: <?php echo round($r['electricity_bill']); ?> TK</b>

<hr>

ভাড়া: <?php echo round($r['rent_bill']); ?> TK<br>
পানি: <?php echo round($r['water_bill']); ?> TK<br>
গ্যাস: <?php echo round($r['gas_bill']); ?> TK<br>
ময়লা: <?php echo round($r['garbage_bill']); ?> TK<br>
ড্যামেজ ফি: <?php echo round($r['damage_fee']); ?> TK<br>
পূর্বের বকেয়া: <?php echo round($r['previous_due']); ?> TK<br>
বর্তমান বকেয়া: <?php echo round($r['due_amount']); ?> TK<br>

<hr>

<?php $total = (int) round($r['total_bill']); ?>

<b>মোট: <?php echo $total; ?> TK ( <?php echo bn_number(round($r['total_bill'])); ?>  টাকা )</b>

<hr>

<b><p>সম্মানিত পরিবারের কাছে মাসের ১০ তারিখের মধ্যে ভাড়া পরিশোধের জন্য বিনীত অনুরোধ করা হচ্ছে</p></b>

</div>

<?php endforeach; ?>

</div>

</div>
</div>
</div>
</div>

<?php include 'layout_bottom.php'; ?>
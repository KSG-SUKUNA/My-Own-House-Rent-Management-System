<?php
require_once 'config.php';
check_login();

$msg = '';

// ✅ UPDATED: allow custom month/year
$month = isset($_POST['month']) ? (int)$_POST['month'] : date('n');
$year = isset($_POST['year']) ? (int)$_POST['year'] : date('Y');

// SAVE
if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $lines = explode("\n", trim($_POST['paste']));

    foreach($lines as $line){

        $line = trim($line);
        if(!$line) continue;

        if(!strpos($line, '=')) continue;

        list($flat, $curr) = explode('=', $line);

        $flat = trim($flat);
        $curr = (float) trim($curr);

        if(!$flat || !$curr) continue;

        $t = $conn->query("SELECT * FROM tenants WHERE flat_no='$flat' LIMIT 1")->fetch_assoc();

        if(!$t) continue;

        $tenant_id = $t['id'];

        // previous
        $last = $conn->query("
        SELECT curr_reading, due_amount
        FROM bills
        WHERE tenant_id=$tenant_id
        ORDER BY bill_year DESC, bill_month DESC
        LIMIT 1
        ");

        $prev = 0;
        $prev_due = 0;

        if($last && $last->num_rows > 0){
            $row = $last->fetch_assoc();
            $prev = $row['curr_reading'];
            $prev_due = $row['due_amount'];
        }

        // electricity
        $unit = max(0, $curr - $prev);
        $base = $unit * 8.5;
        $vat = $base * 0.05;
        $service = 110;
        $elec = $base + $vat + $service;

        $rent = $t['rent_amount'];

        $water = 500;
        $gas = 0;
        $garbage = 150;

        $total = round($rent + $water + $gas + $garbage + $elec + $prev_due);

        // prevent duplicate
        $check = $conn->query("
        SELECT id FROM bills 
        WHERE tenant_id=$tenant_id AND bill_month=$month AND bill_year=$year
        ");

        if($check->num_rows > 0) continue;

        $stmt = $conn->prepare("
        INSERT INTO bills (
        tenant_id, bill_month, bill_year,
        prev_reading, curr_reading, unit_used,
        electricity_base, electricity_vat, electricity_service, electricity_bill,
        rent_bill, water_bill, gas_bill, garbage_bill,
        previous_due, total_bill, amount_paid, due_amount, payment_status
        )
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0, ?, 'due')
        ");

        $stmt->bind_param(
            "iiidddddddddddddd",
            $tenant_id, $month, $year,
            $prev, $curr, $unit,
            $base, $vat, $service, $elec,
            $rent, $water, $gas, $garbage,
            $prev_due, $total, $total
        );

        $stmt->execute();
    }

    $msg = "All bills generated successfully!";
}

$page_title = "Bulk Generate";
include 'layout_top.php';
?>

<div class="container-fluid">
<div class="row">

<?php include 'sidebar.php'; ?>

<div class="col-lg-10">
<div class="content-wrap">

<div class="topbar">
<h3>Smart Meter Paste</h3>
</div>

<div class="glass p-4">

<p class="text-muted">Paste like: <b>101=8808</b></p>

<?php if($msg): ?>
<div class="alert alert-success"><?php echo $msg; ?></div>
<?php endif; ?>

<form method="post">

<!-- ✅ NEW: Month & Year Selector -->
<div class="row mb-3">

    <div class="col-md-3">
        <label>Select Month</label>
        <select name="month" class="form-control" required>
            <?php for($m=1; $m<=12; $m++): ?>
                <option value="<?php echo $m; ?>" <?php if($m == $month) echo 'selected'; ?>>
                    <?php echo date('F', mktime(0,0,0,$m,1)); ?>
                </option>
            <?php endfor; ?>
        </select>
    </div>

    <div class="col-md-3">
        <label>Select Year</label>
        <select name="year" class="form-control" required>
            <?php for($y = date('Y') - 2; $y <= date('Y') + 2; $y++): ?>
                <option value="<?php echo $y; ?>" <?php if($y == $year) echo 'selected'; ?>>
                    <?php echo $y; ?>
                </option>
            <?php endfor; ?>
        </select>
    </div>

</div>

<textarea 
name="paste" 
class="form-control mb-3"
style="height:300px; font-size:16px;"
placeholder="101=8808&#10;102=8454&#10;103=14295"
required></textarea>

<button class="btn btn-primary">
Generate All Bills
</button>

</form>

</div>
</div>
</div>
</div>
</div>

<?php include 'layout_bottom.php'; ?>
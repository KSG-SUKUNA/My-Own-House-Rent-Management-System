<?php
require_once 'config.php';
check_login();

$msg = '';

$tenants = $conn->query("
SELECT id, tenant_name, flat_no, rent_amount 
FROM tenants 
WHERE status='active' 
ORDER BY flat_no ASC
");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $tenant_id = (int)$_POST['tenant_id'];
    $bill_month = (int)$_POST['bill_month'];
    $bill_year = (int)$_POST['bill_year'];

    $curr_reading = (float)$_POST['curr_reading'];

    $water_bill = (float)$_POST['water_bill'];
    $gas_bill = (float)$_POST['gas_bill'];
    $garbage_bill = (float)$_POST['garbage_bill'];
    $damage_fee = (float)($_POST['damage_fee'] ?? 0);
    $note = $_POST['note'];

    $exists = $conn->query("SELECT id FROM bills WHERE tenant_id=$tenant_id AND bill_month=$bill_month AND bill_year=$bill_year");

    if ($exists->num_rows > 0) {
        $msg = "Bill already exists!";
    } else {

        $last = $conn->query("
        SELECT curr_reading, due_amount
        FROM bills 
        WHERE tenant_id=$tenant_id 
        ORDER BY bill_year DESC, bill_month DESC 
        LIMIT 1
        ");

        $prev_reading = 0;
        $previous_due = 0;

        if($last && $last->num_rows > 0){
            $row = $last->fetch_assoc();
            $prev_reading = $row['curr_reading'];
            $previous_due = $row['due_amount'];
        }

        $unit = max(0, $curr_reading - $prev_reading);
        $base = $unit * 8.5;
        $vat = $base * 0.05;
        $service = 110;
        $elec_total = $base + $vat + $service;

        $tenant = $conn->query("SELECT rent_amount FROM tenants WHERE id=$tenant_id")->fetch_assoc();
        $rent_bill = $tenant['rent_amount'];

        $total_bill = round($rent_bill + $water_bill + $gas_bill + $garbage_bill + $damage_fee + $elec_total + $previous_due);

        $stmt = $conn->prepare("
        INSERT INTO bills (
        tenant_id, bill_month, bill_year,
        prev_reading, curr_reading, unit_used,
        electricity_base, electricity_vat, electricity_service, electricity_bill,
        rent_bill, water_bill, gas_bill, garbage_bill, damage_fee,
        previous_due, total_bill, amount_paid, due_amount, payment_status, note
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0, ?, 'due', ?)
        ");

        $stmt->bind_param(
            "iiidddddddddddddds",
            $tenant_id, $bill_month, $bill_year,
            $prev_reading, $curr_reading, $unit,
            $base, $vat, $service, $elec_total,
            $rent_bill, $water_bill, $gas_bill, $garbage_bill, $damage_fee,
            $previous_due, $total_bill, $total_bill, $note
        );

        $stmt->execute();
        $msg = "Bill Generated!";
    }
}

$page_title = "Generate Bill";
include 'layout_top.php';
?>

<div class="container-fluid"><div class="row">
<?php include 'sidebar.php'; ?>

<div class="col-lg-10"><div class="content-wrap">

<div class="topbar"><h3>Generate Bill</h3></div>

<div class="glass p-4">

<?php if($msg): ?>
<div class="alert alert-info"><?php echo $msg; ?></div>
<?php endif; ?>

<form method="post" class="row g-3">

<div class="col-md-4">
<label>Tenant</label>
<select name="tenant_id" id="tenant" class="form-select" required>
<option value="">Select Tenant</option>
<?php while($t = $tenants->fetch_assoc()): ?>
<option value="<?php echo $t['id']; ?>">
<?php echo "{$t['flat_no']} - {$t['tenant_name']} (৳ {$t['rent_amount']})"; ?>
</option>
<?php endwhile; ?>
</select>
</div>

<div class="col-md-4">
<label>Month</label>
<select name="bill_month" class="form-select">
<?php for($m=1;$m<=12;$m++): ?>
<option value="<?php echo $m; ?>"><?php echo month_name_en($m); ?></option>
<?php endfor; ?>
</select>
</div>

<div class="col-md-4">
<label>Year</label>
<input name="bill_year" value="<?php echo date('Y'); ?>" class="form-control">
</div>

<div class="col-md-6">
<label>Current Reading</label>
<input id="curr" name="curr_reading" class="form-control">
</div>

<div class="col-md-6">
<label>Previous Reading</label>
<input id="prev" readonly class="form-control">
</div>

<div class="col-md-4"><label>Water</label><input id="water" name="water_bill" class="form-control"></div>
<div class="col-md-4"><label>Gas</label><input id="gas" name="gas_bill" class="form-control"></div>
<div class="col-md-4"><label>Garbage</label><input id="garbage" name="garbage_bill" class="form-control"></div>

<div class="col-md-4"><label>Damage Fee</label><input id="damage" name="damage_fee" value="0" class="form-control"></div>

<div class="col-md-4"><label>Previous Due</label><input id="due" readonly class="form-control"></div>

<div class="col-md-4"><label>Note</label><input name="note" class="form-control"></div>

<div class="col-md-12">
<div class="alert alert-success">
Total: ৳ <b id="total">0</b>
</div>
</div>

<button class="btn btn-primary">Generate</button>

</form>

</div></div></div></div></div>

<script>
let rent = 0;

document.getElementById('tenant').addEventListener('change', function(){
fetch('get_tenant_data.php?id='+this.value)
.then(res=>res.json())
.then(d=>{
prev.value=d.prev_reading;
water.value=d.water;
gas.value=d.gas;
garbage.value=d.garbage;
due.value=d.due;
rent=d.rent;
calc();
});
});

document.querySelectorAll('#curr,#damage').forEach(el=>{
el.addEventListener('input', calc);
});

function calc(){
let prevv=parseFloat(prev.value)||0;
let currv=parseFloat(curr.value)||0;
let unit=Math.max(0,currv-prevv);
let elec=(unit*8.5)*1.05+110;
let total=rent+(+water.value||0)+(+gas.value||0)+(+garbage.value||0)+(+damage.value||0)+elec+(+due.value||0);
total=Math.round(total);
document.getElementById('total').innerText=total;
}
</script>

<?php include 'layout_bottom.php'; ?>
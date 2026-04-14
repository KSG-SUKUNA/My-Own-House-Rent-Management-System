<?php
require_once 'config.php';
check_login();

$page_title = "Dashboard";

// ✅ GET SELECTED MONTH
$m = isset($_GET['m']) ? (int)$_GET['m'] : date('n');
$y = isset($_GET['y']) ? (int)$_GET['y'] : date('Y');

// ================= SUMMARY =================
$totalTenants = $conn->query("SELECT COUNT(*) total FROM tenants WHERE status='active'")->fetch_assoc()['total'] ?? 0;

$sum = $conn->query("
SELECT
COALESCE(SUM(rent_bill),0) total_rent,
COALESCE(SUM(water_bill),0) total_water,
COALESCE(SUM(gas_bill),0) total_gas,
COALESCE(SUM(garbage_bill),0) total_garbage,
COALESCE(SUM(damage_fee),0) total_damage,
COALESCE(SUM(previous_due),0) total_previous_due,
COALESCE(SUM(electricity_bill),0) total_electricity,
COALESCE(SUM(total_bill),0) grand_total,
COALESCE(SUM(amount_paid),0) total_paid,
COALESCE(SUM(due_amount),0) total_due
FROM bills
WHERE bill_month=$m AND bill_year=$y
")->fetch_assoc();


// ================= CHART DATA =================
$labels = [];
$collected = [];
$due = [];

// ✅ FIXED ANCHOR BASED ON SELECTED MONTH
$anchor = new DateTime("$y-$m-01");

for ($i = 5; $i >= 0; $i--) {

    $dt = clone $anchor;
    $dt->modify("-$i month");

    $mm = (int)$dt->format('n');
    $yy = (int)$dt->format('Y');

    $labels[] = month_name_en($mm);

    $row = $conn->query("
    SELECT 
    COALESCE(SUM(amount_paid),0) paid,
    COALESCE(SUM(due_amount),0) due
    FROM bills 
    WHERE bill_month=$mm AND bill_year=$yy
    ")->fetch_assoc();

    $collected[] = (float)($row['paid'] ?? 0);
    $due[] = (float)($row['due'] ?? 0);
}

include 'layout_top.php';
?>

<div class="container-fluid">
<div class="row">

<?php include 'sidebar.php'; ?>

<div class="col-lg-10">
<div class="content-wrap">

<div class="topbar no-print">
<h3 class="mb-1">Dashboard</h3>
<div class="text-muted">Monthly collection, due, rent, water, gas, garbage, damage and electricity overview.</div>

<form method="get" class="d-flex gap-2 mt-2">
<select name="m" class="form-select" style="width:150px;" onchange="this.form.submit()">
<?php for($i=1;$i<=12;$i++): ?>
<option value="<?php echo $i; ?>" <?php echo ($m==$i)?'selected':''; ?>>
<?php echo month_name_en($i); ?>
</option>
<?php endfor; ?>
</select>

<input name="y" value="<?php echo $y; ?>" class="form-control" style="width:100px;" onchange="this.form.submit()">


</form>

</div>

<!-- ================= STATS ================= -->
<div class="row g-3 mb-4">

<div class="col-md-3">
<div class="stat-card">
<small class="text-muted">Active Tenants</small>
<h3><?php echo $totalTenants; ?></h3>
</div>
</div>

<div class="col-md-3">
<div class="stat-card">
<small class="text-muted">Monthly Total</small>
<h3>৳ <?php echo number_format($sum['grand_total'],2); ?></h3>
</div>
</div>

<div class="col-md-3">
<div class="stat-card">
<small class="text-muted">Collected</small>
<h3 class="text-success">৳ <?php echo number_format($sum['total_paid'],2); ?></h3>
</div>
</div>

<div class="col-md-3">
<div class="stat-card">
<small class="text-muted">Due</small>
<h3 class="text-danger">৳ <?php echo number_format($sum['total_due'],2); ?></h3>
</div>
</div>

</div>

<!-- ================= MAIN ================= -->
<div class="row g-4">

<div class="col-lg-8">
<div class="glass p-4">
<h5 class="mb-3">6 Month Collection vs Due</h5>
<canvas id="chart"></canvas>
</div>
</div>

<div class="col-lg-4">
<div class="glass p-4">
<h5 class="mb-3">Current Month Breakdown</h5>

<div class="d-flex justify-content-between py-2 border-bottom">
<span>Rent</span>
<strong>৳ <?php echo number_format($sum['total_rent'],2); ?></strong>
</div>

<div class="d-flex justify-content-between py-2 border-bottom">
<span>Electricity</span>
<strong>৳ <?php echo number_format($sum['total_electricity'],2); ?></strong>
</div>

<div class="d-flex justify-content-between py-2 border-bottom">
<span>Water</span>
<strong>৳ <?php echo number_format($sum['total_water'],2); ?></strong>
</div>

<div class="d-flex justify-content-between py-2 border-bottom">
<span>Gas</span>
<strong>৳ <?php echo number_format($sum['total_gas'],2); ?></strong>
</div>

<div class="d-flex justify-content-between py-2 border-bottom">
<span>Garbage</span>
<strong>৳ <?php echo number_format($sum['total_garbage'],2); ?></strong>
</div>

<div class="d-flex justify-content-between py-2 border-bottom">
<span>Damage</span>
<strong>৳ <?php echo number_format($sum['total_damage'],2); ?></strong>
</div>

<div class="d-flex justify-content-between py-2">
<span>Previous Due</span>
<strong>৳ <?php echo number_format($sum['total_previous_due'],2); ?></strong>
</div>

</div>
</div>

</div>

</div>
</div>
</div>
</div>

<script>
let labels = <?php echo json_encode($labels); ?>;
let collectedData = <?php echo json_encode($collected); ?>;
let dueData = <?php echo json_encode($due); ?>;

new Chart(document.getElementById('chart'), {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [
        {
            label: 'Collected',
            data: collectedData,
            backgroundColor: 'rgba(0, 200, 83, 0.6)'
        },
        {
            label: 'Due',
            data: dueData,
            backgroundColor: 'rgba(255, 82, 82, 0.6)'
        }
        ]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>

<?php include 'layout_bottom.php'; ?>
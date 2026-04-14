<?php
require_once 'config.php';
check_login();

if (!isset($_GET['id'])) {
    die("Invalid request");
}

$id = (int)$_GET['id'];

$res = $conn->query("SELECT * FROM bills WHERE id = $id LIMIT 1");
if (!$res || $res->num_rows === 0) {
    die("Bill not found");
}
$b = $res->fetch_assoc();

$msg = '';
$msgType = 'danger';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $prev = (float)($_POST['prev'] ?? 0);
    $curr = (float)($_POST['curr'] ?? 0);

    $rent = (float)($_POST['rent'] ?? 0);
    $water = (float)($_POST['water'] ?? 0);
    $gas = (float)($_POST['gas'] ?? 0);
    $garbage = (float)($_POST['garbage'] ?? 0);
    $damage = (float)($_POST['damage'] ?? 0);
    $previous_due = (float)($_POST['previous_due'] ?? 0);
    $paid = (float)($_POST['paid'] ?? 0);

    if ($curr < $prev) {
        $msg = "Current reading cannot be smaller than previous reading.";
    } else {

        $unit = $curr - $prev;
        $base = $unit * 8.5;
        $vat = $base * 0.05;
        $service = 110;
        $electricity = $base + $vat + $service;

        $total = $rent + $water + $gas + $garbage + $damage + $electricity + $previous_due;
        $due = $total - $paid;

        if ($due <= 0) {
            $status = 'paid';
            $due = 0;
        } elseif ($paid > 0) {
            $status = 'partial';
        } else {
            $status = 'due';
        }

        $stmt = $conn->prepare("
            UPDATE bills SET
                prev_reading = ?,
                curr_reading = ?,
                unit_used = ?,
                electricity_base = ?,
                electricity_vat = ?,
                electricity_service = ?,
                electricity_bill = ?,
                damage_fee = ?,   -- ✅ FIXED
                rent_bill = ?,
                water_bill = ?,
                gas_bill = ?,
                garbage_bill = ?,
                previous_due = ?,
                total_bill = ?,
                amount_paid = ?,
                due_amount = ?,
                payment_status = ?
            WHERE id = ?
        ");

        if (!$stmt) {
            $msg = "Prepare failed: " . $conn->error;
        } else {

            $stmt->bind_param(
               
"dddddddddddddddssi",
$prev,
$curr,
$unit,
$base,
$vat,
$service,
$electricity,
$damage,
$rent,
$water,
$gas,
$garbage,
$previous_due,
$total,
$paid,
$due,
$status,
$id

            );

            if ($stmt->execute()) {
                header("Location: bills.php");
                exit;
            } else {
                $msg = "Execute failed: " . $stmt->error;
            }
        }
    }
}

$page_title = "Edit Bill";
include 'layout_top.php';
?>

<div class="container-fluid">
<div class="row">

<?php include 'sidebar.php'; ?>

<div class="col-lg-10">
<div class="content-wrap">

<div class="topbar d-flex justify-content-between align-items-center">
<div>
<h3>Edit Bill</h3>
</div>
<a href="bills.php" class="btn btn-secondary">Back</a>
</div>

<div class="glass p-4">

<?php if ($msg): ?>
<div class="alert alert-danger"><?php echo $msg; ?></div>
<?php endif; ?>

<form method="post" class="row g-3">

<div class="col-md-6">
<label>Current Reading</label>
<input type="number" step="0.01" name="curr" value="<?php echo $b['curr_reading']; ?>" class="form-control">
</div>

<div class="col-md-6">
<label>Previous Reading</label>
<input type="number" step="0.01" name="prev" value="<?php echo $b['prev_reading']; ?>" class="form-control">
</div>

<div class="col-md-4">
<label>Rent</label>
<input name="rent" value="<?php echo $b['rent_bill']; ?>" class="form-control">
</div>

<div class="col-md-4">
<label>Water</label>
<input name="water" value="<?php echo $b['water_bill']; ?>" class="form-control">
</div>

<div class="col-md-4">
<label>Gas</label>
<input name="gas" value="<?php echo $b['gas_bill']; ?>" class="form-control">
</div>

<div class="col-md-4">
<label>Garbage</label>
<input name="garbage" value="<?php echo $b['garbage_bill']; ?>" class="form-control">
</div>

<div class="col-md-4">
<label>Damage Fee</label>
<input name="damage" value="<?php echo $b['damage_fee']; ?>" class="form-control">
</div>

<div class="col-md-4">
<label>Previous Due</label>
<input name="previous_due" value="<?php echo $b['previous_due']; ?>" class="form-control">
</div>

<div class="col-md-4">
<label>Paid</label>
<input name="paid" value="<?php echo $b['amount_paid']; ?>" class="form-control">
</div>

<div class="col-12">
<button class="btn btn-primary">Update Bill</button>
</div>

</form>

</div>
</div>
</div>
</div>
</div>

<?php include 'layout_bottom.php'; ?>
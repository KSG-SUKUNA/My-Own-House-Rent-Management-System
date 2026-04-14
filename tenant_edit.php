<?php
require_once 'config.php';
check_login();

if (!isset($_GET['id'])) {
    die("Invalid request");
}

$id = (int)$_GET['id'];

$t = $conn->query("SELECT * FROM tenants WHERE id=$id")->fetch_assoc();
if (!$t) {
    die("Tenant not found");
}

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = $_POST['tenant_name'];
    $flat = $_POST['flat_no'];
    $phone = $_POST['phone'];
    $rent = (float)$_POST['rent_amount'];

    $water = (float)$_POST['water_default'];
    $gas = (float)$_POST['gas_default'];
    $garbage = (float)$_POST['garbage_default'];

    $stmt = $conn->prepare("
        UPDATE tenants SET 
        tenant_name=?, 
        flat_no=?, 
        phone=?, 
        rent_amount=?,
        water_default=?, 
        gas_default=?, 
        garbage_default=?
        WHERE id=?
    ");

    $stmt->bind_param(
        "sssddddi",
        $name, $flat, $phone, $rent,
        $water, $gas, $garbage, $id
    );

    if ($stmt->execute()) {
        header("Location: tenants.php");
        exit;
    } else {
        $msg = "Error: " . $stmt->error;
    }
}

$page_title = "Edit Tenant";
include 'layout_top.php';
?>

<div class="container-fluid">
<div class="row">

<?php include 'sidebar.php'; ?>

<div class="col-lg-10">
<div class="content-wrap">

<div class="topbar">
<h3>Edit Tenant</h3>
</div>

<div class="glass p-4">

<?php if($msg): ?>
<div class="alert alert-danger"><?php echo $msg; ?></div>
<?php endif; ?>

<form method="post" class="row g-3">

<!-- ROW 1 -->
<div class="col-md-6">
<label class="form-label">Name</label>
<input name="tenant_name" value="<?php echo e($t['tenant_name']); ?>" class="form-control">
</div>

<div class="col-md-6">
<label class="form-label">Flat</label>
<input name="flat_no" value="<?php echo e($t['flat_no']); ?>" class="form-control">
</div>

<!-- ROW 2 -->
<div class="col-md-6">
<label class="form-label">Phone</label>
<input name="phone" value="<?php echo e($t['phone']); ?>" class="form-control">
</div>

<div class="col-md-6">
<label class="form-label">Rent</label>
<input name="rent_amount" value="<?php echo $t['rent_amount']; ?>" class="form-control">
</div>

<!-- ROW 3 -->
<div class="col-md-4">
<label class="form-label">Water</label>
<input name="water_default" value="<?php echo $t['water_default']; ?>" class="form-control">
</div>

<div class="col-md-4">
<label class="form-label">Gas</label>
<input name="gas_default" value="<?php echo $t['gas_default']; ?>" class="form-control">
</div>

<div class="col-md-4">
<label class="form-label">Garbage</label>
<input name="garbage_default" value="<?php echo $t['garbage_default']; ?>" class="form-control">
</div>

<!-- BUTTON -->
<div class="col-12">
<button class="btn btn-primary">Update Tenant</button>
<a href="tenants.php" class="btn btn-secondary">Cancel</a>
</div>

</form>

</div>
</div>
</div>
</div>
</div>

<?php include 'layout_bottom.php'; ?>
<?php
require_once 'config.php';
check_login();

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tenant_name = $_POST['tenant_name'];
    $flat_no = $_POST['flat_no'];
    $phone = $_POST['phone'];
    $nid = $_POST['nid'];
    $meter_no = $_POST['meter_no'];
    $rent_amount = $_POST['rent_amount'];
    $entry_date = $_POST['entry_date'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("
INSERT INTO tenants 
(tenant_name, flat_no, phone, nid, meter_no, rent_amount, entry_date, status, water_default, gas_default, garbage_default)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param(
"sssssissddd",
$tenant_name, $flat_no, $phone, $nid, $meter_no, $rent_amount, $entry_date, $status,
$_POST['water_default'], $_POST['gas_default'], $_POST['garbage_default']
);
    if ($stmt->execute()) {
        $msg = "Tenant added successfully.";
    } else {
        $msg = "Error adding tenant.";
    }
}

$page_title = "Add Tenant";
include 'layout_top.php';
?>
<div class="container-fluid">
    <div class="row">
        <?php include 'sidebar.php'; ?>
        <div class="col-lg-10">
            <div class="content-wrap">
                <div class="topbar no-print"><h3 class="mb-1">Add Tenant</h3></div>

                <div class="glass p-4">
                    <?php if ($msg): ?><div class="alert alert-info"><?php echo e($msg); ?></div><?php endif; ?>
                    <form method="post" class="row g-3">
                        <div class="col-md-6"><label>Name</label><input type="text" name="tenant_name" class="form-control" required></div>
                        <div class="col-md-3"><label>Flat No</label><input type="text" name="flat_no" class="form-control" required></div>
                        <div class="col-md-3"><label>Phone</label><input type="text" name="phone" class="form-control"></div>
                        <div class="col-md-4"><label>NID</label><input type="text" name="nid" class="form-control"></div>
                        <div class="col-md-4"><label>Meter No</label><input type="text" name="meter_no" class="form-control"></div>
                        <div class="col-md-4"><label>Rent Amount</label><input type="number" step="0.01" name="rent_amount" class="form-control" required></div>
                        <div class="col-md-4"><label>Entry Date</label><input type="date" name="entry_date" class="form-control"></div>
                        <div class="col-md-4">
<label>Water Default</label>
<input name="water_default" value="0" class="form-control">
</div>

<div class="col-md-4">
<label>Gas Default</label>
<input name="gas_default" value="0" class="form-control">
</div>

<div class="col-md-4">
<label>Garbage Default</label>
<input name="garbage_default" value="0" class="form-control">
</div>
                        <div class="col-md-4">
                            <label>Status</label>
                            <select name="status" class="form-select">
                                <option value="active">active</option>
                                <option value="inactive">inactive</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <button class="btn btn-primary">Save Tenant</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include 'layout_bottom.php'; ?>
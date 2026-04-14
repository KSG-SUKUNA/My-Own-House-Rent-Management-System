<?php
require_once 'config.php';
check_login();

$page_title = "Tenants";

// 🔍 SEARCH
$search = $_GET['search'] ?? '';

if ($search != '') {
    $search = $conn->real_escape_string($search);
    $res = $conn->query("
        SELECT * FROM tenants 
        WHERE tenant_name LIKE '%$search%' 
        OR flat_no LIKE '%$search%' 
        OR phone LIKE '%$search%'
        ORDER BY id DESC
    ");
} else {
    $res = $conn->query("SELECT * FROM tenants ORDER BY flat_no ASC");
}

include 'layout_top.php';
?>

<div class="container-fluid">
<div class="row">

<?php include 'sidebar.php'; ?>

<div class="col-lg-10">
<div class="content-wrap">

<!-- TOP BAR -->
<div class="topbar d-flex justify-content-between align-items-center">
    <div>
        <h3 class="mb-1">Tenant List</h3>
        <small class="text-muted">Manage all tenants here</small>
    </div>

    <a href="tenant_add.php" class="btn btn-success">
        + Add Tenant
    </a>
</div>

<!-- SEARCH -->
<div class="glass p-3 mb-3">
    <form class="d-flex gap-2">
        <input type="text" name="search" value="<?php echo $search; ?>" 
        class="form-control" placeholder="Search tenant / flat / phone">

        <button class="btn btn-primary">Search</button>
    </form>
</div>

<!-- TABLE -->
<form method="post" action="tenant_delete.php">

<div class="glass p-4">

<div class="table-responsive">

<table class="table table-bordered align-middle">

<thead>
<tr>
<th width="40">
<input type="checkbox" id="selectAll">
</th>
<th>Name</th>
<th>Flat</th>
<th>Phone</th>
<th>Meter</th>
<th>Rent</th>
<th>Water</th>
<th>Gas</th>
<th>Garbage</th>
<th>Status</th>
<th width="120">Action</th>
</tr>
</thead>

<tbody>

<?php if($res && $res->num_rows > 0): ?>

<?php while($r = $res->fetch_assoc()): ?>

<tr>

<td>
<input type="checkbox" name="ids[]" value="<?php echo $r['id']; ?>">
</td>

<td><?php echo e($r['tenant_name']); ?></td>
<td><?php echo e($r['flat_no']); ?></td>
<td><?php echo e($r['phone']); ?></td>
<td><?php echo e($r['meter_no']); ?></td>

<td>৳ <?php echo number_format($r['rent_amount'],2); ?></td>
<td><?php echo number_format($r['water_default'],2); ?></td>
<td><?php echo number_format($r['gas_default'],2); ?></td>
<td><?php echo number_format($r['garbage_default'],2); ?></td>

<td>
<?php if($r['status']=='active'): ?>
<span class="badge bg-success">Active</span>
<?php else: ?>
<span class="badge bg-danger">Inactive</span>
<?php endif; ?>
</td>

<td>
<a href="tenant_edit.php?id=<?php echo $r['id']; ?>" 
class="btn btn-sm btn-primary">Edit</a>
</td>

</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>
<td colspan="11" class="text-center text-muted">
No tenants found
</td>
</tr>

<?php endif; ?>

</tbody>

</table>

</div>

<!-- DELETE BUTTON -->
<div class="mt-3">
<button class="btn btn-danger" 
onclick="return confirm('Delete selected tenants?')">
Delete Selected
</button>
</div>

</div>

</form>

</div>
</div>
</div>
</div>

<!-- SELECT ALL SCRIPT -->
<script>
document.getElementById('selectAll').addEventListener('click', function(){
    document.querySelectorAll('input[name="ids[]"]').forEach(el=>{
        el.checked = this.checked;
    });
});
</script>

<?php include 'layout_bottom.php'; ?>
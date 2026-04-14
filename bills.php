<?php
require_once 'config.php';
check_login();

$page_title = "Bills";

$res = $conn->query("
SELECT b.*, t.tenant_name, t.flat_no
FROM bills b
JOIN tenants t ON t.id = b.tenant_id
ORDER BY b.bill_year DESC, b.bill_month DESC, t.flat_no ASC
");

include 'layout_top.php';
?>

<div class="container-fluid">
<div class="row">

<?php include 'sidebar.php'; ?>

<div class="col-lg-10">
<div class="content-wrap">

<div class="topbar no-print d-flex justify-content-between align-items-center">
    <div>
        <h3 class="mb-1">All Bills</h3>
    </div>

    <a href="invoice.php" class="btn btn-primary">Print Invoices</a>
</div>

<div class="glass p-4">

<div class="table-responsive">

<table class="table table-bordered align-middle">

<thead>
<tr>
<th>Tenant</th>
<th>Flat</th>
<th>Month</th>
<th>Electricity</th>
<th>Rent</th>
<th>Water</th>
<th>Gas</th>
<th>Garbage</th>
<th>Damage</th>
<th>Prev Due</th>
<th>Total</th>
<th>Paid</th>
<th>Due</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php if($res && $res->num_rows > 0): ?>

<?php while($r = $res->fetch_assoc()): ?>

<tr>

<td><?php echo e($r['tenant_name']); ?></td>
<td><?php echo e($r['flat_no']); ?></td>

<td>
<?php echo month_name_en($r['bill_month']) . ' ' . e($r['bill_year']); ?>
</td>

<td><?php echo number_format($r['electricity_bill'],2); ?></td>
<td><?php echo number_format($r['rent_bill'],2); ?></td>
<td><?php echo number_format($r['water_bill'],2); ?></td>
<td><?php echo number_format($r['gas_bill'],2); ?></td>
<td><?php echo number_format($r['garbage_bill'],2); ?></td>
<td><?php echo number_format($r['damage_fee'],2); ?></td>

<td><?php echo number_format($r['previous_due'],2); ?></td>
<td><?php echo number_format(round($r['total_bill'],2)); ?></td>
<td><?php echo number_format($r['amount_paid'],2); ?></td>

<td style="color:red; font-weight:bold;">
<?php echo number_format(round($r['due_amount'],2)); ?>
</td>

<td>
<?php if($r['payment_status']=='paid'): ?>
<span class="badge bg-success">Paid</span>
<?php elseif($r['payment_status']=='partial'): ?>
<span class="badge bg-warning text-dark">Partial</span>
<?php else: ?>
<span class="badge bg-danger">Due</span>
<?php endif; ?>
</td>

<td>
<a href="bill_edit.php?id=<?php echo $r['id']; ?>" 
class="btn btn-sm btn-warning">
Edit
</a>
</td>

</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>
<td colspan="14" class="text-center text-muted">
No bills found
</td>
</tr>

<?php endif; ?>

</tbody>

</table>

</div>
</div>
</div>
</div>
</div>
</div>

<?php include 'layout_bottom.php'; ?>
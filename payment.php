<?php
require_once 'config.php';
check_login();


// ================== SAVE PAYMENT ==================
if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $bill_id = (int)$_POST['bill_id'];
    $amount = (float)$_POST['amount'];

    $b = $conn->query("SELECT * FROM bills WHERE id=$bill_id")->fetch_assoc();

    if(!$b) die("Bill not found");

    $new_paid = $b['amount_paid'] + $amount;
    $new_due = $b['total_bill'] - $new_paid;

    if($new_due <= 0){
        $status = 'paid';
        $new_due = 0;
    }
    elseif($new_paid > 0){
        $status = 'partial';
    } 
    else {
        $status = 'due';
    }

    $stmt = $conn->prepare("
        UPDATE bills SET
        amount_paid=?,
        due_amount=?,
        payment_status=?
        WHERE id=?
    ");

    $stmt->bind_param("ddsi", $new_paid, $new_due, $status, $bill_id);
    $stmt->execute();

    header("Location: payment.php");
    exit;
}


// ================== LOAD DATA ==================
$page_title = "Payments";

$res = $conn->query("
SELECT b.*, t.tenant_name, t.flat_no
FROM bills b
JOIN tenants t ON t.id = b.tenant_id
WHERE b.due_amount > 0
ORDER BY t.flat_no ASC
");

include 'layout_top.php';
?>

<div class="container-fluid">
<div class="row">

<?php include 'sidebar.php'; ?>

<div class="col-lg-10">
<div class="content-wrap">

<div class="topbar">
<h3>Receive Payment</h3>
</div>

<div class="glass p-4">

<div class="table-responsive">
<table class="table table-bordered align-middle">

<thead>
<tr>
<th>Flat</th>
<th>Name</th>
<th>Month</th>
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

<td><?php echo $r['flat_no']; ?></td>

<td><?php echo $r['tenant_name']; ?></td>

<td>
<?php echo month_name_en($r['bill_month'])." ".$r['bill_year']; ?>
</td>

<td><?php echo number_format($r['total_bill'],0); ?></td>

<td><?php echo number_format($r['amount_paid'],0); ?></td>

<td style="color:red;font-weight:bold;">
<?php echo number_format($r['due_amount'],0); ?>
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

<!-- FULL PAYMENT -->
<button 
class="btn btn-success btn-sm"
onclick="payFull(<?php echo $r['id']; ?>, <?php echo $r['due_amount']; ?>)">
Full
</button>

<!-- PARTIAL PAYMENT -->
<button 
class="btn btn-warning btn-sm"
onclick="togglePartial(<?php echo $r['id']; ?>)">
Partial
</button>

</td>

</tr>

<!-- PARTIAL INPUT -->
<tr id="partial_<?php echo $r['id']; ?>" style="display:none;">
<td colspan="8">

<form method="post" class="d-flex gap-2">

<input type="hidden" name="bill_id" value="<?php echo $r['id']; ?>">

<input 
type="number" 
name="amount" 
class="form-control" 
placeholder="Enter partial amount" 
required
>

<button class="btn btn-primary btn-sm">Submit</button>

</form>

</td>
</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>
<td colspan="8" class="text-center text-muted">
No due bills found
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

<script>

// FULL PAYMENT
function payFull(id, due){

    let form = document.createElement('form');
    form.method = 'POST';

    form.innerHTML = `
        <input type="hidden" name="bill_id" value="${id}">
        <input type="hidden" name="amount" value="${due}">
    `;

    document.body.appendChild(form);
    form.submit();
}


// TOGGLE PARTIAL INPUT
function togglePartial(id){

    let row = document.getElementById('partial_' + id);

    if(row.style.display === 'none'){
        row.style.display = '';
    } else {
        row.style.display = 'none';
    }

}

</script>

<?php include 'layout_bottom.php'; ?>
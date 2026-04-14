<?php
require_once 'config.php';
check_login();

$m = $_GET['month'] ?? date('n');
$y = $_GET['year'] ?? date('Y');

$res = $conn->query("
SELECT 
SUM(total_bill) total,
SUM(amount_paid) paid,
SUM(due_amount) due
FROM bills
WHERE bill_month=$m AND bill_year=$y
")->fetch_assoc();
?>

<form>
Month <input name="month" value="<?php echo $m; ?>">
Year <input name="year" value="<?php echo $y; ?>">
<button>View</button>
</form>

<h3>Total: <?php echo $res['total']; ?></h3>
<h3>Paid: <?php echo $res['paid']; ?></h3>
<h3>Due: <?php echo $res['due']; ?></h3>
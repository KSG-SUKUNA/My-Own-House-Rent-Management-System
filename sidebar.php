<?php $current = basename($_SERVER['PHP_SELF']); ?>
<div class="col-lg-2 p-0 no-print">
    <div class="sidebar">
        <h4 class="mb-4">Mizan's Mansion</h4>
        <a href="dashboard.php" class="<?php echo $current=='dashboard.php'?'active':''; ?>">Dashboard</a>
        <a href="tenants.php" class="<?php echo $current=='tenants.php'?'active':''; ?>">Tenants</a>
        <a href="tenant_add.php" class="<?php echo $current=='tenant_add.php'?'active':''; ?>">Add Tenant</a>
        <a href="bill_generate.php" class="<?php echo $current=='bill_generate.php'?'active':''; ?>">Generate Bill</a>
        <a href="bulk_generate.php">Bulk Bill Generate</a>
        <a href="bills.php" class="<?php echo $current=='bills.php'?'active':''; ?>">Bills</a>
        <a href="payment.php" class="<?php echo $current=='payment.php'?'active':''; ?>">Payments</a>
        <a href="invoice.php" class="<?php echo $current=='invoice.php'?'active':''; ?>">Invoice Print</a>
        <a href="logout.php">Logout</a>
    </div>
</div>
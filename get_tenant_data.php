<?php
require_once 'config.php';

$id = (int)$_GET['id'];

// tenant data
$t = $conn->query("SELECT * FROM tenants WHERE id=$id")->fetch_assoc();

// last bill
$last = $conn->query("
SELECT curr_reading, due_amount 
FROM bills 
WHERE tenant_id=$id 
ORDER BY bill_year DESC, bill_month DESC 
LIMIT 1
")->fetch_assoc();

echo json_encode([
    'prev_reading' => $last ? $last['curr_reading'] : 0,
    'due' => $last ? $last['due_amount'] : 0,
    'water' => $t['water_default'],
    'gas' => $t['gas_default'],
    'garbage' => $t['garbage_default']
]);
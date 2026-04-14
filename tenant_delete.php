<?php
require_once 'config.php';
check_login();

if (!isset($_POST['ids'])) {
    header("Location: tenants.php");
    exit;
}

$ids = $_POST['ids'];

foreach ($ids as $id) {
    $id = (int)$id;
    $conn->query("DELETE FROM tenants WHERE id=$id");
}

header("Location: tenants.php");
exit;
<?php
require_once 'config/database.php';
echo "Connected to database.\n";

$tables = ['users', 'members', 'packages', 'payments'];
foreach ($tables as $table) {
    if ($conn->query("SHOW TABLES LIKE '$table'")->num_rows == 0) {
        echo "WARNING: Table '$table' does not exist!\n";
    } else {
        echo "Table '$table' exists.\n";
    }
}

echo "Testing Dashboard Queries:\n";

try {
    $res = $conn->query("SELECT COUNT(*) as count FROM members");
    if($res) echo "Members count: " . $res->fetch_assoc()['count'] . "\n";
    else echo "Members query failed: " . $conn->error . "\n";

    $res = $conn->query("SELECT SUM(jumlah_bayar) as total FROM payments");
    if($res) echo "Payments total: " . ($res->fetch_assoc()['total'] ?? 0) . "\n";
    else echo "Payments query failed: " . $conn->error . "\n";

    $res = $conn->query("SELECT COUNT(*) as count FROM packages");
    if($res) echo "Packages count: " . $res->fetch_assoc()['count'] . "\n";
    else echo "Packages query failed: " . $conn->error . "\n";

} catch (Exception $e) {
    echo "Exception: " . $e->getMessage() . "\n";
}
?>

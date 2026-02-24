<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../includes/auth.php';

echo "<pre>Trying a test query...\n";

try {
    $stmt = $pdo->query("SELECT 1 AS ok");
    $row = $stmt->fetch();
    if ($row) {
        echo "DB OK ✅\nDatabase connection successful!";
    } else {
        echo "Query failed ❌";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}

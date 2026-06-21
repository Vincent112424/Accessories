<?php
$db = new PDO('mysql:host=localhost;dbname=orders', 'root', '');

echo "=== PRODUCTS TABLE ===\n";
$stmt = $db->query('SELECT id, name FROM products LIMIT 5');
while($row = $stmt->fetch()) {
    echo "ID: {$row['id']}, Name: {$row['name']}\n";
}

echo "\n=== ORDERS TABLE ===\n";
$stmt = $db->query('SELECT id, item, status FROM orders ORDER BY id DESC LIMIT 5');
while($row = $stmt->fetch()) {
    echo "ID: {$row['id']}, Item: {$row['item']}, Status: {$row['status']}\n";
}

echo "\n=== JOIN TEST ===\n";
$stmt = $db->query("
    SELECT products.name as product_name, orders.item as order_item, orders.status
    FROM products 
    LEFT JOIN orders ON orders.item = products.name 
    WHERE orders.id IS NOT NULL
    LIMIT 5
");
while($row = $stmt->fetch()) {
    echo "Product: {$row['product_name']}, Order Item: {$row['order_item']}, Status: {$row['status']}\n";
}

echo "\n=== USERS TABLE (latest 5) ===\n";
$stmt = $db->query('SELECT id, fullname, email, role, created_at FROM users ORDER BY id DESC LIMIT 5');
while($row = $stmt->fetch()) {
    echo "ID: {$row['id']}, Name: {$row['fullname']}, Email: {$row['email']}, Role: {$row['role']}, Created: {$row['created_at']}\n";
}

echo "\n=== STOCK RECORDS TABLE CHECK ===\n";
$existsStmt = $db->query("SHOW TABLES LIKE 'stock_records'");
if ($existsStmt && $existsStmt->fetch()) {
    echo "stock_records table exists. Showing latest 5 records...\n";
} else {
    echo "stock_records table DOES NOT exist. Creating it now...\n";
    try {
        $db->exec("CREATE TABLE `stock_records` (
            `id` INT(5) UNSIGNED NOT NULL AUTO_INCREMENT,
            `product_id` INT(5) UNSIGNED NOT NULL,
            `quantity` INT(5) NOT NULL,
            `added_by` VARCHAR(255) NOT NULL,
            `note` TEXT NULL,
            `created_at` DATETIME NULL,
            CONSTRAINT `pk_stock_records` PRIMARY KEY(`id`)
        ) DEFAULT CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci");
        echo "stock_records table created.\n";
    } catch (Throwable $e) {
        echo "Failed to create stock_records: " . $e->getMessage() . "\n";
    }
}

try {
    $stmt = $db->query('SELECT id, product_id, quantity, added_by, created_at, note FROM stock_records ORDER BY id DESC LIMIT 5');
    while($row = $stmt->fetch()) {
        $note = isset($row['note']) ? $row['note'] : '';
        echo "ID: {$row['id']}, Product: {$row['product_id']}, Qty: {$row['quantity']}, By: {$row['added_by']}, When: {$row['created_at']}, Note: {$note}\n";
    }
} catch (Throwable $e) {
    echo "Error selecting from stock_records: " . $e->getMessage() . "\n";
}

echo "\n=== STOCK_HISTORY TABLE CHECK ===\n";
$existsStmt2 = $db->query("SHOW TABLES LIKE 'stock_history'");
if ($existsStmt2 && $existsStmt2->fetch()) {
    echo "stock_history table exists. (skipping SELECT due to prior engine error)\n";
} else {
    echo "stock_history table DOES NOT exist.\n";
}

echo "\n=== MIGRATIONS TABLE ===\n";
$stmt = $db->query('SELECT `version`, `class`, `group`, `namespace`, `time`, `batch` FROM migrations ORDER BY id');
while($row = $stmt->fetch()){
    echo "version: {$row['version']}, class: {$row['class']}, batch: {$row['batch']}\n";
}
?>
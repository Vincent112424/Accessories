<?php
// Direct MySQL restore for staff1@gmail.com into orders.users

$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'orders';

$mysqli = mysqli_connect($host, $user, $pass, $db);
if (!$mysqli) {
    fwrite(STDERR, "DB connect error: " . mysqli_connect_error() . "\n");
    exit(1);
}

$email = 'staff1@gmail.com';
$fullname = 'Staff 1';
$plain = 'staffpass1';
$hash = password_hash($plain, PASSWORD_DEFAULT);
$now = date('Y-m-d H:i:s');

$res = $mysqli->query("SELECT id FROM users WHERE email='" . $mysqli->real_escape_string($email) . "' LIMIT 1");
if (!$res) {
    fwrite(STDERR, "Select error: " . $mysqli->error . "\n");
    exit(1);
}

if ($res->num_rows > 0) {
    $row = $res->fetch_assoc();
    $id = (int)$row['id'];
    $stmt = $mysqli->prepare("UPDATE users SET fullname=?, password=?, role='staff', updated_at=? WHERE id=?");
    $stmt->bind_param('sssi', $fullname, $hash, $now, $id);
    $ok = $stmt->execute();
    if (!$ok) {
        fwrite(STDERR, "Update error: " . $stmt->error . "\n");
        exit(1);
    }
    echo "Updated existing staff account (ID: $id).\n";
} else {
    $stmt = $mysqli->prepare("INSERT INTO users (fullname, email, password, role, created_at, updated_at) VALUES (?, ?, ?, 'staff', ?, ?)");
    $stmt->bind_param('sssss', $fullname, $email, $hash, $now, $now);
    $ok = $stmt->execute();
    if (!$ok) {
        fwrite(STDERR, "Insert error: " . $stmt->error . "\n");
        exit(1);
    }
    echo "Inserted staff account (ID: " . $stmt->insert_id . ").\n";
}

echo "Done.\n";
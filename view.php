<?php
require_once 'config.php';

$id = getRecordId($_GET['id'] ?? 0);
if (!$id) {
    exit('Record not found. <a href="index.php">Back</a>');
}

$stmt = $pdo->prepare('SELECT id, employee_number, full_name, email, department, shift_number FROM employees WHERE id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found. <a href="index.php">Back</a>');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Record Details</title>
<style>
body { font-family: Arial, sans-serif; margin: 20px; }
table { border-collapse: collapse; }
th, td { border: 1px solid #999; padding: 6px 10px; text-align: left; }
.error { color: #b00020; }
</style>
</head>
<body>
<h1>Record Details</h1>
<p><strong>ID:</strong> <?= e($record['id']) ?></p>
<p><strong>Employee Number:</strong> <?= e($record['employee_number']) ?></p>
<p><strong>Full Name:</strong> <?= e($record['full_name']) ?></p>
<p><strong>Email:</strong> <?= e($record['email']) ?></p>
<p><strong>Department:</strong> <?= e($record['department']) ?></p>
<p><strong>Shift Number:</strong> <?= e($record['shift_number']) ?></p>
<p><a href="index.php">Back</a></p>
</body>
</html>

<?php
require_once 'config.php';

$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$id = getRecordId($isPost ? ($_POST['id'] ?? 0) : ($_GET['id'] ?? 0));
if (!$id) {
    exit('Record not found. <a href="index.php">Back</a>');
}

$stmt = $pdo->prepare('SELECT id, employee_number, full_name, email, department, shift_number FROM employees WHERE id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found. <a href="index.php">Back</a>');
}

// Delete only after the confirmation form is submitted with POST.
if ($isPost && isset($_POST['confirm'])) {
    $stmt = $pdo->prepare('DELETE FROM employees WHERE id = :id');
    $stmt->execute(['id' => $id]);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Confirm Delete</title>
<style>
body { font-family: Arial, sans-serif; margin: 20px; }
table { border-collapse: collapse; }
th, td { border: 1px solid #999; padding: 6px 10px; text-align: left; }
.error { color: #b00020; }
</style>
</head>
<body>
<h1>Confirm Deletion</h1>
<p>Are you sure you want to delete this record?</p>
<p><strong>Employee Number:</strong> <?= e($record['employee_number']) ?></p>
<p><strong>Full Name:</strong> <?= e($record['full_name']) ?></p>

<form method="post">
    <input type="hidden" name="id" value="<?= e($id) ?>">
    <button type="submit" name="confirm" value="1">Confirm Delete</button>
    <a href="index.php">Cancel</a>
</form>
</body>
</html>

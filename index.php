<?php
require_once 'config.php';

$records = $pdo->query('SELECT id, employee_number, full_name, email, department, shift_number FROM employees ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Employee Information System</title>
<style>
body { font-family: Arial, sans-serif; margin: 20px; }
table { border-collapse: collapse; }
th, td { border: 1px solid #999; padding: 6px 10px; text-align: left; }
.error { color: #b00020; }
</style>
</head>
<body>
<h1>Employee Information System</h1>
<p><a href="create.php">Add New</a></p>

<?php if (!$records): ?>
    <p>No records found.</p>
<?php else: ?>
    <table>
        <thead>
            <tr><th>ID</th><th>Employee Number</th><th>Full Name</th><th>Email</th><th>Department</th><th>Shift Number</th><th>Actions</th></tr>
        </thead>
        <tbody>
        <?php foreach ($records as $record): ?>
            <tr>
                <td><?= e($record['id']) ?></td>
                <td><?= e($record['employee_number']) ?></td>
                <td><?= e($record['full_name']) ?></td>
                <td><?= e($record['email']) ?></td>
                <td><?= e($record['department']) ?></td>
                <td><?= e($record['shift_number']) ?></td>
                <td>
                    <a href="view.php?id=<?= e($record['id']) ?>">View</a> |
                    <a href="edit.php?id=<?= e($record['id']) ?>">Edit</a> |
                    <a href="delete.php?id=<?= e($record['id']) ?>">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
</body>
</html>

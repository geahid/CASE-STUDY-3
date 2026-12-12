<?php
require_once 'config.php';

$errors = [];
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

$values = $record;

if ($isPost) {
    $values['employee_number'] = postValue('employee_number');
    if ($values['employee_number'] === '') {
        $errors[] = 'Employee Number is required.';
    } elseif (textLength($values['employee_number']) > 30) {
        $errors[] = 'Employee Number must not exceed 30 characters.';
    }
    $values['full_name'] = postValue('full_name');
    if ($values['full_name'] === '') {
        $errors[] = 'Full Name is required.';
    } elseif (textLength($values['full_name']) > 100) {
        $errors[] = 'Full Name must not exceed 100 characters.';
    }
    $values['email'] = postValue('email');
    if ($values['email'] === '') {
        $errors[] = 'Email is required.';
    } elseif (textLength($values['email']) > 100) {
        $errors[] = 'Email must not exceed 100 characters.';
    } elseif (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address.';
    }
    $values['department'] = postValue('department');
    if ($values['department'] === '') {
        $errors[] = 'Department is required.';
    } elseif (textLength($values['department']) > 100) {
        $errors[] = 'Department must not exceed 100 characters.';
    }
    $values['shift_number'] = postValue('shift_number');
    if ($values['shift_number'] === '') {
        $errors[] = 'Shift Number is required.';
    } elseif (!in_array($values['shift_number'], ['1', '2', '3', '4'], true)) {
        $errors[] = 'Shift number must be 1, 2, 3, or 4.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare('UPDATE employees SET employee_number = :employee_number, full_name = :full_name, email = :email, department = :department, shift_number = :shift_number WHERE id = :id');
        $stmt->execute([
            'employee_number' => $values['employee_number'],
            'full_name' => $values['full_name'],
            'email' => $values['email'],
            'department' => $values['department'],
            'shift_number' => (int)$values['shift_number'],
            'id' => $id
        ]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Record</title>
<style>
body { font-family: Arial, sans-serif; margin: 20px; }
table { border-collapse: collapse; }
th, td { border: 1px solid #999; padding: 6px 10px; text-align: left; }
.error { color: #b00020; }
</style>
</head>
<body>
<h1>Edit Record</h1>
<?php if ($errors): ?>
    <ul class="error">
    <?php foreach ($errors as $error): ?>
        <li><?= e($error) ?></li>
    <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post">
<input type="hidden" name="id" value="<?= e($id) ?>">
<p>
    <label for="employee_number">Employee Number</label><br>
    <input type="text" name="employee_number" id="employee_number" maxlength="30" value="<?= e($values['employee_number']) ?>" required>
</p>
<p>
    <label for="full_name">Full Name</label><br>
    <input type="text" name="full_name" id="full_name" maxlength="100" value="<?= e($values['full_name']) ?>" required>
</p>
<p>
    <label for="email">Email</label><br>
    <input type="email" name="email" id="email" maxlength="100" value="<?= e($values['email']) ?>" required>
</p>
<p>
    <label for="department">Department</label><br>
    <input type="text" name="department" id="department" maxlength="100" value="<?= e($values['department']) ?>" required>
</p>
<p>
    <label for="shift_number">Shift Number</label><br>
    <select name="shift_number" id="shift_number" required>
        <option value="">Select shift number</option>
        <?php foreach (['1', '2', '3', '4'] as $option): ?>
            <option value="<?= e($option) ?>"<?= (string)$values['shift_number'] === (string)$option ? ' selected' : '' ?>><?= e($option) ?></option>
        <?php endforeach; ?>
    </select>
</p>
<p><button type="submit">Save Changes</button> <a href="index.php">Cancel</a></p>
</form>
</body>
</html>

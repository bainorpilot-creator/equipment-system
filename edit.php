<?php
require_once 'config.php';

function h($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }

$errors = [];
$values = [
    'equipment_name' => '',
    'brand' => '',
    'storage_location' => '',
    'quantity' => ''
];

// The ID comes from the hidden input on POST, and from the link on GET.
$rawId = ($_SERVER['REQUEST_METHOD'] === 'POST') ? ($_POST['id'] ?? '') : ($_GET['id'] ?? '');
$id = filter_var($rawId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$record = false;

if ($id !== false) {
    $stmt = $pdo->prepare('SELECT id, equipment_name, brand, storage_location, quantity FROM equipment WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $record = $stmt->fetch();
}

if (!$record) {
    http_response_code(404);
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $field => $unused) {
        $values[$field] = (isset($_POST[$field]) && is_string($_POST[$field])) ? trim($_POST[$field]) : '';
    }

    if ($values['equipment_name'] === '') {
        $errors[] = 'Equipment Name is required.';
    } elseif (mb_strlen($values['equipment_name']) > 150) {
        $errors[] = 'Equipment Name must not exceed 150 characters.';
    }
    if ($values['brand'] === '') {
        $errors[] = 'Brand is required.';
    } elseif (mb_strlen($values['brand']) > 100) {
        $errors[] = 'Brand must not exceed 100 characters.';
    }
    if ($values['storage_location'] === '') {
        $errors[] = 'Storage Location is required.';
    } elseif (mb_strlen($values['storage_location']) > 50) {
        $errors[] = 'Storage Location must not exceed 50 characters.';
    }
    if ($values['quantity'] === '') {
        $errors[] = 'Quantity is required.';
    } elseif (!preg_match('/^[0-9]{1,9}$/', $values['quantity'])) {
        $errors[] = 'Quantity must be a whole number greater than or equal to 0.';
    }

    if (count($errors) === 0) {
        $stmt = $pdo->prepare(
            'UPDATE equipment SET equipment_name = :equipment_name, brand = :brand, storage_location = :storage_location, quantity = :quantity WHERE id = :id'
        );
        $stmt->execute([
        ':equipment_name' => $values['equipment_name'],
        ':brand' => $values['brand'],
        ':storage_location' => $values['storage_location'],
        ':quantity' => (int)$values['quantity'],
        ':id' => $id
        ]);
        header('Location: index.php');
        exit;
    }
} else {
    foreach ($values as $field => $unused) {
        $values[$field] = (string)$record[$field];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Edit Equipment</title>
<link rel="stylesheet" href="../system.css">
</head>
<body class="case-equipment">
<?php if (!$record): ?>
<h1>Record not found</h1>
<p>Record not found.</p>
<p><a href="index.php">Back</a></p>
</body>
</html>
<?php else: ?>
<h1>Edit Equipment #<?php echo (int)$record['id']; ?></h1>

<?php if (count($errors) > 0): ?>
<div class="errors">
  <ul>
    <?php foreach ($errors as $error): ?>
    <li><?php echo h($error); ?></li>
    <?php endforeach; ?>
  </ul>
</div>
<?php endif; ?>

<?php /* novalidate lets PHP show its own messages, so the PHP checks can be tested. */ ?>
<form method="post" action="edit.php?id=<?php echo (int)$record['id']; ?>" novalidate>
    <input type="hidden" name="id" value="<?php echo (int)$record['id']; ?>">
    <label for="equipment_name">Equipment Name</label>
    <input type="text" id="equipment_name" name="equipment_name" maxlength="150" value="<?php echo h($values['equipment_name']); ?>" required>
    <label for="brand">Brand</label>
    <input type="text" id="brand" name="brand" maxlength="100" value="<?php echo h($values['brand']); ?>" required>
    <label for="storage_location">Storage Location</label>
    <input type="text" id="storage_location" name="storage_location" maxlength="50" value="<?php echo h($values['storage_location']); ?>" required>
    <label for="quantity">Quantity</label>
    <input type="number" id="quantity" name="quantity" min="0" step="1" value="<?php echo h($values['quantity']); ?>" required>

    <button type="submit">Update</button>
    <a href="index.php">Cancel</a>
</form>
</body>
</html>
<?php endif; ?>
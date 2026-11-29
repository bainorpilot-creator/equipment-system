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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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
            'INSERT INTO equipment (equipment_name, brand, storage_location, quantity) VALUES (:equipment_name, :brand, :storage_location, :quantity)'
        );
        $stmt->execute([
        ':equipment_name' => $values['equipment_name'],
        ':brand' => $values['brand'],
        ':storage_location' => $values['storage_location'],
        ':quantity' => (int)$values['quantity']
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
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Add Equipment</title>
<link rel="stylesheet" href="../system.css">
</head>
<body class="case-equipment">
<h1>Add New Equipment</h1>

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
<form method="post" action="create.php" novalidate>
    <label for="equipment_name">Equipment Name</label>
    <input type="text" id="equipment_name" name="equipment_name" maxlength="150" value="<?php echo h($values['equipment_name']); ?>" required>
    <label for="brand">Brand</label>
    <input type="text" id="brand" name="brand" maxlength="100" value="<?php echo h($values['brand']); ?>" required>
    <label for="storage_location">Storage Location</label>
    <input type="text" id="storage_location" name="storage_location" maxlength="50" value="<?php echo h($values['storage_location']); ?>" required>
    <label for="quantity">Quantity</label>
    <input type="number" id="quantity" name="quantity" min="0" step="1" value="<?php echo h($values['quantity']); ?>" required>

    <button type="submit">Save</button>
    <a href="index.php">Cancel</a>
</form>
</body>
</html>
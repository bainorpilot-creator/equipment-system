<?php
require_once 'config.php';

function h($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$record = false;

if ($id !== false) {
    $stmt = $pdo->prepare('SELECT id, equipment_name, brand, storage_location, quantity FROM equipment WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $record = $stmt->fetch();
}

if (!$record) {
    http_response_code(404);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Equipment Information System</title>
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
<h1>Equipment Details</h1>
<table>
  <tr><th>ID</th><td><?php echo h($record['id']); ?></td></tr>
  <tr><th>Equipment Name</th><td><?php echo h($record['equipment_name']); ?></td></tr>
  <tr><th>Brand</th><td><?php echo h($record['brand']); ?></td></tr>
  <tr><th>Storage Location</th><td><?php echo h($record['storage_location']); ?></td></tr>
  <tr><th>Quantity</th><td><?php echo h($record['quantity']); ?></td></tr>
</table>
<p class="actions">
  <a href="edit.php?id=<?php echo (int)$record['id']; ?>">Edit</a> |
  <a href="index.php">Back</a>
</p>
</body>
</html>
<?php endif; ?>
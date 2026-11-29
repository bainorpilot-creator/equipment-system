<?php
require_once 'config.php';

function h($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }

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
    // Delete only after the confirmation form is submitted.
    $stmt = $pdo->prepare('DELETE FROM equipment WHERE id = :id');
    $stmt->execute([':id' => $id]);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Delete Equipment</title>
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
<h1>Delete Equipment</h1>
<p>Are you sure you want to delete this record? This cannot be undone.</p>
<table>
  <tr><th>ID</th><td><?php echo h($record['id']); ?></td></tr>
  <tr><th>Equipment Name</th><td><?php echo h($record['equipment_name']); ?></td></tr>
  <tr><th>Storage Location</th><td><?php echo h($record['storage_location']); ?></td></tr>
</table>

<form method="post" action="delete.php?id=<?php echo (int)$record['id']; ?>">
    <input type="hidden" name="id" value="<?php echo (int)$record['id']; ?>">
    <button type="submit">Confirm Delete</button>
    <a href="index.php">Cancel</a>
</form>
</body>
</html>
<?php endif; ?>
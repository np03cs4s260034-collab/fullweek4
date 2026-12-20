<?php
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT ResourceID, Title, ResourceImage FROM `Resource` WHERE ResourceID = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM `Resource` WHERE ResourceID = :id');
        $del->execute(['id' => $id]);

        // Remove the image file after the DELETE worked
        if (!empty($record['ResourceImage'])) {
            $path = __DIR__ . '/uploads/' . basename($record['ResourceImage']);
            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Delete Resource</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <!-- Paste your header/nav from index.php here -->
  <main>
    <h1>Delete Resource</h1>

    <?php if ($error): ?>
      <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <p>Are you sure you want to delete
      <strong><?= htmlspecialchars($record['Title']) ?></strong>?</p>

    <form method="post">
      <button type="submit">Yes, delete</button>
      <a href="index.php">Cancel</a>
    </form>
  </main>
  <!-- Paste your footer from index.php here -->
</body>
</html>
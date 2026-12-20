<?php
require __DIR__ . '/connect.php';

$errors = [];
$title = '';
$type = '';
$url = '';
$courseId = '';
$types = ['PDF', 'Video', 'Link'];
$buttonText = 'Add';

$stmt = $pdo->prepare('SELECT CourseID, CourseName FROM Course ORDER BY CourseName');
$stmt->execute();
$courses = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title    = trim($_POST['title'] ?? '');
    $type     = $_POST['type'] ?? '';
    $url      = trim($_POST['url'] ?? '');
    $courseId = $_POST['course_id'] ?? '';

    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required and must be 150 characters or fewer.';
    }
    if (!in_array($type, $types, true)) {
        $errors[] = 'Please choose a valid type.';
    }
    if ($url === '' || mb_strlen($url) > 255 || !filter_var($url, FILTER_VALIDATE_URL)) {
        $errors[] = 'Please enter a valid URL (for example https://example.com).';
    }

    $courseIdInt = filter_var($courseId, FILTER_VALIDATE_INT);
    $validIds = array_map('intval', array_column($courses, 'CourseID'));
    if ($courseIdInt === false || !in_array($courseIdInt, $validIds, true)) {
        $errors[] = 'Please choose a valid course.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare(
            'INSERT INTO `Resource` (Title, ResourceType, URL, UploadDate, CourseID)
             VALUES (:title, :type, :url, CURDATE(), :course_id)'
        );
        $stmt->execute([
            'title'     => $title,
            'type'      => $type,
            'url'       => $url,
            'course_id' => $courseIdInt,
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
  <title>Add Resource</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <!-- Paste your header/nav from index.php here -->
  <main>
    <h1>Add Resource</h1>
    <?php include __DIR__ . '/_form.php'; ?>
    <p><a href="index.php">Back to list</a></p>
  </main>
  <!-- Paste your footer from index.php here -->
</body>
</html>
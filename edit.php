<?php
require __DIR__ . '/connect.php';

$errors = [];
$title = '';
$type = '';
$url = '';
$courseId = '';
$currentImage = null;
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

    // ---------- Secure image upload ----------
    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    $imageFile = null;
    $imagePath = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;
        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    // ---------- Save to the database ----------
    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO `Resource` (Title, ResourceType, URL, UploadDate, CourseID, ResourceImage)
                 VALUES (:title, :type, :url, CURDATE(), :course_id, :image)'
            );
            $stmt->execute([
                'title'     => $title,
                'type'      => $type,
                'url'       => $url,
                'course_id' => $courseIdInt,
                'image'     => $imageFile, // NULL when no file was chosen
            ]);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}
?>
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edit Resource</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <!-- Paste your header/nav from index.php here -->
  <main>
    <h1>Edit Resource</h1>
    <?php include __DIR__ . '/_form.php'; ?>
    <p><a href="index.php">Back to list</a></p>
  </main>
  <!-- Paste your footer from index.php here -->
</body>
</html>
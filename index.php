<?php
require __DIR__ . '/connect.php';

$stmt = $pdo->prepare(
    'SELECT r.ResourceID, r.Title, r.ResourceType, r.URL, r.ResourceImage,
            c.CourseName
     FROM `Resource` r
     LEFT JOIN Course c ON c.CourseID = r.CourseID
     ORDER BY r.ResourceID DESC'
);
$stmt->execute();
$rows = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>LearnHub | Student Learning Resource Platform</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header class="site-header">
    <h1>LearnHub</h1>
    <p>Free study resources for every student</p>
  </header>

  <nav class="site-nav">
    <a href="#courses">Resources</a>
    <a href="add.php">Add Resource</a>
    <a href="#media">Watch &amp; Listen</a>
    <a href="#tips">Study Tips</a>
    <a href="#news">Announcements</a>
  </nav>

  <img class="hero" src="images/hero.svg" alt="Colourful blocks representing different subjects">

  <div class="layout">
    <main>

      <section id="courses">
        <h2>Resources</h2>
        <div class="cards">
          <?php if (!$rows): ?>
            <p>No records found.</p>
          <?php endif; ?>

          <?php foreach ($rows as $row): ?>
            <article class="card">
              <?php if (!empty($row['ResourceImage'])): ?>
                <img src="uploads/<?= rawurlencode($row['ResourceImage']) ?>" alt="">
              <?php endif; ?>
              <h3><?= htmlspecialchars($row['Title']) ?></h3>
              <p>
                <?= htmlspecialchars($row['ResourceType']) ?>
                <?php if (!empty($row['CourseName'])): ?>
                  &middot; <?= htmlspecialchars($row['CourseName']) ?>
                <?php endif; ?>
              </p>
              <p><a href="<?= htmlspecialchars($row['URL']) ?>" target="_blank" rel="noopener">Open resource</a></p>
              <span><?= htmlspecialchars($row['ResourceType']) ?></span>

              <p>
                <a href="edit.php?id=<?= (int) $row['ResourceID'] ?>">Edit</a> |
                <a href="delete.php?id=<?= (int) $row['ResourceID'] ?>">Delete</a>
              </p>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="media">
        <h2>Watch &amp; Listen</h2>
        <figure>
          <video controls width="640">
            <source src="media/lesson.mp4" type="video/mp4">
            Your browser does not support the video tag.
          </video>
          <figcaption>Introduction to the platform.</figcaption>
        </figure>
        <p>Audio lesson:</p>
        <audio controls>
          <source src="media/lesson.mp3" type="audio/mpeg">
          Your browser does not support the audio tag.
        </audio>
      </section>

      <section id="tips">
        <h2>Study Tips</h2>
        <ul>
          <li>Study in 25-minute blocks with short breaks.</li>
          <li>Test yourself instead of rereading notes.</li>
          <li>Start assignments early and ask questions.</li>
        </ul>
      </section>

    </main>

    <aside id="news">
      <h2>Announcements</h2>
      <article>
        <h3>Week 2 workshop</h3>
        <p>Learn PHP arrays and functions.</p>
      </article>
      <article>
        <h3>Exam timetable</h3>
        <p>Check the notice board for dates.</p>
      </article>
    </aside>
  </div>

  <footer class="site-footer">
    <div><h3>LearnHub</h3><p>Built for 5CS045.</p></div>
    <div><h3>Links</h3><p><a href="#courses">Resources</a></p></div>
    <div><h3>Contact</h3><p>help@learnhub.example</p></div>
  </footer>

</body>
</html>
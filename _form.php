<?php if ($errors): ?>
  <ul class="errors">
    <?php foreach ($errors as $error): ?>
      <li><?= htmlspecialchars($error) ?></li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>

<form method="post">
  <label for="title">Title</label>
  <input type="text" id="title" name="title"
         value="<?= htmlspecialchars($title) ?>">

  <label for="type">Type</label>
  <select id="type" name="type">
    <option value="">-- Choose --</option>
    <?php foreach ($types as $t): ?>
      <option value="<?= htmlspecialchars($t) ?>"
        <?= $type === $t ? 'selected' : '' ?>>
        <?= htmlspecialchars($t) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <label for="url">URL</label>
  <input type="text" id="url" name="url"
         value="<?= htmlspecialchars($url) ?>">

  <label for="course_id">Course</label>
  <select id="course_id" name="course_id">
    <option value="">-- Choose --</option>
    <?php foreach ($courses as $c): ?>
      <option value="<?= (int) $c['CourseID'] ?>"
        <?= (string) $courseId === (string) $c['CourseID'] ? 'selected' : '' ?>>
        <?= htmlspecialchars($c['CourseName']) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <button type="submit"><?= htmlspecialchars($buttonText) ?></button>
</form>
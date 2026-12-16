<?php
require 'session_config.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$search = trim($_GET['q'] ?? '');
$courseId = filter_var(
    $_GET['course'] ?? '',
    FILTER_VALIDATE_INT
);
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$params = [];
if ($search !== '') {
    // Native prepared statements cannot reuse one named placeholder.
    $where[] = '(r.ResourceTitle LIKE :search1 OR r.Description LIKE :search2 OR c.CourseTitle LIKE :search3)';
    $params['search1'] = '%' . $search . '%';
    $params['search2'] = '%' . $search . '%';
    $params['search3'] = '%' . $search . '%';
}
if ($courseId !== false && $courseId > 0) {
    $where[] = 'r.CourseID = :course';
    $params['course'] = $courseId;
}
// $where holds only fixed SQL text; every user value is bound below.
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM WS3_Resource r
             INNER JOIN WS3_Course c ON r.CourseID = c.CourseID';

// Count with the SAME FROM, JOIN and WHERE.
$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));

// Fix an out-of-range page before working out the offset.
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT r.ResourceID, r.CourseID, r.ResourceTitle, r.Description,
               r.Category, c.CourseTitle, r.ThumbnailFile'
     . $fromSql . $whereSql
     . ' ORDER BY r.ResourceID DESC'
     . ' LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$resources = $stmt->fetchAll();

// The courses for the filter dropdown
$courses = $pdo->query(
    'SELECT CourseID, CourseTitle FROM WS3_Course
     ORDER BY CourseTitle'
)->fetchAll();

// Filter Beginner courses in SQL
$stmtBeginner = $pdo->prepare("
    SELECT
        CourseID,
        CourseTitle AS title,
        Description AS description,
        Level AS level
    FROM WS3_Course
    WHERE Level = :level
    ORDER BY CourseID ASC
");
$stmtBeginner->execute([':level' => 'Beginner']);
$beginnerCourses = $stmtBeginner->fetchAll();

// Courses for Course at a Glance
$stmtCourses = $pdo->prepare("
    SELECT CourseTitle AS title, DurationWeeks AS weeks
    FROM WS3_Course
    ORDER BY CourseID ASC
");
$stmtCourses->execute();
$allCourses = $stmtCourses->fetchAll();

// Total in SQL instead of array_sum()
$totalWeeks = (int) $pdo->query(
    'SELECT COALESCE(SUM(DurationWeeks), 0) FROM WS3_Course'
)->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Student Learning Resource Platform</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>

  <!-- HEADER -->
  <header class="site-header">
    <h1 class="logo">Student Learning Resource Platform</h1>
    <p class="tagline">Learn. Practice. Grow.</p>
  </header>

  <!-- NAVIGATION -->
  <nav class="site-nav">
    <ul>
      <li><a href="index.php#home">Home</a></li>
      <li><a href="index.php#resources">Resources</a></li>
      <li><a href="index.php#courses">Courses</a></li>
      <li><a href="add.php">Add Resource</a></li>
      <li><a href="index.php#about">About</a></li>
      <?php if (isset($_SESSION['user_id'])): ?>
        <li><span class="nav-user">Hello, <?= htmlspecialchars($_SESSION['username']) ?></span></li>
        <li><a href="logout.php">Logout</a></li>
      <?php else: ?>
        <li><a href="login.php">Login</a></li>
        <li><a href="register.php">Register</a></li>
      <?php endif; ?>
    </ul>
  </nav>

  <!-- MAIN CONTENT -->
  <main class="layout">

    <div class="main-content">

      <!-- WELCOME SECTION -->
      <section id="home" class="welcome">
        <h2>Welcome to Student Learning Resource Platform</h2>
        <p>
          Student Learning Resource Platform is a free learning platform where students can find study
          notes, video courses, and helpful academic resources all in one place.
        </p>
      </section>

      <!-- BEGINNER COURSES SECTION -->
      <section id="beginner-courses">
        <h2>Beginner Courses</h2>

        <?php if (!$beginnerCourses): ?>
          <p>No records found.</p>
        <?php endif; ?>

        <?php foreach ($beginnerCourses as $course): ?>
          <article class="card">
            <img src="<?= htmlspecialchars($course['CourseID'] . '.png') ?>"
                 alt="<?= htmlspecialchars($course['title']) ?>">
            <h3><?= htmlspecialchars($course['title']) ?></h3>
            <p><?= htmlspecialchars($course['description']) ?></p>
            <p>Level: <?= htmlspecialchars($course['level']) ?></p>
          </article>
        <?php endforeach; ?>
      </section>

      <!-- COURSE AT A GLANCE SECTION -->
      <section id="course-glance">
        <h2>Course at a Glance</h2>

        <?php if (!$allCourses): ?>
          <p>No records found.</p>
        <?php else: ?>
          <ul>
            <?php foreach ($allCourses as $course): ?>
              <li><?= htmlspecialchars($course['title'] . ' (' . formatDuration((int) $course['weeks']) . ')') ?></li>
            <?php endforeach; ?>
          </ul>
          <p>Total study time: <?= htmlspecialchars(formatDuration($totalWeeks)) ?></p>
        <?php endif; ?>
      </section>

      <!-- RESOURCES SECTION -->
      <section id="resources">
        <h2>Learning Resources</h2>

        <form method="get" action="index.php">
          <input type="search" name="q" placeholder="Search resources"
                 value="<?= htmlspecialchars($search) ?>">

          <select name="course">
            <option value="">All courses</option>
            <?php foreach ($courses as $c): ?>
              <option value="<?= (int) $c['CourseID'] ?>"
                <?= (int) $c['CourseID'] === $courseId ? 'selected' : '' ?>>
                <?= htmlspecialchars($c['CourseTitle']) ?>
              </option>
            <?php endforeach; ?>
          </select>

          <button type="submit">Search</button>
          <a href="index.php">Reset</a>
        </form>

        <section class="resource-grid">
          <?php if (!$resources): ?>
            <p>No records found.</p>
          <?php endif; ?>

          <?php foreach ($resources as $row): ?>
            <?php
              $imgSrc = !empty($row['ThumbnailFile'])
                  ? 'uploads/' . rawurlencode(basename($row['ThumbnailFile']))
                  : $row['CourseID'] . '.png';
            ?>
            <article class="card">
              <figure>
                <img src="<?= htmlspecialchars($imgSrc) ?>"
                     alt="<?= htmlspecialchars($row['ResourceTitle']) ?>" />
                <figcaption><?= htmlspecialchars($row['CourseTitle']) ?></figcaption>
              </figure>

              <h3><?= htmlspecialchars($row['ResourceTitle']) ?></h3>

              <p><?= htmlspecialchars($row['Description'] ?? '') ?></p>

              <p class="list-title">
                Category: <?= htmlspecialchars($row['Category']) ?>
              </p>

              <p>
                <a href="edit.php?id=<?= (int) $row['ResourceID'] ?>">Edit</a> |
                <a href="delete.php?id=<?= (int) $row['ResourceID'] ?>">Delete</a>
              </p>
            </article>
          <?php endforeach; ?>
        </section>

        <?php
        // Keep the search and filter values in every page link.
        for ($i = 1; $i <= $totalPages; $i++) {
            $linkParams = ['page' => $i];
            if ($search !== '') {
                $linkParams['q'] = $search;
            }
            if ($courseId !== false && $courseId > 0) {
                $linkParams['course'] = $courseId;
            }
            $url = 'index.php?' . http_build_query($linkParams);
            echo '<a href="' . htmlspecialchars($url) . '">' . $i . '</a> ';
        }
        ?>
      </section>

      <!-- COURSES SECTION -->
      <section id="courses">
        <h2>Popular Courses</h2>
        <article class="course">
          <figure>
            <img src="4.png" alt="Basics of Website Development banner with code brackets" />
            <figcaption>Basics of Website Development</figcaption>
          </figure>
          <h3>Web Development</h3>
          <p>Build web pages using HTML and CSS.</p>
        </article>
        <article class="course">
          <figure>
            <img src="5.png" alt="Blue database cylinder icon for the database basics course" />
            <figcaption>Basics of Database</figcaption>
          </figure>
          <h3>Database Basics</h3>
          <p>Learn tables, queries and the SQL language.</p>
        </article>
      </section>

      <!-- MEDIA SECTION -->
      <section id="media">
        <h2>Watch &amp; Listen</h2>

        <article class="card">
          <figure>
            <video src="vedio.mp4" controls preload="metadata">
              Your browser does not support the video tag.
            </video>
            <figcaption>Video lesson preview</figcaption>
          </figure>

          <figure>
            <audio src="audio.mp3" controls preload="metadata">
              Your browser does not support the audio tag.
            </audio>
            <figcaption>Study tip audio</figcaption>
          </figure>

          <p class="list-title">Cisco</p>
        </article>
      </section>

      <!-- ABOUT SECTION -->
      <section id="about">
        <h2>About Us</h2>
        <p>
          Student Learning Resource Platform was made to help students study in a simple and organized
          way. All materials are free and easy to follow.
        </p>
      </section>

    </div>

    <!-- SIDEBAR -->
    <aside class="sidebar">
      <h2>Study Corner</h2>

      <section>
        <h3>Quick Links</h3>
        <ul>
          <li><a href="index.php#resources">Notes Library</a></li>
          <li><a href="index.php#courses">Course List</a></li>
          <li><a href="add.php">Add Resource</a></li>
          <li><a href="index.php#about">About Student Learning Resource Platform</a></li>
        </ul>
      </section>

      <section>
        <h3>This Week</h3>
        <ul>
          <li>Mon &mdash; C++ notes</li>
          <li>Wed &mdash; Networking quiz</li>
          <li>Fri &mdash; Python practice</li>
        </ul>
      </section>

      <section>
        <h3>Study Tip</h3>
        <p>Study for 25 minutes, then take a 5 minute break.</p>
      </section>
    </aside>

  </main>

  <!-- FOOTER -->
  <footer class="site-footer">
    <p>Made for learning purposes.</p>
  </footer>

</body>
</html>
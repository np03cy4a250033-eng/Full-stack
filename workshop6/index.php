<?php
require 'session_config.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';
require __DIR__ . '/blade.php';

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

// Keep the search and filter values in every page link.
$pageLinks = [];
for ($i = 1; $i <= $totalPages; $i++) {
    $linkParams = ['page' => $i];
    if ($search !== '') {
        $linkParams['q'] = $search;
    }
    if ($courseId !== false && $courseId > 0) {
        $linkParams['course'] = $courseId;
    }
    $pageLinks[$i] = 'index.php?' . http_build_query($linkParams);
}

echo $blade->run('index', [
    'search' => $search,
    'courseId' => $courseId,
    'courses' => $courses,
    'beginnerCourses' => $beginnerCourses,
    'allCourses' => $allCourses,
    'totalWeeks' => $totalWeeks,
    'resources' => $resources,
    'pageLinks' => $pageLinks,
]);

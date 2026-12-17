<?php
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
    $where[] = 'r.Title LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($courseId !== false && $courseId > 0) {
    $where[] = 'r.CourseID = :course';
    $params['course'] = $courseId;
}
// $where holds only fixed SQL text; every user value is bound below.
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM Resource r
             INNER JOIN Course c ON r.CourseID = c.CourseID
             INNER JOIN ResourceType t ON r.TypeID = t.TypeID';

// Count with the SAME FROM, JOIN and WHERE.
$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));

// Fix an out-of-range page before working out the offset.
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT r.ResourceID, r.Title, r.Url, c.CourseName,
               t.TypeName, r.ThumbnailFile'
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
    'SELECT CourseID, CourseName FROM Course
     ORDER BY CourseName'
)->fetchAll();

$pageTitle = 'Resources';
require __DIR__ . '/header.php';
?>

<h2>Study Resources</h2>

<form method="get" action="index.php" class="search-form">
    <input type="search" name="q" placeholder="Search resources"
           value="<?= htmlspecialchars($search) ?>">

    <select name="course">
        <option value="">All courses</option>
        <?php foreach ($courses as $c): ?>
            <option value="<?= (int) $c['CourseID'] ?>"
                <?= (int) $c['CourseID'] === $courseId ? 'selected' : '' ?>>
                <?= htmlspecialchars($c['CourseName']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Search</button>
    <a href="index.php">Reset</a>
</form>

<section class="card-grid">
<?php if (!$resources): ?>
    <p>No records found.</p>
<?php endif; ?>
<?php foreach ($resources as $row): ?>
    <article class="card">
        <?php if (!empty($row['ThumbnailFile'])): ?>
            <img
                src="uploads/<?= rawurlencode($row['ThumbnailFile']) ?>"
                alt="<?= htmlspecialchars($row['Title']) ?>"
            >
        <?php else: ?>
            <img src="images/library.svg" alt="">
        <?php endif; ?>
        <div class="card-body">
            <h3><?= htmlspecialchars($row['Title']) ?></h3>
            <p><?= htmlspecialchars($row['CourseName']) ?></p>
            <span class="tag"><?= htmlspecialchars($row['TypeName']) ?></span>
            <?php if (!empty($row['Url'])): ?>
                <p><a href="<?= htmlspecialchars($row['Url']) ?>" target="_blank" rel="noopener">Open link</a></p>
            <?php endif; ?>
            <p class="card-actions">
                <a href="edit.php?id=<?= (int) $row['ResourceID'] ?>">Edit</a>
                <a href="delete.php?id=<?= (int) $row['ResourceID'] ?>">Delete</a>
            </p>
        </div>
    </article>
<?php endforeach; ?>
</section>

<nav class="pagination" aria-label="Pages">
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
    $class = $i === $page ? ' class="current"' : '';
    echo '<a href="' . htmlspecialchars($url) . '"' . $class . '>' . $i . '</a> ';
}
?>
</nav>

<?php require __DIR__ . '/footer.php'; ?>

<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT ResourceID, Title, Url, CourseID, TypeID, ThumbnailFile
     FROM Resource WHERE ResourceID = :id'
);
$stmt->execute(['id' => $id]);
$resource = $stmt->fetch();
if (!$resource) {
    exit('Record not found.');
}

$errors = [];
$title = $resource['Title'];
$url = $resource['Url'] ?? '';
$courseId = (int) $resource['CourseID'];
$typeId = (int) $resource['TypeID'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $url = trim($_POST['url'] ?? '');
    $courseId = filter_var($_POST['course_id'] ?? '', FILTER_VALIDATE_INT);
    $typeId = filter_var($_POST['type_id'] ?? '', FILTER_VALIDATE_INT);

    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required and must be 150 characters or fewer.';
    }

    if ($url !== '' && (mb_strlen($url) > 255
        || !filter_var($url, FILTER_VALIDATE_URL))) {
        $errors[] = 'Enter a valid link (up to 255 characters) or leave it empty.';
    }

    if ($courseId === false || $courseId < 1) {
        $errors[] = 'Please choose a valid course.';
    } else {
        $check = $pdo->prepare('SELECT COUNT(*) FROM Course WHERE CourseID = :id');
        $check->execute(['id' => $courseId]);
        if (!$check->fetchColumn()) {
            $errors[] = 'Please choose an existing course.';
        }
    }

    if ($typeId === false || $typeId < 1) {
        $errors[] = 'Please choose a valid resource type.';
    } else {
        $check = $pdo->prepare('SELECT COUNT(*) FROM ResourceType WHERE TypeID = :id');
        $check->execute(['id' => $typeId]);
        if (!$check->fetchColumn()) {
            $errors[] = 'Please choose an existing resource type.';
        }
    }

    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    $thumbnailFile = null;
    $uploadedPath = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;

    // 1. Validate only. Nothing is saved yet.
    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']); // the real type
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    // 2. Move the file only when every check has passed.
    if (!$errors && $mime !== null) {
        $thumbnailFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $uploadedPath = __DIR__ . '/uploads/' . $thumbnailFile;
        if (!move_uploaded_file($file['tmp_name'], $uploadedPath)) {
            $errors[] = 'The image could not be saved.';
            $thumbnailFile = null;
            $uploadedPath = null;
        }
    }

    // 3. Save to the database.
    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE Resource
                 SET Title = :title, Url = :url, CourseID = :course,
                     TypeID = :type,
                     ThumbnailFile = COALESCE(:thumbnail, ThumbnailFile)
                 WHERE ResourceID = :id'
            );
            $stmt->execute([
                'title' => $title,
                'url' => $url === '' ? null : $url,
                'course' => $courseId,
                'type' => $typeId,
                'thumbnail' => $thumbnailFile, // NULL = keep the current image
                'id' => $id,
            ]);

            // The update worked: now remove the old image, if a new one was saved.
            if ($thumbnailFile !== null && !empty($resource['ThumbnailFile'])) {
                $oldPath = __DIR__ . '/uploads/'
                    . basename($resource['ThumbnailFile']);
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($uploadedPath !== null && is_file($uploadedPath)) {
                unlink($uploadedPath); // remove the unused new upload
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

// The dropdown lists
$courses = $pdo->query(
    'SELECT CourseID, CourseName FROM Course ORDER BY CourseName'
)->fetchAll();
$types = $pdo->query(
    'SELECT TypeID, TypeName FROM ResourceType ORDER BY TypeName'
)->fetchAll();

$pageTitle = 'Edit resource';
require __DIR__ . '/header.php';
?>

<h2>Edit resource</h2>

<?php if ($errors): ?>
    <ul class="errors">
    <?php foreach ($errors as $error): ?>
        <li><?= htmlspecialchars($error) ?></li>
    <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">
    <label for="title">Title</label>
    <input type="text" id="title" name="title"
           value="<?= htmlspecialchars($title) ?>">

    <label for="url">Link (optional)</label>
    <input type="text" id="url" name="url"
           value="<?= htmlspecialchars($url) ?>">

    <label for="course_id">Course</label>
    <select id="course_id" name="course_id">
        <option value="">-- Choose a course --</option>
        <?php foreach ($courses as $c): ?>
            <option value="<?= (int) $c['CourseID'] ?>"
                <?= (int) $c['CourseID'] === $courseId ? 'selected' : '' ?>>
                <?= htmlspecialchars($c['CourseName']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="type_id">Type</label>
    <select id="type_id" name="type_id">
        <option value="">-- Choose a type --</option>
        <?php foreach ($types as $t): ?>
            <option value="<?= (int) $t['TypeID'] ?>"
                <?= (int) $t['TypeID'] === $typeId ? 'selected' : '' ?>>
                <?= htmlspecialchars($t['TypeName']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <?php if (!empty($resource['ThumbnailFile'])): ?>
        <p>Current image:</p>
        <img class="current-image"
             src="uploads/<?= rawurlencode($resource['ThumbnailFile']) ?>"
             alt="<?= htmlspecialchars($resource['Title']) ?>">
    <?php endif; ?>

    <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
    <input type="file" id="file" name="file"
           accept="image/jpeg,image/png,image/webp">

    <button type="submit">Save changes</button>
</form>

<p><a href="index.php">Back to resources</a></p>

<?php require __DIR__ . '/footer.php'; ?>

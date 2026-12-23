<?php

require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM Resource WHERE ResourceID = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$types = ['Slides', 'Video', 'Code', 'PDF'];
$modules = $pdo->query('SELECT * FROM Module ORDER BY ModuleID')->fetchAll();
$moduleIds = array_map('intval', array_column($modules, 'ModuleID'));

$errors = [];
$title = $record['Title'];
$type = $record['ResourceType'];
$fileUrl = $record['FileUrl'];
$duration = $record['DurationMinutes'];
$moduleId = $record['ModuleID'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title    = trim($_POST['title'] ?? '');
    $type     = $_POST['type'] ?? '';
    $fileUrl  = trim($_POST['file_url'] ?? '');
    $duration = trim($_POST['duration'] ?? '');
    $moduleId = $_POST['module_id'] ?? '';

    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required (maximum 150 characters).';
    }
    if (!in_array($type, $types, true)) {
        $errors[] = 'Choose a resource type.';
    }
    if ($fileUrl === '' || mb_strlen($fileUrl) > 255) {
        $errors[] = 'File URL is required (maximum 255 characters).';
    }
    if (filter_var($duration, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) === false) {
        $errors[] = 'Duration must be a whole number above 0.';
    }
    if (!in_array((int) $moduleId, $moduleIds, true)) {
        $errors[] = 'Choose a module.';
    }

    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $imageFile = null;
    $imagePath = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please use an image under 2 MB.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $mime = getimagesize($file['tmp_name'])['mime'] ?? '';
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

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE Resource
                 SET ModuleID = :module, Title = :title, ResourceType = :type,
                     FileUrl = :url, DurationMinutes = :duration,
                     ResourceImage = COALESCE(:image, ResourceImage)
                 WHERE ResourceID = :id'
            );
            $stmt->execute([
                'module'   => (int) $moduleId,
                'title'    => $title,
                'type'     => $type,
                'url'      => $fileUrl,
                'duration' => (int) $duration,
                'image'    => $imageFile,
                'id'       => $id,
            ]);

            if ($imageFile !== null && !empty($record['ResourceImage'])) {
                $oldPath = __DIR__ . '/uploads/' . basename($record['ResourceImage']);
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }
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
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Resource</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h1>Study Guru</h1>
    </header>

    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="add.php">Add Resource</a></li>
        </ul>
    </nav>

    <main>
        <section>
            <h2>Edit Resource</h2>

            <?php if ($errors): ?>
                <ul class="errors">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <form method="post" enctype="multipart/form-data">
                <p>
                    <label for="title">Title</label><br>
                    <input type="text" id="title" name="title" value="<?= htmlspecialchars($title) ?>">
                </p>

                <p>
                    <label for="type">Type</label><br>
                    <select id="type" name="type">
                        <option value="">Choose</option>
                        <?php foreach ($types as $t): ?>
                            <option value="<?= $t ?>" <?= $type === $t ? 'selected' : '' ?>><?= $t ?></option>
                        <?php endforeach; ?>
                    </select>
                </p>

                <p>
                    <label for="module_id">Module</label><br>
                    <select id="module_id" name="module_id">
                        <option value="">Choose</option>
                        <?php foreach ($modules as $m): ?>
                            <?php $label = $m['Title'] ?? $m['ModuleName'] ?? ('Module ' . $m['ModuleID']); ?>
                            <option value="<?= (int) $m['ModuleID'] ?>" <?= (int) $moduleId === (int) $m['ModuleID'] ? 'selected' : '' ?>><?= htmlspecialchars($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </p>

                <p>
                    <label for="file_url">File URL</label><br>
                    <input type="text" id="file_url" name="file_url" value="<?= htmlspecialchars($fileUrl) ?>">
                </p>

                <p>
                    <label for="duration">Duration (minutes)</label><br>
                    <input type="number" id="duration" name="duration" min="1" value="<?= htmlspecialchars($duration) ?>">
                </p>

                <p>
                    <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label><br>
                    <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">
                </p>

                <button type="submit">Save changes</button>
            </form>
        </section>
    </main>

</body>
</html>

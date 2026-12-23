<?php

require __DIR__ . '/connect.php';

// Search, filter and page number from the address bar
$q    = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
$type = is_string($_GET['filter'] ?? null) ? $_GET['filter'] : '';
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where  = [];
$params = [];

if ($q !== '') {
    $where[] = 'Title LIKE :q';
    $params[':q'] = '%' . addcslashes($q, '%_\\') . '%';
}
if ($type !== '') {
    $where[] = 'ResourceType = :type';
    $params[':type'] = $type;
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

// Count the matches to work out the number of pages
$stmt = $pdo->prepare('SELECT COUNT(*) FROM Resource' . $whereSql);
$stmt->execute($params);
$pages = max(1, (int) ceil($stmt->fetchColumn() / $perPage));
$page  = min($page, $pages);

// Get only the rows for this page
$stmt = $pdo->prepare(
    'SELECT ResourceID, Title, ResourceType, FileUrl, DurationMinutes, ResourceImage
     FROM Resource' . $whereSql . '
     ORDER BY ResourceID DESC
     LIMIT :limit OFFSET :offset'
);
foreach ($params as $name => $value) {
    $stmt->bindValue($name, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', ($page - 1) * $perPage, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

// All resources, for the list and total time further down
$allRows = $pdo->query('SELECT Title, DurationMinutes FROM Resource ORDER BY ResourceID DESC')->fetchAll();
$totalMinutes = array_sum(array_column($allRows, 'DurationMinutes'));

$types = $pdo->query('SELECT DISTINCT ResourceType FROM Resource ORDER BY ResourceType')->fetchAll(PDO::FETCH_COLUMN);

?>


<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>StudyHub - Learning Platform</title>

    <link rel="stylesheet" href="style.css">

    <style>
        .pages a, .pages strong { display: inline-block; padding: 4px 10px; margin: 2px; border: 1px solid #888; border-radius: 4px; }
    </style>

</head>


<body>


    <!-- Header -->

    <header>

        <h1>Study Guru</h1>

        <p>Your Gateway to Knowledge</p>

    </header>


    <!-- Navigation -->

    <nav>

        <ul>

            <li><a href="#home">Home</a></li>

            <li><a href="#resources">Courses</a></li>

            <li><a href="#multimedia">Multimedia</a></li>

            <li><a href="add.php">Add Resource</a></li>

        </ul>

    </nav>


    <!-- Main Content -->

    <main>


        <!-- Welcome Section -->

        <section id="home">

            <h2>Welcome to Study Guru</h2>

            <p>
                Explore learning materials, tutorials and
                educational resources to improve your skills.
            </p>

        </section>


        <!-- Learning Resources Section -->

        <section id="resources">

            <h2>Learning Resources</h2>

            <form method="get" action="index.php#resources">
                <input type="search" name="q" placeholder="Search title" value="<?= htmlspecialchars($q) ?>">
                <select name="filter">
                    <option value="">All types</option>
                    <?php foreach ($types as $t): ?>
                        <option value="<?= htmlspecialchars($t ?? '') ?>" <?= $t === $type ? 'selected' : '' ?>><?= htmlspecialchars($t ?? '') ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit">Search</button>
                <a href="index.php#resources">Reset</a>
            </form>

            <?php if (!$rows): ?>
                <p>No records found.</p>
            <?php endif; ?>

            <div class="resource-container">

                <?php foreach ($rows as $row): ?>

                    <article class="resource-card">

                        <?php if (!empty($row['ResourceImage'])): ?>
                            <figure>
                                <img src="uploads/<?= rawurlencode($row['ResourceImage']) ?>" alt="">
                            </figure>
                        <?php endif; ?>

                        <h3><?= htmlspecialchars($row['Title']) ?></h3>

                        <p>Type: <?= htmlspecialchars($row['ResourceType'] ?? '') ?></p>

                        <p>Duration: <?= (int) $row['DurationMinutes'] ?> minutes</p>

                        <a href="<?= htmlspecialchars($row['FileUrl'] ?? '') ?>">Open Resource</a>
                        <a href="edit.php?id=<?= (int) $row['ResourceID'] ?>">Edit</a>
                        <a href="delete.php?id=<?= (int) $row['ResourceID'] ?>">Delete</a>

                    </article>

                <?php endforeach; ?>

            </div>

            <?php if ($pages > 1): ?>
                <p class="pages">
                    Page:
                    <?php for ($i = 1; $i <= $pages; $i++): ?>
                        <?php if ($i === $page): ?>
                            <strong><?= $i ?></strong>
                        <?php else: ?>
                            <a href="index.php?<?= htmlspecialchars(http_build_query(['q' => $q, 'filter' => $type, 'page' => $i])) ?>#resources"><?= $i ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>
                </p>
            <?php endif; ?>

        </section>


        <!-- Resources at a Glance Section -->

        <section id="course-glance">

            <h2>Resources at a Glance</h2>

            <ul>

                <?php foreach ($allRows as $row): ?>

                    <li><?= htmlspecialchars($row['Title']) ?> (<?= (int) $row['DurationMinutes'] ?> minutes)</li>

                <?php endforeach; ?>

            </ul>

        </section>


        <!-- Total Study Time Section -->

        <section id="total-time">

            <h2>Total Study Time</h2>

            <p>Total study time: <?= (int) $totalMinutes ?> minutes</p>

        </section>


        <!-- Multimedia Section -->

        <section id="multimedia">

            <h2>Learning Multimedia</h2>

            <p>
                Watch educational videos and listen to audio
                resources to improve your learning experience.
            </p>


            <!-- Educational Video -->

            <h3>Educational Video (3 Seconds)</h3>

            <video width="500" controls preload="metadata">

                <source src="html-intro-3sec.mp4" type="video/mp4">

                Your browser does not support HTML5 video.

            </video>


            <!-- Educational Audio -->

            <h3>Educational Audio - Learn HTML</h3>

            <p>
                Listen to a short educational lesson about HTML.
            </p>

            <button type="button" onclick="playLesson()">
                Play Educational Audio
            </button>

            <button type="button" onclick="stopLesson()">
                Stop Audio
            </button>


            <!-- Audio JavaScript -->

            <script>

                function playLesson() {

                    speechSynthesis.cancel();

                    const lesson = new SpeechSynthesisUtterance(
                        "HTML stands for HyperText Markup Language. " +
                        "HTML is used to create web pages. " +
                        "HTML uses tags to structure content. " +
                        "Heading tags are used for headings, " +
                        "and paragraph tags are used for text."
                    );

                    lesson.lang = "en-US";
                    lesson.rate = 0.9;

                    speechSynthesis.speak(lesson);

                }


                function stopLesson() {

                    speechSynthesis.cancel();

                }

            </script>

        </section>


        <!-- Announcements Section -->

        <aside id="about">

            <h2>Announcements</h2>

            <p>
                Welcome to our student learning platform!
            </p>

        </aside>


    </main>


    <!-- Footer -->

    <footer>

        <p>&copy; 2026 Study Guru. All Rights Reserved.</p>

    </footer>


</body>

</html>

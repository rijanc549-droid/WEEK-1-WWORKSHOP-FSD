
<?php

// Include the Functions File
require_once 'functions.php';


// Store Learning Resources in an Array

$resources = [
    [
        "title" => "HTML and CSS",
        "description" => "Learn how to create and design websites.",
        "image" => "https://images.unsplash.com/photo-1498050108023-c5249f4df085",
        "alt" => "Laptop showing web development code",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ],
        "link" => "https://www.w3schools.com/html/"
    ],

    [
        "title" => "Programming",
        "description" => "Improve your coding and problem-solving skills.",
        "image" => "https://images.unsplash.com/photo-1516321318423-f06f85e504b3",
        "alt" => "Student studying with a laptop",
        "category" => [
            "Level" => "Beginner",
            "Length" => "8 weeks"
        ],
        "link" => "https://www.w3schools.com/"
    ],

    [
        "title" => "JavaScript",
        "description" => "Learn JavaScript and make websites interactive.",
        "image" => "https://images.unsplash.com/photo-1555066931-4365d14bab8c",
        "alt" => "Programming code on a computer screen",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "5 weeks"
        ],
        "link" => "https://www.w3schools.com/js/"
    ]
];


// Call the Functions

$beginnerCourses = getCoursesByLevel($resources, "Beginner");

$courseSummaries = getCourseSummaries($resources);

$totalWeeks = getTotalWeeks($resources);

?>


<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>StudyHub - Learning Platform</title>

    <link rel="stylesheet" href="style.css">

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

            <li><a href="#beginner">Beginner Courses</a></li>

            <li><a href="#multimedia">Multimedia</a></li>

            <li><a href="#about">About</a></li>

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

            <div class="resource-container">

                <?php foreach ($resources as $resource): ?>

                    <article class="resource-card">

                        <figure>

                            <img src="<?= $resource["image"] ?>"
                                 alt="<?= $resource["alt"] ?>">

                            <figcaption>
                                <?= $resource["title"] ?>
                            </figcaption>

                        </figure>

                        <h3><?= $resource["title"] ?></h3>

                        <p><?= $resource["description"] ?></p>

                        <p>
                            Level: <?= $resource["category"]["Level"] ?>
                        </p>

                        <a href="<?= $resource["link"] ?>">
                            Explore Tutorials
                        </a>

                    </article>

                <?php endforeach; ?>

            </div>

        </section>


        <!-- Beginner Courses Section -->

        <section id="beginner">

            <h2>Beginner Courses</h2>

            <div class="resource-container">

                <?php foreach ($beginnerCourses as $resource): ?>

                    <article class="resource-card">

                        <figure>

                            <img src="<?= $resource["image"] ?>"
                                 alt="<?= $resource["alt"] ?>">

                            <figcaption>
                                <?= $resource["title"] ?>
                            </figcaption>

                        </figure>

                        <h3><?= $resource["title"] ?></h3>

                        <p><?= $resource["description"] ?></p>

                        <p>
                            Level: <?= $resource["category"]["Level"] ?>
                        </p>

                        <a href="<?= $resource["link"] ?>">
                            Explore Tutorials
                        </a>

                    </article>

                <?php endforeach; ?>

            </div>

        </section>


        <!-- Course at a Glance Section -->

        <section id="course-glance">

            <h2>Course at a Glance</h2>

            <ul>

                <?php foreach ($courseSummaries as $summary): ?>

                    <li><?= $summary ?></li>

                <?php endforeach; ?>

            </ul>

        </section>


        <!-- Total Study Time Section -->

        <section id="total-time">

            <h2>Total Study Time</h2>

            <p>
                Total study time: <?= formatDuration($totalWeeks) ?>
            </p>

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

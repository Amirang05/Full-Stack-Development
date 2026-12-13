
<?php

require_once 'function.php';

// Store course details in an array
$featuredCourses = [

    [
        "title" => "Web Development",
        "description" => "Learn HTML, CSS and JavaScript.",
        "image" => "https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=400",
        "alt" => "Web development",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],

    [
        "title" => "Programming",
        "description" => "Learn Python and Java programming.",
        "image" => "https://images.unsplash.com/photo-1515879218367-8466d910aaa4?w=400",
        "alt" => "Programming",
        "category" => [
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ]
    ],

    [
        "title" => "Database Management",
        "description" => "Understand SQL and MySQL.",
        "image" => "https://images.unsplash.com/photo-1544383835-bda2bc66a55d?w=400",
        "alt" => "Database management",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "4 weeks"
        ]
    ],

    [
        "title" => "Computer Networks",
        "description" => "Learn about networks and the internet.",
        "image" => "https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=400",
        "alt" => "Computer networks",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "4 weeks"
        ]
    ]

];

// Call reusable functions
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

$courseSummaries = getCourseSummaries($featuredCourses);

$totalWeeks = getTotalWeeks($featuredCourses);

?>

<!DOCTYPE html>
<html>

<head>
    <title>LearnSpace</title>
    <link rel="stylesheet" href="index.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>

    <!-- Header -->
    <header>
        <h1>LearnSpace</h1>

        <nav>
            <a href="#home">Home</a>
            <a href="#courses">Courses</a>
            <a href="#materials">Materials</a>
            <a href="#media">Media</a>
            <a href="#about">About</a>
        </nav>
    </header>

    <!-- Welcome Section -->
    <section id="home" class="welcome">
        <h2>Welcome to LearnSpace</h2>

        <p>Learn new skills and improve your knowledge with useful educational resources.</p>

        <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=700"
             alt="Students studying together">
    </section>

    <main>

        <div class="content">

            <!-- Featured Courses -->
            <section id="courses">

                <h2>Our Courses</h2>

                <div class="course-container">

                    <?php foreach ($featuredCourses as $course): ?>

                        <div class="course">

                            <img src="<?= $course["image"] ?>"
                                 alt="<?= $course["alt"] ?>">

                            <h3><?= $course["title"] ?></h3>

                            <p><?= $course["description"] ?></p>

                        </div>

                    <?php endforeach; ?>

                </div>

            </section>

            <!-- Beginner Courses -->
            <section>

                <h2>Beginner Courses</h2>

                <div class="course-container">

                    <?php foreach ($beginnerCourses as $course): ?>

                        <div class="course">

                            <img src="<?= $course["image"] ?>"
                                 alt="<?= $course["alt"] ?>">

                            <h3><?= $course["title"] ?></h3>

                            <p><?= $course["description"] ?></p>

                            <span><?= $course["category"]["Level"] ?></span>

                        </div>

                    <?php endforeach; ?>

                </div>

            </section>

            <!-- Course at a Glance -->
            <section>

                <h2>Course at a Glance</h2>

                <ul>

                    <?php foreach ($courseSummaries as $summary): ?>

                        <li><?= $summary ?></li>

                    <?php endforeach; ?>

                </ul>

            </section>

            <!-- Total Study Time -->
            <section>

                <h2>Total Study Time</h2>

                <p>
                    Total study time:
                    <?= formatDuration($totalWeeks) ?>
                </p>

            </section>

            <!-- Study Materials -->
            <section id="materials">

                <h2>Study Materials</h2>

                <ul>
                    <li><a href="https://www.w3schools.com/">W3Schools - Programming Tutorials</a></li>
                    <li><a href="https://www.khanacademy.org/">Khan Academy - Educational Lessons</a></li>
                    <li><a href="https://www.coursera.org/">Coursera - Online Courses</a></li>
                </ul>

            </section>

            <!-- Learning Media -->
            <section id="media">

                <h2>Learning Media</h2>

                <figure>
                    <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?w=600"
                         alt="Students learning in a classroom">

                    <figcaption>Students learning together in a classroom.</figcaption>
                </figure>

                <h3>Educational Video</h3>

                <iframe width="560" height="315"
                    src="https://www.youtube.com/embed/1tA0nU4zhjI"
                    title="YouTube video player"
                    allowfullscreen>
                </iframe>

                <h3>Learning Audio</h3>

                <audio controls>
                    <source src="learning-audio.mp3" type="audio/mpeg">
                </audio>

            </section>

            <!-- About -->
            <section id="about">

                <h2>About Us</h2>

                <p>
                    LearnSpace is a student learning platform that provides
                    educational resources, courses and study materials.
                    Our aim is to make learning easy and accessible for everyone.
                </p>

            </section>

        </div>

        <!-- Sidebar -->
        <aside>

            <h2>Announcements</h2>
            <p>New study materials are available.</p>

            <h2>Study Tips</h2>

            <ul>
                <li>Study every day.</li>
                <li>Take regular breaks.</li>
                <li>Practise what you learn.</li>
            </ul>

            <h2>Weekly Plan</h2>

            <p>Monday - HTML</p>
            <p>Tuesday - CSS</p>
            <p>Wednesday - Programming</p>
            <p>Thursday - Database</p>
            <p>Friday - Revision</p>

        </aside>

    </main>

    <!-- Footer -->
    <footer>

        <h3>LearnSpace</h3>
        <p>Learn Today, Build Tomorrow.</p>
        <p>Copyright © 2026 LearnSpace</p>

    </footer>

</body>
</html>

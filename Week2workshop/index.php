<?php

require_once 'functions.php';

$featuredCourses = [
    [
        "title" => "Machine Learning",
        "description" => "Learn the basics of machine learning and how computers can learn from data.",
        "image" => "assets/machine-learning.jpg",
        "alt" => "Machine Learning Course",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks",
            "Type" => "Technology"
        ]
    ],
    [
        "title" => "Programming",
        "description" => "Develop programming skills and learn how to create useful applications.",
        "image" => "assets/programming.jpg",
        "alt" => "Programming Course",
        "category" => [
            "Level" => "Beginner",
            "Length" => "5 weeks",
            "Type" => "Development"
        ]
    ],
    [
        "title" => "Database Systems",
        "description" => "Understand databases, data management and basic SQL operations.",
        "image" => "assets/database.jpg",
        "alt" => "Database Systems Course",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "8 weeks",
            "Type" => "Technology"
        ]
    ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LearnHub</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h1>LearnHub</h1>

        <nav>
            <ul>
                <li><a href="#enrolled">Enrolled Courses</a></li>
                <li><a href="#browse">Browse Courses</a></li>
                <li><a href="#bookmarks">Bookmarks</a></li>
                <li><a href="#tutors">Tutors</a></li>
                <li><a href="#resources">Resources</a></li>
            </ul>
        </nav>
    </header>

    <main>

        <section class="welcome">
            <div>
                <h2>Machine Learning Course</h2>
                <p>
                    Welcome to LearnHub. Explore learning materials,
                    improve your skills and discover new opportunities
                    through our online learning platform.
                </p>
                <a href="#enrolled" class="button">Start Learning</a>
            </div>
        </section>

        <section id="enrolled">
            <h2>Enrolled Courses</h2>

            <div class="course-container">

                <?php foreach ($featuredCourses as $course): ?>
                    <article class="course">

                        <img
                            src="<?php echo htmlspecialchars($course["image"]); ?>"
                            alt="<?php echo htmlspecialchars($course["alt"]); ?>"
                        >

                        <h3><?php echo htmlspecialchars($course["title"]); ?></h3>

                        <p><?php echo htmlspecialchars($course["description"]); ?></p>

                        <p>
                            Level:
                            <?php echo htmlspecialchars($course["category"]["Level"]); ?>
                        </p>

                        <p>
                            Duration:
                            <?php echo htmlspecialchars(formatDuration($course["category"]["Length"])); ?>
                        </p>

                        <p>
                            Type:
                            <?php echo htmlspecialchars($course["category"]["Type"]); ?>
                        </p>

                    </article>
                <?php endforeach; ?>

            </div>
        </section>

        <section id="beginner">
            <h2>Beginner Courses</h2>

            <div class="course-container">

                <?php foreach ($beginnerCourses as $course): ?>
                    <article class="course">

                        <h3><?php echo htmlspecialchars($course["title"]); ?></h3>

                        <p><?php echo htmlspecialchars($course["description"]); ?></p>

                        <p>
                            Duration:
                            <?php echo htmlspecialchars(formatDuration($course["category"]["Length"])); ?>
                        </p>

                    </article>
                <?php endforeach; ?>

            </div>
        </section>

        <section id="overview">
            <h2>Course at a Glance</h2>

            <div class="info-card">

                <h3>Course Summaries</h3>

                <ul class="course-list">
                    <?php foreach ($courseSummaries as $summary): ?>
                        <li><?php echo htmlspecialchars($summary); ?></li>
                    <?php endforeach; ?>
                </ul>

                <p>
                    <strong>Total Study Time:</strong>
                    <?php echo $totalWeeks; ?> weeks
                </p>

                <p>
                    <strong>Total Courses:</strong>
                    <?php echo count($featuredCourses); ?>
                </p>

                <p>
                    <strong>Beginner Courses:</strong>
                    <?php echo count($beginnerCourses); ?>
                </p>

            </div>
        </section>

        <section id="browse">
            <h2>Browse Courses</h2>

            <div class="info-card">
                <ul class="course-list">
                    <li><a href="#enrolled">Web Development</a></li>
                    <li><a href="#enrolled">Cyber Security</a></li>
                    <li><a href="#enrolled">Data Science</a></li>
                    <li><a href="#enrolled">Artificial Intelligence</a></li>
                </ul>
            </div>
        </section>

        <section id="bookmarks">
            <h2>Bookmarks</h2>

            <div class="info-card">
                <h3>Your Saved Courses</h3>
                <p>
                    Save your favourite courses here so you can
                    easily find and study them later.
                </p>
            </div>
        </section>

        <section id="tutors">
            <h2>Tutors</h2>

            <div class="info-card">
                <h3>Learn with Expert Tutors</h3>
                <p>
                    Get guidance and support from experienced tutors
                    to improve your learning experience.
                </p>
            </div>
        </section>

        <section id="resources">
            <h2>Learning Resources</h2>

            <div class="info-card">
                <h3>Programming Notes</h3>
                <p>Explore programming notes and useful learning materials.</p>
            </div>

            <div class="info-card">
                <h3>Study Guides</h3>
                <p>Use study guides to organise your learning and revision.</p>
            </div>
        </section>

        <section id="study">
            <h2>Study Environment</h2>

            <figure>
                <img
                    src="assets/study.jpg"
                    alt="A comfortable study environment"
                    class="study-picture"
                >
                <figcaption>
                    Create a comfortable environment for better learning.
                </figcaption>
            </figure>
        </section>

        <section id="multimedia">
            <h2>Learning Multimedia</h2>

            <div class="info-card">
                <h3>Learning Video</h3>

                <video controls preload="metadata">
                    <source src="assets/media/learning-video.mp4" type="video/mp4">
                    Your browser does not support video.
                </video>
            </div>

            <div class="info-card">
                <h3>Study Audio</h3>

                <audio controls preload="metadata">
                    <source src="assets/media/study-audio.mp3" type="audio/mpeg">
                    Your browser does not support audio.
                </audio>
            </div>
        </section>

    </main>

    <aside>
        <h2>Study Information</h2>

        <h3>Study Tip</h3>
        <p>Make a daily study schedule and practise regularly.</p>

        <h3>Need Help?</h3>
        <p>Use the learning resources to improve your understanding.</p>
    </aside>

    <footer>
        <div>
            <h3>LearnHub</h3>
            <p>Student Learning Resource Platform</p>
        </div>

        <div>
            <h3>Quick Links</h3>
            <p><a href="#enrolled">Enrolled Courses</a></p>
            <p><a href="#browse">Browse Courses</a></p>
            <p><a href="#resources">Resources</a></p>
        </div>

        <div>
            <h3>About</h3>
            <p>Learn, explore and improve your skills with LearnHub.</p>
            <p>&copy; 2026 LearnHub. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>

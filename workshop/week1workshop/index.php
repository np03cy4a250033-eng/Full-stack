<?php

require_once 'functions.php';


$resources = [

    [
        "title" => "C++ Programming",
        "description" => "Learn variables, loops, functions and object-oriented programming.",
        "image" => "1.png",
        "alt" => "C++ programming language logo",

        "category" => [
            "Type" => "Programming",
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],

    [
        "title" => "Computer Networking",
        "description" => "Understand IP addresses, routers, switches and the OSI model.",
        "image" => "2.png",
        "alt" => "Computer Networking full course cover",

        "category" => [
            "Type" => "Networking",
            "Level" => "Intermediate",
            "Length" => "8 weeks"
        ]
    ],

    [
        "title" => "Python Programming",
        "description" => "Learn Python data types, conditions, loops and practice projects.",
        "image" => "3.png",
        "alt" => "Python training logo",

        "category" => [
            "Type" => "Programming",
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ]
    ]

];

$beginnerCourses = getCoursesByLevel($resources, "Beginner");

$courseSummaries = getCourseSummaries($resources);

$totalWeeks = getTotalWeeks($resources);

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
     <li><a href="#home">Home</a></li>
    <li><a href="#resources">Resources</a></li>
    <li><a href="#courses">Courses</a></li>
      <li><a href="#about">About</a></li>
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
      <section id="beginner-courses">

    <h2>Beginner Courses</h2>

    <?php foreach ($beginnerCourses as $course): ?>

        <article class="card">

            <img src="<?= $course["image"] ?>"
                 alt="<?= $course["alt"] ?>">

            <h3><?= $course["title"] ?></h3>

            <p><?= $course["description"] ?></p>

            <p>Level: <?= $course["category"]["Level"] ?></p>

        </article>

    <?php endforeach; ?>

</section>
<section id="course-glance">

    <h2>Course at a Glance</h2>

    <ul>
        <?php foreach ($courseSummaries as $summary): ?>

            <li><?= $summary ?></li>

        <?php endforeach; ?>
    </ul>
    <p>Total study time: <?= formatDuration($totalWeeks) ?></p>

</section>

      <!-- RESOURCES SECTION -->
      <section id="resources">
        <h2>Learning Resources</h2>

<?php foreach ($resources as $resource): ?>


    <article class="card">

        <figure>
            <img src="<?= $resource["image"] ?>"
                 alt="<?= $resource["alt"] ?>" />

            <figcaption><?= $resource["title"] ?></figcaption>
        </figure>

        <h3><?= $resource["title"] ?></h3>

        <p>
            <?= $resource["description"] ?>
        </p>

        <p class="list-title">
            Category: <?= $resource["category"]["Type"] ?>
        </p>
              
    </article>

<?php endforeach; ?>

        
           

         

        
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
          <!-- video = HTML5 video player. controls shows the play/pause buttons -->
          <figure>
            <video src="vedio.mp4" controls preload="metadata">
              Your browser does not support the video tag.
            </video>
            <figcaption>Video lesson preview</figcaption>
          </figure>

          <!-- audio = HTML5 audio player. controls shows the play/pause buttons -->
          <figure>
            <audio src="audio.mp3" controls preload="metadata">
              Your browser does not support the audio tag.
            </audio>
            <figcaption>Study tip audio</figcaption>
          </figure>

          <!-- Small credit text shown under the audio player -->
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
          <li><a href="#resources">Notes Library</a></li>
          <li><a href="#courses">Course List</a></li>
          <li><a href="#about">About Student Learning Resource Platform</a></li>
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

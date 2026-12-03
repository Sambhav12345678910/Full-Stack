<?php
require_once 'functions.php';
require_once 'functions.php'; // safe: loaded only once, no "function already defined" error

$featuredCourses = [
  [
    "title" => "Web Development Basics",
    "description" => "HTML, CSS and responsive design from scratch.",
    "image" => "images/web.svg",
    "alt" => "Web development course illustration with code brackets",
    "category" => ["Level" => "Beginner", "Length" => "8 weeks"]
  ],
  [
    "title" => "Intro to Data Analysis",
    "description" => "Collect, clean and visualise data with spreadsheets.",
    "image" => "images/data.svg",
    "alt" => "Data analysis course illustration with bar chart",
    "category" => ["Level" => "Beginner", "Length" => "6 weeks"]
  ],
  [
    "title" => "UI/UX Design",
    "description" => "Learn layout, colour and usability principles.",
    "image" => "images/design.svg",
    "alt" => "UI design course illustration with a pencil icon",
    "category" => ["Level" => "Intermediate", "Length" => "5 weeks"]
  ],
  [
    "title" => "Mathematics for Computing",
    "description" => "Logic, algebra and discrete maths for programmers.",
    "image" => "images/math.svg",
    "alt" => "Mathematics course illustration with a sigma symbol",
    "category" => ["Level" => "Advanced", "Length" => "7 weeks"]
  ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks      = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>LearnHub – Student Learning Resource Platform</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <header class="site-header">
    <div class="brand">
      <img src="images/library.svg" alt="LearnHub logo: stacked books on a teal background" class="logo">
      <div>
        <h1>LearnHub</h1>
        <p class="tagline">Your one-stop student learning resource platform</p>
      </div>
    </div>
    <nav class="main-nav" aria-label="Main navigation">
      <ul>
        <li><a href="#home">Home</a></li>
        <li><a href="#courses">Courses</a></li>
        <li><a href="#resources">Resources</a></li>
        <li><a href="#media">Media</a></li>
        <li><a href="#schedule">Study Plan</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </nav>
  </header>

  <main class="layout">
    <div class="content">

      <section id="home" class="hero">
        <div class="hero-text">
          <h2>Learn smarter, not harder</h2>
          <p>LearnHub brings together courses, study guides, tutorials and multimedia lessons so every student can find the right material in one place.</p>
          <a class="btn" href="#courses">Browse Courses</a>
          <a class="btn btn-outline" href="#resources">Study Materials</a>
        </div>
        <figure class="hero-fig">
          <img src="images/hero.svg" alt="Illustration of books and learning symbols on a purple gradient">
          <figcaption>Everything you need to study, in one place.</figcaption>
        </figure>
      </section>

      <section id="courses">
        <h2>Featured Courses</h2>
        <p class="lead">Pick a course and start with its first module today.</p>
        <div class="card-grid">
          <?php foreach ($featuredCourses as $course): ?>
          <article class="card">
            <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
            <div class="card-body">
              <h3><?= htmlspecialchars($course["title"]) ?></h3>
              <p><?= htmlspecialchars($course["description"]) ?></p>
              <span class="tag"><?= htmlspecialchars($course["category"]["Level"]) ?> &middot; <?= htmlspecialchars($course["category"]["Length"]) ?></span>
              <a href="#">View course</a>
            </div>
          </article>
          <?php endforeach; ?>
        </div>

        <h3 class="sub-heading">Beginner Courses</h3>
        <div class="card-grid">
          <?php foreach ($beginnerCourses as $course): ?>
          <article class="card">
            <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
            <div class="card-body">
              <h3><?= htmlspecialchars($course["title"]) ?></h3>
              <p><?= htmlspecialchars($course["description"]) ?></p>
              <span class="tag"><?= htmlspecialchars($course["category"]["Level"]) ?> &middot; <?= htmlspecialchars($course["category"]["Length"]) ?></span>
              <a href="#">View course</a>
            </div>
          </article>
          <?php endforeach; ?>
        </div>

        <h3 class="sub-heading">Courses at a Glance</h3>
        <ul class="glance">
          <?php foreach ($courseSummaries as $summary): ?>
          <li><?= htmlspecialchars($summary) ?></li>
          <?php endforeach; ?>
        </ul>
        <p class="total-time"><strong>Total study time: <?= formatDuration($totalWeeks) ?></strong></p>
      </section>

      <section id="resources">
        <h2>Study Resources</h2>
        <div class="resource-grid">
          <article class="resource wide">
            <h3>Study Guides &amp; Cheat Sheets</h3>
            <p>Quick-reference notes you can read in minutes.</p>
            <ul>
              <li><a href="https://developer.mozilla.org/en-US/docs/Web/HTML" target="_blank" rel="noopener">HTML reference (MDN)</a></li>
              <li><a href="https://developer.mozilla.org/en-US/docs/Web/CSS" target="_blank" rel="noopener">CSS reference (MDN)</a></li>
              <li><a href="https://css-tricks.com/snippets/css/a-guide-to-flexbox/" target="_blank" rel="noopener">A complete guide to Flexbox</a></li>
              <li><a href="https://css-tricks.com/snippets/css/complete-guide-grid/" target="_blank" rel="noopener">A complete guide to Grid</a></li>
            </ul>
          </article>
          <article class="resource">
            <h3>Tutorials</h3>
            <p>Step-by-step guides:</p>
            <ol>
              <li>Build a page layout</li>
              <li>Style with Flexbox</li>
              <li>Go responsive</li>
            </ol>
          </article>
          <article class="resource">
            <h3>Past Papers</h3>
            <p>Practise exam-style questions and check your answers.</p>
            <a href="#">Open archive</a>
          </article>
          <article class="resource wide">
            <h3>Recommended Reading</h3>
            <p>Books and articles chosen by our lecturers to deepen your understanding of every topic.</p>
          </article>
        </div>
      </section>

      <section id="media">
        <h2>Multimedia Lessons</h2>
        <div class="media-row">
          <figure class="media-item">
            <video controls preload="metadata" poster="images/hero.svg">
              <source src="https://www.w3schools.com/html/mov_bbb.mp4" type="video/mp4">
              Your browser does not support the video element.
            </video>
            <figcaption>Video lesson: a short sample introduction to online learning.</figcaption>
          </figure>
          <figure class="media-item">
            <img src="images/library.svg" alt="Teal illustration of a study space">
            <audio controls>
              <source src="media/focus-tone.wav" type="audio/wav">
              Your browser does not support the audio element.
            </audio>
            <figcaption>Audio: calm focus music for study sessions.</figcaption>
          </figure>
        </div>
      </section>

      <section id="schedule">
        <h2>Weekly Study Plan</h2>
        <ul class="plan">
          <li><strong>Mon</strong> Web Development</li>
          <li><strong>Tue</strong> Data Analysis</li>
          <li><strong>Wed</strong> UI/UX Design</li>
          <li><strong>Thu</strong> Mathematics</li>
          <li><strong>Fri</strong> Revision &amp; quiz</li>
        </ul>
      </section>

    </div>

    <aside class="sidebar">
      <section class="side-box">
        <h2>Announcements</h2>
        <ul>
          <li><strong>12 Dec</strong> – Semester exam timetable published.</li>
          <li><strong>15 Dec</strong> – New Data Analysis videos added.</li>
          <li><strong>20 Dec</strong> – Library open late for revision.</li>
        </ul>
      </section>
      <section class="side-box">
        <h2>Quick Links</h2>
        <ul>
          <li><a href="#courses">All courses</a></li>
          <li><a href="#resources">Download notes</a></li>
          <li><a href="#media">Watch lessons</a></li>
          <li><a href="#contact">Ask a tutor</a></li>
        </ul>
      </section>
      <section class="side-box">
        <h2>Study Tip</h2>
        <p>Study in 25-minute blocks with 5-minute breaks to stay focused.</p>
      </section>
    </aside>
  </main>

  <footer id="contact" class="site-footer">
    <div class="footer-grid">
      <section>
        <h2>LearnHub</h2>
        <p>Free learning resources for every student.</p>
      </section>
      <section>
        <h2>Explore</h2>
        <ul>
          <li><a href="#courses">Courses</a></li>
          <li><a href="#resources">Resources</a></li>
          <li><a href="#media">Media</a></li>
        </ul>
      </section>
      <section>
        <h2>Contact</h2>
        <p>support@learnhub.example<br>Kathmandu, Nepal</p>
      </section>
    </div>
    <p class="copy">&copy; 2026 LearnHub. Built for Week 2 Workshop.</p>
  </footer>

</body>
</html>

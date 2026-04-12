<?php
$schools = [
    ["school" => "Angeles University Foundation", "grade" => "2nd Year", "years" => "2022-Present"],
    ["school" => "Living Stone International School", "grade" => "12th Grade", "years" => "2019-2022"],
    ["school" => "Centro Fidei School", "grade" => "9th Grade", "years" => "2014-2019"],
];

$mainTitle = "About";
$title = ["Hi, I'm Kyle. ", "A", " student ", "living in Pampanga."];
$text = ["My journey into computer science started with my love for video games. I was fascinated by how these digital worlds were crafted, 
        and I wanted to understand the magic behind them. This curiosity led me to explore programming, and I quickly found myself immersed in the world of code.", 
        "Today, I'm a second-year computer science student at the Angeles University Foundation, where I continue to nurture my passion for technology and innovation. 
        I'm particularly interested in software development and game design, and I aspire to create engaging and immersive experiences that bring joy to others.",
        "For me, programming is how I express my creativity and solve problems. Whether it's building a simple app or designing a complex game, 
        I find fulfillment in the process of bringing ideas to life through code.", "As for my free time, I enjoy playing video games, exploring new technologies, 
        and spending time with family. I'm always eager to learn and grow, and I'm excited about the possibilities that the future holds in the world of computer science."];
$quote = "The only way to do great work is to love what you do. - Steve Jobs";
$educationTitle = "Education";
$contactCTA = "Let's get in touch →";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($mainTitle) ?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
  <div class="about-grid">

    <!-- Left Column -->
    <div class="about-image fade-in-up">
      <div class="sticky-wrapper">
        <div class="image-card">
          <img src="images/portrait.jpg" alt="Kyle's Portrait">
        </div>
        <div class="image-accent"></div>
      </div>
    </div>

    <!-- Right Column -->
    <div class="about-content fade-in-up delay-100">

      <h1 class="about-title">
        <?php echo htmlspecialchars($title[0]); ?>
        <?php echo htmlspecialchars($title[1]); ?>
        <span class="italic text-primary"><?php echo htmlspecialchars($title[2]); ?></span>
        <?php echo htmlspecialchars($title[3]); ?>
      </h1>

      <div class="about-text">
        <p>
            <?php echo htmlspecialchars($text[0]); ?>
        </p>

        <p>
            <?php echo htmlspecialchars($text[1]); ?>
        </p>

        <blockquote class="quote">
            <?php echo htmlspecialchars($quote); ?>
        </blockquote>

        <p>
            <?php echo htmlspecialchars($text[2]); ?>
        </p>

        <p>
            <?php echo htmlspecialchars($text[3]); ?>
        </p>
      </div>

      <!-- Schools -->
      <div class="education">
        <h2><?= htmlspecialchars($educationTitle) ?></h2>

        <?php foreach ($schools as $school): ?>
          <div class="school">
            <div>
              <h3 class="school-title"><?= htmlspecialchars($school["school"]) ?></h3>
              <p class="school-grade"><?= htmlspecialchars($school["grade"]) ?></p>
            </div>
            <div class="school-years">
              <?= htmlspecialchars($school["years"]) ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- CTA -->
      <div class="cta fade-in-up delay-200">
        <a href="contactme.php" class="cta-link">
            <?= htmlspecialchars($contactCTA) ?>
        </a>
      </div>

    </div>

  </div>
</div>

</body>
</html>
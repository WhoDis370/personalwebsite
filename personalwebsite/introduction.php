<?php
$capabilities = ["Coding", "Web Development", "Problem Solving", "Creativity"];
$hobbies = ["Video Games", "Exploring New Technologies", "Spending Time with Family"];

$mainTitle = "Home";
$eyebrow = "Computer Science Student";
$title = ["Growing digital ", "experiences", " with ", "purpose and soul."];
$description = "I love to code and design software that brings joy to others. Living in Pampanga, I'm currently a second-year computer science student at the Angeles University Foundation.";
$actions = ["Reach out to me", "Learn more about me"];
$feature = ["software is more than", " coding ", "It's the art of crafting", " experiences ", "that resonate."];
$text = ["Living in Pampanga, I'm a second-year computer science student at the Angeles University Foundation.", "I aspire to create engaging and immersive experiences that bring joy to others."];
$meta = ["Capabilities", "Hobbies"];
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

  <!-- HERO SECTION -->
  <section class="hero">
    <div class="hero-content fade-in-up">
      
      <p class="hero-eyebrow">
        <span class="line"></span>
        <?php echo htmlspecialchars($eyebrow); ?>
      </p>

      <h1 class="hero-title">
        <?php echo htmlspecialchars($title[0]); ?><br>
        <span class="italic text-muted"><?php echo htmlspecialchars($title[1]); ?></span> <?php echo htmlspecialchars($title[2]); ?><br>
        <?php echo htmlspecialchars($title[3]); ?>
      </h1>

      <p class="hero-description">
        <?php echo htmlspecialchars($description); ?>
      </p>

      <div class="hero-actions fade-in-up delay-200">
        <a href="contactme.php" class="btn-primary">
          <?php echo htmlspecialchars($actions[0]); ?>
        </a>

        <a href="aboutme.php" class="btn-link">
          <?php echo htmlspecialchars($actions[1]); ?>
        </a>
      </div>

    </div>
  </section>

  <!-- ABOUT / FEATURE SECTION -->
  <section class="feature fade-in-up delay-300">

    <div class="feature-grid">

      <!-- Image -->
      <div class="feature-image group">
        <img src="images/abstract.jpg" alt="Abstract pic">
        <div class="feature-border"></div>
      </div>

      <!-- Content -->
      <div class="feature-content">

        <h2 class="feature-title">
          <?php echo htmlspecialchars($feature[0]); ?><span class="italic"><?php echo htmlspecialchars($feature[1]); ?></span>. 
          <?php echo htmlspecialchars($feature[2]); ?> <span class="italic text-primary"><?php echo htmlspecialchars($feature[3]); ?></span> <?php echo htmlspecialchars($feature[4]); ?>
        </h2>

        <div class="feature-text">
          <p>
            <?php echo htmlspecialchars($text[0]); ?>
          </p>
          <p>
            <?php echo htmlspecialchars($text[1]); ?>
          </p>
        </div>

        <div class="feature-meta">

          <div>
            <h3><?= htmlspecialchars($meta[0]) ?></h3>
            <ul>
              <?php foreach ($capabilities as $item): ?>
                <li><?= htmlspecialchars($item) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>

          <div>
            <h3><?= htmlspecialchars($meta[1]) ?></h3>
            <ul>
              <?php foreach ($hobbies as $hobby): ?>
                <li><?= htmlspecialchars($hobby) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>

        </div>

      </div>

    </div>

  </section>

</div>

</body>
</html>
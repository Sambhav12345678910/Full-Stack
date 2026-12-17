<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle ?? 'LearnHub') ?> – LearnHub</title>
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
        <li><a href="index.php">Resources</a></li>
        <li><a href="add.php">Add resource</a></li>
      </ul>
    </nav>
  </header>
  <main class="page">

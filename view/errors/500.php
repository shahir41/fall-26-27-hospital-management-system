<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Server Error | CareNest Hospital</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <header class="header">
    <a href="index.php" class="logo">CareNest<span>Hospital</span></a>
  </header>
  <main class="container">
    <div class="card error-box">
      <div class="error-code">500</div>
      <h1>Something went wrong</h1>
      <p class="page-subtitle">An unexpected server error occurred. Please check that MySQL is running and try again.</p>
      <?php if (!empty($details)): ?>
        <div class="message error show"><?= htmlspecialchars($details) ?></div>
      <?php endif; ?>
      <a href="index.php" class="btn">Back to Home</a>
    </div>
  </main>
</body>
</html>

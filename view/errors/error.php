<?php require __DIR__ . "/../layouts/header.php"; ?>

  <main class="container">
    <div class="card error-box">
      <div class="error-code"><?= (int) ($status ?? 404) ?></div>
      <h1><?= htmlspecialchars($heading ?? "Error") ?></h1>
      <p class="page-subtitle"><?= htmlspecialchars($text ?? "The requested action could not be completed.") ?></p>
      <a href="index.php" class="btn">Back to Home</a>
    </div>
  </main>

<?php require __DIR__ . "/../layouts/footer.php"; ?>

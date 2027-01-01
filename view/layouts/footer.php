<?php require __DIR__ . "/../partials/delete_dialog.php"; ?>

  <footer class="footer">
    &copy; 2026 CareNest Hospital 
  </footer>

  <script src="assets/js/common.js"></script>
  <?php if (!empty($pageScript)): ?>
    <script src="assets/js/<?= htmlspecialchars($pageScript) ?>"></script>
  <?php endif; ?>
</body>
</html>

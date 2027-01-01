<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="CareNest Hospital Management System: specialist doctors, appointments, prescriptions, billing and emergency ambulance support">
  <title><?= htmlspecialchars($pageTitle ?? "CareNest Hospital") ?></title>
  <link rel="icon" href="assets/images/favicon.svg" type="image/svg+xml">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <header class="header">
    <a href="index.php" class="logo">CareNest<span>Hospital</span></a>
    <div class="user-info">
      <?php if (isLoggedIn()): ?>
        <?php
        $role = $_SESSION["role"] ?? "";
        $roleClass = strtolower($role);
        $dashAction = dashboardAction($role);
        ?>
        <span class="badge <?= htmlspecialchars($roleClass) ?>"><?= htmlspecialchars($role) ?></span>
        <span>Welcome, <?= htmlspecialchars($_SESSION["name"] ?? $_SESSION["username"] ?? "Account") ?></span>
        <a href="index.php?action=<?= htmlspecialchars($dashAction) ?>" class="btn btn-small btn-light">My Dashboard</a>
        <form action="index.php?action=logout" method="post" class="logout-form">
          <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrfToken()) ?>">
          <input type="submit" class="btn btn-small" value="Logout">
        </form>
      <?php else: ?>
        <a href="index.php?action=login" class="btn btn-small btn-light">Login</a>
        <a href="index.php?action=register" class="btn btn-small">Register</a>
      <?php endif; ?>
    </div>
  </header>
  <input type="hidden" id="globalCsrf" value="<?= htmlspecialchars(csrfToken()) ?>">

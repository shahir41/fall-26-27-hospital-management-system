<?php require __DIR__ . "/../layouts/header.php"; ?>

<nav class="topnav">
    <a href="index.php">Home</a>
    <a href="index.php#about">About Us</a>
    <a href="index.php#doctors">Doctors</a>
    <a href="index.php#services">Services</a>
    <a href="index.php#hours">Opening Hours</a>
    <a href="index.php#contact">Contact Us</a>
</nav>

<main class="container">
    <div class="auth-box">
        <div class="card">
            <h1 class="page-title">Login</h1>
            <p class="page-subtitle">
                Sign in to access your CareNest account. Your dashboard opens automatically based on your role.
            </p>

            <?php if ($message !== ""): ?>
            <div id="loginMessage" class="message <?= htmlspecialchars($messageType) ?> show">
                <?= htmlspecialchars($message) ?>
            </div>
            <?php endif; ?>

            <form id="loginForm" action="index.php?action=login" method="post" onsubmit="return validateLoginForm()"
                novalidate>
                <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrfToken()) ?>">
                <fieldset>
                    <legend>Your account</legend>
                    <table class="form-table">
                        <tr>
                            <td><label for="username">Username or Email: *</label></td>
                            <td>
                                <input type="text" id="username" name="username" placeholder="Your username or email"
                                    value="<?= htmlspecialchars($username) ?>" autocomplete="username">
                                <span class="error"
                                    id="usernameError"><?= htmlspecialchars($errors["username"] ?? "") ?></span>
                            </td>
                        </tr>
                        <tr>
                            <td><label for="password">Password: *</label></td>
                            <td>
                                <input type="password" id="password" name="password" placeholder="Enter your password"
                                    autocomplete="current-password">
                                <span class="error"
                                    id="passwordError"><?= htmlspecialchars($errors["password"] ?? "") ?></span>
                                <label class="option-label">
                                    <input type="checkbox" id="showPassword" onchange="togglePassword()"> Show password
                                </label>
                            </td>
                        </tr>
                        <tr>
                            <td></td>
                            <td>
                                <label class="option-label">
                                    <input type="checkbox" id="remember" name="remember"
                                        <?= $remember ? "checked" : "" ?>>
                                    Remember my username (30 days)
                                </label>
                            </td>
                        </tr>
                    </table>
                </fieldset>

                <input type="submit" class="btn btn-block" value="Login">
            </form>

            <p class="auth-switch">Don't have an account? <a href="index.php?action=register">Register here</a></p>
        </div>
    </div>
</main>

<?php require __DIR__ . "/../layouts/footer.php"; ?>
<?php
require_once __DIR__ . "/../Controller/login.php";
$pageTitle = "Log in";
$cssFile = "style-nuha.css";
$scripts = ["login.js"];
require __DIR__ . "/header.php";
?>
<body>

<div class="auth-page">
    <div class="auth">

        <?php $leftHeading = "Welcome back.<br>Your next opportunity<br>is waiting."; require __DIR__ . "/auth-left.php"; ?>

        <!-- Right form panel -->
        <main class="auth-right">
            <a class="back-btn" href="index.php">&larr; Back</a>

            <div class="auth-form">
                <h1>Welcome back</h1>
                <p>Log in to continue to CampusRadar.</p>

                <?php if ($flash["message"] !== "") { ?>
                    <p class="flash <?= e($flash["type"]) ?>"><?= e($flash["message"]) ?></p>
                <?php } ?>
                <p class="form-errors" id="jsErrors"></p>

                <form id="loginForm" action="../Controller/login.php" method="post"
                    onsubmit="return validateLogin()" novalidate>
                    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
<input type="hidden" name="action" value="login">
                    <label for="email">Email address</label>
                    <input type="email" id="email" name="email" placeholder="you@example.com"
                        value="<?= e($loginEmail) ?>">

                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter your password">

                    <label for="role">Account type</label>
                    <select id="role" name="role">
                        <option value="">Choose Student, Organizer or Admin</option>
                        <?php foreach (["student" => "Student", "organizer" => "Organizer", "admin" => "Admin"] as $value => $label) { ?>
                            <option value="<?= $value ?>"<?= $loginRole === $value ? " selected" : "" ?>><?= $label ?></option>
                        <?php } ?>
                    </select>

                    <label class="check-row">
                        <input type="checkbox" name="remember" value="yes"<?= $loginEmail !== "" ? " checked" : "" ?>>
                        Remember my email on this computer
                    </label>

                    <button type="submit" class="btn btn-full">Log in</button>
                </form>

                <div class="auth-links">
                    <a href="forgot-password.php">Forgot password?</a>
                    <p class="mt">Don't have an account? <a href="register.php">Create account</a></p>
                </div>
                <p class="small mt">Secure access for students and event teams.</p>
            </div>
        </main>
    </div>
</div>

</body>
</html>

<?php
require_once __DIR__ . "/../Controller/forgot-password.php";
$pageTitle = "Forgot password";
$cssFile = "style-nuha.css";
$scripts = ["forgot-password.js"];
require __DIR__ . "/header.php";
?>
<body>

<div class="auth-page">
    <div class="auth">

        <?php $leftHeading = "Forgot your<br>password?"; require __DIR__ . "/auth-left.php"; ?>

        <!-- Right form panel -->
        <main class="auth-right">
            <a class="back-btn" href="login.php">&larr; Back to log in</a>

            <div class="auth-form">
                <h1>Reset your password</h1>
                <p>Enter the email linked to your account.</p>

                <?php if ($flash["message"] !== "") { ?>
                    <p class="flash <?= e($flash["type"]) ?>"><?= e($flash["message"]) ?></p>
                <?php } ?>
                <p class="form-errors" id="jsErrors"></p>

                <form id="forgotForm" action="../Controller/forgot-password.php" method="post"
                    onsubmit="return validateForgot()" novalidate>
                    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
<input type="hidden" name="action" value="send">
                    <label for="email">Email address</label>
                    <input type="email" id="email" name="email" placeholder="you@example.com"
                        value="<?= e($email) ?>">

                    <button type="submit" class="btn btn-full">Submit</button>
                </form>

                <div class="auth-links">
                    <p>Remember your password?</p>
                    <p class="mt"><a href="login.php">Back to login</a></p>
                </div>

                <div class="notice">For your safety, don't share your password with anyone.</div>
            </div>
        </main>
    </div>
</div>

</body>
</html>

<?php
require_once __DIR__ . "/../Controller/reset-password.php";
$pageTitle = "Choose a new password";
$cssFile = "style-nuha.css";
$scripts = ["reset-password.js"];
require __DIR__ . "/header.php";
?>
<body>

<div class="auth-page">
    <div class="auth">

        <?php $leftHeading = "A fresh start,<br>one secure step."; require __DIR__ . "/auth-left.php"; ?>

        <!-- Right form panel -->
        <main class="auth-right">
            <a class="back-btn" href="login.php">&larr; Back to log in</a>

            <div class="auth-form">
                <h1>Choose a new password</h1>

                <?php if (!$reset) { ?>
                    <p class="error">This reset link is not valid or has expired.</p>
                    <p class="mt"><a href="forgot-password.php">Ask for a new reset link</a></p>
                <?php } else { ?>
                    <p>Use a strong password you have not used before.</p>

                    <?php if ($flash["message"] !== "") { ?>
                        <p class="flash <?= e($flash["type"]) ?>"><?= e($flash["message"]) ?></p>
                    <?php } ?>
                    <p class="form-errors" id="jsErrors"></p>

                    <form id="resetForm" action="../Controller/reset-password.php" method="post"
                        onsubmit="return validateReset()" novalidate>
                        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
<input type="hidden" name="action" value="update">
                        <input type="hidden" name="token" value="<?= e($token) ?>">
                        <label for="newpass">New password</label>
                        <input type="password" id="newpass" name="newpass" placeholder="At least 8 characters" maxlength="72">
                        <span class="error"><?= e($errors["newpass"] ?? "") ?></span>

                        <label for="confirm">Confirm new password</label>
                        <input type="password" id="confirm" name="confirm" placeholder="Re-enter your new password" maxlength="72">
                        <span class="error"><?= e($errors["confirm"] ?? "") ?></span>

                        <button type="submit" class="btn btn-full">Update password</button>
                    </form>

                    <p class="small mt">After saving, you can log in with your new password.</p>
                <?php } ?>
                <div class="auth-links">
                    <a href="login.php">Back to login</a>
                </div>
            </div>
        </main>
    </div>
</div>

</body>
</html>

<?php
require_once __DIR__ . "/../Controller/register.php";
$pageTitle = "Create account";
$cssFile = "style-nuha.css";
$scripts = ["ajax.js", "register.js"];
require __DIR__ . "/header.php";
?>
<body>

<div class="auth-page">
    <div class="auth">

        <?php $leftHeading = "Big opportunities<br>start with one<br>account."; require __DIR__ . "/auth-left.php"; ?>

        <!-- Right form panel -->
        <main class="auth-right">
            <a class="back-btn" href="index.php">&larr; Back</a>

            <div class="auth-form">
                <h1>Create your account</h1>
                <p>One account for the opportunities that move you.</p>

                <p class="form-errors" id="jsErrors"></p>
                <p class="error"><?= e($errors["Form"] ?? "") ?></p>

                <form id="registerForm" action="../Controller/register.php" method="post"
                    onsubmit="return validateRegister()" novalidate>
                    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
<input type="hidden" name="action" value="submit">
                    <label for="fullname">Full name</label>
                    <input type="text" id="fullname" name="fullname" placeholder="Your full name"
                        maxlength="100" value="<?= e($fullname) ?>">
                    <span class="error"><?= e($errors["fullname"] ?? "") ?></span>

                    <label for="email">Email address</label>
                    <input type="email" id="email" name="email" placeholder="you@example.com"
                        maxlength="254" value="<?= e($email) ?>">
                    <span class="hint" id="emailMessage"></span>
                    <span class="error"><?= e($errors["email"] ?? "") ?></span>

                    <label for="type">Account type</label>
                    <select id="type" name="type">
                        <option value="">Student or Organizer</option>
                        <option value="student"<?= $type === "student" ? " selected" : "" ?>>Student</option>
                        <option value="organizer"<?= $type === "organizer" ? " selected" : "" ?>>Organizer</option>
                    </select>
                    <span class="error"><?= e($errors["type"] ?? "") ?></span>

                    <div id="orgBox"<?= $type === "organizer" ? "" : ' class="hidden"' ?>>
                        <label for="orgname">Organization or club name</label>
                        <input type="text" id="orgname" name="orgname" placeholder="e.g. AIUB Astronomy Club"
                            maxlength="150" value="<?= e($orgname) ?>">
                        <span class="error"><?= e($errors["orgname"] ?? "") ?></span>
                    </div>

                    <label for="school">School or university</label>
                    <input type="text" id="school" name="school" list="schoolList"
                        placeholder="Search your school or university" maxlength="150"
                        value="<?= e($school) ?>">
                    <datalist id="schoolList">
                        <?php foreach ($universities as $university) { ?>
                            <option value="<?= e($university["name"]) ?>">
                        <?php } ?>
                    </datalist>
                    <span class="error"><?= e($errors["school"] ?? "") ?></span>

                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="At least 8 characters"
                        maxlength="72">
                    <span class="error"><?= e($errors["password"] ?? "") ?></span>

                    <button type="submit" class="btn btn-full">Create account</button>
                </form>

                <p class="small mt">By continuing, you agree to our Terms and Privacy Policy.</p>
                <div class="auth-links">
                    Already have an account? <a href="login.php">Log in</a>
                </div>
            </div>
        </main>
    </div>
</div>

</body>
</html>

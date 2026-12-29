<?php
require_once __DIR__ . "/../Controller/student-profile.php";
$pageTitle = "Your profile";
$cssFile = "style-abid.css";
$scripts = ["student-profile.js"];
$active = "student-profile";
$pageHeading = "Your profile";
$pageSub = "Manage your identity, preferences and account details.";
require __DIR__ . "/header.php";
require __DIR__ . "/sidebar.php";
?>
        <section class="panel">
            <div class="head-line">
                <div>
                    <h3 id="profileName"><?= e($me["full_name"]) ?></h3>
                    <p class="small"><?= e($profile["department"] ?: "Department not set") ?> &middot; University student</p>
                </div>
                <div class="right"><button type="submit" form="profileForm" class="btn btn-light">Save profile</button></div>
            </div>

            <p class="form-errors" id="jsErrors"></p>
            <p class="error"><?= e($errors["Form"] ?? "") ?></p>
            <form id="profileForm" action="../Controller/student-profile.php" method="post"
                onsubmit="return validateProfile()" novalidate>
                <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
<input type="hidden" name="action" value="profile">
                <div class="row">
                    <div class="col">
                        <label for="fullname">Full name</label>
                        <input type="text" id="fullname" name="fullname" maxlength="100" value="<?= e($fullname) ?>">
                        <span class="error"><?= e($errors["fullname"] ?? "") ?></span>
                    </div>
                    <div class="col">
                        <label for="email">Email address</label>
                        <input type="email" id="email" name="email" maxlength="254" value="<?= e($email) ?>">
                        <span class="error"><?= e($errors["email"] ?? "") ?></span>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <label for="university">University</label>
                        <input type="text" id="university" name="university" maxlength="150" value="<?= e($university) ?>">
                        <span class="error"><?= e($errors["university"] ?? "") ?></span>
                    </div>
                    <div class="col">
                        <label for="department">Department</label>
                        <input type="text" id="department" name="department" maxlength="100" value="<?= e($department) ?>">
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <label for="level">Academic level</label>
                        <select id="level" name="level">
                            <option value="">Choose your level</option>
                            <?php foreach (["Undergraduate", "Postgraduate", "Diploma", "Higher secondary", "Other"] as $item) { ?>
                                <option<?= $level === $item ? " selected" : "" ?>><?= e($item) ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="col">
                        <label for="location">Location</label>
                        <input type="text" id="location" name="location" maxlength="100" value="<?= e($location) ?>"
                            placeholder="e.g. Dhaka, Bangladesh">
                    </div>
                </div>
            </form>
        </section>

        <section class="row">
            <form class="panel col" action="../Controller/student-profile.php" method="post">
                <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
<input type="hidden" name="action" value="preferences">
                <fieldset>
                    <legend>Preferences &amp; notifications</legend>
                    <p class="sub small">Choose the updates that matter to you</p>
                    <div class="setting">
                        <div class="text">
                            <label for="deadline">Event deadline reminders</label>
                            <span>Email me before a deadline</span>
                        </div>
                        <input type="checkbox" id="deadline" name="deadline"<?= $profile["deadline_reminders"] ? " checked" : "" ?>>
                    </div>
                    <div class="setting">
                        <div class="text">
                            <label for="recommended">Recommended events</label>
                            <span>Suggestions based on my interests</span>
                        </div>
                        <input type="checkbox" id="recommended" name="recommended"<?= $profile["recommended_events"] ? " checked" : "" ?>>
                    </div>
                    <div class="setting">
                        <div class="text">
                            <label for="product">Product updates</label>
                            <span>Occasional CampusRadar news</span>
                        </div>
                        <input type="checkbox" id="product" name="product"<?= $profile["product_updates"] ? " checked" : "" ?>>
                    </div>
                </fieldset>
                <button type="submit" class="btn btn-outline mt">Save preferences</button>
            </form>

            <section class="panel col">
                <h3>Security &amp; account</h3>
                <p class="small">Change your password</p>
                <p class="form-errors" id="passwordErrors"></p>
                <p class="error"><?= e($errors["password"] ?? "") ?></p>
                <form id="passwordForm" action="../Controller/student-profile.php" method="post"
                    onsubmit="return validatePasswordChange()" novalidate>
                    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
<input type="hidden" name="action" value="password">
                    <label for="current">Current password</label>
                    <input type="password" id="current" name="current" maxlength="72">
                    <label for="newpass">New password</label>
                    <input type="password" id="newpass" name="newpass" maxlength="72" placeholder="At least 8 characters">
                    <label for="confirm">Confirm new password</label>
                    <input type="password" id="confirm" name="confirm" maxlength="72">
                    <button type="submit" class="btn btn-outline mt">Change password</button>
                </form>
                <hr>
                <h4 class="mt">Signed-in session</h4>
                <p class="small">You are logged in on this device.</p>
                <form class="inline" action="../Controller/login.php" method="post">
                    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
<input type="hidden" name="action" value="logout">
                    <button type="submit" class="link-button danger small">Log out from this device &rarr;</button>
                </form>
            </section>
        </section>
<?php require __DIR__ . "/footer.php"; ?>

<?php
require_once __DIR__ . "/../Controller/admin-settings.php";
$pageTitle = "Platform settings";
$cssFile = "style-siddik.css";
$scripts = ["admin-settings.js"];
$active = "admin-settings";
$pageHeading = "Platform settings";
$pageSub = "Global settings, notification behavior and publishing policy.";
require __DIR__ . "/header.php";
require __DIR__ . "/sidebar.php";
?>
        <form class="panel" id="settingsForm" action="../Controller/admin-settings.php" method="post">
            <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
<input type="hidden" name="action" value="save">
            <fieldset>
                <legend>Platform configuration</legend>
                <p class="sub small">Global rules for access, publishing and communication</p>
                <div>
                <?php foreach ($items as $key => $text) { ?>
                <div class="setting">
                    <div class="text">
                        <label for="<?= $key ?>"><?= e($text[0]) ?></label>
                        <span><?= e($text[1]) ?></span>
                    </div>
                    <input type="checkbox" id="<?= $key ?>" name="<?= $key ?>"<?= $settings[$key] ? " checked" : "" ?>>
                </div>
                <?php } ?>
                </div>
            </fieldset>
            <div class="right mt"><button type="submit" class="btn">Save settings</button></div>
        </form>
<?php require __DIR__ . "/footer.php"; ?>

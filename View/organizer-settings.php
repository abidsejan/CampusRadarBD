<?php
require_once __DIR__ . "/../Controller/organizer-settings.php";
$pageTitle = "Organization settings";
$cssFile = "style-nishad.css";
$scripts = ["organizer-settings.js"];
$active = "organizer-settings";
$pageHeading = "Organization settings";
$pageSub = "Manage your organization profile, members and preferences.";
require __DIR__ . "/header.php";
require __DIR__ . "/sidebar.php";
$disabled = $isOwner ? "" : " disabled";
?>
        <form class="panel" id="settingsForm" action="../Controller/organizer-settings.php" method="post"
            onsubmit="return validateSettings()" novalidate>
            <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
<input type="hidden" name="action" value="update">
            <input type="hidden" name="org_id" value="<?= (int) $org["id"] ?>">
            <fieldset>
                <legend>Organization profile</legend>
                <?php if (!$isOwner) { ?><p class="hint">Only the owner can change the profile.</p><?php } ?>
                <p class="form-errors" id="jsErrors"></p>
                <p class="error"><?= e($errors["Form"] ?? "") ?></p>
                <div class="row">
                    <div class="col">
                        <label for="org">Organization name</label>
                        <input type="text" id="org" name="org" maxlength="150" value="<?= e($form["org"]) ?>"<?= $disabled ?>>
                        <span class="error"><?= e($errors["org"] ?? "") ?></span>
                    </div>
                    <div class="col">
                        <label for="site">Official website</label>
                        <input type="text" id="site" name="site" maxlength="255" placeholder="https://example.edu/club" value="<?= e($form["site"]) ?>"<?= $disabled ?>>
                        <span class="error"><?= e($errors["site"] ?? "") ?></span>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <label for="email">Contact email</label>
                        <input type="email" id="email" name="email" maxlength="254" value="<?= e($form["email"]) ?>"<?= $disabled ?>>
                        <span class="error"><?= e($errors["email"] ?? "") ?></span>
                    </div>
                    <div class="col">
                        <label for="social">Public social link</label>
                        <input type="text" id="social" name="social" maxlength="255" placeholder="https://social.example/club" value="<?= e($form["social"]) ?>"<?= $disabled ?>>
                        <span class="error"><?= e($errors["social"] ?? "") ?></span>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <label for="university">University</label>
                        <input type="text" id="university" name="university" maxlength="150" value="<?= e($form["university"]) ?>"<?= $disabled ?>>
                    </div>
                    <div class="col">
                        <label for="about">Short description</label>
                        <input type="text" id="about" name="about" maxlength="500" value="<?= e($form["about"]) ?>"<?= $disabled ?>>
                        <span class="error"><?= e($errors["about"] ?? "") ?></span>
                    </div>
                </div>
            </fieldset>

            <div class="head-line mt">
                <div>
                    <b class="small">Verification status</b>
                    <p class="mt"><?= badge($verify[0] === "Verified" ? "Verified organization" : $verify[0], $verify[1]) ?></p>
                </div>
                <?php if ($isOwner) { ?><div class="right"><button type="submit" class="btn">Save changes</button></div><?php } ?>
            </div>
        </form>

        <section class="panel">
            <h3>Organization members</h3>
            <p class="sub">Members can manage events and registrations of this organization</p>
            <div class="members" id="members">
                <?php foreach ($members as $member) { ?>
                    <div>
                        <strong><?= e($member["full_name"]) ?></strong>
                        <span><?= $member["member_role"] === "owner" ? "Owner &middot; Full access" : "Editor &middot; Events and registrations" ?><br><?= e($member["email"]) ?></span>
                        <?php if ($isOwner && $member["member_role"] !== "owner") { ?>
                            <form class="inline remove-member" action="../Controller/organizer-settings.php" method="post">
                                <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
<input type="hidden" name="action" value="remove_member">
                                <input type="hidden" name="org_id" value="<?= (int) $org["id"] ?>">
                                <input type="hidden" name="user_id" value="<?= (int) $member["user_id"] ?>">
                                <button type="submit" class="link-button danger small">Remove</button>
                            </form>
                        <?php } ?>
                    </div>
                <?php } ?>
            </div>
            <?php if ($isOwner) { ?>
                <form id="inviteForm" action="../Controller/organizer-settings.php" method="post" onsubmit="return validateInvite()" novalidate>
                    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
<input type="hidden" name="action" value="add_member">
                    <input type="hidden" name="org_id" value="<?= (int) $org["id"] ?>">
                    <label for="invite_email">Add a member (an organizer account that already exists)</label>
                    <div class="row">
                        <input class="col" type="email" id="invite_email" name="invite_email" placeholder="member@example.com">
                        <button type="submit" class="btn btn-outline" id="inviteBtn">+ Add member</button>
                    </div>
                    <p class="form-errors" id="inviteErrors"></p>
                </form>
            <?php } ?>
        </section>
<?php require __DIR__ . "/footer.php"; ?>

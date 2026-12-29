<?php
require_once __DIR__ . "/../Controller/admin-organizations.php";
$pageTitle = "Organization verification";
$cssFile = "style-siddik.css";
$scripts = ["admin-organizations.js"];
$active = "admin-organizations";
$pageHeading = "Organization verification";
$pageSub = "Verify legitimate organizers and maintain trust across the platform.";
require __DIR__ . "/header.php";
require __DIR__ . "/sidebar.php";
?>
        <form id="filterForm" action="admin-organizations.php" method="get" class="filter-bar">
            <input class="grow" type="text" id="q" name="q" maxlength="100" placeholder="Search organization" value="<?= e($q) ?>">
            <select id="verification" name="verification">
                <option value="">Verification: All</option>
                <?php foreach (["verified" => "Verified", "pending" => "Pending", "needs_info" => "Needs info"] as $value => $label) { ?>
                    <option value="<?= $value ?>"<?= $verification === $value ? " selected" : "" ?>><?= $label ?></option>
                <?php } ?>
            </select>
            <button type="submit" class="btn">Search</button>
        </form>

<div class="table-wrap">
<table class="data-table" id="orgTable">
    <thead>
        <tr><th>Organization</th><th>University</th><th>Status</th><th>Action</th></tr>
    </thead>
    <tbody>
        <?php if (!$orgs) { ?>
            <tr><td colspan="4" class="empty">No organizations found.</td></tr>
        <?php } ?>
        <?php foreach ($orgs as $i => $org) { $label = verificationLabel($org["verification"]); ?>
        <tr<?= $i % 2 ? ' class="shade"' : "" ?>>
            <td><?= e($org["name"]) ?></td>
            <td><?= e($org["university"]) ?></td>
            <td><?= badge($label[0], $label[1]) ?></td>
            <td>
                <div class="actions">
                    <?php foreach (["verified" => "Verify", "needs_info" => "Needs info"] as $to => $text) {
                        if ($org["verification"] === $to) { continue; } ?>
                        <form class="inline" action="../Controller/admin-organizations.php" method="post">
                            <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
<input type="hidden" name="action" value="verify">
                            <input type="hidden" name="id" value="<?= (int) $org["id"] ?>">
                            <input type="hidden" name="to" value="<?= $to ?>">
                            <button type="submit" class="link-button"><?= $text ?></button>
                        </form>
                    <?php } ?>
                </div>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>
</div>
<?php require __DIR__ . "/footer.php"; ?>

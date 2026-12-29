<?php
require_once __DIR__ . "/../Controller/admin-moderation.php";
$pageTitle = "Event moderation queue";
$cssFile = "style-siddik.css";
$scripts = ["admin-moderation.js"];
$active = "admin-moderation";
$pageHeading = "Event moderation queue";
$pageSub = "Keep the platform safe, accurate and accountable.";
require __DIR__ . "/header.php";
require __DIR__ . "/sidebar.php";
?>
        <form id="filterForm" action="admin-moderation.php" method="get" class="filter-bar">
            <input class="grow" type="text" id="q" name="q" maxlength="100" placeholder="Search event or organizer" value="<?= e($q) ?>">
            <select id="status" name="status">
                <?php foreach (["pending" => "Status: Pending review", "flagged" => "Flagged", "published" => "Approved", "all" => "All statuses"] as $value => $label) { ?>
                    <option value="<?= $value ?>"<?= $status === $value ? " selected" : "" ?>><?= $label ?></option>
                <?php } ?>
            </select>
            <select id="sort" name="sort">
                <option value="oldest"<?= $sort === "oldest" ? " selected" : "" ?>>Sort by oldest</option>
                <option value="newest"<?= $sort === "newest" ? " selected" : "" ?>>Sort by newest</option>
            </select>
            <button type="submit" class="btn">Search</button>
        </form>

<div class="table-wrap">
<table class="data-table" id="queueTable">
    <thead>
        <tr><th>Event / Organizer</th><th>Submitted</th><th>Status</th><th>Risk</th><th>Action</th></tr>
    </thead>
    <tbody>
        <?php if (!$events) { ?>
            <tr><td colspan="5" class="empty">Nothing in this queue.</td></tr>
        <?php } ?>
        <?php foreach ($events as $i => $event) {
            $label = eventStatusLabel($event["status"]);
            $label[0] = $event["status"] === "published" ? "Approved" : $label[0];
            $high = $event["status"] === "flagged" || $event["verification"] !== "verified" || $event["open_reports"] > 0;
            $when = $event["submitted_at"] ?: $event["created_at"]; ?>
        <tr<?= $i % 2 ? ' class="shade"' : "" ?>>
            <td><?= e($event["title"]) ?><br><span class="small muted"><?= e($event["org_name"]) ?> &middot; <?= e($event["org_university"]) ?></span></td>
            <td><?= showDateTime($when) ?></td>
            <td><?= badge($label[0], $label[1]) ?></td>
            <td><?= $high ? badge("High", "red") : badge("Normal", "green") ?><?= $event["open_reports"] > 0 ? '<br><span class="small muted">' . (int) $event["open_reports"] . " open report(s)</span>" : "" ?></td>
            <td>
                <div class="actions">
                    <?php foreach (["published" => "Approve", "flagged" => "Flag"] as $to => $text) {
                        if ($event["status"] === $to) { continue; } ?>
                        <form class="inline" action="../Controller/admin-moderation.php" method="post">
                            <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
<input type="hidden" name="action" value="review">
                            <input type="hidden" name="id" value="<?= (int) $event["id"] ?>">
                            <input type="hidden" name="to" value="<?= $to ?>">
                            <button type="submit" class="link-button<?= $to === "flagged" ? " danger" : "" ?>"><?= $text ?></button>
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

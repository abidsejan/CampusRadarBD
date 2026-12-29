<?php
require_once __DIR__ . "/../Controller/organizer-registrations.php";
$pageTitle = "Registrations";
$cssFile = "style-nishad.css";
$scripts = ["ajax.js", "organizer-registrations.js"];
$active = "organizer-registrations";
$pageHeading = "Registrations";
$pageSub = "Manage participants, teams and registration status.";
require __DIR__ . "/header.php";
require __DIR__ . "/sidebar.php";
?>
        <form id="filterForm" action="organizer-registrations.php" method="get" class="filter-bar">
            <select id="event" name="event">
                <option value="0">All my events</option>
                <?php foreach ($myEvents as $item) { ?>
                    <option value="<?= (int) $item["id"] ?>"<?= $eventId === (int) $item["id"] ? " selected" : "" ?>><?= e($item["title"]) ?></option>
                <?php } ?>
            </select>
            <input class="grow" type="text" id="q" name="q" maxlength="100" placeholder="Search participant or team" value="<?= e($q) ?>">
            <button type="submit" class="btn">Search</button>
            <a class="btn btn-outline" id="exportBtn" href="<?= e($exportUrl) ?>">Export CSV</a>
        </form>

        <h3 class="mt">Participants</h3>
        <div class="mt"></div>
<div class="table-wrap">
<table class="data-table" id="regTable">
    <thead>
        <tr><th>Registration</th><th>Name / Team</th><th>Segment</th><th>Status</th><th>Update status</th></tr>
    </thead>
    <tbody>
        <?php if (!$registrations) { ?>
            <tr><td colspan="5" class="empty">No registrations yet.</td></tr>
        <?php } ?>
        <?php foreach ($registrations as $i => $row) { $label = registrationLabel($row["status"]); ?>
        <tr<?= $i % 2 ? ' class="shade"' : "" ?>>
            <td><?= e(registrationCode($row["id"], $row["registered_at"])) ?></td>
            <td><?= e($row["team_name"] !== "" ? $row["team_name"] : $row["full_name"]) ?><br><span class="small muted"><?= e($row["full_name"]) ?> &middot; <?= e($row["email"]) ?><br><?= e($row["title"]) ?></span></td>
            <td><?= e($row["segment"] !== "" ? $row["segment"] : "—") ?></td>
            <td class="status-cell"><?= badge($label[0], $label[1]) ?></td>
            <td>
                <select class="status-select" data-id="<?= (int) $row["id"] ?>">
                    <?php foreach (registrationStatuses() as $value => $item) { ?>
                        <option value="<?= $value ?>"<?= $row["status"] === $value ? " selected" : "" ?>><?= e($item[0]) ?></option>
                    <?php } ?>
                </select>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>
</div>

        <section class="panel">
            <div class="head-line">
                <div>
                    <h3>Registration tools</h3>
                    <p class="sub small">Export participant data, review submissions and update registration status.</p>
                </div>
                <div class="right"><a class="btn btn-light" id="downloadLink" href="<?= e($exportUrl) ?>">Download registrations</a></div>
            </div>
        </section>
<?php require __DIR__ . "/footer.php"; ?>

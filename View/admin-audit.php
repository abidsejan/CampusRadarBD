<?php
require_once __DIR__ . "/../Controller/admin-audit.php";
$pageTitle = "Audit log";
$cssFile = "style-siddik.css";
$scripts = ["admin-audit.js"];
$active = "admin-audit";
$pageHeading = "Audit log";
$pageSub = "Review key platform actions and administrator activity.";
require __DIR__ . "/header.php";
require __DIR__ . "/sidebar.php";
?>
        <form id="filterForm" action="admin-audit.php" method="get" class="filter-bar">
            <input class="grow" type="text" id="q" name="q" maxlength="100" placeholder="Search actor, action or target" value="<?= e($q) ?>">
            <select id="action" name="action">
                <option value="">Action: All</option>
                <?php foreach ($auditActions as $item) { ?>
                    <option<?= $action === $item["action"] ? " selected" : "" ?>><?= e($item["action"]) ?></option>
                <?php } ?>
            </select>
            <select id="range" name="range">
                <option value="30">Last 30 days</option>
                <option value="7"<?= $range === "7" ? " selected" : "" ?>>Last 7 days</option>
                <option value="today"<?= $range === "today" ? " selected" : "" ?>>Today</option>
            </select>
            <button type="submit" class="btn">Search</button>
        </form>

<div class="table-wrap">
<table class="data-table" id="auditTable">
    <thead>
        <tr><th>Timestamp</th><th>Actor</th><th>Action</th><th>Target</th><th>Result</th></tr>
    </thead>
    <tbody>
        <?php if (!$rows) { ?>
            <tr><td colspan="5" class="empty">No audit records for this filter.</td></tr>
        <?php } ?>
        <?php foreach ($rows as $i => $row) { ?>
        <tr<?= $i % 2 ? ' class="shade"' : "" ?>>
            <td><?= showDateTime($row["created_at"]) ?></td>
            <td><?= e($row["actor"]) ?></td>
            <td><?= e($row["action"]) ?></td>
            <td><?= e($row["target"]) ?></td>
            <td><b><?= e($row["result"]) ?></b></td>
        </tr>
        <?php } ?>
    </tbody>
</table>
</div>

        <section class="tip tip-grey">
            <h3>Audit records are append-only</h3>
            <p>Keep a traceable record of permission changes, moderation decisions and exports.</p>
        </section>
<?php require __DIR__ . "/footer.php"; ?>

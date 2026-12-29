<?php
require_once __DIR__ . "/../Controller/admin-reports.php";
$pageTitle = "Reports & flags";
$cssFile = "style-siddik.css";
$scripts = ["admin-reports.js"];
$active = "admin-reports";
$pageHeading = "Reports & flags";
$pageSub = "Triage event, account and content reports.";
require __DIR__ . "/header.php";
require __DIR__ . "/sidebar.php";
?>
        <form id="filterForm" action="admin-reports.php" method="get" class="filter-bar">
            <input class="grow" type="text" id="q" name="q" maxlength="100" placeholder="Search report ID or target" value="<?= e($q) ?>">
            <select id="severity" name="severity">
                <option value="">Severity: All</option>
                <?php foreach (["high" => "High", "medium" => "Medium", "low" => "Low"] as $value => $label) { ?>
                    <option value="<?= $value ?>"<?= $severity === $value ? " selected" : "" ?>><?= $label ?></option>
                <?php } ?>
            </select>
            <button type="submit" class="btn">Search</button>
        </form>

<div class="table-wrap">
<table class="data-table" id="reportTable">
    <thead>
        <tr><th>Report</th><th>Reported item</th><th>Reason</th><th>Severity</th><th>Action</th></tr>
    </thead>
    <tbody>
        <?php if (!$reports) { ?>
            <tr><td colspan="5" class="empty">No reports.</td></tr>
        <?php } ?>
        <?php foreach ($reports as $i => $report) { ?>
        <tr<?= $i % 2 ? ' class="shade"' : "" ?>>
            <td><?= e(reportCode($report["id"])) ?><br><span class="small muted"><?= e(showDateYear($report["created_at"])) ?></span></td>
            <td><?= e($report["target_label"]) ?></td>
            <td><?= e($report["reason"]) ?><?= $report["details"] !== "" ? '<br><span class="small muted">' . e($report["details"]) . "</span>" : "" ?></td>
            <td><?= badge(ucfirst($report["severity"]), $colors[$report["severity"]]) ?></td>
            <td>
                <?php if ($report["status"] === "open") { ?>
                    <form class="inline" action="../Controller/admin-reports.php" method="post">
                        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
<input type="hidden" name="action" value="investigate">
                        <input type="hidden" name="id" value="<?= (int) $report["id"] ?>">
                        <button type="submit" class="link-button">Investigate</button>
                    </form>
                <?php } else { ?>
                    <span class="muted">Investigated</span>
                <?php } ?>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>
</div>

        <section class="tip">
            <h3>Report handling principles</h3>
            <p>Investigate facts first, document the decision, and apply policy consistently.</p>
            <p>Protect reporter privacy and escalate credible safety concerns promptly.</p>
        </section>
<?php require __DIR__ . "/footer.php"; ?>

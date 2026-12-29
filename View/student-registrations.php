<?php
require_once __DIR__ . "/../Controller/student-registrations.php";
$pageTitle = "My registrations";
$cssFile = "style-abid.css";
$scripts = ["student-registrations.js"];
$active = "student-registrations";
$pageHeading = "My registrations";
$pageSub = "Track submitted registrations and event updates.";
require __DIR__ . "/header.php";
require __DIR__ . "/sidebar.php";
?>
        <nav class="tabs tabs-small">
            <a<?= $tab === "upcoming" ? ' class="on"' : "" ?> href="student-registrations.php">Upcoming</a>
            <a<?= $tab === "past" ? ' class="on"' : "" ?> href="student-registrations.php?tab=past">Past registrations</a>
        </nav>

<div class="table-wrap">
<table class="data-table" id="regTable">
    <thead>
        <tr><th>Event</th><th>Participation</th><th>Status</th><th>Date</th><th>Action</th></tr>
    </thead>
    <tbody>
        <?php if (!$registrations) { ?>
            <tr><td colspan="5" class="empty">No registrations here yet.</td></tr>
        <?php } ?>
        <?php foreach ($registrations as $i => $row) { $label = registrationLabel($row["status"]); ?>
        <tr<?= $i % 2 ? ' class="shade"' : "" ?>>
            <td><?= e($row["title"]) ?></td>
            <td><?= e($row["team_name"] !== "" ? $row["team_name"] : "Solo entry") ?><?= $row["segment"] !== "" ? '<br><span class="small muted">' . e($row["segment"]) . "</span>" : "" ?></td>
            <td><?= badge($label[0], $label[1]) ?></td>
            <td><?= e(showDate($row["start_date"])) ?></td>
            <td>
                <div class="actions">
                    <a href="student-event.php?id=<?= (int) $row["event_id"] ?>">View</a>
                    <?php if (!in_array($row["status"], ["completed", "cancelled"], true)) { ?>
                        <form class="inline cancel-form" action="../Controller/student-registrations.php" method="post">
                            <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
<input type="hidden" name="action" value="cancel">
                            <input type="hidden" name="id" value="<?= (int) $row["id"] ?>">
                            <button type="submit" class="link-button danger">Cancel</button>
                        </form>
                    <?php } ?>
                </div>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>
</div>

        <a class="btn btn-outline" id="downloadBtn" href="../Controller/student-registrations.php?action=download">Download my data</a>

        <section class="tip mt">
            <h3>Keep your registration details handy</h3>
            <p>Open any registration to review its status, event instructions and payment notes.</p>
            <p class="mt"><b>Privacy tip: export only when you need a copy for your records.</b></p>
        </section>
<?php require __DIR__ . "/footer.php"; ?>

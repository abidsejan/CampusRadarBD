<?php
require_once __DIR__ . "/../Controller/organizer-events.php";
$pageTitle = "My events";
$cssFile = "style-nishad.css";
$scripts = ["organizer-events.js"];
$active = "organizer-events";
$pageHeading = "My events";
$pageSub = "Manage drafts, submissions, published events and archived listings.";
$headButton = '<a class="btn" href="organizer-create.php">+ Create event</a>';
require __DIR__ . "/header.php";
require __DIR__ . "/sidebar.php";
?>
        <section class="stats">
            <?php foreach (["all" => "All events", "draft" => "Drafts", "pending" => "Pending review", "published" => "Published", "archived" => "Archived"] as $key => $label) { ?>
            <div class="stat">
                <div class="label"><?= e($label) ?></div>
                <div class="number"><?= sprintf("%02d", $counts[$key]) ?></div>
                <div class="note"></div>
            </div>
            <?php } ?>
        </section>

        <form id="filterForm" action="organizer-events.php" method="get" class="filter-bar">
            <input class="grow" type="text" id="q" name="q" maxlength="100"
                placeholder="Search event title or status" value="<?= e($q) ?>">
            <select id="status" name="status">
                <option value="">Status: All events</option>
                <?php foreach (["published" => "Published", "pending" => "Pending review", "draft" => "Draft", "flagged" => "Flagged", "archived" => "Archived"] as $value => $label) { ?>
                    <option value="<?= $value ?>"<?= $status === $value ? " selected" : "" ?>><?= $label ?></option>
                <?php } ?>
            </select>
            <button type="submit" class="btn">Search</button>
        </form>

<div class="table-wrap">
<table class="data-table" id="eventsTable">
    <thead>
        <tr><th>Event</th><th>Status</th><th>Deadline</th><th>Last updated</th><th>Actions</th></tr>
    </thead>
    <tbody>
        <?php if (!$events) { ?>
            <tr><td colspan="5" class="empty">No events found.</td></tr>
        <?php } ?>
        <?php foreach ($events as $i => $event) { $label = eventStatusLabel($event["status"]); ?>
        <tr<?= $i % 2 ? ' class="shade"' : "" ?>>
            <td><?= e($event["title"]) ?></td>
            <td><?= badge($label[0], $label[1]) ?></td>
            <td><?= e(showDate($event["registration_deadline"])) ?></td>
            <td><?= e(relativeDate($event["updated_at"])) ?></td>
            <td>
                <div class="actions">
                    <a href="organizer-create.php?id=<?= (int) $event["id"] ?>">Edit</a>
                    <form class="inline" action="../Controller/organizer-events.php" method="post">
                        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                        <input type="hidden" name="id" value="<?= (int) $event["id"] ?>">
                        <?php if ($event["status"] === "archived") { ?>
                            <input type="hidden" name="action" value="restore">
                            <button type="submit" class="link-button">Restore</button>
                        <?php } else { ?>
                            <input type="hidden" name="action" value="archive">
                            <button type="submit" class="link-button">Archive</button>
                        <?php } ?>
                    </form>
                    <form class="inline delete-form" action="../Controller/organizer-events.php" method="post">
                        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
<input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= (int) $event["id"] ?>">
                        <button type="submit" class="link-button danger">Delete</button>
                    </form>
                </div>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>
</div>
<?php require __DIR__ . "/footer.php"; ?>

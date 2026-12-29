<?php
require_once __DIR__ . "/../Controller/organizer-overview.php";
$pageTitle = "Organizer workspace";
$cssFile = "style-nishad.css";
$scripts = ["organizer-overview.js"];
$active = "organizer-overview";
$pageHeading = "Organizer workspace";
$pageSub = "Manage events and understand how students engage.";
$headButton = '<a class="btn" href="organizer-create.php">+ Create event</a>';
require __DIR__ . "/header.php";
require __DIR__ . "/sidebar.php";
?>
        <section class="stats">
            <div class="stat">
                <div class="dash"></div>
                <div class="label">Published events</div>
                <div class="number"><?= sprintf("%02d", $counts["published"]) ?></div>
                <div class="note"><?= (int) $counts["all"] ?> events in total</div>
            </div>
            <div class="stat">
                <div class="dash dash-blue"></div>
                <div class="label">Total views</div>
                <div class="number"><?= number_format($stats["views"]) ?></div>
                <div class="note">All time</div>
            </div>
            <div class="stat">
                <div class="dash"></div>
                <div class="label">Registrations</div>
                <div class="number"><?= number_format($stats["registrations"]) ?></div>
                <div class="note"><?= e($percent) ?>% of views</div>
            </div>
            <div class="stat">
                <div class="dash dash-yellow"></div>
                <div class="label">Pending review</div>
                <div class="number"><?= sprintf("%02d", $counts["pending"]) ?></div>
                <div class="note">Waiting for the admin</div>
            </div>
        </section>

        <section class="panel">
            <h3>Your events</h3>
            <p class="sub">Status, deadlines and performance at a glance</p>
            <div>
                <?php if (!$events) { ?>
                    <p class="empty">No events yet. <a href="organizer-create.php">Create your first event</a></p>
                <?php } ?>
                <?php foreach ($events as $event) { $label = eventStatusLabel($event["status"]); ?>
                    <div class="item">
                        <div class="thumb bg-blue"></div>
                        <div class="info"><strong><?= e($event["title"]) ?></strong><span><?= e($event["org_name"]) ?> &middot; <?= e($event["org_university"]) ?><br><?= number_format($event["views"]) ?> views &middot; Deadline: <?= e(showDate($event["registration_deadline"])) ?></span></div>
                        <div class="side"><?= badge($label[0], $label[1]) ?><a href="organizer-create.php?id=<?= (int) $event["id"] ?>">Manage &rarr;</a></div>
                    </div>
                <?php } ?>
            </div>
            <div class="tip mt">
                <p>Quick tip: add clear eligibility rules and a deadline to improve registrations.</p>
                <p class="mt"><a href="organizer-events.php">View all my events &rarr;</a></p>
            </div>
        </section>
<?php require __DIR__ . "/footer.php"; ?>

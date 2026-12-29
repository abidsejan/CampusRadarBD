<?php
require_once __DIR__ . "/../Controller/admin-overview.php";
$pageTitle = "Platform overview";
$cssFile = "style-siddik.css";
$scripts = ["admin-overview.js"];
$active = "admin-overview";
$pageHeading = "Platform overview";
$pageSub = "Manage the CampusRadar ecosystem with transparency and control.";
require __DIR__ . "/header.php";
require __DIR__ . "/sidebar.php";
?>
        <section class="stats">
            <div class="stat">
                <div class="dash"></div>
                <div class="label">Total accounts</div>
                <div class="number"><?= number_format(countUsers()) ?></div>
                <div class="note">Students and organizers</div>
            </div>
            <div class="stat">
                <div class="dash"></div>
                <div class="label">Published events</div>
                <div class="number"><?= number_format(countEventsByStatus("published")) ?></div>
                <div class="note">Currently visible</div>
            </div>
            <div class="stat">
                <div class="dash dash-yellow"></div>
                <div class="label">Pending reviews</div>
                <div class="number"><?= sprintf("%02d", $pending) ?></div>
                <div class="note">Requires moderation</div>
            </div>
            <div class="stat">
                <div class="dash dash-red"></div>
                <div class="label">Open reports</div>
                <div class="number"><?= sprintf("%02d", $openReports) ?></div>
                <div class="note">Needs investigation</div>
            </div>
        </section>

        <section class="row">
            <article class="panel col-wide">
                <h3>Platform activity</h3>
                <p class="sub">Event submissions of the last 7 days.</p>
                <h4>New event submissions</h4>
                <div class="bars mt">
                    <?php foreach ($days as $day) { $height = max(6, (int) round($day["count"] * 175 / $max)); ?>
                        <div class="bar<?= $day["count"] === $max && $max > 1 ? " bar-dark" : "" ?>" style="height: <?= $height ?>px;" title="<?= (int) $day["count"] ?> submissions"></div>
                    <?php } ?>
                </div>
                <div class="bar-labels">
                    <?php foreach ($days as $day) { ?><span><?= e($day["label"]) ?></span><?php } ?>
                </div>
                <p class="small"><?= e($changeText) ?></p>
            </article>

            <article class="panel col-narrow">
                <h3>Needs attention</h3>
                <div class="mt">
                    <div class="attention"><span>Event reviews</span><span class="pill-num"><?= sprintf("%02d", $pending) ?></span></div>
                    <div class="attention"><span>Open reports</span><span class="pill-num"><?= sprintf("%02d", $openReports) ?></span></div>
                    <div class="attention"><span>Org verification</span><span class="pill-num"><?= sprintf("%02d", countOrganizationsToVerify()) ?></span></div>
                    <div class="attention"><span>Flagged events</span><span class="pill-num"><?= sprintf("%02d", countEventsByStatus("flagged")) ?></span></div>
                </div>
                <a class="link-box" href="admin-moderation.php">Review queue &rarr;</a>
            </article>
        </section>
<?php require __DIR__ . "/footer.php"; ?>

<?php
require_once __DIR__ . "/../Controller/student-overview.php";
$pageTitle = "Your opportunities";
$cssFile = "style-abid.css";
$scripts = ["student-overview.js"];
$active = "student-overview";
$pageHeading = "Your opportunities";
$pageSub = "Welcome back. Here's what's happening with your saved events.";
require __DIR__ . "/header.php";
require __DIR__ . "/sidebar.php";
?>
        <section class="banner">
            <div>
                <h3>Keep your next big opportunity in reach.</h3>
                <p>Save events, check deadlines and keep your student journey moving.</p>
            </div>
            <div class="right">
                <a class="btn" href="student-browse.php">Explore events</a>
            </div>
        </section>

        <section class="stats">
            <div class="stat">
                <div class="dash"></div>
                <div class="label">Saved events</div>
                <div class="number"><?= sprintf("%02d", $stats["total"]) ?></div>
                <div class="note">Across <?= (int) $stats["categories"] ?> <?= (int) $stats["categories"] === 1 ? "category" : "categories" ?></div>
            </div>
            <div class="stat">
                <div class="dash"></div>
                <div class="label">Upcoming</div>
                <div class="number"><?= sprintf("%02d", $stats["upcoming"]) ?></div>
                <div class="note">Next 30 days</div>
            </div>
            <div class="stat">
                <div class="dash dash-yellow"></div>
                <div class="label">Closing soon</div>
                <div class="number"><?= sprintf("%02d", $stats["closing"]) ?></div>
                <div class="note">Deadline within 7 days</div>
            </div>
        </section>

        <section class="row">
            <article class="panel col-wide">
                <h3>Saved events</h3>
                <p class="sub">Your bookmarked opportunities</p>
                <div>
                    <?php if (!$savedEvents) { ?>
                        <p class="empty">You have not saved any event yet. <a href="student-browse.php">Browse events</a></p>
                    <?php } ?>
                    <?php foreach ($savedEvents as $event) { $badge = eventOpenBadge($event); ?>
                        <div class="item">
                            <div class="thumb <?= e(categoryColor($event["category"])) ?>"></div>
                            <div class="info">
                                <strong><a href="student-event.php?id=<?= (int) $event["id"] ?>"><?= e($event["title"]) ?></a></strong>
                                <span><?= e($event["org_name"]) ?><br>Deadline: <?= e(showDate($event["registration_deadline"] ?: $event["end_date"])) ?></span>
                            </div>
                            <div class="side"><?= badge($badge[0], $badge[1]) ?></div>
                        </div>
                    <?php } ?>
                </div>
                <p class="mt"><a href="student-saved.php">View all saved events &rarr;</a></p>
            </article>

            <article class="panel col-narrow">
                <h3>Coming up next</h3>
                <p class="sub">Your saved event deadlines</p>
                <div>
                    <?php if (!$deadlines) { ?>
                        <p class="empty">No upcoming deadlines.</p>
                    <?php } ?>
                    <?php foreach ($deadlines as $deadline) { $days = daysUntil($deadline["registration_deadline"]); ?>
                        <div class="item">
                            <div class="date-box"><?= e(strtoupper(date("M", strtotime($deadline["registration_deadline"])))) ?><b><?= e(date("d", strtotime($deadline["registration_deadline"]))) ?></b></div>
                            <div class="info">
                                <strong><?= e($deadline["title"]) ?></strong>
                                <span><?= $days === 0 ? "Closes today" : $days . ($days === 1 ? " day" : " days") . " remaining" ?></span>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </article>
        </section>
<?php require __DIR__ . "/footer.php"; ?>

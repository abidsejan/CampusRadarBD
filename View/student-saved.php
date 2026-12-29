<?php
require_once __DIR__ . "/../Controller/student-saved.php";
$pageTitle = "Saved events";
$cssFile = "style-abid.css";
$scripts = ["ajax.js", "student-saved.js"];
$active = "student-saved";
$pageHeading = "Saved events";
$pageSub = "Your bookmarked opportunities, all in one place.";
require __DIR__ . "/header.php";
require __DIR__ . "/sidebar.php";
?>
        <div class="head-line">
            <p class="bold small" id="savedCount"><?= sprintf("%02d", count($events)) ?> events saved</p>
            <div class="right">
                <form id="sortForm" action="student-saved.php" method="get">
                    <select id="sort" name="sort">
                        <option value="upcoming"<?= $sort === "upcoming" ? " selected" : "" ?>>Sort: Upcoming first</option>
                        <option value="newest"<?= $sort === "newest" ? " selected" : "" ?>>Sort: Newest saved</option>
                    </select>
                </form>
            </div>
        </div>

        <?php if (!$events) { ?>
            <p class="empty">Nothing saved yet. Press the star on an event to keep it here.</p>
        <?php } ?>

        <?php foreach (array_chunk($events, 2) as $rowEvents) { ?>
        <section class="row mt">
            <?php foreach ($rowEvents as $event) { $badge = eventOpenBadge($event); ?>
            <article class="saved-card">
                <div class="saved-top">
                    <div class="thumb <?= e(categoryColor($event["category"])) ?>"></div>
                    <div class="info">
                        <strong><?= e($event["title"]) ?></strong>
                        <span class="small"><?= e($event["org_name"]) ?> &middot; <?= e(dateRange($event["start_date"], $event["end_date"])) ?> &middot; <?= e($event["location"]) ?></span>
                        <?= badge($badge[0], $badge[1]) ?>
                    </div>
                </div>
                <div class="saved-foot">
                    <a href="student-event.php?id=<?= (int) $event["id"] ?>">View event &rarr;</a>
                    <span></span>
                    <button type="button" class="btn btn-outline remove-button"
                        data-event="<?= (int) $event["id"] ?>">Remove saved event</button>
                </div>
            </article>
            <?php } ?>
            <?php if (count($rowEvents) < 2) { ?><article class="saved-card" style="visibility: hidden;"></article><?php } ?>
        </section>
        <?php } ?>
<?php require __DIR__ . "/footer.php"; ?>

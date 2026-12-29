<?php
require_once __DIR__ . "/../Controller/student-browse.php";
$pageTitle = "Browse events";
$cssFile = "style-abid.css";
$scripts = ["ajax.js", "student-browse.js"];
$active = "student-browse";
$pageHeading = "Browse events";
$pageSub = "Find competitions, workshops, conferences and campus activities.";
require __DIR__ . "/header.php";
require __DIR__ . "/sidebar.php";
?>
        <section class="filter-box">
            <form id="filterForm" action="student-browse.php" method="get" class="filter-bar">
                <input class="grow" type="text" id="q" name="q" maxlength="100"
                    placeholder="Search events, skills or organizers" value="<?= e($q) ?>">
                <select id="category" name="category">
                    <option value="">All categories</option>
                    <?php foreach (eventCategories() as $item) { ?>
                        <option<?= $category === $item ? " selected" : "" ?>><?= e($item) ?></option>
                    <?php } ?>
                </select>
                <select id="location" name="location">
                    <option value="">Any location</option>
                    <?php foreach ($locations as $item) { ?>
                        <option<?= $location === $item ? " selected" : "" ?>><?= e($item) ?></option>
                    <?php } ?>
                </select>
                <select id="when" name="when">
                    <option value="">All dates</option>
                    <option value="week"<?= $when === "week" ? " selected" : "" ?>>This week</option>
                    <option value="month"<?= $when === "month" ? " selected" : "" ?>>This month</option>
                </select>
                <button type="submit" class="btn">Search</button>
            </form>
        </section>

        <div class="live-results" id="liveResults" aria-live="polite"></div>

        <div class="head-line">
            <h3>Upcoming events</h3>
            <p class="right small" id="count"><?= count($events) ?> <?= count($events) === 1 ? "event" : "events" ?> found</p>
        </div>

        <?php if (!$events) { ?>
            <p class="empty">No events match your search yet.</p>
        <?php } ?>

        <?php foreach (array_chunk($events, 3) as $rowEvents) { ?>
        <section class="row mt">
            <?php foreach ($rowEvents as $event) { $badge = eventOpenBadge($event); ?>
            <article class="event-card">
                <div class="event-top <?= e(categoryColor($event["category"])) ?>"><?= e(strtoupper($event["category"])) ?>
                    <button class="star<?= $event["is_saved"] ? " on" : "" ?>" type="button"
                        data-event="<?= (int) $event["id"] ?>" title="Save this event"><?= $event["is_saved"] ? "&#9733;" : "&#9734;" ?></button>
                </div>
                <div class="event-body">
                    <h3><?= e($event["title"]) ?></h3>
                    <p class="small"><?= e($event["org_name"]) ?> &middot; <?= e($event["org_university"]) ?><br><?= e(dateRange($event["start_date"], $event["end_date"])) ?> &middot; <?= e($event["location"]) ?></p>
                    <div class="event-foot">
                        <span><?= badge($badge[0], $badge[1]) ?></span>
                        <a href="student-event.php?id=<?= (int) $event["id"] ?>">View details &#8599;</a>
                    </div>
                </div>
            </article>
            <?php } ?>
            <?php for ($i = count($rowEvents); $i < 3; $i++) { ?>
                <article class="event-card" style="visibility: hidden;"></article>
            <?php } ?>
        </section>
        <?php } ?>
<?php require __DIR__ . "/footer.php"; ?>

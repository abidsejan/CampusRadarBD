<?php
require_once __DIR__ . "/../Controller/student-event.php";
$pageTitle = $event["title"];
$cssFile = "style-abid.css";
$scripts = ["ajax.js", "student-event.js"];
$active = "student-browse";
$pageHeading = $event["title"];
$pageSub = $event["org_name"] . " · " . $event["org_university"];
$headButton = '<a class="btn btn-outline" href="student-browse.php">&larr; Back to events</a>';
require __DIR__ . "/header.php";
require __DIR__ . "/sidebar.php";
?>
        <div class="event-hero <?= e(categoryColor($event["category"])) ?>">
            <?= e(strtoupper($event["category"])) ?> &nbsp; <?= badge($badge[0], $badge[1]) ?>
        </div>

        <section class="row">
            <article class="panel col-wide">
                <h3>About this event</h3>
                <?php if ($event["summary"] !== "") { ?><p class="sub"><?= e($event["summary"]) ?></p><?php } ?>
                <p><?= nl2br(e($event["description"])) ?></p>

                <ul class="detail-list mt">
                    <li><b>Date</b> <?= e(dateRange($event["start_date"], $event["end_date"])) ?> <?= e(date("Y", strtotime($event["start_date"]))) ?></li>
                    <li><b>Location</b> <?= e($event["location"]) ?><?= $event["venue"] !== "" ? " &middot; " . e($event["venue"]) : "" ?></li>
                    <li><b>Eligibility</b> <?= e($event["audience"] ?: "Open to all students") ?></li>
                    <li><b>Registration deadline</b> <?= e(showDateYear($event["registration_deadline"] ?: $event["end_date"])) ?></li>
                    <li><b>Fee</b> <?= (float) $event["fee"] > 0 ? "BDT " . e(number_format((float) $event["fee"], 2)) : "Free" ?></li>
                    <?php if ($segments) { ?><li><b>Segments</b> <?= e(implode(", ", $segments)) ?></li><?php } ?>
                    <?php if ($event["contact_email"] !== "") { ?><li><b>Contact</b> <a href="mailto:<?= e($event["contact_email"]) ?>"><?= e($event["contact_email"]) ?></a></li><?php } ?>
                    <?php if ($event["registration_link"] !== "") { ?><li><b>Official link</b> <a href="<?= e($event["registration_link"]) ?>" target="_blank" rel="noopener noreferrer"><?= e($event["registration_link"]) ?> &#8599;</a></li><?php } ?>
                </ul>
            </article>

            <aside class="col-narrow">
                <section class="panel">
                    <h3>Your registration</h3>
                    <?php if ($active_registration) { $label = registrationLabel($registration["status"]); ?>
                        <p class="mt">Status: <?= badge($label[0], $label[1]) ?></p>
                        <p class="small muted">Code: <?= e(registrationCode($registration["id"], $registration["registered_at"])) ?></p>
                        <?php if (!in_array($registration["status"], ["completed"], true)) { ?>
                            <form action="../Controller/student-event.php" method="post"
                                onsubmit="return confirm('Cancel this registration?')">
                                <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
<input type="hidden" name="action" value="cancel">
                                <input type="hidden" name="id" value="<?= (int) $registration["id"] ?>">
                                <input type="hidden" name="event_id" value="<?= (int) $event["id"] ?>">
                                <button type="submit" class="btn btn-outline">Cancel registration</button>
                            </form>
                        <?php } ?>
                    <?php } elseif ($open) { ?>
                        <form id="registerForm" action="../Controller/student-event.php" method="post"
                            onsubmit="return validateRegistration()" novalidate>
                            <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
<input type="hidden" name="action" value="register">
                            <input type="hidden" name="event_id" value="<?= (int) $event["id"] ?>">
                            <label for="team">Team name (leave empty for solo entry)</label>
                            <input type="text" id="team" name="team" maxlength="100">
                            <?php if ($segments) { ?>
                                <label for="segment">Segment</label>
                                <select id="segment" name="segment">
                                    <option value="">Choose a segment</option>
                                    <?php foreach ($segments as $segment) { ?>
                                        <option><?= e($segment) ?></option>
                                    <?php } ?>
                                </select>
                            <?php } ?>
                            <p class="form-errors" id="jsErrors"></p>
                            <button type="submit" class="btn mt">Register now</button>
                        </form>
                    <?php } else { ?>
                        <p class="mt">Registration for this event is closed.</p>
                    <?php } ?>
                </section>

                <section class="panel">
                    <button type="button" class="btn btn-outline star-button" id="saveButton"
                        data-event="<?= (int) $event["id"] ?>"><?= $saved ? "&#9733; Saved" : "&#9734; Save event" ?></button>
                </section>

                <section class="panel">
                    <h3>Report a problem</h3>
                    <p class="small muted">Wrong dates, a suspicious link or outdated details? Tell the moderators.</p>
                    <form id="reportForm" action="../Controller/student-event.php" method="post"
                        onsubmit="return validateReport()" novalidate>
                        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
<input type="hidden" name="action" value="report">
                        <input type="hidden" name="event_id" value="<?= (int) $event["id"] ?>">
                        <label for="reason">Reason</label>
                        <select id="reason" name="reason">
                            <option value="">Choose a reason</option>
                            <?php foreach (array_keys(reportReasons()) as $reason) { ?>
                                <option><?= e($reason) ?></option>
                            <?php } ?>
                        </select>
                        <label for="details">Details (optional)</label>
                        <textarea id="details" name="details" rows="3" maxlength="500"></textarea>
                        <p class="form-errors" id="reportErrors"></p>
                        <button type="submit" class="btn btn-outline mt">Send report</button>
                    </form>
                </section>
            </aside>
        </section>
<?php require __DIR__ . "/footer.php"; ?>

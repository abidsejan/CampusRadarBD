<?php
require_once __DIR__ . "/../Controller/organizer-create.php";
$pageTitle = $event ? "Edit event" : "Create event";
$cssFile = "style-nishad.css";
$scripts = ["organizer-create.js"];
$active = "organizer-create";
$pageHeading = $event ? "Edit event" : "Create a new event";
$pageSub = "Fill in the four sections, then save a draft or submit the event.";
require __DIR__ . "/header.php";
require __DIR__ . "/sidebar.php";
?>
        <nav class="tabs">
            <a class="on" href="#basics">1 Basics</a>
            <a href="#datevenue">2 Date &amp; venue</a>
            <a href="#segments">3 Segments</a>
            <a href="#registration">4 Registration</a>
        </nav>

        <section class="row">
            <form class="panel col-wide" id="eventForm" action="../Controller/organizer-create.php" method="post"
                onsubmit="return validateEvent(event)" novalidate>
                <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
<input type="hidden" name="action" value="save">
                <input type="hidden" name="id" value="<?= (int) $editId ?>">
                <input type="hidden" name="intent" id="intent" value="submit">

                <p class="form-errors" id="jsErrors"></p>
                <p class="error"><?= e($errors["Form"] ?? "") ?></p>

                <fieldset id="basics">
                    <legend>Event basics</legend>
                    <p class="sub small">A strong title and clear eligibility help the right students find your listing.</p>

                    <div class="row">
                        <div class="col">
                            <label for="title">Event title</label>
                            <input type="text" id="title" name="title" maxlength="150" placeholder="Official event name" value="<?= e($form["title"]) ?>">
                            <span class="error"><?= e($errors["title"] ?? "") ?></span>
                        </div>
                        <div class="col">
                            <label for="summary">Short summary</label>
                            <input type="text" id="summary" name="summary" maxlength="255" placeholder="What is the event about?" value="<?= e($form["summary"]) ?>">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col">
                            <label for="host">Host organization</label>
                            <select id="host" name="org_id">
                                <option value="">Select your organization</option>
                                <?php foreach ($organizations as $org) { ?>
                                    <option value="<?= (int) $org["id"] ?>"<?= (int) $form["org_id"] === (int) $org["id"] ? " selected" : "" ?>><?= e($org["name"]) ?><?= $org["verification"] === "verified" ? "" : " (not verified yet)" ?></option>
                                <?php } ?>
                            </select>
                            <span class="error"><?= e($errors["org_id"] ?? "") ?></span>
                        </div>
                        <div class="col">
                            <label for="category">Category</label>
                            <select id="category" name="category">
                                <option value="">Choose event category</option>
                                <?php foreach (eventCategories() as $item) { ?>
                                    <option<?= $form["category"] === $item ? " selected" : "" ?>><?= e($item) ?></option>
                                <?php } ?>
                            </select>
                            <span class="error"><?= e($errors["category"] ?? "") ?></span>
                        </div>
                    </div>

                    <label for="audience">Audience / eligibility</label>
                    <input type="text" id="audience" name="audience" maxlength="255" placeholder="e.g. University students nationwide" value="<?= e($form["audience"]) ?>">

                    <label for="description">Event description</label>
                    <textarea id="description" name="description" rows="4" placeholder="Goals, format, activities and participant outcomes"><?= e($form["description"]) ?></textarea>
                    <span class="error"><?= e($errors["description"] ?? "") ?></span>

                    <label for="contact">Contact email</label>
                    <input type="email" id="contact" name="contact" maxlength="254" placeholder="organizer@example.edu" value="<?= e($form["contact"]) ?>">
                    <span class="error"><?= e($errors["contact"] ?? "") ?></span>
                </fieldset>

                <fieldset id="datevenue" class="mt">
                    <legend>Date &amp; venue</legend>
                    <div class="row">
                        <div class="col">
                            <label for="start_date">Start date</label>
                            <input type="date" id="start_date" name="start_date" value="<?= e($form["start_date"]) ?>">
                            <span class="error"><?= e($errors["start_date"] ?? "") ?></span>
                        </div>
                        <div class="col">
                            <label for="end_date">End date</label>
                            <input type="date" id="end_date" name="end_date" value="<?= e($form["end_date"]) ?>">
                            <span class="error"><?= e($errors["end_date"] ?? "") ?></span>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <label for="location">City / location</label>
                            <select id="location" name="location">
                                <option value="">Choose a location</option>
                                <?php foreach ($locations as $item) { if ($item === "Online" && !$settings["online"]) { continue; } ?>
                                    <option<?= $form["location"] === $item ? " selected" : "" ?>><?= e($item) ?></option>
                                <?php } ?>
                            </select>
                            <span class="error"><?= e($errors["location"] ?? "") ?></span>
                        </div>
                        <div class="col">
                            <label for="venue">Venue or online link</label>
                            <input type="text" id="venue" name="venue" maxlength="255" placeholder="Building, room or meeting platform" value="<?= e($form["venue"]) ?>">
                        </div>
                    </div>
                </fieldset>

                <fieldset id="segments" class="mt">
                    <legend>Segments</legend>
                    <label for="segments_text">Segments (separate with commas)</label>
                    <input type="text" id="segments_text" name="segments" maxlength="255" placeholder="e.g. Project showcase, Research poster" value="<?= e($form["segments"]) ?>">
                    <span class="hint">Students choose one of these when they register. Leave empty if the event has no segments.</span>
                    <span class="error"><?= e($errors["segments"] ?? "") ?></span>
                </fieldset>

                <fieldset id="registration" class="mt">
                    <legend>Registration</legend>
                    <div class="row">
                        <div class="col">
                            <label for="deadline">Registration deadline</label>
                            <input type="date" id="deadline" name="deadline" value="<?= e($form["deadline"]) ?>">
                            <span class="error"><?= e($errors["deadline"] ?? "") ?></span>
                        </div>
                        <div class="col">
                            <label for="fee">Fee in BDT (0 = free)</label>
                            <input type="text" id="fee" name="fee" maxlength="10" value="<?= e($form["fee"]) ?>">
                            <span class="error"><?= e($errors["fee"] ?? "") ?></span>
                        </div>
                    </div>
                    <label for="link">Official registration link (optional)</label>
                    <input type="text" id="link" name="link" maxlength="255" placeholder="https://example.edu/event" value="<?= e($form["link"]) ?>">
                    <span class="error"><?= e($errors["link"] ?? "") ?></span>
                </fieldset>

                <div class="row mt">
                    <?php if ($isDraft) { ?>
                        <button type="submit" class="btn btn-outline" id="saveDraft">Save draft</button>
                    <?php } ?>
                    <span class="spacer"></span>
                    <button type="submit" class="btn" id="continueBtn"><?= e($submitText) ?></button>
                </div>
            </form>

            <aside class="col">
                <section class="panel">
                    <h3>Publishing tips</h3>
                    <ul>
                        <li>Use the official event name</li>
                        <li>Explain benefits and outcomes</li>
                        <li>Set clear eligibility criteria</li>
                        <li>Add rules to every segment</li>
                    </ul>
                </section>
                <section class="tip">
                    <h3>Before you publish</h3>
                    <p><?= $settings["review"] ? "Your event is reviewed before it appears publicly." : "Your event appears publicly as soon as you publish it." ?> Keep venue, dates, fees and registration rules accurate.</p>
                    <?php if ($event) { $label = eventStatusLabel($event["status"]); ?>
                        <p class="mt">Current status: <?= badge($label[0], $label[1]) ?></p>
                    <?php } ?>
                </section>
            </aside>
        </section>
<?php require __DIR__ . "/footer.php"; ?>

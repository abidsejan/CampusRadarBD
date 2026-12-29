<?php
require_once __DIR__ . "/../Controller/admin-accounts.php";
$pageTitle = "User and role management";
$cssFile = "style-siddik.css";
$scripts = ["ajax.js", "admin-accounts.js"];
$active = "admin-accounts";
$pageHeading = "User and role management";
$pageSub = "Search accounts, verify access levels and investigate reported activity.";
require __DIR__ . "/header.php";
require __DIR__ . "/sidebar.php";
?>
        <form id="filterForm" action="admin-accounts.php" method="get" class="filter-bar">
            <input class="grow" type="text" id="q" name="q" maxlength="100" placeholder="Search email, name or ID" value="<?= e($q) ?>">
            <select id="role" name="role">
                <option value="">Role: All</option>
                <?php foreach (["student" => "Student", "organizer" => "Organizer", "admin" => "Admin"] as $value => $label) { ?>
                    <option value="<?= $value ?>"<?= $role === $value ? " selected" : "" ?>><?= $label ?></option>
                <?php } ?>
            </select>
            <select id="status" name="status">
                <option value="">Status: All</option>
                <option value="active"<?= $status === "active" ? " selected" : "" ?>>Active</option>
                <option value="suspended"<?= $status === "suspended" ? " selected" : "" ?>>Suspended</option>
            </select>
            <button type="submit" class="btn">Search</button>
            <a class="btn btn-outline" id="exportBtn" href="<?= e($exportUrl) ?>">Export</a>
        </form>

<div class="table-wrap">
<table class="data-table" id="accountsTable">
    <thead>
        <tr><th>Account</th><th>Role</th><th>Status</th><th>Joined</th><th>Actions</th></tr>
    </thead>
    <tbody>
        <?php if (!$users) { ?>
            <tr><td colspan="5" class="empty">No accounts found.</td></tr>
        <?php } ?>
        <?php foreach ($users as $i => $user) { ?>
        <tr<?= $i % 2 ? ' class="shade"' : "" ?>>
            <td><?= e($user["full_name"]) ?><br><span class="small muted"><?= e($user["email"]) ?> &middot; <?= e($user["university"]) ?></span></td>
            <td><?= e(ucfirst($user["role"])) ?></td>
            <td class="status-cell"><?= $user["status"] === "active" ? badge("Active", "green") : badge("Suspended", "red") ?></td>
            <td><?= e(showDateYear($user["created_at"])) ?></td>
            <td>
                <?php if ($user["role"] === "admin") { ?>
                    <span class="muted">—</span>
                <?php } else { ?>
                    <button type="button" class="btn btn-outline btn-small toggle-button"
                        data-id="<?= (int) $user["id"] ?>"
                        data-status="<?= e($user["status"]) ?>"><?= $user["status"] === "active" ? "Suspend" : "Activate" ?></button>
                <?php } ?>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>
</div>

        <section class="tip tip-grey">
            <h3>Role changes are security-sensitive</h3>
            <p>Use least-privilege access and record the reason for each suspension or role change.</p>
        </section>
<?php require __DIR__ . "/footer.php"; ?>

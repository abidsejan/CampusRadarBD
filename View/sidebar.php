<?php
// Sidebar + page heading of the student, organizer and admin workspaces.
// Needs: $me (logged in account), $active (page file name), $pageHeading, $pageSub
// Optional: $headButton (HTML shown beside the heading)
$menus = [
    "student" => ["title" => "Student workspace", "label" => "Student account", "links" => [
        "student-overview" => "Overview", "student-browse" => "Browse events",
        "student-saved" => "Saved events", "student-registrations" => "My registrations",
        "student-profile" => "Profile & settings"]],
    "organizer" => ["title" => "Organizer workspace", "label" => "Organizer account", "links" => [
        "organizer-overview" => "Overview", "organizer-events" => "My events",
        "organizer-create" => "Create event", "organizer-registrations" => "Registrations",
        "organizer-settings" => "Organization settings"]],
    "admin" => ["title" => "Administrator workspace", "label" => "Platform administrator", "links" => [
        "admin-overview" => "Overview", "admin-moderation" => "Event moderation",
        "admin-accounts" => "Accounts", "admin-organizations" => "Organizations",
        "admin-reports" => "Reports", "admin-settings" => "Platform settings",
        "admin-audit" => "Audit log"]]
];
$menu = $menus[$me["role"]];
$flash = takeFlash();
$headButton = $headButton ?? "";
?>
<body>
<div class="app">
    <aside class="sidebar">
        <div class="logo">
            <img src="../assets/images/CampusRadar_Icon_Transparent.png" alt="CampusRadar logo">
            <div>
                <span class="logo-name">CampusRadar</span>
                <span class="logo-bd">BD</span>
            </div>
        </div>

        <div class="side-title"><?= e($menu["title"]) ?></div>
        <nav>
            <?php foreach ($menu["links"] as $file => $label) { ?>
                <a href="../View/<?= e($file) ?>.php"<?= $file === $active ? ' class="active"' : '' ?>><?= e($label) ?></a>
            <?php } ?>
        </nav>

        <div class="help">
            <h4>Need a hand?</h4>
            <p>Questions or issues?</p>
            <a href="#">Contact support &#8599;</a>
        </div>

        <div class="side-user">
            <div class="user-row">
                <div class="avatar"><?= e(initials($me["full_name"])) ?></div>
                <div>
                    <span class="user-name"><?= e($me["full_name"]) ?></span>
                    <span class="user-role"><?= e($menu["label"]) ?></span>
                </div>
            </div>
            <form class="inline" action="../Controller/login.php" method="post">
                <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                <input type="hidden" name="action" value="logout">
                <button type="submit" class="logout link-button">&#8618; Log out</button>
            </form>
        </div>
    </aside>

    <main class="main">
        <header class="page-head">
            <div class="titles">
                <h1><?= e($pageHeading) ?></h1>
                <p><?= e($pageSub) ?></p>
            </div>
            <?= $headButton ?>
            <div class="mini-user">
                <div class="avatar"><?= e(initials($me["full_name"])) ?></div>
                <div>
                    <span class="user-name"><?= e($me["full_name"]) ?></span>
                    <span class="user-role">My account</span>
                </div>
            </div>
        </header>
        <?php if ($flash["message"] !== "") { ?>
            <p class="flash <?= e($flash["type"]) ?>"><?= e($flash["message"]) ?></p>
        <?php } ?>

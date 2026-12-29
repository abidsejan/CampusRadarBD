<?php
// Top part of every page. Set these variables before including it:
//   $pageTitle = "Browse events";
//   $cssFile   = "style-abid.css";
//   $scripts   = ["ajax.js", "student-browse.js"];   (files in assets/js)
$scripts = $scripts ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf" content="<?= e(csrfToken()) ?>">
    <title><?= e($pageTitle) ?> | CampusRadar BD</title>
    <link rel="icon" href="../assets/images/CampusRadar_Icon_Transparent.png">
    <link rel="stylesheet" href="../assets/css/<?= e($cssFile) ?>">
    <link rel="stylesheet" href="../assets/css/style-common.css">
    <?php foreach ($scripts as $script) { ?>
    <script src="../assets/js/<?= e($script) ?>" defer></script>
    <?php } ?>
</head>

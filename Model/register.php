<?php
// Model for View/register.php - Sign up (campusradar_nuha, campusradar_abid, campusradar_nishad)
require_once __DIR__ . "/Database.php";


function createUser($name, $email, $hash, $role, $university) {
    $ok = dbRun("INSERT INTO " . DB_NUHA . ".users
        (full_name, email, password_hash, role, university) VALUES (?, ?, ?, ?, ?)",
        "sssss", [$name, $email, $hash, $role, $university]);
    return $ok ? dbInsertId() : 0;
}

function getUniversities() {
    return dbRows("SELECT name FROM " . DB_NUHA . ".universities ORDER BY name");
}


function createOrganization($ownerId, $name, $university, $email) {
    $ok = dbRun("INSERT INTO " . DB_NISHAD . ".organizations
        (owner_id, name, university, contact_email) VALUES (?, ?, ?, ?)",
        "isss", [$ownerId, $name, $university, $email]);
    if (!$ok) { return 0; }
    $orgId = dbInsertId();
    dbRun("INSERT INTO " . DB_NISHAD . ".org_members (org_id, user_id, member_role)
        VALUES (?, ?, 'owner')", "ii", [$orgId, $ownerId]);
    return $orgId;
}

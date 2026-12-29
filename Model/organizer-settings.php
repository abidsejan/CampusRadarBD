<?php
// Model for View/organizer-settings.php - Organizer: organization profile and members (campusradar_nishad)
require_once __DIR__ . "/Database.php";

function getUserOrganizations($userId) {
    return dbRows("SELECT o.id, o.name, o.university, o.website, o.contact_email,
            o.social_link, o.description, o.verification, m.member_role
        FROM " . DB_NISHAD . ".org_members m
        JOIN " . DB_NISHAD . ".organizations o ON o.id = m.org_id
        WHERE m.user_id = ? ORDER BY m.member_role = 'owner' DESC, o.id", "i", [$userId]);
}

function getPrimaryOrganization($userId) {
    $list = getUserOrganizations($userId);
    return $list ? $list[0] : null;
}

function updateOrganization($id, $name, $university, $website, $email, $social, $description) {
    return dbRun("UPDATE " . DB_NISHAD . ".organizations SET name = ?, university = ?,
        website = ?, contact_email = ?, social_link = ?, description = ? WHERE id = ?",
        "ssssssi", [$name, $university, $website, $email, $social, $description, $id]);
}

function getOrgMembers($orgId) {
    return dbRows("SELECT m.user_id, m.member_role, u.full_name, u.email
        FROM " . DB_NISHAD . ".org_members m
        JOIN " . DB_NUHA . ".users u ON u.id = m.user_id
        WHERE m.org_id = ? ORDER BY m.member_role = 'owner' DESC, m.id", "i", [$orgId]);
}

function addOrgMember($orgId, $userId) {
    return dbRun("INSERT INTO " . DB_NISHAD . ".org_members (org_id, user_id, member_role)
        VALUES (?, ?, 'editor')", "ii", [$orgId, $userId]);
}

function removeOrgMember($orgId, $userId) {
    return dbRun("DELETE FROM " . DB_NISHAD . ".org_members
        WHERE org_id = ? AND user_id = ? AND member_role <> 'owner'", "ii", [$orgId, $userId]);
}

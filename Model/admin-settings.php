<?php
// Model for View/admin-settings.php - Admin: platform settings (campusradar_siddik)
require_once __DIR__ . "/Database.php";



function saveSetting($name, $value) {
    return dbRun("INSERT INTO " . DB_SIDDIK . ".platform_settings (setting_key, setting_value)
        VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)",
        "si", [$name, $value ? 1 : 0]);
}

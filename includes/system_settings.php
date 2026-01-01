<?php
/**
 * System Settings Functions
 * School Uniform Inventory Management System
 */

require_once __DIR__ . '/../config/config.php';

/**
 * Get system setting value
 * @param string $key
 * @param string $default
 * @return string
 */
function getSystemSetting($key, $default = '') {
    $pdo = getDBConnection();
    
    try {
        $stmt = $pdo->prepare("SELECT setting_value FROM system_settings WHERE setting_key = ?");
        $stmt->execute([$key]);
        $result = $stmt->fetch();
        return $result ? $result['setting_value'] : $default;
    } catch (PDOException $e) {
        error_log("Get system setting error: " . $e->getMessage());
        return $default;
    }
}

/**
 * Set system setting value
 * @param string $key
 * @param string $value
 * @param int $updatedBy
 * @return bool
 */
function setSystemSetting($key, $value, $updatedBy = null) {
    $pdo = getDBConnection();
    
    try {
        $stmt = $pdo->prepare("
            INSERT INTO system_settings (setting_key, setting_value, updated_by)
            VALUES (?, ?, ?)
            ON DUPLICATE KEY UPDATE 
                setting_value = VALUES(setting_value),
                updated_by = VALUES(updated_by),
                updated_at = CURRENT_TIMESTAMP
        ");
        return $stmt->execute([$key, $value, $updatedBy]);
    } catch (PDOException $e) {
        error_log("Set system setting error: " . $e->getMessage());
        return false;
    }
}

/**
 * Get all system settings
 * @return array
 */
function getAllSystemSettings() {
    $pdo = getDBConnection();
    
    try {
        $stmt = $pdo->query("SELECT setting_key, setting_value FROM system_settings");
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $settings = [];
        foreach ($results as $row) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
        return $settings;
    } catch (PDOException $e) {
        error_log("Get all system settings error: " . $e->getMessage());
        return [];
    }
}


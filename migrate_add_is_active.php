<?php
/**
 * Migration Script: Add is_active column to users table
 * Run this once to update existing databases
 * Visit: http://localhost/JMSPro/migrate_add_is_active.php
 */

require_once 'config.php';

// Check if column already exists
$result = $conn->query("SHOW COLUMNS FROM users LIKE 'is_active'");

if ($result->num_rows > 0) {
    echo "✓ Column 'is_active' already exists in users table.<br>";
    echo "Migration complete!";
} else {
    // Add the column
    $alter_sql = "ALTER TABLE users ADD COLUMN is_active TINYINT(1) DEFAULT 1 AFTER user_type";
    
    if ($conn->query($alter_sql)) {
        echo "✓ Successfully added 'is_active' column to users table.<br>";
        echo "✓ All existing users are now active.<br>";
        echo "Migration complete!";
    } else {
        echo "✗ Error: " . $conn->error;
    }
}

// Add index for performance
$index_sql = "ALTER TABLE users ADD INDEX idx_is_active (is_active)";
$conn->query($index_sql); // Ignore error if index already exists

?>

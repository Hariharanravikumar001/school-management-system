<?php
require_once 'config.php';

echo "Checking teacher_handled_classes schema...\n";
$result = $conn->query("DESCRIBE teacher_handled_classes");
if ($result) {
    $found = false;
    while($row = $result->fetch_assoc()) {
        echo "Field: " . $row['Field'] . " - Type: " . $row['Type'] . "\n";
        if ($row['Field'] == 'subject_id') {
            $found = true;
        }
    }
    if (!$found) {
        echo "CRITICAL: subject_id column MISSING in teacher_handled_classes!\n";
        // Attempt to fix
        $conn->query("ALTER TABLE teacher_handled_classes ADD COLUMN subject_id INT NULL AFTER section_id");
        echo "Attempted to add subject_id column.\n";
    } else {
        echo "OK: subject_id column exists.\n";
    }
} else {
    echo "Error describing table: " . $conn->error . "\n";
}

echo "\nChecking subjects table...\n";
$result = $conn->query("DESCRIBE subjects");
if ($result) {
    echo "Subjects table exists.\n";
} else {
    echo "Subjects table MISSING!\n";
}
?>

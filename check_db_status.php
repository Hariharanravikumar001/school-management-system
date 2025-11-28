<?php
require_once 'config.php';

echo "Checking database status...\n";

// Check Classes Table
$result = $conn->query("DESCRIBE classes");
if ($result) {
    echo "Classes table exists.\n";
    while($row = $result->fetch_assoc()) {
        if ($row['Field'] == 'id') echo "  id type: " . $row['Type'] . "\n";
    }
} else {
    echo "Classes table MISSING: " . $conn->error . "\n";
}

// Create Subjects Table explicitly without FK first to be safe, then add FK? 
// Or just try to create it and report error.
$sql = "CREATE TABLE IF NOT EXISTS subjects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    class_id INT NOT NULL,
    subject_name VARCHAR(100) NOT NULL,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE
)";

if ($conn->query($sql) === TRUE) {
    echo "Subjects table created or exists.\n";
} else {
    echo "Error creating subjects table: " . $conn->error . "\n";
}

// Check Subjects Table
$result = $conn->query("DESCRIBE subjects");
if ($result) {
    echo "Subjects table structure:\n";
    while($row = $result->fetch_assoc()) {
        echo "  " . $row['Field'] . " (" . $row['Type'] . ")\n";
    }
}

// Check teacher_handled_classes
$result = $conn->query("DESCRIBE teacher_handled_classes");
if ($result) {
    echo "teacher_handled_classes table exists.\n";
    $has_subject = false;
    while($row = $result->fetch_assoc()) {
        if ($row['Field'] == 'subject_id') $has_subject = true;
    }
    if ($has_subject) {
        echo "  subject_id column exists.\n";
    } else {
        echo "  subject_id column MISSING. Attempting to add...\n";
        $conn->query("ALTER TABLE teacher_handled_classes ADD COLUMN subject_id INT NULL AFTER section_id");
        echo "  Added subject_id column.\n";
    }
} else {
    echo "teacher_handled_classes table MISSING.\n";
}

echo "Done.\n";
?>

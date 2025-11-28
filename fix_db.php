<?php
require_once 'config.php';

// Create subjects table
$sql = "CREATE TABLE IF NOT EXISTS subjects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    class_id INT NOT NULL,
    subject_name VARCHAR(100) NOT NULL,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE
)";

if ($conn->query($sql) === TRUE) {
    echo "Table 'subjects' created successfully or already exists.<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

// Check if table exists now
$result = $conn->query("SHOW TABLES LIKE 'subjects'");
if ($result->num_rows > 0) {
    echo "Confirmed: Table 'subjects' exists.<br>";
} else {
    echo "Error: Table 'subjects' still does not exist.<br>";
}
?>

<?php
require_once 'config.php';

echo "Checking students table...\n";
$result = $conn->query("DESCRIBE students");
if ($result) {
    echo "students table exists.\n";
} else {
    echo "students table MISSING. Creating...\n";
    $sql = "CREATE TABLE IF NOT EXISTS students (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        roll_no VARCHAR(50) NOT NULL,
        class_id INT NOT NULL,
        section_id INT NOT NULL,
        parent_id INT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
        FOREIGN KEY (section_id) REFERENCES sections(id) ON DELETE CASCADE
    )";
    if ($conn->query($sql)) {
        echo "students table created.\n";
    } else {
        echo "Error creating students table: " . $conn->error . "\n";
    }
}

echo "\nChecking parents table...\n";
$result = $conn->query("DESCRIBE parents");
if ($result) {
    echo "parents table exists.\n";
} else {
    echo "parents table MISSING. Creating...\n";
    $sql = "CREATE TABLE IF NOT EXISTS parents (
        id INT AUTO_INCREMENT PRIMARY KEY,
        father_name VARCHAR(100) NOT NULL,
        mother_name VARCHAR(100) NOT NULL,
        phone VARCHAR(20) NOT NULL,
        email VARCHAR(100),
        address TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    if ($conn->query($sql)) {
        echo "parents table created.\n";
    } else {
        echo "Error creating parents table: " . $conn->error . "\n";
    }
}

// Check for parent_id foreign key in students if not exists
$result = $conn->query("DESCRIBE students");
if ($result) {
    $has_parent_id = false;
    while($row = $result->fetch_assoc()) {
        if ($row['Field'] == 'parent_id') $has_parent_id = true;
    }
    if (!$has_parent_id) {
        echo "\nAdding parent_id to students table...\n";
        $conn->query("ALTER TABLE students ADD COLUMN parent_id INT");
        $conn->query("ALTER TABLE students ADD CONSTRAINT fk_student_parent FOREIGN KEY (parent_id) REFERENCES parents(id) ON DELETE SET NULL");
    }
}
?>

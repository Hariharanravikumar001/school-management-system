<?php
require_once 'config.php';

echo "Checking exams table schema...\n";
$result = $conn->query("DESCRIBE exams");
if ($result) {
    $found = false;
    while($row = $result->fetch_assoc()) {
        if ($row['Field'] == 'section_id') {
            $found = true;
        }
    }
    if (!$found) {
        echo "section_id column MISSING in exams table. Adding it...\n";
        $conn->query("ALTER TABLE exams ADD COLUMN section_id INT NULL AFTER class_id");
        $conn->query("ALTER TABLE exams ADD CONSTRAINT fk_exams_section FOREIGN KEY (section_id) REFERENCES sections(id) ON DELETE CASCADE");
        echo "Added section_id column and foreign key.\n";
    } else {
        echo "section_id column exists.\n";
    }
} else {
    echo "Error describing exams table: " . $conn->error . "\n";
}
?>

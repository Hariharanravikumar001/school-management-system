<?php
require_once 'config.php';

echo "<h3>Table Schema: teacher_handled_classes</h3>";
$result = $conn->query("DESCRIBE teacher_handled_classes");
if ($result) {
    echo "<table border='1'><tr><th>Field</th><th>Type</th></tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr><td>{$row['Field']}</td><td>{$row['Type']}</td></tr>";
    }
    echo "</table>";
} else {
    echo "Error describing teacher_handled_classes: " . $conn->error;
}

echo "<h3>Table Schema: subjects</h3>";
$result = $conn->query("DESCRIBE subjects");
if ($result) {
    echo "<table border='1'><tr><th>Field</th><th>Type</th></tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr><td>{$row['Field']}</td><td>{$row['Type']}</td></tr>";
    }
    echo "</table>";
} else {
    echo "Error describing subjects: " . $conn->error;
}
?>

<?php
require_once 'config.php';

echo "<h3>Table Schema: teacher_handled_classes</h3>";
$result = $conn->query("DESCRIBE teacher_handled_classes");
if ($result) {
    echo "<table border='1'><tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        foreach($row as $val) echo "<td>$val</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "Error describing table: " . $conn->error;
    // If table doesn't exist, let's check all tables
    echo "<h3>All Tables</h3>";
    $result = $conn->query("SHOW TABLES");
    while($row = $result->fetch_row()) {
        echo $row[0] . "<br>";
    }
}
?>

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
}

echo "<h3>Check for subjects table</h3>";
$result = $conn->query("SHOW TABLES LIKE 'subjects'");
if ($result->num_rows > 0) {
    echo "Table 'subjects' exists.<br>";
    $res = $conn->query("DESCRIBE subjects");
    while($row = $res->fetch_assoc()) {
        echo $row['Field'] . " - " . $row['Type'] . "<br>";
    }
} else {
    echo "Table 'subjects' does not exist.";
}
?>

<?php
require_once 'config.php';
echo "<h3>Table Schema: students</h3>";
$result = $conn->query("DESCRIBE students");
if ($result) {
    echo "<table border='1'><tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        foreach($row as $val) echo "<td>$val</td>";
        echo "</tr>";
    }
    echo "</table>";
}
?>

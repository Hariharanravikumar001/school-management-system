<?php
require_once 'config.php';

echo "<h3>Table Schema: sections</h3>";
$result = $conn->query("DESCRIBE sections");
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
}

echo "<h3>Table Data: sections</h3>";
$result = $conn->query("SELECT * FROM sections");
if ($result) {
    echo "<table border='1'><tr>";
    // Fetch fields for header
    $fields = $result->fetch_fields();
    foreach($fields as $field) echo "<th>{$field->name}</th>";
    echo "</tr>";
    
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        foreach($row as $val) echo "<td>$val</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "Error selecting data: " . $conn->error;
}
?>

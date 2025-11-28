<?php
require_once 'config.php';
$result = $conn->query("SHOW TABLES LIKE 'subjects'");
if ($result->num_rows > 0) {
    echo "Table 'subjects' exists.";
} else {
    echo "Table 'subjects' does not exist.";
}
?>

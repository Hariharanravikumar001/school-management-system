<?php
require_once 'config.php';
session_start();

// Simulate a teacher login if not logged in (for testing purposes, assume teacher_id=1)
$teacher_id = isset($_SESSION['teacher_id']) ? $_SESSION['teacher_id'] : 1; 

echo "<h3>Debug Counts for Teacher ID: $teacher_id</h3>";

// 1. Count My Students
$sql = "SELECT COUNT(*) as count FROM students s JOIN teacher_handled_classes thc ON s.class_id = thc.class_id AND s.section_id = thc.section_id WHERE thc.teacher_id = $teacher_id";
$result = $conn->query($sql);
$student_count = $result ? $result->fetch_assoc()['count'] : "Error: " . $conn->error;
echo "My Students Count: $student_count <br>";
echo "Query: $sql <br><br>";

// 2. Count Handled Classes
$sql2 = "SELECT COUNT(*) as count FROM teacher_handled_classes WHERE teacher_id = $teacher_id";
$result2 = $conn->query($sql2);
$class_count = $result2 ? $result2->fetch_assoc()['count'] : "Error: " . $conn->error;
echo "Handled Classes Count: $class_count <br>";
echo "Query: $sql2 <br><br>";

// 3. List Handled Classes
echo "<h4>Handled Classes List:</h4>";
$sql3 = "SELECT thc.*, c.class_name, s.section_name FROM teacher_handled_classes thc JOIN classes c ON thc.class_id = c.id JOIN sections s ON thc.section_id = s.id WHERE thc.teacher_id = $teacher_id";
$result3 = $conn->query($sql3);
if ($result3->num_rows > 0) {
    while($row = $result3->fetch_assoc()) {
        echo "ID: " . $row['id'] . " - " . $row['class_name'] . " (" . $row['section_name'] . ")<br>";
    }
} else {
    echo "No classes handled.<br>";
}

// 4. List Students in Handled Classes
echo "<h4>Students in Handled Classes:</h4>";
$sql4 = "SELECT s.id, s.name, c.class_name, sec.section_name FROM students s JOIN teacher_handled_classes thc ON s.class_id = thc.class_id AND s.section_id = thc.section_id JOIN classes c ON s.class_id = c.id JOIN sections sec ON s.section_id = sec.id WHERE thc.teacher_id = $teacher_id";
$result4 = $conn->query($sql4);
if ($result4 && $result4->num_rows > 0) {
    while($row = $result4->fetch_assoc()) {
        echo "ID: " . $row['id'] . " - " . $row['name'] . " - " . $row['class_name'] . " (" . $row['section_name'] . ")<br>";
    }
} else {
    echo "No students found in handled classes.<br>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Automated Tests</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; padding: 20px; }
        .test-card { background: white; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 20px; overflow: hidden; }
        .test-header { padding: 15px 20px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center; }
        .test-body { padding: 20px; }
        .status-pass { color: #198754; font-weight: bold; }
        .status-fail { color: #dc3545; font-weight: bold; }
        .status-warn { color: #ffc107; font-weight: bold; }
        .log-box { background: #212529; color: #00ff00; padding: 15px; border-radius: 5px; font-family: monospace; max-height: 300px; overflow-y: auto; font-size: 0.9rem; }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="mb-4 fw-bold text-primary"><i class="fas fa-robot me-2"></i>System Automated Health Check</h2>
        
        <?php
        require_once 'config.php';
        
        $logs = [];
        $tests_passed = 0;
        $tests_failed = 0;
        $tests_total = 0;

        function log_msg($msg, $type = 'info') {
            global $logs;
            $timestamp = date('H:i:s');
            $color = '#00ff00'; // green for info
            if ($type == 'error') $color = '#ff5555';
            if ($type == 'success') $color = '#55ff55';
            $logs[] = "<span style='color: #888'>[$timestamp]</span> <span style='color: $color'>$msg</span>";
        }

        function run_test($name, $callback) {
            global $tests_passed, $tests_failed, $tests_total;
            $tests_total++;
            echo '<div class="test-card">';
            echo '<div class="test-header">';
            echo '<h5 class="m-0">' . $name . '</h5>';
            
            try {
                $result = $callback();
                if ($result === true) {
                    $tests_passed++;
                    echo '<span class="badge bg-success"><i class="fas fa-check me-1"></i> PASSED</span>';
                    log_msg("Test '$name' PASSED", 'success');
                } else {
                    $tests_failed++;
                    echo '<span class="badge bg-danger"><i class="fas fa-times me-1"></i> FAILED</span>';
                    log_msg("Test '$name' FAILED", 'error');
                    if (is_string($result)) echo '<div class="text-danger mt-2 small">' . $result . '</div>';
                }
            } catch (Exception $e) {
                $tests_failed++;
                echo '<span class="badge bg-danger"><i class="fas fa-exclamation-triangle me-1"></i> ERROR</span>';
                echo '</div><div class="test-body text-danger">Exception: ' . $e->getMessage() . '</div>';
                log_msg("Test '$name' EXCEPTION: " . $e->getMessage(), 'error');
                echo '</div>'; // Close card
                return;
            }
            echo '</div>'; // Close header
            echo '</div>'; // Close card
        }

        // --- TESTS ---

        // 1. Database Connection
        run_test("Database Connection", function() use ($conn) {
            if ($conn->ping()) {
                return true;
            }
            return "Could not ping database.";
        });

        // 2. Table Existence Check
        run_test("Critical Tables Existence", function() use ($conn) {
            $required_tables = ['admin', 'staff', 'students', 'classes', 'sections', 'subjects', 'marks', 'exams', 'teacher_handled_classes'];
            $missing = [];
            
            foreach ($required_tables as $table) {
                $check = $conn->query("SHOW TABLES LIKE '$table'");
                if ($check->num_rows == 0) {
                    $missing[] = $table;
                }
            }
            
            if (empty($missing)) return true;
            return "Missing tables: " . implode(', ', $missing);
        });

        // 3. Admin Account Check
        run_test("Admin Account Availability", function() use ($conn) {
            $res = $conn->query("SELECT count(*) as count FROM admin");
            $row = $res->fetch_assoc();
            if ($row['count'] > 0) return true;
            return "No admin account found in 'admin' table.";
        });

        // 4. CRUD Test: Class
        run_test("CRUD Test: Create/Read/Delete Class", function() use ($conn) {
            // Create
            $test_class = "TEST_AUTO_CLASS_" . rand(1000,9999);
            $conn->query("INSERT INTO classes (class_name) VALUES ('$test_class')");
            $id = $conn->insert_id;
            
            if (!$id) return "Failed to insert test class.";
            log_msg("Inserted test class ID: $id");

            // Read
            $check = $conn->query("SELECT id FROM classes WHERE id = $id");
            if ($check->num_rows == 0) return "Failed to read created class.";

            // Delete
            $conn->query("DELETE FROM classes WHERE id = $id");
            $check_del = $conn->query("SELECT id FROM classes WHERE id = $id");
            if ($check_del->num_rows > 0) return "Failed to delete test class.";
            
            return true;
        });

        // 5. CRUD Test: Subject
        run_test("CRUD Test: Subject Assignment", function() use ($conn) {
            // Setup: Need a class first
            $conn->query("INSERT INTO classes (class_name) VALUES ('TEST_SUB_CLASS')");
            $class_id = $conn->insert_id;

            // Create Subject
            $test_sub = "TEST_SUBJECT";
            $conn->query("INSERT INTO subjects (class_id, subject_name) VALUES ($class_id, '$test_sub')");
            $sub_id = $conn->insert_id;

            if (!$sub_id) {
                $conn->query("DELETE FROM classes WHERE id = $class_id");
                return "Failed to insert subject.";
            }

            // Verify Relation
            $check = $conn->query("SELECT class_id FROM subjects WHERE id = $sub_id");
            $row = $check->fetch_assoc();
            
            $success = ($row['class_id'] == $class_id);

            // Cleanup
            $conn->query("DELETE FROM subjects WHERE id = $sub_id");
            $conn->query("DELETE FROM classes WHERE id = $class_id");

            return $success ? true : "Subject class_id mismatch.";
        });

        // 6. Staff/Teacher Check
        run_test("Staff/Teacher Data Check", function() use ($conn) {
            $res = $conn->query("SELECT count(*) as count FROM staff");
            $row = $res->fetch_assoc();
            log_msg("Found " . $row['count'] . " staff members.");
            // Not strictly a failure if 0, but good to know
            return true; 
        });

        // 7. PDF Library Check
        run_test("PDF Library Assets", function() use ($conn) {
            $path = 'assets/js/html2pdf.bundle.min.js';
            if (file_exists($path)) return true;
            return "html2pdf.bundle.min.js not found in assets/js/";
        });

        ?>

        <div class="card mt-4">
            <div class="card-header bg-dark text-white">
                <h5 class="m-0"><i class="fas fa-terminal me-2"></i>Execution Log</h5>
            </div>
            <div class="log-box">
                <?php foreach($logs as $log) echo $log . "<br>"; ?>
                <br>
                ------------------------------------------------<br>
                Total Tests: <?php echo $tests_total; ?><br>
                Passed: <?php echo $tests_passed; ?><br>
                Failed: <?php echo $tests_failed; ?><br>
                Result: <?php echo ($tests_failed == 0) ? "<span style='color:#55ff55'>SYSTEM HEALTHY</span>" : "<span style='color:#ff5555'>ISSUES DETECTED</span>"; ?>
            </div>
        </div>
        
        <div class="text-center mt-4 mb-5">
            <a href="admin/dashboard.php" class="btn btn-primary"><i class="fas fa-home me-2"></i>Go to Admin Dashboard</a>
        </div>
    </div>
</body>
</html>

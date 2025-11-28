<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

    <div class="container d-flex flex-column justify-content-center align-items-center min-vh-100">
        <div class="text-center mb-5 animate-fade-in">
            <h1 class="display-4 fw-bold text-primary mb-3"><i class="fas fa-graduation-cap me-3"></i>EduManage</h1>
            <p class="lead text-muted">Advanced School Management System</p>
        </div>

        <div class="row g-4 w-100 justify-content-center">
            <div class="col-md-5 col-lg-4 animate-fade-in" style="animation-delay: 0.2s;">
                <div class="glass-card text-center h-100">
                    <div class="mb-4">
                        <i class="fas fa-user-shield fa-4x text-primary"></i>
                    </div>
                    <h3 class="mb-3">Admin Login</h3>
                    <p class="text-muted mb-4">Manage staff, classes, exams, and system settings.</p>
                    <a href="admin/login.php" class="btn btn-primary-custom w-100">Login as Admin</a>
                </div>
            </div>

            <div class="col-md-5 col-lg-4 animate-fade-in" style="animation-delay: 0.4s;">
                <div class="glass-card text-center h-100">
                    <div class="mb-4">
                        <i class="fas fa-chalkboard-teacher fa-4x text-secondary"></i>
                    </div>
                    <h3 class="mb-3">Teacher Login</h3>
                    <p class="text-muted mb-4">Manage students, marks, attendance, and profile.</p>
                    <a href="teacher/login.php" class="btn btn-primary-custom w-100" style="background: linear-gradient(to right, #8f94fb, #4e54c8);">Login as Teacher</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

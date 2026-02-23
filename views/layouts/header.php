<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exam System Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/exam-system/assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <nav class="sidebar bg-dark text-white p-3" style="min-width: 250px; min-height: 100vh;">
            <h4 class="text-center mb-4">Exam Cell</h4>
            <ul class="nav flex-column">
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <li class="nav-item">
                        <a href="/exam-system/admin/dashboard" class="nav-link text-white">
                            <i class="fas fa-home me-2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/exam-system/admin/students" class="nav-link text-white">
                            <i class="fas fa-user-graduate me-2"></i> Students
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/exam-system/admin/staff" class="nav-link text-white">
                            <i class="fas fa-chalkboard-teacher me-2"></i> Staff
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/exam-system/admin/subjects" class="nav-link text-white">
                            <i class="fas fa-book me-2"></i> Manage Subjects
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/exam-system/admin/halls" class="nav-link text-white">
                            <i class="fas fa-border-all me-2"></i> Halls
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/exam-system/admin/generate-seating" class="nav-link text-white">
                            <i class="fas fa-chair me-2"></i> Seating
                        </a>
                    </li>
                <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'staff'): ?>
                    <li class="nav-item">
                        <a href="/exam-system/staff/dashboard" class="nav-link text-white">
                            <i class="fas fa-home me-2"></i> Dashboard
                        </a>
                    </li>
                <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'student'): ?>
                    <li class="nav-item">
                        <a href="/exam-system/student/dashboard" class="nav-link text-white">
                            <i class="fas fa-home me-2"></i> Dashboard
                        </a>
                    </li>
                <?php endif; ?>
                <li class="nav-item mt-5">
                    <a href="/exam-system/logout" class="nav-link text-danger">
                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Main Content -->
        <div class="flex-grow-1 p-4">
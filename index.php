<?php
session_start();

// Autoload core files
require_once 'config/database.php';
require_once 'controllers/BaseController.php';
require_once 'models/BaseModel.php';

// Simple Router
$request = $_SERVER['REQUEST_URI'];
$basePath = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])); // Normalize slashes for Windows
$path = str_replace($basePath, '', $request);
$path = strtok($path, '?'); // Remove query string

// Default route
if ($path == '/' || $path == '') {
    $path = '/login';
}

// Routing Logic
switch ($path) {
    case '/login':
        require_once 'controllers/AuthController.php';
        $controller = new AuthController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->login();
        } else {
            $controller->showLoginForm();
        }
        break;
    case '/logout':
        require_once 'controllers/AuthController.php';
        $controller = new AuthController();
        $controller->logout();
        break;
    case '/admin':
    case '/admin/dashboard':
        require_once 'controllers/AdminController.php';
        $controller = new AdminController();
        $controller->index();
        break;

    // Students Routes
    case '/admin/students':
        require_once 'controllers/AdminController.php';
        $controller = new AdminController();
        $controller->students();
        break;
    case '/admin/students/upload':
        require_once 'controllers/AdminController.php';
        $controller = new AdminController();
        $controller->uploadStudents();
        break;

    // Staff Routes
    case '/admin/staff':
        require_once 'controllers/AdminController.php';
        $controller = new AdminController();
        $controller->staff();
        break;
    case '/admin/staff/upload':
        require_once 'controllers/AdminController.php';
        $controller = new AdminController();
        $controller->uploadStaff();
        break;

    // Halls Routes
    case '/admin/halls':
        require_once 'controllers/AdminController.php';
        $controller = new AdminController();
        $controller->halls();
        break;
    case '/admin/halls/upload':
        require_once 'controllers/AdminController.php';
        $controller = new AdminController();
        $controller->uploadHalls();
        break;

    // Seating Generation Routes
    case '/admin/seating': // Redirect old link
        header("Location: /exam-system/admin/generate-seating");
        exit;
    case '/admin/generate-seating':
        require_once 'controllers/AdminController.php';
        $controller = new AdminController();
        $controller->showGenerateSeating();
        break;
    case '/admin/generate-seating/semester':
        require_once 'controllers/AdminController.php';
        $controller = new AdminController();
        $controller->generateSemester();
        break;
    case '/admin/generate-seating/internal':
        require_once 'controllers/AdminController.php';
        $controller = new AdminController();
        $controller->generateInternal();
        break;

    // Invigilator Routes
    case '/admin/generate-seating/subject':
        require_once 'controllers/AdminController.php';
        $controller = new AdminController();
        $controller->generateSubject();
        break;



    case '/admin/assign-invigilators':
        require_once 'controllers/AdminController.php';
        $controller = new AdminController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->assignInvigilatorAction();
        } else {
            $controller->showAssignInvigilator();
        }
        break;
        break;

    // Export Routes
    case '/admin/export/seating':
        require_once 'controllers/AdminController.php';
        $controller = new AdminController();
        $controller->exportSeating();
        break;
    case '/admin/export/pdf':
        require_once 'controllers/AdminController.php';
        $controller = new AdminController();
        $controller->previewHallAbstract();
        break;
    case '/admin/export/pdf/semester':
        require_once 'controllers/AdminController.php';
        $controller = new AdminController();
        $controller->previewSemesterPlan();
        break;

    // Staff Routes
    case '/staff/dashboard':
        require_once 'controllers/StaffController.php';
        $controller = new StaffController();
        $controller->index();
        break;

    // Student Routes
    case '/student/dashboard':
        require_once 'controllers/StudentController.php';
        $controller = new StudentController();
        $controller->index();
        break;

    // Subject Routes
    case '/admin/subjects':
        require_once 'controllers/AdminController.php';
        $controller = new AdminController();
        $controller->subjects();
        break;
    case '/admin/subjects/add':
        require_once 'controllers/AdminController.php';
        $controller = new AdminController();
        $controller->addSubject();
        break;
    case '/admin/subjects/update':
        require_once 'controllers/AdminController.php';
        $controller = new AdminController();
        $controller->updateSubject();
        break;
    case '/admin/subjects/delete':
        require_once 'controllers/AdminController.php';
        $controller = new AdminController();
        $controller->deleteSubject();
        break;

    // System Maintenance
    case '/admin/reset-data':
        require_once 'controllers/AdminController.php';
        $controller = new AdminController();
        $controller->resetData();
        break;

    // Generate Student Data
    case '/admin/generate-student-data':
        require_once 'generate_mass_data.php';
        break;

    // Generate Staff Data (Temporary)
    case '/admin/generate-staff-data':
        require_once __DIR__ . '/generate_mass_staff.php';
        break;

    // Generate Timetable
    case '/admin/generate-timetable':
        require_once 'controllers/AdminController.php';
        $controller = new AdminController();
        $controller->generateTimetable();
        break;



    // Add more routes as needed
    default:
        http_response_code(404);
        require_once 'views/404.php';
        break;
}

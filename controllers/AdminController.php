<?php

require_once 'services/ExcelImportService.php';
require_once 'services/SeatingGenerator.php';
require_once 'services/SeatingGenerator.php';
require_once 'services/InvigilatorAllocator.php';
require_once 'services/ExcelExportService.php';
require_once 'models/BaseModel.php';

class AdminController extends BaseController
{
    private $importService;
    private $seatingGenerator;
    private $invigilatorAllocator;
    private $exportService;
    private $db;
    private $conn;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->checkAdmin();
        $this->importService = new ExcelImportService();
        $this->seatingGenerator = new SeatingGenerator();
        $this->invigilatorAllocator = new InvigilatorAllocator();
        $this->exportService = new ExcelExportService();
        $this->db = new BaseModel(); // Quick access to DB for listing
        $this->conn = $this->db->getConnection();
    }

    public function index()
    {
        // specific connection for this simple query if desired, or use $this->db
        $conn = $this->db->getConnection();

        // Students
        $stmtStudents = $conn->query("SELECT COUNT(*) FROM students");
        $studentCount = $stmtStudents->fetchColumn();

        // Staff
        $stmtStaff = $conn->query("SELECT COUNT(*) FROM staff");
        $staffCount = $stmtStaff->fetchColumn();

        // Halls
        $stmtHalls = $conn->query("SELECT COUNT(*) FROM halls");
        $hallCount = $stmtHalls->fetchColumn();

        // Upcoming Exams (from today onwards)
        $stmtExamsCount = $conn->query("SELECT COUNT(*) FROM exams WHERE date >= CURDATE()");
        $examCount = $stmtExamsCount->fetchColumn();

        // Fetch All Exams for Dropdown
        $stmtAllExams = $conn->query("SELECT * FROM exams ORDER BY date DESC");
        $exams = $stmtAllExams->fetchAll(PDO::FETCH_ASSOC);

        $this->view('admin/dashboard', [
            'studentCount' => $studentCount,
            'staffCount' => $staffCount,
            'hallCount' => $hallCount,
            'examCount' => $examCount,
            'exams' => $exams
        ]);
    }

    // Students
    public function students()
    {
        // Fetch all students for listing
        $stmt = $this->db->getConnection()->query("
            SELECT s.*, d.name as dept_name 
            FROM students s 
            LEFT JOIN departments d ON s.department_id = d.id 
            ORDER BY s.register_no
        ");
        $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $this->view('admin/students', ['students' => $students]);
    }

    public function uploadStudents()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
            $file = $_FILES['file']['tmp_name'];
            if ($this->importService->importStudents($file)) {
                $this->redirect('/admin/students?success=1');
            } else {
                $this->redirect('/admin/students?error=1');
            }
        }
    }

    // Staff
    public function staff()
    {
        $stmt = $this->db->getConnection()->query("
            SELECT s.*, d.name as dept_name 
            FROM staff s 
            LEFT JOIN departments d ON s.department_id = d.id 
            ORDER BY s.employee_id
        ");
        $staff = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $this->view('admin/staff', ['staff' => $staff]);
    }

    public function uploadStaff()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
            $file = $_FILES['file']['tmp_name'];
            if ($this->importService->importStaff($file)) {
                $this->redirect('/admin/staff?success=1');
            } else {
                $this->redirect('/admin/staff?error=1');
            }
        }
    }

    // Halls
    public function halls()
    {
        $stmt = $this->db->getConnection()->query("SELECT * FROM halls ORDER BY hall_no");
        $halls = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $this->view('admin/halls', ['halls' => $halls]);
    }

    public function uploadHalls()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
            $file = $_FILES['file']['tmp_name'];
            if ($this->importService->importHalls($file)) {
                $this->redirect('/admin/halls?success=1');
            } else {
                $this->redirect('/admin/halls?error=1');
            }
        }
    }

    // Seating Generation
    public function showGenerateSeating()
    {
        // Fetch departments for dropdown
        $stmt = $this->db->getConnection()->query("SELECT * FROM departments");
        $departments = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Fetch Subjects for new dropdown
        $stmtSub = $this->db->getConnection()->query("SELECT * FROM subjects ORDER BY name");
        $subjects = $stmtSub->fetchAll(PDO::FETCH_ASSOC);

        $this->view('admin/generate_seating', ['departments' => $departments, 'subjects' => $subjects]);
    }

    public function generateSemester()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['exam_name'];
            $date = $_POST['date'];

            // Handle array of departments
            $deptIds = $_POST['dept_ids'] ?? [];

            if (count($deptIds) < 2) {
                $msg = urlencode("Please select at least 2 departments.");
                $this->redirect('/admin/generate-seating?msg=' . $msg);
                return;
            }

            $result = $this->seatingGenerator->generateSemesterSeating($name, $date, $deptIds);
            $msg = urlencode($result['message']);
            $this->redirect('/admin/generate-seating?msg=' . $msg);
        }
    }

    public function generateInternal()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['exam_name'];
            $date = $_POST['date'];
            $years = $_POST['years'] ?? [];
            $deptId = $_POST['dept_id'];

            $result = $this->seatingGenerator->generateInternalSeating($name, $date, $years, $deptId);
            $msg = urlencode($result['message']);
            $this->redirect('/admin/generate-seating?msg=' . $msg);
        }
    }

    public function generateSubject()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['exam_name'];
            $date = $_POST['date'];

            // New Schedule Data Structure
            $scheduleData = $_POST['schedule'] ?? [];

            // Filter out empty rows just in case
            $scheduleData = array_filter($scheduleData, function ($row) {
                return !empty($row['dept_id']) && !empty($row['year']) && !empty($row['subject_id']);
            });

            if (empty($scheduleData)) {
                $msg = urlencode("Please add at least one class to the schedule.");
                $this->redirect('/admin/generate-seating?msg=' . $msg);
                return;
            }

            $result = $this->seatingGenerator->generateSubjectSeating($name, $date, $scheduleData);
            $msg = urlencode($result['message']);
            $this->redirect('/admin/generate-seating?msg=' . $msg);
        }
    }



    // Invigilator Assignment
    public function showAssignInvigilator()
    {
        // Fetch Exams
        $stmtExams = $this->db->getConnection()->query("SELECT * FROM exams ORDER BY date DESC");
        $exams = $stmtExams->fetchAll(PDO::FETCH_ASSOC);

        // Fetch Halls
        $stmtHalls = $this->db->getConnection()->query("SELECT * FROM halls");
        $halls = $stmtHalls->fetchAll(PDO::FETCH_ASSOC);

        // Fetch Staff
        $stmtStaff = $this->db->getConnection()->query("SELECT s.*, d.name as dept_name FROM staff s LEFT JOIN departments d ON s.department_id = d.id");
        $staff = $stmtStaff->fetchAll(PDO::FETCH_ASSOC);

        // Fetch Assignments
        $assignments = $this->db->getConnection()->query("
            SELECT ia.*, e.name as exam_name, e.date as exam_date, h.hall_no, s.name as staff_name, d.name as dept_name
            FROM invigilator_assignments ia
            JOIN exams e ON ia.exam_id = e.id
            JOIN halls h ON ia.hall_id = h.id
            JOIN staff s ON ia.staff_id = s.id
            JOIN departments d ON s.department_id = d.id
            ORDER BY e.date DESC, h.hall_no ASC
        ")->fetchAll(PDO::FETCH_ASSOC);

        $this->view('admin/assign_invigilators', [
            'exams' => $exams,
            'halls' => $halls,
            'staff' => $staff,
            'assignments' => $assignments
        ]);
    }

    public function assignInvigilatorAction()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $examId = $_POST['exam_id'];
            $mode = $_POST['mode'];

            if ($mode === 'auto') {
                $this->invigilatorAllocator->autoAssign($examId);
            } elseif ($mode === 'manual') {
                $hallId = $_POST['hall_id'];
                $staffId = $_POST['staff_id'];
                $this->invigilatorAllocator->assignInvigilator($examId, $hallId, $staffId);
            } elseif ($mode === 'clear') {
                $this->invigilatorAllocator->clearAssignments($examId);
                $this->redirect('/admin/assign-invigilators?success=Assignments cleared');
                return;
            }
            $this->redirect('/admin/assign-invigilators?success=1');
        }
    }
    public function exportSeating()
    {
        if (isset($_GET['exam_id'])) {
            $type = $_GET['type'] ?? 'plan';
            $this->exportService->exportSeating($_GET['exam_id'], $type);
        }
    }

    public function previewHallAbstract()
    {
        if (isset($_GET['exam_id'])) {
            $data = $this->exportService->getHallAbstractData($_GET['exam_id']);

            // Fetch Exam Details for Header
            $stmtExam = $this->db->getConnection()->prepare("SELECT * FROM exams WHERE id = ?");
            $stmtExam->execute([$_GET['exam_id']]);
            $exam = $stmtExam->fetch(PDO::FETCH_ASSOC);

            $this->view('admin/reports/pdf_view', ['data' => $data, 'exam' => $exam]);
            $this->view('admin/reports/pdf_view', ['data' => $data, 'exam' => $exam]);
        }
    }

    public function previewSemesterPlan()
    {
        if (isset($_GET['exam_id'])) {
            $data = $this->exportService->getSemesterPlanData($_GET['exam_id']);

            // Fetch Exam
            $stmtExam = $this->db->getConnection()->prepare("SELECT * FROM exams WHERE id = ?");
            $stmtExam->execute([$_GET['exam_id']]);
            $exam = $stmtExam->fetch(PDO::FETCH_ASSOC);

            $this->view('admin/reports/semester_pdf', ['data' => $data, 'exam' => $exam]);
        }
    }

    public function resetData()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $type = $_POST['type'];
            $conn = $this->db->getConnection();

            try {
                $conn->beginTransaction();

                if ($type === 'students' || $type === 'all') {
                    $conn->exec("DELETE FROM seating_arrangements");
                    $conn->exec("DELETE FROM students");
                }

                if ($type === 'staff' || $type === 'all') {
                    $conn->exec("DELETE FROM invigilator_assignments");
                    $conn->exec("DELETE FROM staff");
                }

                if ($type === 'halls' || $type === 'all') {
                    $conn->exec("DELETE FROM seating_arrangements");
                    $conn->exec("DELETE FROM invigilator_assignments");
                    $conn->exec("DELETE FROM halls");
                }

                if ($type === 'exams' || $type === 'all') {
                    $conn->exec("DELETE FROM seating_arrangements");
                    $conn->exec("DELETE FROM invigilator_assignments");
                    $conn->exec("DELETE FROM exams");
                }

                if ($type === 'seating') {
                    $conn->exec("DELETE FROM seating_arrangements");
                }

                $conn->commit();

                // Reset Auto Increments (DDL causes implicit commit, so run outside transaction)
                try {
                    if ($type === 'students' || $type === 'all')
                        $conn->exec("ALTER TABLE students AUTO_INCREMENT = 1");
                    if ($type === 'staff' || $type === 'all')
                        $conn->exec("ALTER TABLE staff AUTO_INCREMENT = 1");
                    if ($type === 'halls' || $type === 'all')
                        $conn->exec("ALTER TABLE halls AUTO_INCREMENT = 1");
                    if ($type === 'exams' || $type === 'all')
                        $conn->exec("ALTER TABLE exams AUTO_INCREMENT = 1");
                } catch (Exception $e) {
                    // Ignore alter table errors if table is empty or other minor issues
                }

                $this->redirect('/admin/dashboard?success=Data reset successfully');
            } catch (Exception $e) {
                if ($conn->inTransaction()) {
                    $conn->rollBack();
                }
                $this->redirect('/admin/dashboard?error=' . urlencode($e->getMessage()));
            }
        }
    }
    // --- Subject Management ---
    public function subjects()
    {
        $stmt = $this->conn->query("
            SELECT s.*, 
                   GROUP_CONCAT(CONCAT(d.code, '-', sa.year) SEPARATOR ', ') as allocations,
                   GROUP_CONCAT(CONCAT(sa.department_id, '|', sa.year)) as allocations_raw
            FROM subjects s
            LEFT JOIN subject_allocations sa ON s.id = sa.subject_id
            LEFT JOIN departments d ON sa.department_id = d.id
            GROUP BY s.id
            ORDER BY s.name
        ");
        $subjects = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Process raw allocations into array for JS
        foreach ($subjects as &$sub) {
            $sub['allocations_raw'] = $sub['allocations_raw'] ? explode(',', $sub['allocations_raw']) : [];
        }

        // Get Departments for the Add Modal
        $depts = $this->conn->query("SELECT * FROM departments")->fetchAll(PDO::FETCH_ASSOC);

        $this->view('admin/subjects', ['subjects' => $subjects, 'departments' => $depts]);
    }

    public function addSubject()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $this->conn->beginTransaction();

                $name = $_POST['name'];
                $code = $_POST['code'];
                $allocations = $_POST['allocations'] ?? []; // Array of "deptId|year" strings

                // 1. Insert Subject
                $stmt = $this->conn->prepare("INSERT INTO subjects (name, code) VALUES (?, ?)");
                $stmt->execute([$name, $code]);
                $subjectId = $this->conn->lastInsertId();

                // 2. Insert Allocations
                $stmtAlloc = $this->conn->prepare("INSERT INTO subject_allocations (subject_id, department_id, year) VALUES (?, ?, ?)");

                foreach ($allocations as $alloc) {
                    list($deptId, $year) = explode('|', $alloc);
                    $stmtAlloc->execute([$subjectId, $deptId, $year]);
                }

                $this->conn->commit();
                $this->redirect('/admin/subjects?success=Subject Added');

            } catch (Exception $e) {
                $this->conn->rollBack();
                $this->redirect('/admin/subjects?error=' . urlencode($e->getMessage()));
            }
        }
    }

    public function deleteSubject()
    {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $stmt = $this->conn->prepare("DELETE FROM subjects WHERE id = ?");
            $stmt->execute([$id]);
        }
        $this->redirect('/admin/subjects');
    }
    public function updateSubject()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $name = $_POST['name'];
            $code = $_POST['code'];
            $allocations = $_POST['allocations'] ?? []; // Array of "deptId|year"

            try {
                $this->conn->beginTransaction();

                // 1. Update Subject Details
                $stmt = $this->conn->prepare("UPDATE subjects SET name = ?, code = ? WHERE id = ?");
                $stmt->execute([$name, $code, $id]);

                // 2. Update Allocations (Delete old, Insert new)
                $this->conn->prepare("DELETE FROM subject_allocations WHERE subject_id = ?")->execute([$id]);

                $stmtAlloc = $this->conn->prepare("INSERT INTO subject_allocations (subject_id, department_id, year) VALUES (?, ?, ?)");
                foreach ($allocations as $alloc) {
                    list($deptId, $year) = explode('|', $alloc);
                    $stmtAlloc->execute([$id, $deptId, $year]);
                }

                $this->conn->commit();
                $this->redirect('/admin/subjects?success=Subject updated successfully');
            } catch (Exception $e) {
                $this->conn->rollBack();
                $this->redirect('/admin/subjects?error=Failed to update subject');
            }
        }
    }

    public function generateTimetable()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $examName = $_POST['exam_name'];
            $date = $_POST['date'];
            $scheduleData = $_POST['schedule'] ?? [];

            // 1. Enrich Schedule Data with Dept Names and Subject Names
            $enrichSchedule = [];
            foreach ($scheduleData as $row) {
                // Fetch Dept Name
                $stmtD = $this->conn->prepare("SELECT name, code FROM departments WHERE id = ?");
                $stmtD->execute([$row['dept_id']]);
                $dept = $stmtD->fetch(PDO::FETCH_ASSOC);

                // Fetch Subject Name
                $stmtS = $this->conn->prepare("SELECT name, code FROM subjects WHERE id = ?");
                $stmtS->execute([$row['subject_id']]);
                $subject = $stmtS->fetch(PDO::FETCH_ASSOC);

                $enrichSchedule[] = [
                    'dept_name' => $dept['name'],
                    'dept_code' => $dept['code'],
                    'year' => $row['year'],
                    'subject_name' => $subject['name'],
                    'subject_code' => $subject['code']
                ];
            }

            // 2. Load View
            $this->view('admin/timetable_pdf', [
                'examName' => $examName,
                'date' => $date,
                'schedule' => $enrichSchedule
            ]);
        }
    }
}

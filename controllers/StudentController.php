<?php

class StudentController extends BaseController
{

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->checkAuth();
        if ($_SESSION['role'] !== 'student') {
            $this->redirect('/login');
        }
    }

    public function index()
    {
        $regNo = $_SESSION['username'];
        $db = new BaseModel();
        $conn = $db->getConnection();

        // Get Student ID
        $stmt = $conn->prepare("SELECT id, name FROM students WHERE register_no = ?");
        $stmt->execute([$regNo]);
        $student = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$student)
            die("Student record not found.");

        // Get Seating
        $stmtSeat = $conn->prepare("
            SELECT sa.*, e.name as exam_name, e.date, h.hall_no 
            FROM seating_arrangements sa
            JOIN exams e ON sa.exam_id = e.id
            JOIN halls h ON sa.hall_id = h.id
            WHERE sa.student_id = ?
            ORDER BY e.date DESC
        ");
        $stmtSeat->execute([$student['id']]);
        $seatings = $stmtSeat->fetchAll(PDO::FETCH_ASSOC);

        $this->view('student/dashboard', ['seatings' => $seatings, 'studentName' => $student['name']]);
    }
}

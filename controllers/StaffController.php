<?php

class StaffController extends BaseController
{

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->checkAuth();
        if ($_SESSION['role'] !== 'staff') {
            $this->redirect('/login');
        }
    }

    public function index()
    {
        $staffId = $_SESSION['username']; // Employee ID
        $db = new BaseModel();
        $conn = $db->getConnection();

        // Get Internal ID
        $stmt = $conn->prepare("SELECT id, name FROM staff WHERE employee_id = ?");
        $stmt->execute([$staffId]);
        $staff = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$staff)
            die("Staff record not found.");

        // Get Assignments
        $stmtAssign = $conn->prepare("
            SELECT ia.*, e.name as exam_name, e.date, h.hall_no 
            FROM invigilator_assignments ia
            JOIN exams e ON ia.exam_id = e.id
            JOIN halls h ON ia.hall_id = h.id
            WHERE ia.staff_id = ?
            ORDER BY e.date DESC
        ");
        $stmtAssign->execute([$staff['id']]);
        $assignments = $stmtAssign->fetchAll(PDO::FETCH_ASSOC);

        $this->view('staff/dashboard', ['assignments' => $assignments, 'staffName' => $staff['name']]);
    }
}

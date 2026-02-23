<?php

class InvigilatorAllocator
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function assignInvigilator($examId, $hallId, $staffId)
    {
        // Remove existing assignment for this hall if any
        $stmtDel = $this->conn->prepare("DELETE FROM invigilator_assignments WHERE exam_id = ? AND hall_id = ?");
        $stmtDel->execute([$examId, $hallId]);

        $stmt = $this->conn->prepare("INSERT INTO invigilator_assignments (exam_id, hall_id, staff_id) VALUES (?, ?, ?)");
        return $stmt->execute([$examId, $hallId, $staffId]);
    }

    public function autoAssign($examId)
    {
        // 1. Get Exam Date
        $stmtDate = $this->conn->prepare("SELECT date FROM exams WHERE id = ?");
        $stmtDate->execute([$examId]);
        $examDate = $stmtDate->fetchColumn();

        if (!$examDate)
            return false;

        // 2. Clear all assignments for THIS exam first
        $stmtDel = $this->conn->prepare("DELETE FROM invigilator_assignments WHERE exam_id = ?");
        $stmtDel->execute([$examId]);

        // 3. Find Staff ALREADY assigned to ANY exam on this SAME date
        //    (Join with exams table to filter by date)
        $stmtBusy = $this->conn->prepare("
            SELECT ia.staff_id 
            FROM invigilator_assignments ia
            JOIN exams e ON ia.exam_id = e.id
            WHERE e.date = ?
        ");
        $stmtBusy->execute([$examDate]);
        $busyStaffIds = $stmtBusy->fetchAll(PDO::FETCH_COLUMN);

        // 4. Fetch Halls used for this exam
        $stmtHalls = $this->conn->prepare("SELECT DISTINCT hall_id FROM seating_arrangements WHERE exam_id = ?");
        $stmtHalls->execute([$examId]);
        $halls = $stmtHalls->fetchAll(PDO::FETCH_COLUMN);

        // 5. Fetch ALL Staff (Randomized)
        $stmtStaff = $this->conn->query("SELECT id FROM staff ORDER BY RAND()");
        $allStaff = $stmtStaff->fetchAll(PDO::FETCH_COLUMN);

        // 6. Filter available staff
        $availableStaff = array_diff($allStaff, $busyStaffIds);

        // Re-index array to be safe for looping
        $availableStaff = array_values($availableStaff);

        $staffIndex = 0;
        $countStaff = count($availableStaff);

        if ($countStaff === 0) {
            return false; // No available staff found
        }

        foreach ($halls as $hallId) {
            // Stop if we run out of available staff
            if ($staffIndex >= $countStaff) {
                break;
            }

            $this->assignInvigilator($examId, $hallId, $availableStaff[$staffIndex]);
            $staffIndex++;
        }
        return true;
    }
    public function clearAssignments($examId)
    {
        $stmtDel = $this->conn->prepare("DELETE FROM invigilator_assignments WHERE exam_id = ?");
        return $stmtDel->execute([$examId]);
    }
}

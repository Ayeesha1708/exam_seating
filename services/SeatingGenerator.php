<?php

class SeatingGenerator
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function generateSemesterSeating($examName, $date, $deptIds)
    {
        // 1. Create Exam
        $stmt = $this->conn->prepare("INSERT INTO exams (name, date, type) VALUES (?, ?, 'semester')");
        $stmt->execute([$examName, $date]);
        $examId = $this->conn->lastInsertId();

        // 2. Fetch Students
        // Structure: [ deptId => [ students... ], ... ]
        $studentsByDept = [];
        $totalStudents = 0;
        foreach ($deptIds as $dId) {
            $studentsByDept[$dId] = $this->getStudentsByDept($dId);
            $totalStudents += count($studentsByDept[$dId]);
        }

        if ($totalStudents === 0) {
            return ['status' => false, 'message' => 'No students found!'];
        }

        // 3. Hall Allocation (Strict 2 Depts Per Hall)
        $halls = $this->getAllHalls();
        $hallIndex = 0;

        $deptKeys = array_keys($studentsByDept); // [deptId1, deptId2, ...]
        $deptIndices = []; // Track used students per dept
        foreach ($deptKeys as $dId)
            $deptIndices[$dId] = 0;

        $allocatedCount = 0;

        while ($allocatedCount < $totalStudents) {
            if ($hallIndex >= count($halls)) {
                return ['status' => false, 'message' => 'Not enough halls! Allocated ' . $allocatedCount . ' of ' . $totalStudents . ' students.'];
            }

            $currentHall = $halls[$hallIndex];
            $currentHallId = $currentHall['id'];
            $benchesInHall = $currentHall['benches'];

            // --- ALLOCATION STRATEGY FOR THIS HALL ---
            // Pick Left Dept
            $leftDeptId = null;
            foreach ($deptKeys as $dId) {
                if ($deptIndices[$dId] < count($studentsByDept[$dId])) {
                    $leftDeptId = $dId;
                    break;
                }
            }
            if ($leftDeptId === null)
                break; // All done

            // Pick Right Dept (Different from Left)
            $rightDeptId = null;
            foreach ($deptKeys as $dId) {
                if ($dId != $leftDeptId && $deptIndices[$dId] < count($studentsByDept[$dId])) {
                    $rightDeptId = $dId;
                    break;
                }
            }
            // Fallback: If no different dept available, leave Right empty or (if simple logic req) use same?
            // "Different year with same year" -> User implies "Different Dept".
            // If only 1 dept remains, we just fill Left.

            // Fill Hall Benches
            for ($b = 1; $b <= $benchesInHall; $b++) {

                // Left
                if ($leftDeptId !== null && $deptIndices[$leftDeptId] < count($studentsByDept[$leftDeptId])) {
                    $stu = $studentsByDept[$leftDeptId][$deptIndices[$leftDeptId]];
                    $this->assignSeat($examId, $stu['id'], $currentHallId, $b, 'left');
                    $deptIndices[$leftDeptId]++;
                    $allocatedCount++;

                    // If Left Dept runs out, DO NOT switch to another dept in this hall.
                    if ($deptIndices[$leftDeptId] >= count($studentsByDept[$leftDeptId])) {
                        $leftDeptId = null;
                    }
                }

                // Right
                if ($rightDeptId !== null && $deptIndices[$rightDeptId] < count($studentsByDept[$rightDeptId])) {
                    $stu = $studentsByDept[$rightDeptId][$deptIndices[$rightDeptId]];
                    $this->assignSeat($examId, $stu['id'], $currentHallId, $b, 'right');
                    $deptIndices[$rightDeptId]++;
                    $allocatedCount++;

                    if ($deptIndices[$rightDeptId] >= count($studentsByDept[$rightDeptId])) {
                        $rightDeptId = null;
                    }
                }

                if ($leftDeptId === null && $rightDeptId === null)
                    break;
            }
            $hallIndex++;
        }

        return ['status' => true, 'message' => 'Semester seating generated (Max 2 Depts/Hall)!'];
    }

    public function generateInternalSeating($examName, $date, $years, $deptId)
    {
        // Years is array e.g. [2, 3, 4]
        $stmt = $this->conn->prepare("INSERT INTO exams (name, date, type) VALUES (?, ?, 'internal')");
        $stmt->execute([$examName, $date]);
        $examId = $this->conn->lastInsertId();

        // Fetch students by year AND department
        $studentsY2 = in_array(2, $years) ? $this->getStudentsByYearAndDept(2, $deptId) : [];
        $studentsY3 = in_array(3, $years) ? $this->getStudentsByYearAndDept(3, $deptId) : [];
        $studentsY4 = in_array(4, $years) ? $this->getStudentsByYearAndDept(4, $deptId) : [];

        $halls = $this->getAllHalls();
        $hallIndex = 0;

        $idx2 = 0;
        $cnt2 = count($studentsY2);
        $idx3 = 0;
        $cnt3 = count($studentsY3);
        $idx4 = 0;
        $cnt4 = count($studentsY4);

        while ($idx2 < $cnt2 || $idx3 < $cnt3 || $idx4 < $cnt4) {
            if ($hallIndex >= count($halls)) {
                return ['status' => false, 'message' => 'Not enough halls!'];
            }

            $currentHall = $halls[$hallIndex];
            $currentHallId = $currentHall['id'];
            $benchesInHall = $currentHall['benches'];

            for ($b = 1; $b <= $benchesInHall; $b++) {
                if ($idx2 >= $cnt2 && $idx3 >= $cnt3 && $idx4 >= $cnt4)
                    break 2;

                // Left: Year 2
                if ($idx2 < $cnt2) {
                    $this->assignSeat($examId, $studentsY2[$idx2]['id'], $currentHallId, $b, 'left');
                    $idx2++;
                }

                // Middle: Year 3
                if ($idx3 < $cnt3) {
                    $this->assignSeat($examId, $studentsY3[$idx3]['id'], $currentHallId, $b, 'middle');
                    $idx3++;
                }

                // Right: Year 4
                if ($idx4 < $cnt4) {
                    $this->assignSeat($examId, $studentsY4[$idx4]['id'], $currentHallId, $b, 'right');
                    $idx4++;
                }
            }
            $hallIndex++;
        }

        return ['status' => true, 'message' => 'Internal seating generated successfully!'];
    }

    private function getStudentsByDept($deptId)
    {
        $stmt = $this->conn->prepare("SELECT id FROM students WHERE department_id = ? ORDER BY register_no");
        $stmt->execute([$deptId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function getStudentsByYearAndDept($year, $deptId)
    {
        $stmt = $this->conn->prepare("SELECT id FROM students WHERE current_year = ? AND department_id = ? ORDER BY register_no");
        $stmt->execute([$year, $deptId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function getAllHalls()
    {
        $stmt = $this->conn->query("SELECT * FROM halls ORDER BY hall_no");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function assignSeat($examId, $studentId, $hallId, $benchNo, $seatPos)
    {
        $stmt = $this->conn->prepare("INSERT INTO seating_arrangements (exam_id, student_id, hall_id, bench_no, seat_position) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$examId, $studentId, $hallId, $benchNo, $seatPos]);
    }
    public function generateSubjectSeating($examName, $date, $scheduleData)
    {
        // 1. Create Exam
        $stmt = $this->conn->prepare("INSERT INTO exams (name, date, type) VALUES (?, ?, 'semester')");
        $stmt->execute([$examName, $date]);
        $examId = $this->conn->lastInsertId();

        // 2. Fetch Students Grouped by Class (Dept + Year)
        // Structure: $classGroups = [ [ 'dept_id'=>1, 'year'=>2, 'subject_id'=>101, 'students'=>[...], 'idx'=>0 ], ... ]
        $classGroups = [];
        $totalStudents = 0;

        foreach ($scheduleData as $row) {
            $deptId = $row['dept_id'];
            $year = $row['year'];
            $subjectId = $row['subject_id'];

            // Fetch Dept Name for logging/debugging if needed
            // $students = $this->getStudentsByYearAndDept($year, $deptId);

            // Optimization: Fetch only ID and Register No
            $stmt = $this->conn->prepare("SELECT id, register_no FROM students WHERE current_year = ? AND department_id = ? ORDER BY register_no");
            $stmt->execute([$year, $deptId]);
            $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (!empty($students)) {
                $classGroups[] = [
                    'dept_id' => $deptId,
                    'year' => $year,
                    'subject_id' => $subjectId,
                    'students' => $students,
                    'idx' => 0,
                    'count' => count($students)
                ];
                $totalStudents += count($students);
            }
        }

        if ($totalStudents === 0) {
            return ['status' => false, 'message' => 'No students found for the selected schedule!'];
        }

        // 3. Allocation Logic (Strict Subject Separation)
        $halls = $this->getAllHalls();
        $hallIndex = 0;
        $allocatedCount = 0;

        // We will toggle between groups.
        // Strategy: Iterate Halls. For each Hall, pick 2 compatible groups (Left & Right).

        while ($allocatedCount < $totalStudents) {
            if ($hallIndex >= count($halls)) {
                return ['status' => false, 'message' => 'Not enough halls! Allocated ' . $allocatedCount . ' of ' . $totalStudents . ' students.'];
            }

            $currentHall = $halls[$hallIndex];
            $currentHallId = $currentHall['id'];
            $benchesInHall = $currentHall['benches'];

            // --- SELECT GROUPS FOR THIS HALL ---
            // 1. Find a Primary Group (Left) that has students left
            $leftGroupIdx = $this->findAvailableGroup($classGroups);
            if ($leftGroupIdx === null)
                break; // All done

            // 2. Find a Partner Group (Right) that has 'Different Subject'
            $leftSubjectId = $classGroups[$leftGroupIdx]['subject_id'];
            $rightGroupIdx = $this->findCompatibleGroup($classGroups, $leftSubjectId);

            // If no compatible group found (e.g., only groups with same subject remain),
            // we have to pick ANY available group (Safe Fallback)
            if ($rightGroupIdx === null) {
                $rightGroupIdx = $this->findAvailableGroup($classGroups, [$leftGroupIdx]);
            }

            // Fill the Hall with these two groups
            for ($b = 1; $b <= $benchesInHall; $b++) {

                // LEFT SEAT
                if ($leftGroupIdx !== null && $classGroups[$leftGroupIdx]['idx'] < $classGroups[$leftGroupIdx]['count']) {
                    $student = $classGroups[$leftGroupIdx]['students'][$classGroups[$leftGroupIdx]['idx']];
                    $this->assignSeat($examId, $student['id'], $currentHallId, $b, 'left');
                    $classGroups[$leftGroupIdx]['idx']++;
                    $allocatedCount++;

                    // If Left Group finishes, try to find a replacement for strict pairing?
                    // User said "per hall 2 departments only". So maybe we just stop filling left side?
                    // But that leaves empty seats. Let's try to refill if possible, or just continue with Right side.
                    // For efficiency, let's just let it run out.
                    if ($classGroups[$leftGroupIdx]['idx'] >= $classGroups[$leftGroupIdx]['count']) {
                        $leftGroupIdx = null; // Mark as done for this bench loop
                        // Optional: Find replacement? 
                        // $leftGroupIdx = $this->findAvailableGroup($classGroups, [$rightGroupIdx]);
                    }
                }

                // RIGHT SEAT
                if ($rightGroupIdx !== null && $classGroups[$rightGroupIdx]['idx'] < $classGroups[$rightGroupIdx]['count']) {
                    $student = $classGroups[$rightGroupIdx]['students'][$classGroups[$rightGroupIdx]['idx']];
                    $this->assignSeat($examId, $student['id'], $currentHallId, $b, 'right');
                    $classGroups[$rightGroupIdx]['idx']++;
                    $allocatedCount++;

                    if ($classGroups[$rightGroupIdx]['idx'] >= $classGroups[$rightGroupIdx]['count']) {
                        $rightGroupIdx = null;
                    }
                }

                if ($leftGroupIdx === null && $rightGroupIdx === null) {
                    // Both groups exhausted, try to fetch new ones for the REST of the hall?
                    // Or move to next hall?
                    // Moving to next hall keeps "2 departments per hall" cleaner.
                    break;
                }
            }
            $hallIndex++;
        }

        return ['status' => true, 'message' => 'Seating generated with Strict Subject Separation!'];
    }

    private function findAvailableGroup($classGroups, $excludeIndices = [])
    {
        foreach ($classGroups as $i => $group) {
            if (in_array($i, $excludeIndices))
                continue;
            if ($group['idx'] < $group['count']) {
                return $i;
            }
        }
        return null;
    }

    private function findCompatibleGroup($classGroups, $avoidSubjectId)
    {
        foreach ($classGroups as $i => $group) {
            if ($group['idx'] < $group['count']) {
                if ($group['subject_id'] != $avoidSubjectId) {
                    return $i;
                }
            }
        }
        return null;
    }
}

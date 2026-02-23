<?php

require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ExcelExportService
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function exportSeating($examId, $type = 'plan')
    {
        if ($type === 'abstract') {
            $this->exportHallAbstract($examId);
        } else {
            $this->exportSeatingPlan($examId);
        }
    }

    public function exportSeatingPlan($examId)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Fetch All Halls for this exam
        $stmtHalls = $this->conn->prepare("SELECT DISTINCT hall_id FROM seating_arrangements WHERE exam_id = ?");
        $stmtHalls->execute([$examId]);
        $halls = $stmtHalls->fetchAll(PDO::FETCH_COLUMN);

        $rowRow = 1;

        foreach ($halls as $hallId) {
            // Get Hall info
            $stmtHall = $this->conn->prepare("SELECT * FROM halls WHERE id = ?");
            $stmtHall->execute([$hallId]);
            $hall = $stmtHall->fetch(PDO::FETCH_ASSOC);

            $sheet->setCellValue('A' . $rowRow, 'Hall No : ' . $hall['hall_no']);
            $sheet->mergeCells('A' . $rowRow . ':F' . $rowRow);
            $sheet->getStyle('A' . $rowRow)->getFont()->setBold(true)->setSize(12);
            $sheet->getStyle('A' . $rowRow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $rowRow++;

            // Headers
            // Merged headers for blocks?
            // Block 1 (Left) | Block 2 (Right)
            $sheet->setCellValue('A' . $rowRow, 'Left');
            $sheet->setCellValue('B' . $rowRow, 'D');
            $sheet->setCellValue('C' . $rowRow, 'Right');
            $sheet->setCellValue('D' . $rowRow, 'Left');
            $sheet->setCellValue('E' . $rowRow, 'D');
            $sheet->setCellValue('F' . $rowRow, 'Right');

            // Style Headers
            $sheet->getStyle('A' . $rowRow . ':F' . $rowRow)->getFont()->setBold(true);
            $sheet->getStyle('A' . $rowRow . ':F' . $rowRow)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            $rowRow++;

            // Fetch Seating for this hall
            $stmtSeats = $this->conn->prepare("
                SELECT sa.*, s.register_no 
                FROM seating_arrangements sa 
                JOIN students s ON sa.student_id = s.id 
                WHERE sa.exam_id = ? AND sa.hall_id = ? 
                ORDER BY sa.bench_no
             ");
            $stmtSeats->execute([$examId, $hallId]);
            $seats = $stmtSeats->fetchAll(PDO::FETCH_ASSOC);

            // Group by bench
            $benches = [];
            foreach ($seats as $seat) {
                $benches[$seat['bench_no']][$seat['seat_position']] = $seat;
            }

            $maxBench = $hall['benches'];
            $mid = ceil($maxBench / 2); // Split point

            for ($i = 1; $i <= $mid; $i++) {
                $b1 = $i;
                $b2 = $i + $mid;

                // Column 1 Data
                $left1 = isset($benches[$b1]['left']) ? $benches[$b1]['left']['register_no'] : '';
                $right1 = isset($benches[$b1]['right']) ? $benches[$b1]['right']['register_no'] : '';
                if (isset($benches[$b1]['middle'])) {
                    $left1 .= ' / ' . $benches[$b1]['middle']['register_no'];
                }

                // Column 2 Data
                $left2 = isset($benches[$b2]['left']) ? $benches[$b2]['left']['register_no'] : '';
                $right2 = isset($benches[$b2]['right']) ? $benches[$b2]['right']['register_no'] : '';
                if (isset($benches[$b2]['middle'])) {
                    $left2 .= ' / ' . $benches[$b2]['middle']['register_no'];
                }

                $sheet->setCellValue('A' . $rowRow, $left1);
                $sheet->setCellValue('B' . $rowRow, $b1);
                $sheet->setCellValue('C' . $rowRow, $right1);

                if ($b2 <= $maxBench) {
                    $sheet->setCellValue('D' . $rowRow, $left2);
                    $sheet->setCellValue('E' . $rowRow, $b2);
                    $sheet->setCellValue('F' . $rowRow, $right2);
                } else {
                    // Empty cells if no bench exists
                    $sheet->setCellValue('D' . $rowRow, '');
                    $sheet->setCellValue('E' . $rowRow, '');
                    $sheet->setCellValue('F' . $rowRow, '');
                }

                // Borders
                $sheet->getStyle('A' . $rowRow . ':F' . $rowRow)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

                $rowRow++;
            }
            $rowRow += 2; // Spacing
        }

        // AutoSize
        foreach (range('A', 'F') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $fileName = 'seating_plan_exam_' . $examId . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . urlencode($fileName) . '"');
        $writer->save('php://output');
        exit;
    }

    public function getHallAbstractData($examId)
    {
        // Fetch Data Grouped
        $stmt = $this->conn->prepare("
            SELECT sa.hall_id, h.hall_no, s.current_year, d.code as dept_code, s.register_no 
            FROM seating_arrangements sa 
            JOIN students s ON sa.student_id = s.id 
            JOIN departments d ON s.department_id = d.id
            JOIN halls h ON sa.hall_id = h.id
            WHERE sa.exam_id = ? 
            ORDER BY h.hall_no, s.current_year, d.code, s.register_no
        ");
        $stmt->execute([$examId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Process Data
        $data = [];
        foreach ($rows as $r) {
            $hall = $r['hall_no'];
            $class = $this->romanYear($r['current_year']) . ' ' . $r['dept_code']; // IV CSE
            $data[$hall][$class][] = $r['register_no'];
        }
        return $data;
    }

    public function exportHallAbstract($examId)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // 1. Add Custom Header info (Rows 1-4)
        // ADHIYAMAAN COLLEGE OF ENGINEERING (AUTONOMOUS)
        $sheet->mergeCells('A1:E1');
        $sheet->setCellValue('A1', 'ADHIYAMAAN COLLEGE OF ENGINEERING (AUTONOMOUS)');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A2:E2');
        $sheet->setCellValue('A2', 'DEPARTMENT OF COMPUTER SCIENCE & ENGINEERING');
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(12);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A3:E3');
        $sheet->setCellValue('A3', 'SEATING ARRANGEMENT');
        $sheet->getStyle('A3')->getFont()->setBold(true)->setSize(12);
        $sheet->getStyle('A3')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        // Fetch Exam Date
        $stmtExam = $this->conn->prepare("SELECT * FROM exams WHERE id = ?");
        $stmtExam->execute([$examId]);
        $exam = $stmtExam->fetch(PDO::FETCH_ASSOC);
        $date = date('d-m-Y', strtotime($exam['date']));

        $sheet->mergeCells('A4:E4');
        $sheet->setCellValue('A4', $exam['name'] . ' (' . $date . ')');
        $sheet->getStyle('A4')->getFont()->setBold(true)->setSize(12);
        $sheet->getStyle('A4')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        $startHeaderRow = 6;

        // Table Headers
        $headers = ['HALL NO.', 'YEAR / CLASS', 'REGISTER NUMBERS', 'NO. OF STUDENTS', 'TOTAL NO. OF STUDENTS'];
        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . $startHeaderRow, $header);
            $sheet->getStyle($col . $startHeaderRow)->getFont()->setBold(true);
            $sheet->getStyle($col . $startHeaderRow)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            $sheet->getStyle($col . $startHeaderRow)->getAlignment()->setWrapText(true);
            $col++;
        }

        // Fetch Data
        $data = $this->getHallAbstractData($examId);

        $rowIdx = $startHeaderRow + 1;
        foreach ($data as $hallNo => $classes) {
            $startRow = $rowIdx;
            $totalStudents = 0;

            foreach ($classes as $className => $regNos) {
                $count = count($regNos);
                $totalStudents += $count;

                // Format Reg Nos
                $regStr = '';
                if ($count > 0) {
                    $regStr = $regNos[0] . ' - ' . end($regNos);
                }
                if ($count <= 2) {
                    $regStr = implode(', ', $regNos);
                }

                $sheet->setCellValue('B' . $rowIdx, $className);
                $sheet->setCellValue('C' . $rowIdx, $regStr);
                $sheet->setCellValue('D' . $rowIdx, $count);

                // Borders
                $sheet->getStyle('B' . $rowIdx . ':D' . $rowIdx)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

                $rowIdx++;
            }

            // Write Hall No (Merged)
            $endRow = $rowIdx - 1;
            $sheet->setCellValue('A' . $startRow, $hallNo);
            if ($endRow > $startRow) {
                $sheet->mergeCells('A' . $startRow . ':A' . $endRow);
            }
            $sheet->getStyle('A' . $startRow . ':A' . $endRow)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            $sheet->getStyle('A' . $startRow . ':A' . $endRow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('A' . $startRow . ':A' . $endRow)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

            // Write Total (Merged)
            $sheet->setCellValue('E' . $startRow, $totalStudents);
            if ($endRow > $startRow) {
                $sheet->mergeCells('E' . $startRow . ':E' . $endRow);
            }
            $sheet->getStyle('E' . $startRow . ':E' . $endRow)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            $sheet->getStyle('E' . $startRow . ':E' . $endRow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('E' . $startRow . ':E' . $endRow)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        }

        // Footer Signatures
        $rowIdx += 3;
        $sheet->setCellValue('A' . $rowIdx, 'Unit Test In-Charge');
        $sheet->mergeCells('D' . $rowIdx . ':E' . $rowIdx);
        $sheet->setCellValue('D' . $rowIdx, 'HOD/CSE');
        $sheet->getStyle('D' . $rowIdx)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
        $sheet->getStyle('A' . $rowIdx . ':E' . $rowIdx)->getFont()->setBold(true);

        // AutoSize
        foreach (range('A', 'E') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $fileName = 'hall_abstract_exam_' . $examId . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . urlencode($fileName) . '"');
        $writer->save('php://output');
        exit;
    }

    public function getSemesterPlanData($examId)
    {
        // Fetch All Halls for this exam
        $hallIds = $this->conn->query("SELECT DISTINCT hall_id FROM seating_arrangements WHERE exam_id = $examId")->fetchAll(PDO::FETCH_COLUMN);

        $data = [];

        foreach ($hallIds as $hallId) {
            $hallNo = $this->conn->query("SELECT hall_no FROM halls WHERE id = $hallId")->fetchColumn();

            $stmtSeats = $this->conn->prepare("
                SELECT sa.*, s.register_no 
                FROM seating_arrangements sa
                JOIN students s ON sa.student_id = s.id
                WHERE sa.exam_id = ? AND sa.hall_id = ?
                ORDER BY sa.bench_no
            ");
            $stmtSeats->execute([$examId, $hallId]);
            $seats = $stmtSeats->fetchAll(PDO::FETCH_ASSOC);

            // Organize by bench
            $benchData = [];
            foreach ($seats as $seat) {
                $benchNo = $seat['bench_no'];
                // Initialize if empty
                if (!isset($benchData[$benchNo])) {
                    $benchData[$benchNo] = ['left' => '', 'right' => ''];
                }
                $benchData[$benchNo][$seat['seat_position']] = $seat['register_no'];
            }
            $data[$hallNo] = $benchData;
        }
        return $data;
    }

    private function romanYear($year)
    {
        $map = [1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV'];
        return $map[$year] ?? $year;
    }
}

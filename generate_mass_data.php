<?php

require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Set Headers
$headers = ['register_no', 'name', 'department_name', 'current_year'];
$sheet->fromArray($headers, NULL, 'A1');
$row = 2;

// Departments and counts
$departments = [
    'CSE' => ['count' => 100, 'code' => 'UCS'],
    'ECE' => ['count' => 100, 'code' => 'UEC'],
    'MECH' => ['count' => 60, 'code' => 'UME'],
    'CIVIL' => ['count' => 60, 'code' => 'UCI'],
    'IT' => ['count' => 60, 'code' => 'UIT']
];

foreach ($departments as $dept => $info) {
    // Generate for Years 1, 2, 3, and 4
    for ($year = 1; $year <= 4; $year++) {
        $studentCount = 40; // 40 students per year per department

        for ($i = 1; $i <= $studentCount; $i++) {
            // Generate register number: 6176AC + Year + Code + 3 digit number
            // e.g. 6176AC22UCS001 (Keeping format consistent but unique)
            // Let's make it look like: 6176AC + (20+Year) + Code + ...
            // Actually user used 6176AC22... let's stick to that but make unique
            // Reg No: 6176AC22 + Code + Year + 3 digits
            $regNo = '6176AC22' . $info['code'] . $year . str_pad($i, 3, '0', STR_PAD_LEFT);
            $name = "Student $dept Y$year $i";

            $sheet->setCellValue('A' . $row, $regNo);
            $sheet->setCellValue('B' . $row, $name);
            $sheet->setCellValue('C' . $row, $dept);
            $sheet->setCellValue('D' . $row, $year);

            $row++;
        }
    }
}

$writer = new Xlsx($spreadsheet);
$filename = 'mass_students_all.xlsx';

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="' . urlencode($filename) . '"');
header('Cache-Control: max-age=0');

$writer->save('php://output');
exit;

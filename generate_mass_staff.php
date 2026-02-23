<?php

require __DIR__ . '/vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Increase memory limit for large operations
ini_set('memory_limit', '512M');
ini_set('max_execution_time', 300);

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Set Headers
$headers = ['Employee ID', 'Name', 'Department'];
$sheet->fromArray($headers, NULL, 'A1');
$row = 2;

// Departments for random assignment
$departments = ['CSE', 'ECE', 'MECH', 'CIVIL', 'IT', 'EEE', 'MBA', 'MCA'];

// Generate 50 Staff members
for ($i = 1; $i <= 50; $i++) {
    $dept = $departments[array_rand($departments)];

    // EMP101, EMP102...
    $empId = 'EMP' . str_pad($i + 100, 3, '0', STR_PAD_LEFT);
    $name = "Staff Member $i";

    $sheet->setCellValue('A' . $row, $empId);
    $sheet->setCellValue('B' . $row, $name);
    $sheet->setCellValue('C' . $row, $dept);

    $row++;
}

// Auto-size columns for better readability
foreach (range('A', 'C') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

$writer = new Xlsx($spreadsheet);
$filename = 'mass_staff_data.xlsx';

// Clear any previous output
if (ob_get_length())
    ob_end_clean();

// Force download to browser
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="' . urlencode($filename) . '"');
header('Cache-Control: max-age=0');
header('Expires: 0');
header('Pragma: public');

$writer->save('php://output');
exit;

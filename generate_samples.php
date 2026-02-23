<?php
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

if (!class_exists('PhpOffice\PhpSpreadsheet\Spreadsheet')) {
    die("Error: PhpSpreadsheet library not found. Run 'composer install' first.\n");
}

function createExcel($filename, $headers, $data)
{
    echo "Files will be saved to: " . getcwd() . "/$filename\n";
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Set Headers
    $col = 'A';
    foreach ($headers as $header) {
        $sheet->setCellValue($col . '1', $header);
        $col++;
    }

    // Set Data
    $row = 2;
    foreach ($data as $rowData) {
        $col = 'A';
        foreach ($rowData as $cell) {
            $sheet->setCellValue($col . $row, $cell);
            $col++;
        }
        $row++;
    }

    $writer = new Xlsx($spreadsheet);
    $writer->save($filename);
    echo "Created $filename successfully.\n";
}

// 1. Students
$studentHeaders = ['Register No', 'Name', 'Department', 'Year'];
$studentData = [
    ['REG101', 'Alice Johnson', 'CSE', 3],
    ['REG102', 'Bob Smith', 'CSE', 3],
    ['REG103', 'Charlie Brown', 'ECE', 3],
    ['REG104', 'David Lee', 'ECE', 3],
    ['REG201', 'Eva Green', 'CSE', 2],
    ['REG202', 'Frank White', 'ECE', 2],
    ['REG301', 'Grace Hopper', 'CSE', 4],
    ['REG302', 'Hank Schrader', 'ECE', 4],
    ['REG303', 'Ivy Polara', 'MECH', 2],
    ['REG304', 'Jack Dawson', 'MECH', 2],
];
createExcel('sample_students.xlsx', $studentHeaders, $studentData);

// 2. Staff
$staffHeaders = ['Employee ID', 'Name', 'Department'];
$staffData = [
    ['EMP001', 'Dr. Strange', 'CSE'],
    ['EMP002', 'Tony Stark', 'ECE'],
    ['EMP003', 'Bruce Banner', 'MECH'],
    ['EMP004', 'Natasha Romanoff', 'CSE'],
    ['EMP005', 'Steve Rogers', 'ECE'],
];
createExcel('sample_staff.xlsx', $staffHeaders, $staffData);

// 3. Halls
$hallHeaders = ['Hall No', 'Capacity', 'Benches'];
$hallData = [
    ['A-101', 40, 20],
    ['A-102', 40, 20],
    ['B-201', 30, 15],
];
createExcel('sample_halls.xlsx', $hallHeaders, $hallData);

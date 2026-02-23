<?php
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

if (!class_exists('PhpOffice\PhpSpreadsheet\Spreadsheet')) {
    die("Error: PhpSpreadsheet library not found. Run 'composer install' first.\n");
}

function createExcel($filename, $headers, $data)
{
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

$headers = ['Register No', 'Name', 'Department', 'Year'];

// 1. Internal Exam Data: Same Dept (CSE), Diff Years (2, 3, 4)
// Need enough students to fill benches (e.g., 20 per year)
$internalData = [];
// Year 2 CSE
for ($i = 1; $i <= 20; $i++) {
    $internalData[] = ['CSE20' . str_pad($i, 2, '0', STR_PAD_LEFT), 'Student II-' . $i, 'CSE', 2];
}
// Year 3 CSE
for ($i = 1; $i <= 20; $i++) {
    $internalData[] = ['CSE30' . str_pad($i, 2, '0', STR_PAD_LEFT), 'Student III-' . $i, 'CSE', 3];
}
// Year 4 CSE
for ($i = 1; $i <= 20; $i++) {
    $internalData[] = ['CSE40' . str_pad($i, 2, '0', STR_PAD_LEFT), 'Student IV-' . $i, 'CSE', 4];
}

createExcel('students_internal_sample.xlsx', $headers, $internalData);


// 2. External Exam Data: Same Year (4), Diff Depts (CSE, ECE, MECH)
// Need enough students to mix
$externalData = [];
// CSE Year 4
for ($i = 1; $i <= 20; $i++) {
    $externalData[] = ['CSE40' . str_pad($i, 2, '0', STR_PAD_LEFT), 'CSE Student ' . $i, 'CSE', 4];
}
// ECE Year 4
for ($i = 1; $i <= 20; $i++) {
    $externalData[] = ['ECE40' . str_pad($i, 2, '0', STR_PAD_LEFT), 'ECE Student ' . $i, 'ECE', 4];
}
// MECH Year 4
for ($i = 1; $i <= 20; $i++) {
    $externalData[] = ['MECH40' . str_pad($i, 2, '0', STR_PAD_LEFT), 'MECH Student ' . $i, 'MECH', 4];
}

createExcel('students_external_sample.xlsx', $headers, $externalData);

echo "Done! Generated students_internal_sample.xlsx and students_external_sample.xlsx\n";

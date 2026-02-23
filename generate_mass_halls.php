<?php

require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Set Headers
$headers = ['hall_no', 'capacity', 'benches'];
$sheet->fromArray($headers, NULL, 'A1');
$row = 2;

// Generate 20 Halls (Capacity 30 each -> 600 total seats)
// Hall Numbers: 301 to 320
for ($i = 1; $i <= 20; $i++) {
    $hallNo = 300 + $i;
    $benches = 15;
    $capacity = $benches * 2; // 30

    $sheet->setCellValue('A' . $row, $hallNo);
    $sheet->setCellValue('B' . $row, $capacity);
    $sheet->setCellValue('C' . $row, $benches);
    $row++;
}

$writer = new Xlsx($spreadsheet);
$filename = 'mass_halls.xlsx';

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="' . urlencode($filename) . '"');
header('Cache-Control: max-age=0');

$writer->save('php://output');
exit;

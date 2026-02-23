<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hall Abstract Report</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            padding: 20px;
            background: #f0f0f0;
        }

        #report-container {
            background: white;
            padding: 40px;
            width: 210mm;
            /* A4 width */
            min-height: 297mm;
            margin: 0 auto;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .font-bold {
            font-weight: bold;
        }

        .uppercase {
            text-transform: uppercase;
        }

        .header {
            margin-bottom: 20px;
        }

        .header h3,
        .header h4 {
            margin: 5px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 14px;
        }

        th,
        td {
            border: 1px solid black;
            padding: 8px;
            text-align: center;
        }

        th {
            background-color: #f8f9fa;
            /* Light gray for headers in logic, checking if needed for print */
            background-color: transparent !important;
            /* Ensure white for print usually */
        }

        .footer {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
            padding: 0 20px;
        }

        /* Print Specifics */
        @media print {
            body {
                background: white;
                padding: 0;
            }

            #report-container {
                box-shadow: none;
                width: 100%;
                margin: 0;
                padding: 0;
            }

            .no-print {
                display: none !important;
            }
        }

        .controls {
            text-align: center;
            margin-bottom: 20px;
        }

        .btn {
            padding: 10px 20px;
            background: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 5px;
            font-size: 16px;
            text-decoration: none;
            display: inline-block;
        }

        .btn:hover {
            background: #0056b3;
        }
    </style>
</head>

<body>

    <div class="controls no-print">
        <button class="btn" onclick="downloadPDF()">Download PDF</button>
        <button class="btn" onclick="window.print()">Print</button>
        <a href="/exam-system/admin/dashboard" class="btn" style="background:#6c757d;">Back to Dashboard</a>
    </div>

    <div id="report-container">
        <div class="header text-center uppercase">
            <h3>ADHIYAMAAN COLLEGE OF ENGINEERING (AUTONOMOUS)</h3>
            <h4>DEPARTMENT OF COMPUTER SCIENCE & ENGINEERING</h4>
            <h4>SEATING ARRANGEMENT</h4>
            <h4>
                <?= htmlspecialchars($exam['name']) ?> (
                <?= date('d-m-Y', strtotime($exam['date'])) ?>)
            </h4>
        </div>

        <table>
            <thead>
                <tr>
                    <th>HALL NO.</th>
                    <th>YEAR / CLASS</th>
                    <th>REGISTER NUMBERS</th>
                    <th>NO. OF STUDENTS</th>
                    <th>TOTAL NO. OF STUDENTS</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data as $hallNo => $classes): ?>
                    <?php
                    $totalStudents = 0;
                    foreach ($classes as $c)
                        $totalStudents += count($c);
                    $first = true;
                    $rowCount = count($classes);
                    ?>

                    <?php foreach ($classes as $className => $regNos): ?>
                        <tr>
                            <?php if ($first): ?>
                                <td rowspan="<?= $rowCount ?>" style="vertical-align: middle; font-weight: bold;">
                                    <?= $hallNo ?>
                                </td>
                            <?php endif; ?>

                            <td>
                                <?= $className ?>
                            </td>

                            <td>
                                <?php
                                $count = count($regNos);
                                if ($count > 0) {
                                    // Logic for ranges: assume sorted
                                    // Simple logic: First - Last
                                    echo $regNos[0] . ' - ' . end($regNos);
                                }
                                ?>
                            </td>

                            <td>
                                <?= $count ?>
                            </td>

                            <?php if ($first): ?>
                                <td rowspan="<?= $rowCount ?>" style="vertical-align: middle; font-weight: bold;">
                                    <?= $totalStudents ?>
                                </td>
                            <?php endif; ?>
                        </tr>
                        <?php $first = false; ?>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="footer font-bold">
            <div>Unit Test In-Charge</div>
            <div>HOD/CSE</div>
        </div>
    </div>

    <script>
        function downloadPDF() {
            var element = document.getElementById('report-container');
            var opt = {
                margin: 10,
                filename: 'hall_abstract_<?= $exam['id'] ?>.pdf',
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2 },
                jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
            };
            html2pdf().set(opt).from(element).save();
        }
    </script>
</body>

</html>
<?php
// views/admin/timetable_pdf.php
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exam Timetable -
        <?= htmlspecialchars($examName) ?>
    </title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }

        .header h1 {
            margin: 0;
            color: #333;
        }

        .header p {
            margin: 5px 0;
            font-size: 1.1em;
            color: #666;
        }

        .timetable {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .timetable th,
        .timetable td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        .timetable th {
            background-color: #f8f9fa;
            color: #333;
            font-weight: bold;
        }

        .timetable tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 0.9em;
            color: #888;
        }

        .no-print {
            text-align: center;
            margin-bottom: 20px;
        }

        .btn-print {
            background-color: #0d6efd;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        .btn-print:hover {
            background-color: #0b5ed7;
        }

        @media print {
            .no-print {
                display: none;
            }

            body {
                padding: 0;
            }
        }
    </style>
</head>

<body>

    <div class="no-print">
        <button onclick="window.print()" class="btn-print">Print Timetable</button>
        <a href="/exam-system/admin/generate-seating"
            style="margin-left: 10px; text-decoration: none; color: #555;">Back</a>
    </div>

    <div class="header">
        <h1>Exam Timetable</h1>
        <h3>
            <?= htmlspecialchars($examName) ?>
        </h3>
        <p><strong>Date:</strong>
            <?= date('d F Y', strtotime($date)) ?>
        </p>
    </div>

    <table class="timetable">
        <thead>
            <tr>
                <th>#</th>
                <th>Department</th>
                <th>Year</th>
                <th>Subject Code</th>
                <th>Subject Name</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($schedule)): ?>
                <tr>
                    <td colspan="5" style="text-align: center;">No subjects scheduled.</td>
                </tr>
            <?php else: ?>
                <?php $i = 1;
                foreach ($schedule as $row): ?>
                    <tr>
                        <td>
                            <?= $i++ ?>
                        </td>
                        <td>
                            <?= htmlspecialchars($row['dept_name']) ?> (
                            <?= htmlspecialchars($row['dept_code']) ?>)
                        </td>
                        <td>
                            <?= htmlspecialchars($row['year']) ?>
                        </td>
                        <td><strong>
                                <?= htmlspecialchars($row['subject_code']) ?>
                            </strong></td>
                        <td>
                            <?= htmlspecialchars($row['subject_name']) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="footer">
        <p>Generated on
            <?= date('d-m-Y H:i:s') ?>
        </p>
    </div>

</body>

</html>
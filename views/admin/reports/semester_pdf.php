<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Semester Seating Plan</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <style>
        body {
            font-family: 'Times New Roman', serif;
            padding: 20px;
            background: #ccc;
            /* darker bg to see papers clearly */
        }

        .page-container {
            background: white;
            padding: 20px;
            width: 95%;
            /* Use almost full width */
            max-width: 100%;
            margin: 0 auto 20px auto;
            /* REMOVED fixed height to allow stacking */
            /* min-height: 210mm; */
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);

            /* Allow flow, but prefer not breaking inside a hall if possible */
            page-break-inside: avoid;
            margin-bottom: 10mm;
            border-bottom: 2px dashed #999;
            /* visual separator */
        }

        .header {
            text-align: center;
            font-weight: bold;
            margin-bottom: 15px;
            text-transform: uppercase;
            font-size: 16pt;
            /* Larger Header */
            line-height: 1.2;
        }

        .sub-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-weight: bold;
            font-size: 14pt;
            /* Larger Subheader */
            border-bottom: 2px solid black;
            padding-bottom: 5px;
        }

        .grid-container {
            display: flex;
            justify-content: space-between;
            gap: 15px;
        }

        table {
            border-collapse: collapse;
            width: 33%;
            /* Balanced */
            font-size: 13pt;
            /* Much Larger Table Text */
            font-weight: bold;
            /* Make everything bolder */
        }

        th,
        td {
            border: 2px solid black;
            /* Thicker borders */
            padding: 6px;
            text-align: center;
        }

        th {
            background-color: #eee;
            font-size: 14pt;
        }

        /* Print specifics */
        @media print {
            body {
                background: white;
                padding: 0;
            }

            .page-container {
                box-shadow: none;
                margin: 0;
                width: 100%;
                border-bottom: 1px dashed #000;
                margin-bottom: 10mm;
                page-break-inside: avoid;
                /* Try to keep hall together */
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
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
        }
    </style>
</head>

<body>

    <div class="controls no-print">
        <button class="btn" onclick="window.print()">Print Report</button>
        <a href="/exam-system/admin/dashboard" class="btn" style="background:#6c757d;">Back</a>
    </div>

    <?php foreach ($data as $hallNo => $allBenches):
        // Chunk benches into groups of 15 (3 columns * 5 rows)
        // Note: $allBenches keys are bench numbers (1, 2, ...). 
        // We need to slice them carefully or just iterate.
        $maxBench = max(array_keys($allBenches));
        $benchesPerPage = 15;
        $totalPageChunks = ceil($maxBench / $benchesPerPage);

        for ($p = 0; $p < $totalPageChunks; $p++):
            $pageStartBench = ($p * $benchesPerPage) + 1;
            $pageEndBench = min($maxBench, ($p + 1) * $benchesPerPage);
            ?>
            <div class="page-container">
                <div class="header">
                    <div>ADHIYAMAAN COLLEGE OF ENGG.(AUTONOMOUS)</div>
                    <div>EXAMINATION SEATING ARRANGEMENT</div>
                    <div>
                        <?= htmlspecialchars($exam['name']) ?> (
                        <?= date('d-m-Y', strtotime($exam['date'])) ?>)
                    </div>
                </div>

                <div class="sub-header">
                    <span>Hall No:
                        <?= $hallNo ?>
                    </span>
                    <span>Date:
                        <?= date('d.m.Y', strtotime($exam['date'])) ?> FN
                    </span>
                </div>

                <div class="grid-container">
                    <?php
                    // Divide the current page's benches (e.g. 1-15) into 3 columns of 5
                    // Col 1: 1-5, Col 2: 6-10, Col 3: 11-15
                    // Adjust if partial page
                    $rowsPerCol = 5;

                    for ($c = 0; $c < 3; $c++):
                        $colStart = $pageStartBench + ($c * $rowsPerCol);
                        $colEnd = $colStart + $rowsPerCol - 1;

                        if ($colStart > $pageEndBench) {
                            // Empty column placeholder if needed or just break?
                            // Better to print empty table to maintain layout?
                            // Let's print empty table if we want fixed 3-col layout, or just skip.
                            // User wants 3 sheets visible, implies layout consistency.
                        }
                        ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>Left</th>
                                    <th>D</th>
                                    <th>Right</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php for ($b = $colStart; $b <= $colEnd; $b++):
                                    $left = $allBenches[$b]['left'] ?? '';
                                    $right = $allBenches[$b]['right'] ?? '';
                                    // Only show bench number if it's within range, else empty
                                    $showBench = ($b <= $pageEndBench) ? $b : '';
                                    if ($b > $pageEndBench) {
                                        $left = '';
                                        $right = '';
                                    }
                                    ?>
                                    <tr>
                                        <td height="25" width="45%">
                                            <?= $left ?>
                                        </td>
                                        <td width="10%"><b>
                                                <?= $showBench ?>
                                            </b></td>
                                        <td width="45%">
                                            <?= $right ?>
                                        </td>
                                    </tr>
                                <?php endfor; ?>
                            </tbody>
                        </table>
                    <?php endfor; ?>
                </div>

                <div style="text-align: center; margin-top: 10px; font-size: 10px;">
                    Page <?= $p + 1 ?> of <?= $totalPageChunks ?>
                </div>
            </div>
        <?php endfor; // End Page Loop ?>
    <?php endforeach; // End Hall Loop ?>

</body>

</html>
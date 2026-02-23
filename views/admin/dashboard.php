<?php include 'views/layouts/header.php'; ?>

<h2 class="mb-4">Admin Dashboard</h2>

<div class="row g-4">
    <!-- Quick Stats -->
    <div class="col-md-3">
        <div class="card bg-primary text-white p-3">
            <h5>Total Students</h5>
            <h3><?= $studentCount ?? 0 ?></h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white p-3">
            <h5>Total Staff</h5>
            <h3><?= $staffCount ?? 0 ?></h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-dark p-3">
            <h5>Active Halls</h5>
            <h3><?= $hallCount ?? 0 ?></h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-danger text-white p-3">
            <h5>Upcoming Exams</h5>
            <h3><?= $examCount ?? 0 ?></h3>
        </div>
    </div>
</div>

<div class="row mt-5">
    <!-- Actions -->
    <div class="col-md-6">
        <div class="card p-4">
            <h4><i class="fas fa-file-import me-2"></i> Import Data</h4>
            <p class="text-muted">Upload Excel files to populate database.</p>
            <div class="d-grid gap-2">
                <a href="students" class="btn btn-outline-primary">Import Students</a>
                <a href="staff" class="btn btn-outline-primary">Import Staff</a>
                <a href="halls" class="btn btn-outline-primary">Import Halls</a>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card p-4">
            <h4><i class="fas fa-tasks me-2"></i> Exam Management</h4>
            <p class="text-muted">Generate seating and assign duties.</p>
            <div class="d-grid gap-2">
                <a href="generate-seating" class="btn btn-primary">Generate Seating</a>
                <a href="assign-invigilators" class="btn btn-secondary">Assign Invigilators</a>
                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#exportModal">Export
                    Reports</button>
            </div>
        </div>
    </div>

    <!-- System Maintenance -->
    <div class="col-md-12 mt-4">
        <div class="card p-4 border-danger">
            <h4 class="text-danger"><i class="fas fa-exclamation-triangle me-2"></i> System Maintenance (Danger Zone)
            </h4>
            <p class="text-muted">Reset system data. <strong>Warning: This action cannot be undone.</strong></p>

            <div class="d-flex gap-2 flex-wrap">
                <form action="reset-data" method="POST"
                    onsubmit="return confirm('Are you sure you want to DELETE ALL STUDENTS? This will also delete their seating arrangements.');">
                    <input type="hidden" name="type" value="students">
                    <button type="submit" class="btn btn-outline-danger">Clear Students</button>
                </form>

                <form action="reset-data" method="POST"
                    onsubmit="return confirm('Are you sure you want to DELETE ALL STAFF? This will also delete their invigilation duties.');">
                    <input type="hidden" name="type" value="staff">
                    <button type="submit" class="btn btn-outline-danger">Clear Staff</button>
                </form>

                <form action="reset-data" method="POST"
                    onsubmit="return confirm('Are you sure you want to DELETE ALL HALLS? This will also delete seating arrangements for these halls.');">
                    <input type="hidden" name="type" value="halls">
                    <button type="submit" class="btn btn-outline-danger">Clear Halls</button>
                </form>

                <form action="reset-data" method="POST"
                    onsubmit="return confirm('Are you sure you want to DELETE ALL EXAMS? This will also delete all generated seating.');">
                    <input type="hidden" name="type" value="exams">
                    <button type="submit" class="btn btn-outline-danger">Clear Exams</button>
                </form>

                <form action="reset-data" method="POST"
                    onsubmit="return confirm('Are you sure you want to DELETE ALL SEATING ARRANGEMENTS? This keeps students/exams but clears the allocation.');">
                    <input type="hidden" name="type" value="seating">
                    <button type="submit" class="btn btn-outline-warning">Clear Seating Only</button>
                </form>

                <form action="reset-data" method="POST"
                    onsubmit="return confirm('CRITICAL WARNING: Are you sure you want to RESET THE ENTIRE SYSTEM? This will delete ALL data (Students, Staff, Halls, Exams, Seating).');">
                    <input type="hidden" name="type" value="all">
                    <button type="submit" class="btn btn-danger">Reset All Data</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Export Modal -->
<div class="modal fade" id="exportModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Export Options</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="export/seating" method="GET">
                    <div class="mb-3">
                        <label>Select Exam to Export</label>
                        <select name="exam_id" class="form-select" required>
                            <option value="">-- Select Exam --</option>
                            <?php if (!empty($exams)): ?>
                                <?php foreach ($exams as $exam): ?>
                                    <option value="<?= $exam['id'] ?>">
                                        <?= htmlspecialchars($exam['name']) ?> (ID: <?= $exam['id'] ?>) - <?= $exam['date'] ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <option value="" disabled>No exams found</option>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-success">Download Excel</button>
                        <div class="btn-group">
                            <button type="button" class="btn btn-danger" onclick="openPdfPreview('abstract')">PDF:
                                Hall Abstract</button>
                            <button type="button" class="btn btn-warning" onclick="openPdfPreview('semester')">PDF:
                                Semester Plan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function openPdfPreview(pdfType) {
        const examId = document.querySelector('select[name="exam_id"]').value;

        if (!examId) {
            alert('Please select an Exam');
            return;
        }

        if (pdfType === 'abstract') {
            window.open('export/pdf?exam_id=' + examId, '_blank');
        } else if (pdfType === 'semester') {
            window.open('export/pdf/semester?exam_id=' + examId, '_blank');
        }
    }
</script>

<?php include 'views/layouts/footer.php'; ?>
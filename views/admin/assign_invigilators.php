<?php include 'views/layouts/header.php'; ?>

<h2 class="mb-4">Assign Invigilators</h2>

<div class="card p-4">
    <form action="/exam-system/admin/assign-invigilators" method="POST">
        <div class="row mb-3">
            <div class="col-md-4">
                <label class="form-label">Select Exam</label>
                <select name="exam_id" class="form-select" required>
                    <?php if (empty($exams)): ?>
                        <option value="">No Exams Found</option>
                    <?php else: ?>
                        <?php foreach ($exams as $exam): ?>
                            <option value="<?= $exam['id'] ?>">
                                <?= $exam['name'] ?> (
                                <?= $exam['date'] ?>)
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Action</label>
                <select name="mode" class="form-select" id="assignMode">
                    <option value="auto">Auto Assign (Sequentially/Random)</option>
                    <option value="manual">Manual Assign</option>
                    <option value="clear" class="text-danger">Reset/Clear Assignments</option>
                </select>
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-success w-100">Assign</button>
            </div>
        </div>

        <div id="manualSection" class="d-none">
            <hr>
            <h5>Manual Assignment</h5>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Hall</label>
                    <select name="hall_id" class="form-select">
                        <?php foreach ($halls as $hall): ?>
                            <option value="<?= $hall['id'] ?>">
                                <?= $hall['hall_no'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Staff</label>
                    <select name="staff_id" class="form-select">
                        <?php foreach ($staff as $s): ?>
                            <option value="<?= $s['id'] ?>">
                                <?= $s['name'] ?> (
                                <?= $s['dept_name'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>
    </form>

    <hr class="my-5">

    <h3 class="mb-4">Current Assignments</h3>

    <div class="card">
        <div class="card-body">
            <?php if (!empty($exams)): ?>
                <?php foreach ($exams as $exam): ?>
                    <?php
                    // Fetch assignments for this exam (Quick inline query or pass from controller - let's fetch for now for simplicity or assume controller passes it. 
                    // Actually better to make a separate section or just link to a report. 
                    // Let's create a simple table here if data exists.
                    // Since I can't easily change controller passing data without a bigger refactor, I'll add a link or just show a placeholder if no data.
                    // Wait, I can update the controller to pass data.
                    ?>
                <?php endforeach; ?>
            <?php endif; ?>

            <!-- Better approach: Add a View/Print button that goes to a report page -->
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Exam</th>
                            <th>Date</th>
                            <th>Hall</th>
                            <th>Invigilator</th>
                            <th>Department</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // We need data. Let's update AdminController to pass $assignments.
                        if (isset($assignments) && !empty($assignments)):
                            foreach ($assignments as $row):
                                ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['exam_name']) ?></td>
                                    <td><?= $row['exam_date'] ?></td>
                                    <td><?= $row['hall_no'] ?></td>
                                    <td><?= htmlspecialchars($row['staff_name']) ?></td>
                                    <td><?= htmlspecialchars($row['dept_name']) ?></td>
                                </tr>
                            <?php endforeach; else: ?>
                            <tr>
                                <td colspan="5" class="text-center">No assignments found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('assignMode').addEventListener('change', function () {
        const manualSec = document.getElementById('manualSection');
        if (this.value === 'manual') {
            manualSec.classList.remove('d-none');
        } else {
            manualSec.classList.add('d-none');
        }
    });
</script>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success mt-3">Assignment successful!</div>
<?php endif; ?>

<?php include 'views/layouts/footer.php'; ?>
<?php include 'views/layouts/header.php'; ?>

<h2 class="mb-4">Generate Seating Arrangement</h2>

<div class="row">
    <div class="col-md-4">
        <div class="card p-4">
            <h4 class="text-primary">Semester Exam Seating</h4>
            <form action="/exam-system/admin/generate-seating/semester" method="POST">
                <div class="mb-3">
                    <label class="form-label">Exam Name</label>
                    <input type="text" name="exam_name" class="form-control" required
                        placeholder="e.g. May 2024 Semester">
                </div>
                <div class="mb-3">
                    <label class="form-label">Date</label>
                    <input type="date" name="date" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Select Participating Departments (At least 2)</label>
                    <div class="card p-2" style="max-height: 200px; overflow-y: auto;">
                        <?php foreach ($departments as $dept): ?>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="dept_ids[]" value="<?= $dept['id'] ?>"
                                    id="dept_<?= $dept['id'] ?>">
                                <label class="form-check-label" for="dept_<?= $dept['id'] ?>">
                                    <?= htmlspecialchars($dept['name']) ?>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <small class="text-muted">Select departments in priority order if needed.</small>
                </div>
                <button type="submit" class="btn btn-primary w-100">Generate Semester Seating</button>
            </form>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-4">
            <h4 class="text-warning text-dark">Internal Exam Seating</h4>
            <form action="/exam-system/admin/generate-seating/internal" method="POST">
                <div class="mb-3">
                    <label class="form-label">Exam Name</label>
                    <input type="text" name="exam_name" class="form-control" required placeholder="e.g. Internal 1">
                </div>
                <!-- ... rest of internal form ... -->
                <div class="mb-3">
                    <label class="form-label">Date</label>
                    <input type="date" name="date" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Select Department</label>
                    <select name="dept_id" class="form-select" required>
                        <?php foreach ($departments as $dept): ?>
                            <option value="<?= $dept['id'] ?>">
                                <?= $dept['name'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Participating Years</label>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="years[]" value="2" id="y2" checked>
                        <label class="form-check-label" for="y2">2nd Year</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="years[]" value="3" id="y3" checked>
                        <label class="form-check-label" for="y3">3rd Year</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="years[]" value="4" id="y4" checked>
                        <label class="form-check-label" for="y4">4th Year</label>
                    </div>
                </div>
                <button type="submit" class="btn btn-warning w-100">Generate Internal Seating</button>
            </form>
        </div>
    </div>

    <!-- Subject Based Seating -->
    <div class="col-md-4">
        <div class="card p-4">
            <h4 class="text-success">Dynamic Exam Schedule</h4>
            <p class="text-muted small">Map subjects to specific classes for this exam session.</p>

            <form action="/exam-system/admin/generate-timetable" method="POST" id="dynamicSeatingForm">
                <div class="mb-3">
                    <label class="form-label">Exam Name</label>
                    <input type="text" name="exam_name" class="form-control" required
                        placeholder="e.g. End Semester Exam">
                </div>
                <div class="mb-3">
                    <label class="form-label">Date</label>
                    <input type="date" name="date" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Schedule Details</label>
                    <table class="table table-bordered table-sm" id="scheduleTable">
                        <thead>
                            <tr>
                                <th>Dept</th>
                                <th>Year</th>
                                <th>Subject</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Rows will be added here -->
                        </tbody>
                    </table>
                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="addScheduleRow()">
                        <i class="fas fa-plus"></i> Add Class
                    </button>
                </div>

                <div class="row mt-3">
                    <div class="col-6">
                        <button type="submit" name="action" value="timetable" class="btn btn-outline-success w-100" onclick="setFormAction('timetable')">
                            Generate Timetable
                        </button>
                    </div>
                    <div class="col-6">
                        <button type="submit" name="action" value="seating" class="btn btn-primary w-100" onclick="setFormAction('seating')">
                            Generate Seating
                        </button>
                    </div>
                </div>
            </form>

            <script>
                function setFormAction(type) {
                    const form = document.getElementById('dynamicSeatingForm');
                    if (type === 'timetable') {
                        form.action = '/exam-system/admin/generate-timetable';
                    } else {
                        form.action = '/exam-system/admin/generate-seating/subject';
                    }
                }



                // Data for dropdowns
                const departments = <?= json_encode($departments) ?>;
                const subjects = <?= json_encode($subjects) ?>;

                function addScheduleRow() {
                    const tbody = document.querySelector('#scheduleTable tbody');
                    const rowIdx = tbody.children.length;

                    let deptOptions = '<option value="">Select Dept</option>';
                    departments.forEach(d => {
                        deptOptions += `<option value="${d.id}">${d.code}</option>`;
                    });

                    let subjectOptions = '<option value="">Select Subject</option>';
                    subjects.forEach(s => {
                        subjectOptions += `<option value="${s.id}">${s.name} (${s.code})</option>`;
                    });

                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td>
                            <select name="schedule[${rowIdx}][dept_id]" class="form-select form-select-sm" required>
                                ${deptOptions}
                            </select>
                        </td>
                        <td>
                            <select name="schedule[${rowIdx}][year]" class="form-select form-select-sm" required>
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                                <option value="4">4</option>
                            </select>
                        </td>
                        <td>
                            <select name="schedule[${rowIdx}][subject_id]" class="form-select form-select-sm" required>
                                ${subjectOptions}
                            </select>
                        </td>
                        <td>
                            <button type="button" class="btn btn-sm btn-danger" onclick="this.closest('tr').remove()">
                                <i class="fas fa-times"></i>
                            </button>
                        </td>
                    `;
                    tbody.appendChild(tr);
                }

                // Add one row by default
                document.addEventListener('DOMContentLoaded', () => {
                    addScheduleRow();
                });
            </script>
        </div>
    </div>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-info mt-4">
        <?= htmlspecialchars($_GET['msg']) ?>
    </div>
<?php endif; ?>

<?php include 'views/layouts/footer.php'; ?>
<?php include 'views/layouts/header.php'; ?>

<div class="main-content">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Manage Subjects</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSubjectModal">
                <i class="fas fa-plus"></i> Add New Subject
            </button>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">
                <?= htmlspecialchars($_GET['success']) ?>
            </div>
        <?php endif; ?>
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($_GET['error']) ?>
            </div>
        <?php endif; ?>

        <div class="card shadow">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Code</th>
                                <th>Subject Name</th>
                                <th>Allocated To (Dept - Year)</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($subjects)): ?>
                                <tr>
                                    <td colspan="4" class="text-center">No subjects found.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($subjects as $subject): ?>
                                    <tr>
                                        <td>
                                            <?= htmlspecialchars($subject['code']) ?>
                                        </td>
                                        <td>
                                            <?= htmlspecialchars($subject['name']) ?>
                                        </td>
                                        <td>
                                            <?php if ($subject['allocations']): ?>
                                                <span class="badge bg-info text-dark">
                                                    <?= htmlspecialchars($subject['allocations']) ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted">Not Allocated</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-warning edit-subject-btn"
                                                data-id="<?= $subject['id'] ?>"
                                                data-name="<?= htmlspecialchars($subject['name']) ?>"
                                                data-code="<?= htmlspecialchars($subject['code']) ?>"
                                                data-allocations='<?= json_encode($subject['allocations_raw'] ?? []) ?>'
                                                data-bs-toggle="modal" data-bs-target="#editSubjectModal">
                                                <i class="fas fa-edit"></i> Edit
                                            </button>
                                            <a href="/exam-system/admin/subjects/delete?id=<?= $subject['id'] ?>"
                                                class="btn btn-sm btn-danger"
                                                onclick="return confirm('Are you sure? This will delete all seedings associated with this subject.');">
                                                <i class="fas fa-trash"></i> Delete
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Subject Modal -->
<div class="modal fade" id="addSubjectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="/exam-system/admin/subjects/add" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Subject</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Subject Name</label>
                        <input type="text" name="name" class="form-control" required
                            placeholder="e.g. Database Management Systems">
                    </div>
                    <div class="mb-3">
                        <label>Subject Code</label>
                        <input type="text" name="code" class="form-control" required placeholder="e.g. CS8492">
                    </div>

                    <div class="mb-3">
                        <label>Allocate to Departments & Years</label>
                        <div class="card p-2" style="max-height: 200px; overflow-y: auto;">
                            <?php foreach ($departments as $dept): ?>
                                <div class="fw-bold mt-2">
                                    <?= htmlspecialchars($dept['name']) ?> (
                                    <?= $dept['code'] ?>)
                                </div>
                                <?php for ($y = 1; $y <= 4; $y++): ?>
                                    <div class="form-check ms-3">
                                        <input class="form-check-input" type="checkbox" name="allocations[]"
                                            value="<?= $dept['id'] ?>|<?= $y ?>" id="chk_<?= $dept['code'] ?>_<?= $y ?>">
                                        <label class="form-check-label" for="chk_<?= $dept['code'] ?>_<?= $y ?>">
                                            Year
                                            <?= $y ?>
                                        </label>
                                    </div>
                                <?php endfor; ?>
                            <?php endforeach; ?>
                        </div>
                        <small class="text-muted">Select all departments/years that take this subject.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Subject</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Subject Modal -->
<div class="modal fade" id="editSubjectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="/exam-system/admin/subjects/update" method="POST">
                <input type="hidden" name="id" id="edit_subject_id">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Subject</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Subject Name</label>
                        <input type="text" name="name" id="edit_subject_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Subject Code</label>
                        <input type="text" name="code" id="edit_subject_code" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Allocate to Departments & Years</label>
                        <div class="card p-2" style="max-height: 200px; overflow-y: auto;">
                            <?php foreach ($departments as $dept): ?>
                                <div class="fw-bold mt-2">
                                    <?= htmlspecialchars($dept['name']) ?> (<?= $dept['code'] ?>)
                                </div>
                                <?php for ($y = 1; $y <= 4; $y++): ?>
                                    <div class="form-check ms-3">
                                        <input class="form-check-input edit-allocation-chk" type="checkbox" name="allocations[]"
                                            value="<?= $dept['id'] ?>|<?= $y ?>" id="edit_chk_<?= $dept['code'] ?>_<?= $y ?>">
                                        <label class="form-check-label" for="edit_chk_<?= $dept['code'] ?>_<?= $y ?>">
                                            Year <?= $y ?>
                                        </label>
                                    </div>
                                <?php endfor; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Update Subject</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const editBtns = document.querySelectorAll('.edit-subject-btn');
        editBtns.forEach(btn => {
            btn.addEventListener('click', function () {
                const id = this.getAttribute('data-id');
                const name = this.getAttribute('data-name');
                const code = this.getAttribute('data-code');
                const allocations = JSON.parse(this.getAttribute('data-allocations') || '[]');

                document.getElementById('edit_subject_id').value = id;
                document.getElementById('edit_subject_name').value = name;
                document.getElementById('edit_subject_code').value = code;

                // Reset checkboxes
                document.querySelectorAll('.edit-allocation-chk').forEach(chk => chk.checked = false);

                // Check existing allocations
                allocations.forEach(alloc => {
                    const chk = document.querySelector(`.edit-allocation-chk[value="${alloc}"]`);
                    if (chk) chk.checked = true;
                });
            });
        });
    });
</script>

<?php include 'views/layouts/footer.php'; ?>
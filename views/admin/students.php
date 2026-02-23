<?php include 'views/layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Manage Students</h2>
    <div class="card p-2" style="width: 400px;">
        <form action="/exam-system/admin/students/upload" method="POST" enctype="multipart/form-data"
            class="d-flex gap-2">
            <input type="file" name="file" class="form-control" required accept=".xlsx,.xls">
            <button type="submit" class="btn btn-primary"><i class="fas fa-upload"></i> Import</button>
        </form>
    </div>
</div>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success">Students imported successfully!</div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Register No</th>
                    <th>Name</th>
                    <th>Department</th>
                    <th>Year</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($students)): ?>
                    <tr>
                        <td colspan="4" class="text-center">No students found. Import from Excel.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($students as $student): ?>
                        <tr>
                            <td>
                                <?= htmlspecialchars($student['register_no']) ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($student['name']) ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($student['dept_name']) ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($student['current_year']) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'views/layouts/footer.php'; ?>
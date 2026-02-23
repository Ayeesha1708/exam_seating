<?php include 'views/layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Manage Staff</h2>
    <div class="card p-2" style="width: 400px;">
        <form action="/exam-system/admin/staff/upload" method="POST" enctype="multipart/form-data" class="d-flex gap-2">
            <input type="file" name="file" class="form-control" required accept=".xlsx,.xls">
            <button type="submit" class="btn btn-primary"><i class="fas fa-upload"></i> Import</button>
        </form>
    </div>
</div>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success">Staff imported successfully!</div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Employee ID</th>
                    <th>Name</th>
                    <th>Department</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($staff)): ?>
                    <tr><td colspan="3" class="text-center">No staff found. Import from Excel.</td></tr>
                <?php else: ?>
                    <?php foreach ($staff as $s): ?>
                        <tr>
                            <td><?= htmlspecialchars($s['employee_id']) ?></td>
                            <td><?= htmlspecialchars($s['name']) ?></td>
                            <td><?= htmlspecialchars($s['dept_name']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'views/layouts/footer.php'; ?>

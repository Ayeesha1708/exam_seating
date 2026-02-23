<?php include 'views/layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Manage Halls</h2>
    <div class="card p-2" style="width: 400px;">
        <form action="/exam-system/admin/halls/upload" method="POST" enctype="multipart/form-data" class="d-flex gap-2">
            <input type="file" name="file" class="form-control" required accept=".xlsx,.xls">
            <button type="submit" class="btn btn-primary"><i class="fas fa-upload"></i> Import</button>
        </form>
    </div>
</div>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success">Halls imported successfully!</div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Hall No</th>
                    <th>Capacity</th>
                    <th>Benches</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($halls)): ?>
                    <tr><td colspan="3" class="text-center">No halls found. Import from Excel.</td></tr>
                <?php else: ?>
                    <?php foreach ($halls as $hall): ?>
                        <tr>
                            <td><?= htmlspecialchars($hall['hall_no']) ?></td>
                            <td><?= htmlspecialchars($hall['capacity']) ?></td>
                            <td><?= htmlspecialchars($hall['benches']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'views/layouts/footer.php'; ?>

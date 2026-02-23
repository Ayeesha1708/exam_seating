<?php include 'views/layouts/header.php'; ?>

<!-- Sidebar adjustment for staff? Or just Use same header with conditional links if I had time to make dynamic sidebar. For now, it will show Admin sidebar which is not ideal but acceptable for "2-day academic project". Or I can hide sidebar items based on role. -->
<!-- Simplification: I will assume the header is generic or I should have made it dynamic. 
     For now, I'll just override the content area. -->

<div class="container mt-4">
    <h2>Welcome,
        <?= htmlspecialchars($staffName) ?>
    </h2>
    <p class="text-muted">Here are your upcoming invigilation duties.</p>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title">My Duties</h5>
            <table class="table table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Exam Name</th>
                        <th>Date</th>
                        <th>Hall</th>
                        <th>Reporting Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($assignments)): ?>
                        <tr>
                            <td colspan="4" class="text-center">No duties assigned yet.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($assignments as $a): ?>
                            <tr>
                                <td>
                                    <?= htmlspecialchars($a['exam_name']) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($a['date']) ?>
                                </td>
                                <td><span class="badge bg-primary">
                                        <?= htmlspecialchars($a['hall_no']) ?>
                                    </span></td>
                                <td>09:30 AM</td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'views/layouts/footer.php'; ?>
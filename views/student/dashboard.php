<?php include 'views/layouts/header.php'; ?>

<div class="container mt-4">
    <h2>Welcome,
        <?= htmlspecialchars($studentName) ?>
    </h2>
    <p class="text-muted">Check your exam seating arrangements.</p>

    <div class="row">
        <?php if (empty($seatings)): ?>
            <div class="col-12">
                <p>No seating arrangements found.</p>
            </div>
        <?php else: ?>
            <?php foreach ($seatings as $seat): ?>
                <div class="col-md-6 mb-4">
                    <div class="card shadow-lg border-primary">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">
                                <?= htmlspecialchars($seat['exam_name']) ?>
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-4">
                                    <h6>Date</h6>
                                    <p class="text-muted">
                                        <?= htmlspecialchars($seat['date']) ?>
                                    </p>
                                </div>
                                <div class="col-4">
                                    <h6>Hall</h6>
                                    <h3 class="text-danger">
                                        <?= htmlspecialchars($seat['hall_no']) ?>
                                    </h3>
                                </div>
                                <div class="col-4">
                                    <h6>Bench</h6>
                                    <h3>
                                        <?= htmlspecialchars($seat['bench_no']) ?>
                                    </h3>
                                </div>
                            </div>
                            <hr>
                            <div class="text-center">
                                <span class="badge bg-secondary fs-6">Position:
                                    <?= strtoupper($seat['seat_position']) ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php include 'views/layouts/footer.php'; ?>
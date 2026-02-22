<?php include BASE_PATH . '/app/views/partials/header.php'; ?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0"><?= $pageTitle ?? 'Jobs' ?></h2>
        <a href="<?= $router->generate('jobs.create') ?>" class="btn btn-primary">+ New Job</a>
    </div>

    <?php if (!empty($jobs)): ?>
        <div class="table-responsive shadow-sm bg-white rounded">
            <table class="table table-hover table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Client</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Due Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($jobs as $i => $job): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= htmlspecialchars($job['title']) ?></td>
                            <td><?= htmlspecialchars($job['client_id']) ?></td>
                            <td>Ksh <?= number_format($job['amount'], 2) ?></td>
                            <td><?= ucfirst($job['status']) ?></td>
                            <td><?= $job['due_date'] ?></td>
                            <td>
                                <a href="<?= $router->generate('jobs.show', ['id' => $job['id']]) ?>" class="btn btn-sm btn-outline-primary">View</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-info">No jobs found yet.</div>
    <?php endif; ?>
</div>

<?php include BASE_PATH . '/app/views/partials/footer.php'; ?>

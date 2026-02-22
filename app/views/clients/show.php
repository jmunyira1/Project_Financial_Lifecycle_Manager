<?php include BASE_PATH . '/app/views/partials/header.php'; ?>


    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><?= htmlspecialchars($client['name']) ?></h5>
        </div>
        <div class="card-body">
            <p><strong>Email:</strong> <?= htmlspecialchars($client['email']) ?></p>
            <p><strong>Phone:</strong> <?= htmlspecialchars($client['phone'] ?? '-') ?></p>
            <p><strong>Address:</strong> <?= htmlspecialchars($client['address'] ?? '-') ?></p>
            <p><strong>Company:</strong> <?= htmlspecialchars($client['company'] ?? '-') ?></p>
            <p><strong>Notes:</strong> <?= nl2br(htmlspecialchars($client['notes'] ?? '-')) ?></p>
            <p><strong>Created:</strong> <?= htmlspecialchars($client['created_at']) ?></p>
            <p><strong>Last Updated:</strong> <?= htmlspecialchars($client['updated_at']) ?></p>
        </div>
        <div class="card-footer text-end">
            <a href="<?= $router->generate('clients.edit', ['id' => $client['id']]) ?>" class="btn btn-sm btn-warning">
                Edit Client
            </a>
        </div>
    </div>
    
<?php if (!empty($jobs)): ?>
    <div class="card shadow-sm mt-4">
        <div class="card-header bg-light">
            <h6 class="mb-0">Jobs for <?= htmlspecialchars($client['name']) ?></h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Due Date</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($jobs as $index => $job): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= htmlspecialchars($job['title']) ?></td>
                                <td>Ksh <?= number_format($job['amount'], 2) ?></td>
                                <td><?= ucfirst($job['status']) ?></td>
                                <td><?= $job['due_date'] ?? '-' ?></td>
                                <td><?= $job['created_at'] ?></td>
                                <td>
                                    <a href="<?= $router->generate('jobs.show', ['id' => $job['id']]) ?>" class="btn btn-sm btn-outline-primary">View</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="alert alert-info mt-4">This client has no jobs yet.</div>
<?php endif; ?>


<?php include BASE_PATH . '/app/views/partials/footer.php'; ?>

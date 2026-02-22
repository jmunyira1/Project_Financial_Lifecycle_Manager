<?php include BASE_PATH . '/app/views/partials/header.php'; ?>

<div class="container py-4">
    <h2>Add New Job</h2>

    <form method="POST" action="<?= $router->generate('jobs.store') ?>">
        <div class="mb-3">
            <label>Client</label>
            <select name="client_id" class="form-control" required>
                <option value="">-- Select Client --</option>
                <?php foreach ($clients as $client): ?>
                    <option value="<?= $client['id'] ?>"><?= htmlspecialchars($client['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Job Title</label>
            <input name="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="3"></textarea>
        </div>

        <div class="mb-3">
            <label>Due Date</label>
            <input type="date" name="due_date" class="form-control">
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="pending" selected>Pending</option>
                <option value="in_progress">In Progress</option>
                <option value="complete">Complete</option>
            </select>
        </div>

        <div class="alert alert-info">
            <strong>Note:</strong> Internal costs (materials, transport, etc.) can be added after creating the job.
        </div>

        <button class="btn btn-primary">Save Job</button>
        <a href="<?= $router->generate('jobs') ?>" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php include BASE_PATH . '/app/views/partials/footer.php'; ?>

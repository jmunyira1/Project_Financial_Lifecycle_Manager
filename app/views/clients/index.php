<?php include BASE_PATH . '/app/views/partials/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Clients</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addClientModal">
        + Add Client
    </button>

</div>

<?php if (!empty($clients)): ?>
    <div class="table-responsive shadow-sm rounded bg-white">
        <table class="table table-hover table-bordered align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($clients as $i => $client): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= htmlspecialchars($client['name']) ?></td>
                        <td><?= htmlspecialchars($client['email']) ?></td>
                        <td><?= htmlspecialchars($client['phone'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($client['address'] ?? '-') ?></td>
                        <td>
                            <a href="<?= $router->generate('clients.edit', ['id' => $client['id']]) ?>" class="btn btn-sm btn-outline-secondary">
                                Edit
                            </a>
                            <a href="<?= $router->generate('clients.show', ['id' => $client['id']]) ?>" class="btn btn-sm btn-outline-primary">
                                View
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <div class="alert alert-info">No clients found yet.</div>
<?php endif; ?>

<!-- Info-Themed Modal -->
<div class="modal fade text-left" id="addClientModal" tabindex="-1" role="dialog" aria-labelledby="addClientModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
        <form method="POST" action="<?= $router->generate('clients.store') ?>" class="modal-content">
            <div class="modal-header bg-info">
                <h5 class="modal-title white" id="addClientModalLabel">Add New Client</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i class="bx bx-x"></i>
                </button>
            </div>

            <div class="modal-body">
                <div class="mb-2">
                    <label>Name</label>
                    <input name="name" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label>Phone</label>
                    <input name="phone" class="form-control">
                </div>
                <div class="mb-2">
                    <label>Address</label>
                    <input name="address" class="form-control">
                </div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-light-secondary" data-dismiss="modal">
                    <i class="bx bx-x d-block d-sm-none"></i>
                    <span class="d-none d-sm-block">Cancel</span>
                </button>
                <button type="submit" class="btn btn-info ml-1">
                    <i class="bx bx-check d-block d-sm-none"></i>
                    <span class="d-none d-sm-block">Save Client</span>
                </button>
            </div>
        </form>
    </div>
</div>

<?php include BASE_PATH . '/app/views/partials/footer.php'; ?>
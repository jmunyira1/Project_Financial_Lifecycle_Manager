<?php include BASE_PATH . '/app/views/partials/header.php'; ?>

<div class="container py-4">
    <h2>Edit Client</h2>
    <form method="POST" action="<?= $router->generate('clients.update', ['id' => $client['id']]) ?>">
        <div class="mb-3">
            <label>Name</label>
            <input name="name" value="<?= htmlspecialchars($client['name']) ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($client['email']) ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Phone</label>
            <input name="phone" value="<?= htmlspecialchars($client['phone']) ?>" class="form-control">
        </div>

        <div class="mb-3">
            <label>Address</label>
            <input name="address" value="<?= htmlspecialchars($client['address']) ?>" class="form-control">
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="<?= $router->generate('clients.index') ?>" class="btn btn-secondary">Back</a>
    </form>
</div>

<?php include BASE_PATH . '/app/views/partials/footer.php'; ?>

<h4>Add Payment</h4>
<form method="POST" action="<?= $router->generate('payments.store', ['job_id' => $job_id]) ?>">
    <div class="mb-3">
        <label>Amount</label>
        <input type="number" name="amount" step="0.01" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Payment Type</label>
        <select name="type" class="form-control">
            <option value="cash">Cash</option>
            <option value="mpesa">M-Pesa</option>
            <option value="cheque">Cheque</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Payment Date</label>
        <input type="date" name="payment_date" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Notes</label>
        <textarea name="notes" class="form-control"></textarea>
    </div>

    <button class="btn btn-primary">Save Payment</button>
    <a href="<?= $router->generate('jobs.show', ['id' => $job_id]) ?>" class="btn btn-secondary">Cancel</a>
</form>

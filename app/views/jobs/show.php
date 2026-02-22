<?php include BASE_PATH . '/app/views/partials/header.php'; ?>

<div class="card">
    <div class="card-header">
        <div class="card-title mb-1">
            <h4 class="m-0"><?= htmlspecialchars($job['title']) ?>
                <?php if ($job['status'] === 'completed'): ?>
                    <span class="badge text-bg-success">Completed</span>
                <?php elseif ($job['status'] === 'in_progress'): ?>
                    <span class="badge text-bg-info">In Progress</span>
                <?php elseif ($job['status'] === 'cancelled'): ?>
                    <span class="badge text-bg-danger">Cancelled</span>
                <?php endif; ?>

            </h4>

        </div>
        <?php if (!empty($job['description'])): ?>
            <div class="card-subtitle text-muted">
                <h6 class="mb-0"><?= "( " . $job['description'] . " )" ?></h6>
            </div>
        <?php endif; ?>
    </div>
    <div class="p-2 border border-start-0 border-end-0">

        <h5><?= $client['name'] ?></h5>

    </div>
    <div class="card-body">

        <div class="row">
            <!-- Right Column: Financials -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <h5 class="card-title mb-0"><i class="bi bi-calculator me-1"></i> Financial Summary
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row gy-3 mb-4">
                            <!-- Expected Amount -->
                            <div class="col-md-3 col-6">
                                <div class="d-flex align-items-center">
                                    <div class="badge bg-primary bg-opacity-10 text-primary me-3 p-2 rounded">
                                        <i class="bi bi-receipt fs-3"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0"><?= number_format($job['amount'], 0) ?></h6>
                                        <small class="text-muted">Expected Amount</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Paid -->
                            <div class="col-md-3 col-6">
                                <div class="d-flex align-items-center">
                                    <div class="badge bg-success bg-opacity-10 text-success me-3 p-2 rounded">
                                        <i class="bi bi-wallet2 fs-3"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0"><?= number_format($totalPaid, 0) ?></h6>
                                        <small class="text-muted">Total Paid</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Internal Costs -->
                            <div class="col-md-3 col-6">
                                <div class="d-flex align-items-center">
                                    <div class="badge bg-danger bg-opacity-10 text-danger me-3 p-2 rounded">
                                        <i class="bi bi-tools fs-3"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0"> <?= number_format($totalCost, 0) ?></h6>
                                        <small class="text-muted">Internal Costs</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Balance -->
                            <div class="col-md-3 col-6">
                                <div class="d-flex align-items-center">
                                    <div class="badge bg-warning bg-opacity-10 text-warning me-3 p-2 rounded">
                                        <i class="bi bi-cash-coin fs-3"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0"><?= number_format($job['amount'] - $totalPaid, 0) ?></h6>
                                        <small class="text-muted">Balance</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Expected Profit -->
                            <div class="col-md-3 col-6">
                                <div class="d-flex align-items-center">
                                    <div class="badge bg-info bg-opacity-10 text-info me-3 p-2 rounded">
                                        <i class="bi bi-graph-up fs-3"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0"><?= number_format($job['amount'] - $totalCost, 0) ?></h6>
                                        <small class="text-muted">Expected Profit</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-3 d-flex gap-2">
                            <button type="button" class="btn btn-outline-success btn-sm" data-bs-toggle="modal" data-bs-target="#addPaymentModal">
                                + Add Payment
                            </button>

                            <button type="button" class="btn btn-outline-dark btn-sm" data-bs-toggle="modal" data-bs-target="#dark">
                                + Add Cost
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#addDeliverableModal">
                                + Add Deliverable
                            </button>
                            <button type="button" class="btn btn-outline-info btn-sm" data-bs-toggle="modal" data-bs-target="#quotationModal">
                                View Quotation
                            </button>
                            <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#invoiceModal">
                                View Invoice
                            </button>
                            <button type="button" class="btn btn-outline-success btn-sm" data-bs-toggle="modal" data-bs-target="#receiptModal">
                                View Receipt
                            </button>

                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h6>Details</h6>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">Total Expected :&nbsp <strong>Ksh <?= number_format($job['amount'], 2) ?></strong></li>
                    </ul>


                    <div class="accordion" id="accordionExample">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#Payments" aria-expanded="true" aria-controls="Payments">
                                    Total Recieved :&nbsp <strong> Ksh <?= number_format($totalPaid, 2) ?></strong>
                                </button>
                            </h2>
                            <div id="Payments" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <?php if (!empty($payments)): ?>
                                        <ul class="list-group">
                                            <?php foreach ($payments as $i => $p): ?>
                                                <li class="list-group-item">
                                                    <?= $i + 1 . ". "; ?><strong>Ksh <?= number_format($p['amount'], 2) ?></strong>
                                                    from <em><strong><?= $p['character1'] ?></strong></em>
                                                    on <em><strong><?= date('d M Y', strtotime($p['payment_date'])) ?></strong></em>
                                                    — <em><?= ucfirst($p['type']) ?></em>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    <?php else: ?>
                                        <p class="text-muted">No payments recorded.</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#Costs" aria-expanded="false" aria-controls="Costs">
                                    Costs :&nbsp<strong> Ksh <?= " " . number_format($totalCost, 2) ?></strong>
                                </button>
                            </h2>
                            <div id="Costs" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <?php if (!empty($costs)): ?>
                                        <ul class="list-group">
                                            <?php foreach ($costs as $i => $c): ?>
                                                <li class="list-group-item">
                                                    <?= $i + 1 . ". "; ?><?= $c['title'] ?> on (<?= $c['incurred_on'] ?>) —
                                                    <strong>Ksh <?= number_format($c['amount'], 2) ?></strong>

                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    <?php else: ?>
                                        <p class="text-muted">No internal costs recorded.</p>
                                    <?php endif; ?>

                                </div>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
            <!-- Left Column: Deliverables -->
        </div>
        <div class="row mt-2">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h6>Deliverables</h6>

                    </div>
                    <div class="card-body">
                        <p class="text-muted">Deliverables are items or services that are expected to be delivered as part of this job.</p>

                        <?php if (!empty($deliverables)): ?>
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Item</th>
                                        <th scope="col">Quantity</th>
                                        <th scope="col">Unit Price</th>
                                        <th scope="col">Total</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php foreach ($deliverables as $i => $d): ?>
                                        <tr>
                                            <td><?= $i + 1 ?></td>
                                            <td><?= $d['name'] ?></td>
                                            <td><?= $d['quantity'] ?></td>
                                            <td><?= number_format($d['unit_price'], 2) ?></td>
                                            <td><?= number_format($d['total_price'], 2) ?></td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editDeliverableModal<?= $d['id'] ?>">
                                                    Edit
                                                </button>

                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                    <tr>
                                        <td colspan="4" class="text-end">Total:</td>
                                        <td colspan="2"><?= number_format($totalDeliverablesValue, 2) ?></td>
                                    </tr>
                            </table>
                        <?php else: ?>
                            <p>No deliverables recorded.</p>
                        <?php endif; ?>
                        <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#addDeliverableModal">
                            + Add Deliverable
                        </button>
                    </div>
                </div>


            </div>

        </div>
    </div>



    <!-- Invoice Modal -->
    <div class="modal fade" id="invoiceModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Invoice</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-0">

                    <iframe src="<?= $router->generate('invoice', ['job_id' => $job['id']]) ?>"
                        style="width:100%; height:100vh;" frameborder="0"></iframe>
                </div>
            </div>
        </div>
    </div>



    <!-- Quotation Modal -->
    <div class="modal fade" id="quotationModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Quotation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-0">

                    <iframe src="<?= $router->generate('quotation', ['job_id' => $job['id']]) ?>"
                        style="width:100%; height:100vh;" frameborder="0"></iframe>
                </div>
            </div>
        </div>
    </div>



    <!-- Receipt Modal -->
    <div class="modal fade" id="receiptModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Receipt</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-0">

                    <iframe src="<?= $router->generate('receipt', ['job_id' => $job['id']]) ?>"
                        style="width:100%; height:100vh;" frameborder="0"></iframe>
                </div>
            </div>
        </div>
    </div>







    <!-- Add Cost Modal -->
    <div class="modal fade" id="dark" tabindex="-1" aria-labelledby="costModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" action="<?= $router->generate('job_costs.store', ['job_id' => $job['id']]); ?>" class="modal-content">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title" id="costModalLabel">Add Internal Cost</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label">Cost Title</label>
                        <input name="title" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Amount</label>
                        <input type="number" name="amount" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Incurred On</label>
                        <input type="date" name="incurred_on" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" class="form-control" rows="2"></textarea>
                    </div>
                    <input type="hidden" name="job_id" value="<?= $job['id'] ?>">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-dark">Save</button>
                </div>
            </form>
        </div>
    </div>
    <!-- Add Payment Modal -->
    <div class="modal fade" id="addPaymentModal" tabindex="-1" aria-labelledby="addPaymentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" action="<?= $router->generate('payments.store', ['job_id' => $job['id']]) ?>" class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="addPaymentModalLabel">Add Payment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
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
                        <input type="date" name="payment_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label>Notes</label>
                        <input type="text" name="character" class="form-control" placeholder="Who made the payment?" required>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Save Payment</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Add Deliverable Modal -->
    <div class="modal fade" id="addDeliverableModal" tabindex="-1" aria-labelledby="addDeliverableModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" action="<?= $router->generate('deliverables.store', ['job_id' => $job['id']]) ?>" class="modal-content">
                <div class="modal-header bg-secondary text-white">
                    <h5 class="modal-title" id="addDeliverableModalLabel">Add Deliverable</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label for="item_name" class="form-label">Item Name</label>
                        <input type="text" name="name" id="item_name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="quantity" class="form-label">Quantity</label>
                        <input type="number" name="quantity" id="quantity" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="price" class="form-label">Unit Price</label>
                        <input type="number" name="unit_price" id="price" class="form-control" step="0.01" required>
                    </div>

                    <input type="hidden" name="job_id" value="<?= $job['id'] ?>">
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-secondary">Save Deliverable</button>
                </div>
            </form>
        </div>
    </div>
    <!-- Edit Deliverable Modal -->
    <!-- Loop through each deliverable to create an edit modal -->
    <?php foreach ($deliverables as $d): ?>
        <div class="modal fade" id="editDeliverableModal<?= $d['id'] ?>" tabindex="-1">
            <div class="modal-dialog">
                <form method="POST" action="<?= $router->generate('deliverables.update', ['id' => $d['id']]) ?>" class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title">Edit Deliverable</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-2">
                            <label>Name</label>
                            <input name="name" class="form-control" value="<?= htmlspecialchars($d['name']) ?>" required>
                        </div>
                        <div class="mb-2">
                            <label>Quantity</label>
                            <input type="number" name="quantity" class="form-control" value="<?= $d['quantity'] ?>" required>
                        </div>
                        <div class="mb-2">
                            <label>Unit Price</label>
                            <input type="number" name="unit_price" class="form-control" value="<?= $d['unit_price'] ?>" required>
                        </div>
                        <input type="hidden" name="job_id" value="<?= $job['id'] ?>">

                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>
    <?php endforeach; ?>




    <?php include BASE_PATH . '/app/views/partials/footer.php'; ?>
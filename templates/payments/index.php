<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-credit-card"></i> Payments</h1>
        <a href="<?= url('/payments/create') ?>" class="btn btn-primary">
            <i class="fas fa-plus"></i> Create Payment
        </a>
    </div>
    
    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">All Payments</h5>
                <input type="text" class="form-control" placeholder="Search payments..." style="max-width: 300px;" data-search="#payments-table">
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped" id="payments-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Ride ID</th>
                            <th>Amount</th>
                            <th>Method</th>
                            <th>Status</th>
                            <th>Transaction ID</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($payments as $payment): ?>
                        <tr>
                            <td><?= e($payment['id']) ?></td>
                            <td>#<?= e($payment['ride_id']) ?></td>
                            <td>$<?= number_format($payment['amount'], 2) ?></td>
                            <td><?= e(ucfirst(str_replace('_', ' ', $payment['payment_method']))) ?></td>
                            <td>
                                <span class="badge bg-<?= $payment['payment_status'] === 'completed' ? 'success' : ($payment['payment_status'] === 'failed' ? 'danger' : 'warning') ?>">
                                    <?= e(ucfirst($payment['payment_status'])) ?>
                                </span>
                            </td>
                            <td><code><?= e(substr($payment['transaction_id'], 0, 20)) ?>...</code></td>
                            <td><?= e(date('M j, Y', strtotime($payment['created_at']))) ?></td>
                            <td>
                                <a href="<?= url('/payments/' . $payment['id']) ?>" class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye"></i> View
                                </a>
                                <a href="<?= url('/payments/' . $payment['id'] . '/edit') ?>" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form method="POST" action="<?= url('/payments/' . $payment['id'] . '/delete') ?>" style="display: inline;">
                                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                                    <button type="submit" class="btn btn-sm btn-danger" data-confirm="Are you sure you want to delete this payment?">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
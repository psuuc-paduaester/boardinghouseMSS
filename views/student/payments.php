<?php echo displayMessage(); ?>

<div class="row mb-4">
    <div class="col-12">
        <h4 class="font-heading">My Payments</h4>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Boarding House</th>
                        <th>Base Amount</th>
                        <th>Penalty</th>
                        <th>Total Due</th>
                        <th>Type</th>
                        <th>Due Date</th>
                        <th>Paid Date</th>
                        <th>Status</th>
                        <th>Document</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($payments)): ?>
                    <tr><td colspan="9" class="text-center text-muted py-4">No approved payment requests to display</td></tr>
                    <?php else: ?>
                    <?php foreach ($payments as $payment): ?>
                    <tr>
                        <td><?php echo escape($payment['boarding_house_name'] ?? ''); ?></td>
                        <td><?php echo formatCurrency($payment['amount']); ?></td>
                        <td><?php echo formatCurrency($payment['penalty_amount'] ?? 0); ?></td>
                        <td><?php echo formatCurrency((float)$payment['amount'] + (float)($payment['penalty_amount'] ?? 0)); ?><?php if ((float)($payment['amount_paid'] ?? 0) > 0): ?><br><small class="text-muted">Paid: <?php echo formatCurrency($payment['amount_paid']); ?></small><?php endif; ?></td>
                        <td><?php echo escape(ucfirst($payment['payment_type'] ?? 'monthly')); ?></td>
                        <td><?php echo !empty($payment['due_date']) ? formatDate($payment['due_date']) : '-'; ?></td>
                        <td><?php echo !empty($payment['paid_date']) ? formatDate($payment['paid_date']) : '-'; ?></td>
                        <td><?php echo getStatusBadge($payment['status']); ?></td>
                        <td><?php if (!empty($payment['receipt_image'])): ?><a class="btn btn-sm btn-outline-secondary" href="<?php echo BASE_URL; ?>/index.php?page=payment-document&amp;id=<?php echo (int)$payment['id']; ?>">View</a><?php else: ?>-<?php endif; ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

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
                        <th>Amount</th>
                        <th>Type</th>
                        <th>Due Date</th>
                        <th>Paid Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($payments)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">No payments to display</td></tr>
                    <?php else: ?>
                    <?php foreach ($payments as $payment): ?>
                    <tr>
                        <td><?php echo escape($payment['boarding_house_name'] ?? ''); ?></td>
                        <td><?php echo formatCurrency($payment['amount']); ?><?php if ((float)($payment['amount_paid'] ?? 0) > 0): ?><br><small class="text-muted">Paid: <?php echo formatCurrency($payment['amount_paid']); ?></small><?php endif; ?></td>
                        <td><?php echo escape(ucfirst($payment['payment_type'] ?? 'monthly')); ?></td>
                        <td><?php echo !empty($payment['due_date']) ? formatDate($payment['due_date']) : '-'; ?></td>
                        <td><?php echo !empty($payment['paid_date']) ? formatDate($payment['paid_date']) : '-'; ?></td>
                        <td><?php echo getStatusBadge($payment['status']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

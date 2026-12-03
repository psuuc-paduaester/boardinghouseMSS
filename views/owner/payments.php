<?php echo displayMessage(); ?>

<div class="row mb-4">
    <div class="col-12">
        <h4 class="font-heading">Payments</h4>
    </div>
</div>

<?php if (!$boarding_house): ?>
<div class="card">
    <div class="card-body text-center py-5">
        <i class="bi bi-house-exclamation display-1 text-muted"></i>
        <h5 class="mt-3">No Boarding House</h5>
        <p class="text-muted">Please register your boarding house first.</p>
        <a href="<?php echo BASE_URL; ?>/owner/boarding-house" class="btn btn-primary">Register Boarding House</a>
    </div>
</div>
<?php elseif (empty($payments)): ?>
<div class="card">
    <div class="card-body">
        <div class="text-center py-5">
            <i class="bi bi-cash-stack display-1 text-muted"></i>
            <h5 class="mt-3">No Payments</h5>
            <p class="text-muted">No payment records found.</p>
        </div>
    </div>
</div>
<?php else: ?>
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Amount</th>
                        <th>Type</th>
                        <th>Month Covered</th>
                        <th>Due Date</th>
                        <th>Paid Date</th>
                        <th>Method</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($payments as $payment): ?>
                    <tr>
                        <td>
                            <?php if (!empty($payment['student_name'])): ?>
                            <strong><?php echo htmlspecialchars($payment['student_name']); ?></strong>
                            <?php else: ?>
                            <span class="text-muted">Unknown</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo formatCurrency($payment['amount']); ?></td>
                        <td><?php echo ucfirst(htmlspecialchars($payment['payment_type'] ?? 'monthly')); ?></td>
                        <td><?php echo !empty($payment['month_covered']) ? formatDate($payment['month_covered'], 'F Y') : '-'; ?></td>
                        <td><?php echo !empty($payment['due_date']) ? formatDate($payment['due_date']) : '-'; ?></td>
                        <td><?php echo !empty($payment['paid_date']) ? formatDate($payment['paid_date']) : '-'; ?></td>
                        <td><?php echo !empty($payment['payment_method']) ? htmlspecialchars($payment['payment_method']) : '-'; ?></td>
                        <td><?php echo getStatusBadge($payment['status']); ?></td>
                        <td>
                            <?php if ($payment['status'] !== 'paid'): ?>
                            <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#recordPaymentModal<?php echo intval($payment['id']); ?>">
                                <i class="bi bi-check-circle"></i> Record
                            </button>
                            
                            <!-- Record Payment Modal -->
                            <div class="modal fade" id="recordPaymentModal<?php echo intval($payment['id']); ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form method="POST" action="<?php echo BASE_URL; ?>/index.php?page=owner/payments">
                                            <input type="hidden" name="form_action" value="record_payment">
                                            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                            <input type="hidden" name="payment_id" value="<?php echo intval($payment['id']); ?>">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Record Payment</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <?php $remainingAmount = max(0, (float)$payment['amount'] - (float)($payment['amount_paid'] ?? 0)); ?>
                                                <p><strong>Remaining Balance:</strong> <?php echo formatCurrency($remainingAmount); ?></p>
                                                <div class="mb-3">
                                                    <label class="form-label">Amount Received</label>
                                                    <input type="number" class="form-control" name="amount" min="0.01" max="<?php echo number_format($remainingAmount, 2, '.', ''); ?>" value="<?php echo number_format($remainingAmount, 2, '.', ''); ?>" step="0.01" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Payment Method</label>
                                                    <select class="form-select" name="payment_method" required>
                                                        <option value="Cash">Cash</option>
                                                        <option value="GCash">GCash</option>
                                                        <option value="Bank Transfer">Bank Transfer</option>
                                                        <option value="Other">Other</option>
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Reference Number</label>
                                                    <input type="text" class="form-control" name="reference_number" placeholder="Transaction reference">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Notes</label>
                                                    <textarea class="form-control" name="notes" rows="2" placeholder="Any additional notes"></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-success">Record Payment</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <?php else: ?>
                            <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>

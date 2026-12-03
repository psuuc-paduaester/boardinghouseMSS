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
<?php else: ?>
<div class="card mb-4">
    <div class="card-header bg-white py-3"><h5 class="mb-0">Post a Payment to a Student</h5></div>
    <div class="card-body">
        <?php if (empty($eligible_reservations)): ?>
        <p class="text-muted mb-0">There are no approved reservations to post a payment to. A student can be selected here after their reservation is approved.</p>
        <?php else: ?>
        <form method="POST" enctype="multipart/form-data" action="<?php echo BASE_URL; ?>/index.php?page=owner/payments" class="row g-3">
            <input type="hidden" name="form_action" value="submit_payment_request">
            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
            <div class="col-lg-6">
                <label class="form-label" for="reservation_id">Student / reservation</label>
                <select class="form-select" name="reservation_id" id="reservation_id" required>
                    <option value="">Select a student</option>
                    <?php foreach ($eligible_reservations as $reservation): ?>
                    <option value="<?php echo (int)$reservation['id']; ?>"><?php echo escape(trim(($reservation['student_first_name'] ?? '') . ' ' . ($reservation['student_last_name'] ?? ''))); ?> · <?php echo escape($reservation['student_id'] ?? ''); ?> · Reservation #<?php echo (int)$reservation['id']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4 col-lg-3">
                <label class="form-label" for="request_amount">Amount due</label>
                <input class="form-control" type="number" id="request_amount" name="amount" min="0.01" max="10000000" step="0.01" required>
            </div>
            <div class="col-md-4 col-lg-3">
                <label class="form-label" for="request_due_date">Due date</label>
                <input class="form-control" type="date" id="request_due_date" name="due_date" required>
            </div>
            <div class="col-md-4 col-lg-3">
                <label class="form-label" for="request_payment_type">Payment type</label>
                <select class="form-select" id="request_payment_type" name="payment_type" required>
                    <option value="monthly">Monthly rent</option>
                    <option value="deposit">Deposit</option>
                    <option value="advance">Advance</option>
                    <option value="other">Other</option>
                </select>
            </div>
            <div class="col-md-4 col-lg-3">
                <label class="form-label" for="request_month">Month covered (optional)</label>
                <input class="form-control" type="month" id="request_month" name="month_covered">
            </div>
            <div class="col-md-8 col-lg-6">
                <label class="form-label" for="payment_document">Supporting document (PDF, JPEG, PNG, WebP; max 5 MB)</label>
                <input class="form-control" type="file" id="payment_document" name="payment_document" accept="application/pdf,image/jpeg,image/png,image/webp" required>
            </div>
            <div class="col-12">
                <label class="form-label" for="request_notes">Description / notes (optional)</label>
                <textarea class="form-control" id="request_notes" name="notes" rows="2" maxlength="2000"></textarea>
            </div>
            <div class="col-12 d-flex flex-wrap gap-2 align-items-center">
                <button class="btn btn-primary" type="submit"><i class="bi bi-upload me-1"></i>Submit for Admin Review</button>
                <small class="text-muted">Students will only see this request after an administrator approves it.</small>
            </div>
        </form>
        <?php endif; ?>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Recipient</th>
                        <th>Base Amount</th>
                        <th>Penalty</th>
                        <th>Total Due</th>
                        <th>Type</th>
                        <th>Month Covered</th>
                        <th>Due Date</th>
                        <th>Paid Date</th>
                        <th>Method</th>
                        <th>Status</th>
                        <th>Admin Review</th>
                        <th>Document</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($payments)): ?>
                    <tr><td colspan="13" class="text-center text-muted py-4">No payment records found.</td></tr>
                    <?php else: ?>
                    <?php foreach ($payments as $payment): ?>
                    <tr>
                        <td><strong><?php echo escape($payment['recipient_name'] ?? $payment['student_name'] ?? $payment['owner_name'] ?? 'Unknown'); ?></strong><br><small class="text-muted"><?php echo ($payment['target_role'] ?? 'student') === 'owner' ? 'Owner charge' : 'Student charge'; ?></small></td>
                        <td><?php echo formatCurrency($payment['amount']); ?></td>
                        <td><?php echo formatCurrency($payment['penalty_amount'] ?? 0); ?></td>
                        <td><?php echo formatCurrency((float)$payment['amount'] + (float)($payment['penalty_amount'] ?? 0)); ?></td>
                        <td><?php echo ucfirst(htmlspecialchars($payment['payment_type'] ?? 'monthly')); ?></td>
                        <td><?php echo !empty($payment['month_covered']) ? formatDate($payment['month_covered'], 'F Y') : '-'; ?></td>
                        <td><?php echo !empty($payment['due_date']) ? formatDate($payment['due_date']) : '-'; ?></td>
                        <td><?php echo !empty($payment['paid_date']) ? formatDate($payment['paid_date']) : '-'; ?></td>
                        <td><?php echo !empty($payment['payment_method']) ? htmlspecialchars($payment['payment_method']) : '-'; ?></td>
                        <td><?php echo getStatusBadge($payment['status']); ?></td>
                        <td><?php echo getStatusBadge($payment['approval_status']); ?><?php if (!empty($payment['review_notes'])): ?><br><small class="text-muted"><?php echo escape($payment['review_notes']); ?></small><?php endif; ?></td>
                        <td><?php if (!empty($payment['receipt_image'])): ?><a class="btn btn-sm btn-outline-secondary" href="<?php echo BASE_URL; ?>/index.php?page=payment-document&amp;id=<?php echo (int)$payment['id']; ?>">View</a><?php else: ?>-<?php endif; ?></td>
                        <td>
                            <?php if (($payment['target_role'] ?? 'student') === 'student' && $payment['approval_status'] === 'approved' && !in_array($payment['status'], ['paid', 'cancelled'], true)): ?>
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
                                                <?php $remainingAmount = max(0, (float)$payment['amount'] + (float)($payment['penalty_amount'] ?? 0) - (float)($payment['amount_paid'] ?? 0)); ?>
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
                            <?php elseif (($payment['target_role'] ?? 'student') === 'owner'): ?>
                            <span class="text-muted">Admin-issued owner charge</span>
                            <?php else: ?>
                            <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>

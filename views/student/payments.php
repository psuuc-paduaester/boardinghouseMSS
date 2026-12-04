<?php echo displayMessage(); ?>

<div class="row mb-4">
    <div class="col-12">
        <h4 class="font-heading">My Payments</h4>
    </div>
</div>

<?php foreach ($payment_qr_images as $houseId => $qrImages): ?>
<div class="card mb-4">
    <div class="card-header bg-white py-3"><h5 class="mb-0">Payment methods · <?php echo escape($qrImages['boarding_house_name'] ?? 'Boarding house'); ?></h5></div>
    <div class="card-body d-flex flex-wrap gap-4">
        <?php foreach (['gcash_qr_image' => 'GCash', 'bank_qr_image' => 'Bank transfer'] as $field => $label): ?>
        <?php if (!empty($qrImages[$field])): ?>
        <div>
            <h6><?php echo escape($label); ?></h6>
            <a href="<?php echo escape(imageStorageUrl($qrImages[$field])); ?>" target="_blank" rel="noopener">
                <img src="<?php echo escape(imageStorageUrl($qrImages[$field])); ?>" alt="<?php echo escape($label); ?> payment QR code" class="img-thumbnail" style="max-width: 220px; max-height: 220px">
            </a>
        </div>
        <?php endif; ?>
        <?php endforeach; ?>
    </div>
</div>
<?php endforeach; ?>

<div class="card mb-4">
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
                        <th>Payment proof</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($payments)): ?>
                    <tr><td colspan="10" class="text-center text-muted py-4">No approved payment requests to display</td></tr>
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
                        <td>
                            <?php if (!empty($payment['proof_image'])): ?><a class="btn btn-sm btn-outline-secondary mb-2" href="<?php echo BASE_URL; ?>/index.php?page=payment-proof&amp;id=<?php echo (int)$payment['id']; ?>">View proof</a><?php endif; ?>
                            <?php if (($payment['approval_status'] ?? '') === 'approved'
                                && in_array($payment['status'], ['unpaid', 'partial', 'overdue'], true)
                                && (in_array($payment['proof_status'] ?? 'none', ['none', 'rejected'], true)
                                    || (($payment['proof_status'] ?? '') === 'approved'
                                        && in_array($payment['status'], ['partial', 'overdue'], true)))): ?>
                            <?php $remainingAmount = max(0, (float)$payment['amount'] + (float)($payment['penalty_amount'] ?? 0) - (float)($payment['amount_paid'] ?? 0)); ?>
                            <?php if ($remainingAmount > 0): ?>
                            <?php if (($payment['proof_status'] ?? '') === 'rejected' && !empty($payment['proof_review_notes'])): ?><small class="d-block text-danger mb-2">Owner note: <?php echo escape($payment['proof_review_notes']); ?></small><?php endif; ?>
                            <?php if (($payment['proof_status'] ?? '') === 'approved'): ?><small class="d-block text-success mb-2">Your partial payment was confirmed. Submit proof for the remaining balance.</small><?php endif; ?>
                            <form method="POST" enctype="multipart/form-data" action="<?php echo BASE_URL; ?>/index.php?page=student/payments" class="d-grid gap-2">
                                <input type="hidden" name="form_action" value="submit_student_payment_proof">
                                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                <input type="hidden" name="payment_id" value="<?php echo (int)$payment['id']; ?>">
                                <label class="form-label small mb-0" for="proof_amount_<?php echo (int)$payment['id']; ?>">Amount paid (balance: <?php echo formatCurrency($remainingAmount); ?>)</label>
                                <input class="form-control form-control-sm" type="number" id="proof_amount_<?php echo (int)$payment['id']; ?>" name="proof_amount" min="0.01" max="<?php echo number_format($remainingAmount, 2, '.', ''); ?>" step="0.01" required>
                                <select class="form-select form-select-sm" name="payment_method" required>
                                    <option value="">Payment method</option><option value="GCash">GCash</option><option value="Bank Transfer">Bank transfer</option><option value="Cash">Cash</option><option value="Other">Other</option>
                                </select>
                                <input class="form-control form-control-sm" type="text" name="payment_method_other" maxlength="100" placeholder="Specify other method (if needed)">
                                <input class="form-control form-control-sm" type="text" name="reference_number" maxlength="100" placeholder="Reference number (optional)">
                                <input class="form-control form-control-sm" type="file" name="payment_proof" accept="application/pdf,image/jpeg,image/png,image/webp" required aria-label="Upload payment proof">
                                <button class="btn btn-sm btn-primary" type="submit">Submit proof to owner</button>
                            </form>
                            <?php endif; ?>
                            <?php elseif (($payment['proof_status'] ?? '') === 'submitted'): ?>
                            <?php echo getStatusBadge('Pending owner confirmation'); ?>
                            <?php elseif (($payment['proof_status'] ?? '') === 'approved'): ?>
                            <?php echo getStatusBadge('Owner confirmed'); ?>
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
<?php
$userRole = 'student';
include VIEW_PATH . 'partials/admin_bills.php';
?>

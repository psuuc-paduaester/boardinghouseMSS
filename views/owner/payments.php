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
    <div class="card-header bg-white py-3"><h5 class="mb-0">Student payment QR codes</h5></div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data" action="<?php echo BASE_URL; ?>/index.php?page=owner/payments" class="row g-3">
            <input type="hidden" name="form_action" value="update_owner_payment_qr">
            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
            <?php foreach (['gcash_qr_image' => 'GCash QR code', 'bank_qr_image' => 'Bank transfer QR code'] as $field => $label): ?>
            <div class="col-md-6">
                <label class="form-label" for="<?php echo escape($field); ?>"><?php echo escape($label); ?> (JPEG, PNG, GIF, or WebP; max 5 MB)</label>
                <?php if (!empty($payment_qr_images[$field])): ?>
                <div class="mb-2"><img src="<?php echo escape(imageStorageUrl($payment_qr_images[$field])); ?>" alt="<?php echo escape($label); ?>" class="img-thumbnail" style="max-width: 180px; max-height: 180px"></div>
                <?php endif; ?>

                <input class="form-control" type="file" id="<?php echo escape($field); ?>" name="<?php echo escape($field); ?>" accept="image/jpeg,image/png,image/gif,image/webp">
            </div>
            <?php endforeach; ?>
            <div class="col-12"><button class="btn btn-outline-primary" type="submit">Update QR codes</button><small class="text-muted ms-2">Leave a field empty to keep its current image.</small></div>
        </form>
    </div>
</div>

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
                        <th>Student proof</th>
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
                        <td>
                            <?php echo getStatusBadge($payment['proof_status'] ?? 'none'); ?>
                            <?php if (!empty($payment['proof_amount'])): ?><br><small><?php echo formatCurrency($payment['proof_amount']); ?></small><?php endif; ?>
                            <?php if (!empty($payment['payment_method'])): ?><br><small><?php echo escape($payment['payment_method'] === 'Other' ? ($payment['payment_method_other'] ?? 'Other') : $payment['payment_method']); ?></small><?php endif; ?>
                            <?php if (!empty($payment['reference_number'])): ?><br><small>Ref: <?php echo escape($payment['reference_number']); ?></small><?php endif; ?>
                        </td>
                        <td><?php echo getStatusBadge($payment['status']); ?></td>
                        <td><?php echo getStatusBadge($payment['approval_status']); ?><?php if (!empty($payment['review_notes'])): ?><br><small class="text-muted"><?php echo escape($payment['review_notes']); ?></small><?php endif; ?></td>
                        <td><?php if (!empty($payment['receipt_image'])): ?><a class="btn btn-sm btn-outline-secondary" href="<?php echo BASE_URL; ?>/index.php?page=payment-document&amp;id=<?php echo (int)$payment['id']; ?>">View</a><?php else: ?>-<?php endif; ?></td>
                        <td>
                            <?php if (($payment['target_role'] ?? 'student') === 'student' && ($payment['proof_status'] ?? '') === 'submitted'): ?>
                            <?php if (!empty($payment['proof_image'])): ?><a class="btn btn-sm btn-outline-primary mb-2" href="<?php echo BASE_URL; ?>/index.php?page=payment-proof&amp;id=<?php echo (int)$payment['id']; ?>">View proof</a><?php endif; ?>
                            <form method="POST" action="<?php echo BASE_URL; ?>/index.php?page=owner/payments" class="d-grid gap-2">
                                <input type="hidden" name="form_action" value="review_student_payment_proof">
                                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                <input type="hidden" name="payment_id" value="<?php echo (int)$payment['id']; ?>">
                                <textarea class="form-control form-control-sm" name="review_notes" rows="2" maxlength="2000" placeholder="Note to student (required if rejecting)"></textarea>
                                <button class="btn btn-sm btn-success" type="submit" name="decision" value="approved">Confirm payment</button>
                                <button class="btn btn-sm btn-outline-danger" type="submit" name="decision" value="rejected" onclick="return confirm('Reject this payment proof?')">Reject proof</button>
                            </form>
                            <?php elseif (($payment['target_role'] ?? 'student') === 'owner'): ?>
                            <span class="text-muted">Administration bill—reviewed by Admin</span>
                            <?php elseif (!empty($payment['proof_review_notes'])): ?>
                            <small class="text-muted"><?php echo escape($payment['proof_review_notes']); ?></small>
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

<?php
$userRole = 'owner';
include VIEW_PATH . 'partials/admin_bills.php';
?>

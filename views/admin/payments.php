<?php echo displayMessage(); ?>

<div class="row mb-4">
    <div class="col-12">
        <h4 class="font-heading">Payments</h4>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header bg-white py-3"><h5 class="mb-0">Post a Payment to a Student or Owner</h5></div>
    <div class="card-body">
        <form method="POST" action="<?php echo BASE_URL; ?>/index.php?page=admin/payments" class="row g-3">
            <input type="hidden" name="form_action" value="admin_create_charge">
            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
            <div class="col-md-4">
                <label class="form-label" for="target_role">Charge recipient type</label>
                <select class="form-select" name="target_role" id="target_role" required>
                    <option value="student">Student</option>
                    <option value="owner">Boarding-house owner</option>
                </select>
            </div>
            <div class="col-md-8" id="student_recipient_group">
                <label class="form-label" for="student_reservation_id">Student / approved reservation</label>
                <select class="form-select" name="student_reservation_id" id="student_reservation_id" required>
                    <option value="">Select student</option>
                    <?php foreach ($studentReservations as $reservation): ?>
                    <option value="<?php echo (int)$reservation['id']; ?>"><?php echo escape(trim(($reservation['student_first_name'] ?? '') . ' ' . ($reservation['student_last_name'] ?? ''))); ?> · <?php echo escape($reservation['student_id'] ?? ''); ?> · <?php echo escape($reservation['boarding_house_name'] ?? ''); ?> · Reservation #<?php echo (int)$reservation['id']; ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (empty($studentReservations)): ?><small class="text-muted">Only students with an approved reservation can be charged.</small><?php endif; ?>
            </div>
            <div class="col-md-8 d-none" id="owner_recipient_group">
                <label class="form-label" for="owner_boarding_house_id">Boarding house / owner</label>
                <select class="form-select" name="owner_boarding_house_id" id="owner_boarding_house_id" disabled>
                    <option value="">Select an owner</option>
                    <?php foreach ($ownerBoardingHouses as $house): ?>
                    <option value="<?php echo (int)$house['id']; ?>"><?php echo escape(trim(($house['owner_first_name'] ?? '') . ' ' . ($house['owner_last_name'] ?? ''))); ?> · <?php echo escape($house['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3 col-lg-2">
                <label class="form-label" for="admin_charge_amount">Amount</label>
                <input class="form-control" type="number" id="admin_charge_amount" name="amount" min="0.01" max="10000000" step="0.01" required>
            </div>
            <div class="col-md-3 col-lg-2">
                <label class="form-label" for="admin_charge_due_date">Due date</label>
                <input class="form-control" type="date" id="admin_charge_due_date" name="due_date" required>
            </div>
            <div class="col-md-3 col-lg-2">
                <label class="form-label" for="admin_charge_type">Payment type</label>
                <select class="form-select" name="payment_type" id="admin_charge_type" required>
                    <option value="other">Other / fee</option>
                    <option value="monthly">Monthly</option>
                    <option value="deposit">Deposit</option>
                    <option value="advance">Advance</option>
                </select>
            </div>
            <div class="col-md-9 col-lg-8">
                <label class="form-label" for="admin_charge_notes">Reason / description</label>
                <input class="form-control" type="text" name="notes" id="admin_charge_notes" maxlength="2000" placeholder="Explain why this payment is due">
            </div>
            <div class="col-12"><button class="btn btn-primary" type="submit"><i class="bi bi-send me-1"></i>Post payment to recipient</button></div>
        </form>
    </div>
</div>

<script>
(() => {
    const role = document.getElementById('target_role');
    const studentGroup = document.getElementById('student_recipient_group');
    const ownerGroup = document.getElementById('owner_recipient_group');
    const studentSelect = document.getElementById('student_reservation_id');
    const ownerSelect = document.getElementById('owner_boarding_house_id');
    if (!role || !studentGroup || !ownerGroup || !studentSelect || !ownerSelect) return;
    const toggleRecipient = () => {
        const ownerTarget = role.value === 'owner';
        studentGroup.classList.toggle('d-none', ownerTarget);
        ownerGroup.classList.toggle('d-none', !ownerTarget);
        studentSelect.disabled = ownerTarget;
        studentSelect.required = !ownerTarget;
        ownerSelect.disabled = !ownerTarget;
        ownerSelect.required = ownerTarget;
    };
    role.addEventListener('change', toggleRecipient);
    toggleRecipient();
})();
</script>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Recipient</th>
                        <th>Boarding House</th>
                        <th>Base Amount</th>
                        <th>Penalty</th>
                        <th>Total Due</th>
                        <th>Paid</th>
                        <th>Type</th>
                        <th>Due Date</th>
                        <th>Payment Status</th>
                        <th>Review</th>
                        <th>Document</th>
                        <th>Admin Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($payments)): ?>
                    <tr>
                        <td colspan="13" class="text-center text-muted py-4">No payments found</td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($payments as $pay): ?>
                    <tr>
                        <td>#<?php echo $pay['id']; ?></td>
                        <td><?php echo escape($pay['recipient_name'] ?? '-'); ?><br><small class="text-muted"><?php echo $pay['target_role'] === 'owner' ? 'Owner' : 'Student'; ?> · <?php echo escape($pay['student_id'] ?? ''); ?></small></td>
                        <td><?php echo escape($pay['boarding_house_name'] ?? '-'); ?></td>
                        <td><?php echo formatCurrency($pay['amount']); ?></td>
                        <td>
                            <?php echo formatCurrency($pay['penalty_amount'] ?? 0); ?>
                            <?php if (!empty($pay['penalty_note'])): ?><br><small class="text-muted"><?php echo escape($pay['penalty_note']); ?></small><?php endif; ?>
                            <?php if (!empty($pay['penalty_cancel_reason'])): ?><br><small class="text-muted">Cancelled: <?php echo escape($pay['penalty_cancel_reason']); ?></small><?php endif; ?>
                        </td>
                        <td><?php echo formatCurrency((float)$pay['amount'] + (float)($pay['penalty_amount'] ?? 0)); ?></td>
                        <td><?php echo formatCurrency($pay['amount_paid'] ?? 0); ?></td>
                        <td><?php echo escape(ucfirst($pay['payment_type'] ?? '')); ?></td>
                        <td><?php echo formatDate($pay['due_date']); ?></td>
                        <td><?php echo getStatusBadge($pay['status']); ?></td>
                        <td><?php echo getStatusBadge($pay['approval_status']); ?><?php if (!empty($pay['review_notes'])): ?><br><small class="text-muted"><?php echo escape($pay['review_notes']); ?></small><?php endif; ?></td>
                        <td>
                            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#viewPay<?php echo (int)$pay['id']; ?>" aria-label="View payment details">Details</button>
                            <?php if (!empty($pay['receipt_image'])): ?>
                            <a class="btn btn-sm btn-outline-secondary" href="<?php echo BASE_URL; ?>/index.php?page=payment-document&amp;id=<?php echo (int)$pay['id']; ?>">Receipt</a>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($pay['approval_status'] === 'pending'): ?>
                            <form method="POST" action="<?php echo BASE_URL; ?>/index.php?page=admin/payments" class="d-grid gap-2">
                                <input type="hidden" name="form_action" value="review_payment">
                                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                <input type="hidden" name="payment_id" value="<?php echo (int)$pay['id']; ?>">
                                <input type="hidden" name="decision" value="">
                                <textarea class="form-control form-control-sm" name="review_notes" rows="1" maxlength="2000" placeholder="Review note (optional)"></textarea>
                                <div class="d-flex gap-1">
                                    <button class="btn btn-sm btn-success" type="submit" onclick="this.form.elements.decision.value='approved'">Approve</button>
                                    <button class="btn btn-sm btn-outline-danger" type="submit" onclick="this.form.elements.decision.value='rejected'">Reject</button>
                                </div>
                            </form>
                            <?php endif; ?>

                            <?php if ($pay['approval_status'] === 'approved' && !in_array($pay['status'], ['paid', 'cancelled'], true) && (float)($pay['penalty_amount'] ?? 0) <= 0): ?>
                            <form method="POST" action="<?php echo BASE_URL; ?>/index.php?page=admin/payments" class="d-grid gap-2 mt-2">
                                <input type="hidden" name="form_action" value="manage_payment_penalty">
                                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                <input type="hidden" name="payment_id" value="<?php echo (int)$pay['id']; ?>">
                                <input type="hidden" name="decision" value="apply">
                                <input class="form-control form-control-sm" type="number" name="penalty_amount" min="0.01" max="1000000" step="0.01" placeholder="Penalty amount" required>
                                <input class="form-control form-control-sm" type="text" name="reason" maxlength="500" placeholder="Penalty reason" required>
                                <button class="btn btn-sm btn-warning" type="submit" onclick="return confirm('Apply this penalty to the payment?')">Apply Penalty</button>
                            </form>
                            <?php elseif ($pay['approval_status'] === 'approved' && (float)($pay['penalty_amount'] ?? 0) > 0 && (float)($pay['amount_paid'] ?? 0) <= (float)$pay['amount']): ?>
                            <form method="POST" action="<?php echo BASE_URL; ?>/index.php?page=admin/payments" class="d-grid gap-2 mt-2">
                                <input type="hidden" name="form_action" value="manage_payment_penalty">
                                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                <input type="hidden" name="payment_id" value="<?php echo (int)$pay['id']; ?>">
                                <input type="hidden" name="decision" value="cancel">
                                <input class="form-control form-control-sm" type="text" name="reason" maxlength="500" placeholder="Cancellation reason" required>
                                <button class="btn btn-sm btn-outline-danger" type="submit" onclick="return confirm('Cancel the unpaid penalty?')">Cancel Penalty</button>
                            </form>
                            <?php elseif ($pay['approval_status'] === 'approved' && (float)($pay['penalty_amount'] ?? 0) > 0): ?>
                            <small class="text-muted d-block mt-2">Penalty has been partly or fully settled and cannot be cancelled.</small>
                            <?php endif; ?>

                            <?php if (($pay['target_role'] ?? 'student') === 'owner' && $pay['approval_status'] === 'approved' && $pay['status'] !== 'paid' && $pay['status'] !== 'cancelled'): ?>
                            <?php $adminRemaining = max(0, (float)$pay['amount'] + (float)($pay['penalty_amount'] ?? 0) - (float)($pay['amount_paid'] ?? 0)); ?>
                            <form method="POST" action="<?php echo BASE_URL; ?>/index.php?page=admin/payments" class="d-grid gap-2 mt-2">
                                <input type="hidden" name="form_action" value="admin_record_owner_payment">
                                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                <input type="hidden" name="payment_id" value="<?php echo (int)$pay['id']; ?>">
                                <input class="form-control form-control-sm" type="number" name="amount" min="0.01" max="<?php echo number_format($adminRemaining, 2, '.', ''); ?>" step="0.01" value="<?php echo number_format($adminRemaining, 2, '.', ''); ?>" aria-label="Amount received" required>
                                <select class="form-select form-select-sm" name="payment_method" aria-label="Payment method"><option>Cash</option><option>GCash</option><option>Bank Transfer</option><option>Other</option></select>
                                <input class="form-control form-control-sm" type="text" name="reference_number" maxlength="100" placeholder="Reference (optional)">
                                <button class="btn btn-sm btn-success" type="submit">Record owner payment</button>
                            </form>
                            <?php endif; ?>

                            <?php if (($pay['approval_status'] !== 'approved' && $pay['approval_status'] !== 'pending')
                                || ($pay['approval_status'] === 'approved' && in_array($pay['status'], ['paid', 'cancelled'], true) && (float)($pay['penalty_amount'] ?? 0) <= 0)): ?>-<?php endif; ?>
                        </td>
                    </tr>
                    
                    <div class="modal fade" id="viewPay<?php echo $pay['id']; ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Payment #<?php echo $pay['id']; ?></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <p><strong>Recipient:</strong> <?php echo escape($pay['recipient_name'] ?? '-'); ?> (<?php echo escape($pay['target_role'] ?? 'student'); ?>)</p>
                                    <p><strong>Boarding House:</strong> <?php echo escape($pay['boarding_house_name'] ?? '-'); ?></p>
                                    <p><strong>Amount:</strong> <?php echo formatCurrency($pay['amount']); ?></p>
                                    <p><strong>Penalty:</strong> <?php echo formatCurrency($pay['penalty_amount'] ?? 0); ?></p>
                                    <p><strong>Total Due:</strong> <?php echo formatCurrency((float)$pay['amount'] + (float)($pay['penalty_amount'] ?? 0)); ?></p>
                                    <p><strong>Amount Paid:</strong> <?php echo formatCurrency($pay['amount_paid'] ?? 0); ?></p>
                                    <p><strong>Type:</strong> <?php echo escape(ucfirst($pay['payment_type'] ?? '')); ?></p>
                                    <p><strong>Due Date:</strong> <?php echo formatDate($pay['due_date']); ?></p>
                                    <p><strong>Paid Date:</strong> <?php echo !empty($pay['paid_date']) ? formatDate($pay['paid_date']) : '-'; ?></p>
                                    <p><strong>Status:</strong> <?php echo getStatusBadge($pay['status']); ?></p>
                                    <p><strong>Admin review:</strong> <?php echo getStatusBadge($pay['approval_status']); ?></p>
                                    <?php if (!empty($pay['notes'])): ?><p><strong>Owner note:</strong> <?php echo nl2br(escape($pay['notes'])); ?></p><?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

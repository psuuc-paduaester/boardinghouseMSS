<?php
$adminBills = $admin_bills ?? [];
$adminGcashPath = 'Admin_PayMethod/QR1.JPG';
$adminBankPath = 'Admin_PayMethod/BT1.JPG';
$adminGcashUrl = resolveStoredImagePath($adminGcashPath) ? imageStorageUrl($adminGcashPath) : '';
$adminBankUrl = resolveStoredImagePath($adminBankPath) ? imageStorageUrl($adminBankPath) : '';
?>
<div class="card mb-4">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0">Bills from Administration</h5>
    </div>
    <div class="card-body">
        <p class="text-muted">These bills are payable to the administration, separate from owner-issued boarding-house charges. Payment is confirmed after an administrator reviews your proof.</p>
        <?php if (empty($adminBills)): ?>
        <p class="text-muted mb-0">You have no bills from administration.</p>
        <?php else: ?>
        <?php
        $hasPayableAdminBill = false;
        foreach ($adminBills as $adminBill) {
            if (in_array($adminBill['display_status'], ['unpaid', 'overdue'], true)
                && in_array($adminBill['proof_status'], ['none', 'rejected'], true)) {
                $hasPayableAdminBill = true;
                break;
            }
        }
        ?>
        <?php if ($hasPayableAdminBill): ?>
        <div class="row g-3 mb-4">
            <?php if ($adminGcashUrl !== ''): ?>
            <div class="col-md-6">
                <div class="border rounded p-3 h-100">
                    <div class="fw-semibold mb-2">Admin QR payment</div>
                    <img class="img-fluid" src="<?php echo escape($adminGcashUrl); ?>" alt="Administration payment QR code" style="max-width:220px">
                </div>
            </div>
            <?php endif; ?>
            <?php if ($adminBankUrl !== ''): ?>
            <div class="col-md-6">
                <div class="border rounded p-3 h-100">
                    <div class="fw-semibold mb-2">Admin bank transfer QR</div>
                    <img class="img-fluid" src="<?php echo escape($adminBankUrl); ?>" alt="Administration bank transfer QR code" style="max-width:220px">
                </div>
            </div>
            <?php endif; ?>
            <?php if ($adminGcashUrl === '' && $adminBankUrl === ''): ?>
            <div class="col-12"><div class="alert alert-warning mb-0">Administration payment QR images are unavailable. Contact an administrator before paying.</div></div>
            <?php endif; ?>
        </div>
        <?php endif; ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr><th>Bill</th><th>Amount</th><th>Due date</th><th>Status</th><th>Proof review</th><th>Payment</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($adminBills as $adminBill): ?>
                    <?php
                    $billStatus = $adminBill['display_status'] ?? $adminBill['status'];
                    $canPayAdminBill = in_array($billStatus, ['unpaid', 'overdue'], true)
                        && in_array($adminBill['proof_status'], ['none', 'rejected'], true);
                    ?>
                    <tr>
                        <td>
                            <strong><?php echo escape($adminBill['title']); ?></strong>
                            <?php if (!empty($adminBill['description'])): ?><div class="small text-muted"><?php echo nl2br(escape($adminBill['description'])); ?></div><?php endif; ?>
                            <?php if ((float)$adminBill['amount_paid'] > 0): ?><div class="small text-muted">Paid: <?php echo formatCurrency($adminBill['amount_paid']); ?></div><?php endif; ?>
                        </td>
                        <td><?php echo formatCurrency($adminBill['amount']); ?></td>
                        <td><?php echo formatDate($adminBill['due_date']); ?></td>
                        <td><?php echo getStatusBadge($billStatus); ?></td>
                        <td>
                            <?php echo getStatusBadge($adminBill['proof_status']); ?>
                            <?php if (!empty($adminBill['review_notes'])): ?><div class="small text-muted"><?php echo escape($adminBill['review_notes']); ?></div><?php endif; ?>
                            <?php if (!empty($adminBill['proof_image'])): ?><a class="small" href="<?php echo BASE_URL; ?>/index.php?page=admin-bill-proof&amp;id=<?php echo (int)$adminBill['id']; ?>">View submitted proof</a><?php endif; ?>
                        </td>
                        <td>
                            <?php if ($canPayAdminBill): ?>
                            <form method="POST" enctype="multipart/form-data" action="<?php echo BASE_URL; ?>/index.php?page=<?php echo $userRole === 'owner' ? 'owner/payments' : 'student/payments'; ?>" class="d-grid gap-2 admin-bill-payment-form">
                                <input type="hidden" name="form_action" value="submit_admin_bill_proof">
                                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                <input type="hidden" name="bill_id" value="<?php echo (int)$adminBill['id']; ?>">
                                <select class="form-select form-select-sm admin-bill-payment-method" name="payment_method" required>
                                    <option value="">Payment method</option>
                                    <option value="GCash">GCash</option>
                                    <option value="Bank Transfer">Bank Transfer</option>
                                    <option value="Cash">Cash</option>
                                    <option value="Other">Other</option>
                                </select>
                                <input class="form-control form-control-sm admin-bill-other-method d-none" name="payment_method_other" maxlength="100" placeholder="Specify other method">
                                <input class="form-control form-control-sm" name="reference_number" maxlength="100" placeholder="Reference number (optional)">
                                <input class="form-control form-control-sm" type="file" name="payment_proof" accept="application/pdf,image/jpeg,image/png,image/webp" required aria-label="Upload payment proof">
                                <button class="btn btn-sm btn-primary" type="submit">Submit proof for review</button>
                            </form>
                            <?php elseif ($adminBill['proof_status'] === 'submitted'): ?>
                            <span class="text-muted">Awaiting admin review</span>
                            <?php elseif ($billStatus === 'paid'): ?>
                            <span class="text-success">Payment confirmed</span>
                            <?php else: ?>
                            <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>
<script>
document.querySelectorAll('.admin-bill-payment-form').forEach(function(form) {
    var method = form.querySelector('.admin-bill-payment-method');
    var otherMethod = form.querySelector('.admin-bill-other-method');
    method.addEventListener('change', function() {
        var showOther = method.value === 'Other';
        otherMethod.classList.toggle('d-none', !showOther);
        otherMethod.required = showOther;
    });
});
</script>

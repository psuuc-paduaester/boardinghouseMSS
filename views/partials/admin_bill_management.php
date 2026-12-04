<div class="card mb-4">
    <div class="card-header bg-white py-3"><h5 class="mb-0">Issue a bill payable to administration</h5></div>
    <div class="card-body">
        <p class="text-muted">The amount and due date apply to each selected active student or owner. These bills are separate from owner-issued student charges.</p>
        <?php if (empty($billable_users)): ?>
        <p class="text-muted mb-0">There are no active student or owner accounts to bill.</p>
        <?php else: ?>
        <form method="POST" action="<?php echo BASE_URL; ?>/index.php?page=admin/payments" class="row g-3">
            <input type="hidden" name="form_action" value="create_admin_bills">
            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
            <input type="hidden" name="bill_batch_token" value="<?php echo escape($bill_batch_token); ?>">
            <div class="col-12">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="bill_all" value="1" id="bill_all_recipients">
                    <label class="form-check-label" for="bill_all_recipients">Bill all active students and owners</label>
                </div>
            </div>
            <div class="col-lg-6">
                <label class="form-label" for="bill_recipients">Or select individual recipients</label>
                <select class="form-select" name="recipient_user_ids[]" id="bill_recipients" multiple size="7" required>
                    <?php foreach ($billable_users as $billable_user): ?>
                    <option value="<?php echo (int)$billable_user['id']; ?>"><?php echo escape(ucfirst($billable_user['role']) . ' · ' . $billable_user['display_name'] . ' · ' . $billable_user['email']); ?></option>
                    <?php endforeach; ?>
                </select>
                <small class="form-text text-muted">Use Ctrl or Command to select multiple individual accounts.</small>
            </div>
            <div class="col-lg-6">
                <div class="mb-3">
                    <label class="form-label" for="bill_title">Bill title</label>
                    <input class="form-control" type="text" name="bill_title" id="bill_title" maxlength="150" required>
                </div>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <label class="form-label" for="bill_amount">Amount per recipient</label>
                        <input class="form-control" type="number" name="bill_amount" id="bill_amount" min="0.01" max="10000000" step="0.01" required>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label" for="bill_due_date">Due date</label>
                        <input class="form-control" type="date" name="bill_due_date" id="bill_due_date" min="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <label class="form-label" for="bill_description">Details (optional)</label>
                <textarea class="form-control" name="bill_description" id="bill_description" rows="2" maxlength="2000"></textarea>
            </div>
            <div class="col-12"><button class="btn btn-primary" type="submit" onclick="return confirm('Issue this bill to the selected recipient(s)?')"><i class="bi bi-send me-1"></i>Issue bill</button></div>
        </form>
        <script>
        (function() {
            var allRecipients = document.getElementById('bill_all_recipients');
            var recipients = document.getElementById('bill_recipients');
            allRecipients.addEventListener('change', function() {
                recipients.disabled = allRecipients.checked;
                recipients.required = !allRecipients.checked;
                if (allRecipients.checked) {
                    Array.from(recipients.options).forEach(function(option) { option.selected = false; });
                }
            });
        })();
        </script>
        <?php endif; ?>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header bg-white py-3"><h5 class="mb-0">Administration bill proof review</h5></div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Recipient</th><th>Bill</th><th>Amount</th><th>Due</th><th>Status</th><th>Proof</th><th>Review</th></tr></thead>
                <tbody>
                    <?php if (empty($admin_bills)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">No administration bills have been issued.</td></tr>
                    <?php else: foreach ($admin_bills as $admin_bill): ?>
                    <tr>
                        <td><?php echo escape($admin_bill['recipient_name']); ?><br><small class="text-muted"><?php echo escape(ucfirst($admin_bill['recipient_role']) . ' · ' . $admin_bill['recipient_email']); ?></small></td>
                        <td><?php echo escape($admin_bill['title']); ?><?php if (!empty($admin_bill['description'])): ?><div class="small text-muted"><?php echo escape($admin_bill['description']); ?></div><?php endif; ?></td>
                        <td><?php echo formatCurrency($admin_bill['amount']); ?></td>
                        <td><?php echo formatDate($admin_bill['due_date']); ?></td>
                        <td><?php echo getStatusBadge($admin_bill['display_status']); ?></td>
                        <td><?php echo getStatusBadge($admin_bill['proof_status']); ?><?php if (!empty($admin_bill['proof_image'])): ?><br><a class="small" href="<?php echo BASE_URL; ?>/index.php?page=admin-bill-proof&amp;id=<?php echo (int)$admin_bill['id']; ?>">View proof</a><?php endif; ?></td>
                        <td>
                            <?php if ($admin_bill['proof_status'] === 'submitted'): ?>
                            <form method="POST" action="<?php echo BASE_URL; ?>/index.php?page=admin/payments" class="d-grid gap-2">
                                <input type="hidden" name="form_action" value="review_admin_bill_proof">
                                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                <input type="hidden" name="bill_id" value="<?php echo (int)$admin_bill['id']; ?>">
                                <textarea class="form-control form-control-sm" name="review_notes" rows="1" maxlength="2000" placeholder="Review note (optional)"></textarea>
                                <div class="d-flex gap-1">
                                    <button class="btn btn-sm btn-success" name="decision" value="approved" type="submit">Confirm admin bill</button>
                                    <button class="btn btn-sm btn-outline-danger" name="decision" value="rejected" type="submit">Reject proof</button>
                                </div>
                            </form>
                            <?php elseif (!empty($admin_bill['review_notes'])): ?>
                            <small class="text-muted"><?php echo escape($admin_bill['review_notes']); ?></small>
                            <?php else: ?>-<?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

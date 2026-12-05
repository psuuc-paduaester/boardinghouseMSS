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
                <label class="form-label" for="bill_recipient_scope">Recipients</label>
                <select class="form-select" name="recipient_scope" id="bill_recipient_scope" required>
                    <option value="" selected disabled>Choose who to bill</option>
                    <option value="all">All active students and owners</option>
                    <option value="students">All active students</option>
                    <option value="owners">All active owners</option>
                    <option value="selected">Select specific recipients</option>
                </select>
                <div id="bill_specific_recipients" class="mt-3" hidden>
                    <details>
                        <summary class="btn btn-outline-secondary w-100 text-start" id="bill_recipient_summary">Choose specific recipients</summary>
                        <div class="border rounded p-3 mt-2" style="max-height: 18rem; overflow-y: auto;">
                            <label class="form-label" for="bill_recipient_search">Filter by name or email</label>
                            <input class="form-control mb-3" type="search" id="bill_recipient_search" autocomplete="off">
                            <?php foreach (['student' => 'Students', 'owner' => 'Owners'] as $recipientRole => $recipientLabel): ?>
                            <fieldset class="mb-3">
                                <legend class="fs-6"><?php echo escape($recipientLabel); ?></legend>
                                <?php foreach ($billable_users as $billable_user): ?>
                                <?php if ($billable_user['role'] !== $recipientRole) { continue; } ?>
                                <?php $recipientSearch = strtolower($billable_user['display_name'] . ' ' . $billable_user['email']); ?>
                                <label class="form-check mb-1" data-recipient-option data-search="<?php echo escape($recipientSearch); ?>">
                                    <input class="form-check-input" type="checkbox" name="recipient_user_ids[]" value="<?php echo (int)$billable_user['id']; ?>" data-recipient-checkbox>
                                    <span class="form-check-label"><?php echo escape($billable_user['display_name'] . ' · ' . $billable_user['email']); ?></span>
                                </label>
                                <?php endforeach; ?>
                            </fieldset>
                            <?php endforeach; ?>
                        </div>
                    </details>
                    <small class="form-text text-muted">Select one or more active students and/or owners. Leave unchecked anyone who should not receive this bill.</small>
                </div>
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
            <div class="col-12"><button class="btn btn-primary" type="submit"><i class="bi bi-send me-1"></i>Issue bill</button></div>
        </form>
        <script>
        (function() {
            var form = document.getElementById('bill_recipient_scope').form;
            var scope = document.getElementById('bill_recipient_scope');
            var specificRecipients = document.getElementById('bill_specific_recipients');
            var recipientSummary = document.getElementById('bill_recipient_summary');
            var recipientSearch = document.getElementById('bill_recipient_search');
            var recipientOptions = Array.from(specificRecipients.querySelectorAll('[data-recipient-option]'));
            var recipientCheckboxes = Array.from(specificRecipients.querySelectorAll('[data-recipient-checkbox]'));

            function updateRecipientSummary() {
                var selectedCount = recipientCheckboxes.filter(function(checkbox) {
                    return checkbox.checked;
                }).length;
                recipientSummary.textContent = selectedCount
                    ? selectedCount + ' recipient' + (selectedCount === 1 ? '' : 's') + ' selected'
                    : 'Choose specific recipients';
                scope.setCustomValidity(scope.value === 'selected' && selectedCount === 0
                    ? 'Select at least one specific recipient.'
                    : '');
            }

            function syncRecipientControls() {
                var selectingSpecific = scope.value === 'selected';
                specificRecipients.hidden = !selectingSpecific;
                recipientCheckboxes.forEach(function(checkbox) {
                    checkbox.disabled = !selectingSpecific;
                });
                recipientSearch.disabled = !selectingSpecific;
                if (!selectingSpecific) {
                    recipientCheckboxes.forEach(function(checkbox) {
                        checkbox.checked = false;
                    });
                    specificRecipients.querySelector('details').open = false;
                }
                updateRecipientSummary();
            }

            scope.addEventListener('change', syncRecipientControls);
            recipientCheckboxes.forEach(function(checkbox) {
                checkbox.addEventListener('change', updateRecipientSummary);
            });
            recipientSearch.addEventListener('input', function() {
                var search = recipientSearch.value.trim().toLowerCase();
                recipientOptions.forEach(function(option) {
                    option.hidden = option.getAttribute('data-search').indexOf(search) === -1;
                });
            });
            syncRecipientControls();
            form.addEventListener('submit', function(event) {
                updateRecipientSummary();
                if (!form.reportValidity()) {
                    event.preventDefault();
                    return;
                }
                if (!window.confirm('Issue this bill to the chosen recipient group?')) {
                    event.preventDefault();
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

<?php echo displayMessage(); ?>

<div class="row mb-4">
    <div class="col-12">
        <h4 class="font-heading">Reports</h4>
        <p class="text-muted">Generate and view system reports</p>
    </div>
</div>

<?php
$activeHouseCount = count(array_filter($adminReportHouses, static function ($house) {
    return ($house['accreditation_status'] ?? '') === 'approved' && !empty($house['is_active']);
}));
$paidTotal = 0;
$adminBillCollectedTotal = 0;
$studentFinancials = [];
$studentByUserId = [];
foreach ($adminReportStudents as $student) {
    $studentFinancials[(int)$student['id']] = [
        'owner_charges' => 0,
        'owner_collected' => 0,
        'owner_balance' => 0,
        'owner_overdue' => 0,
        'pending_owner_charges' => 0,
        'owner_proofs_pending' => 0,
        'admin_bills' => 0,
        'admin_bill_paid' => 0,
        'admin_bill_balance' => 0,
        'admin_bill_overdue' => 0,
        'admin_proofs_pending' => 0,
        'reservations_pending' => 0,
        'reservations_approved' => 0
    ];
    $studentByUserId[(int)$student['user_id']] = (int)$student['id'];
}

$ownerFinancials = [];
$ownerByUserId = [];
$ownerByHouseId = [];
$ownerNamesById = [];
foreach ($adminReportOwners as $owner) {
    $ownerId = (int)$owner['id'];
    $ownerNamesById[$ownerId] = trim(($owner['first_name'] ?? '') . ' ' . ($owner['last_name'] ?? ''));
    $ownerFinancials[$ownerId] = [
        'student_charges' => 0,
        'student_collected' => 0,
        'student_balance' => 0,
        'student_overdue' => 0,
        'pending_charges' => 0,
        'student_proofs_pending' => 0,
        'admin_bills' => 0,
        'admin_bill_paid' => 0,
        'admin_bill_balance' => 0,
        'admin_bill_overdue' => 0,
        'admin_proofs_pending' => 0,
        'legacy_admin_charges' => 0,
        'legacy_admin_paid' => 0,
        'legacy_admin_balance' => 0,
        'house_names' => [],
        'active_houses' => 0
    ];
    $ownerByUserId[(int)$owner['user_id']] = $ownerId;
}
foreach ($adminReportHouses as $house) {
    $ownerId = (int)$house['owner_id'];
    $houseId = (int)$house['id'];
    $ownerByHouseId[$houseId] = $ownerId;
    if (isset($ownerFinancials[$ownerId])) {
        $ownerFinancials[$ownerId]['house_names'][] = $house['name'];
        if (($house['accreditation_status'] ?? '') === 'approved' && !empty($house['is_active'])) {
            $ownerFinancials[$ownerId]['active_houses']++;
        }
    }
}

foreach ($adminReportPayments as $payment) {
    $targetRole = $payment['target_role'] ?? 'student';
    $isApproved = ($payment['approval_status'] ?? '') === 'approved';
    $isPendingApproval = ($payment['approval_status'] ?? '') === 'pending';
    $isCancelled = ($payment['status'] ?? '') === 'cancelled';
    $amountPaid = (float)($payment['amount_paid'] ?? 0);

    if ($targetRole === 'student') {
        $studentId = (int)($payment['student_profile_id'] ?? 0);
        $ownerId = $ownerByHouseId[(int)($payment['boarding_house_id'] ?? 0)] ?? 0;
        if ($isApproved && !$isCancelled) {
            $chargeAmount = (float)($payment['amount'] ?? 0) + (float)($payment['penalty_amount'] ?? 0);
            $balance = max(0, $chargeAmount - $amountPaid);
            $paidTotal += $amountPaid;
            if (isset($studentFinancials[$studentId])) {
                $studentFinancials[$studentId]['owner_charges'] += $chargeAmount;
                $studentFinancials[$studentId]['owner_collected'] += $amountPaid;
                $studentFinancials[$studentId]['owner_balance'] += $balance;
                if (($payment['status'] ?? '') === 'overdue') {
                    $studentFinancials[$studentId]['owner_overdue'] += $balance;
                }
            }
            if (isset($ownerFinancials[$ownerId])) {
                $ownerFinancials[$ownerId]['student_charges'] += $chargeAmount;
                $ownerFinancials[$ownerId]['student_collected'] += $amountPaid;
                $ownerFinancials[$ownerId]['student_balance'] += $balance;
                if (($payment['status'] ?? '') === 'overdue') {
                    $ownerFinancials[$ownerId]['student_overdue'] += $balance;
                }
            }
        } elseif ($isPendingApproval) {
            if (isset($studentFinancials[$studentId])) {
                $studentFinancials[$studentId]['pending_owner_charges']++;
            }
            if (isset($ownerFinancials[$ownerId])) {
                $ownerFinancials[$ownerId]['pending_charges']++;
            }
        }
        if (($payment['proof_status'] ?? '') === 'submitted') {
            if (isset($studentFinancials[$studentId])) {
                $studentFinancials[$studentId]['owner_proofs_pending']++;
            }
            if (isset($ownerFinancials[$ownerId])) {
                $ownerFinancials[$ownerId]['student_proofs_pending']++;
            }
        }
    } elseif ($targetRole === 'owner') {
        $ownerId = (int)($payment['owner_id'] ?? 0);
        if (isset($ownerFinancials[$ownerId]) && $isApproved && !$isCancelled) {
            $legacyCharge = (float)($payment['amount'] ?? 0) + (float)($payment['penalty_amount'] ?? 0);
            $ownerFinancials[$ownerId]['legacy_admin_charges'] += $legacyCharge;
            $ownerFinancials[$ownerId]['legacy_admin_paid'] += $amountPaid;
            $ownerFinancials[$ownerId]['legacy_admin_balance'] += max(0, $legacyCharge - $amountPaid);
        }
    }
}

$adminReservationStatuses = ['pending', 'approved', 'rejected', 'cancelled', 'terminated', 'completed', 'expired'];
$adminReservationCounts = array_fill_keys($adminReservationStatuses, 0);
foreach ($adminReportReservations as $reservation) {
    if (isset($adminReservationCounts[$reservation['status']])) {
        $adminReservationCounts[$reservation['status']]++;
    }
    $studentId = (int)($reservation['student_id'] ?? 0);
    if (isset($studentFinancials[$studentId])) {
        $status = $reservation['status'] ?? '';
        if ($status === 'pending') {
            $studentFinancials[$studentId]['reservations_pending']++;
        } elseif ($status === 'approved') {
            $studentFinancials[$studentId]['reservations_approved']++;
        }
    }
}
$adminReservationTotal = count($adminReportReservations);
$adminMonthlyCollections = [];
$reportCurrentMonth = new DateTimeImmutable('first day of this month');
for ($offset = 5; $offset >= 0; $offset--) {
    $month = $reportCurrentMonth->modify('-' . $offset . ' months');
    $adminMonthlyCollections[$month->format('Y-m')] = ['label' => $month->format('M Y'), 'amount' => 0];
}
foreach ($adminReportPayments as $payment) {
    if (($payment['target_role'] ?? 'student') !== 'student'
        || ($payment['approval_status'] ?? '') !== 'approved'
        || ($payment['status'] ?? '') !== 'paid'
        || empty($payment['paid_date'])) {
        continue;
    }
    $monthKey = date('Y-m', strtotime($payment['paid_date']));
    if (isset($adminMonthlyCollections[$monthKey])) {
        $adminMonthlyCollections[$monthKey]['amount'] += (float)($payment['amount_paid'] ?? 0);
    }
}
$adminMaxCollection = max(1, max(array_column($adminMonthlyCollections, 'amount')));

foreach ($adminReportAdminBills as $bill) {
    $recipientId = (int)($bill['recipient_user_id'] ?? 0);
    $amount = (float)($bill['amount'] ?? 0);
    $amountPaid = (float)($bill['amount_paid'] ?? 0);
    $balance = max(0, $amount - $amountPaid);
    $adminBillCollectedTotal += $amountPaid;
    if (($bill['recipient_role'] ?? '') === 'student' && isset($studentByUserId[$recipientId])) {
        $studentId = $studentByUserId[$recipientId];
        $studentFinancials[$studentId]['admin_bills'] += $amount;
        $studentFinancials[$studentId]['admin_bill_paid'] += $amountPaid;
        $studentFinancials[$studentId]['admin_bill_balance'] += $balance;
        if (($bill['display_status'] ?? '') === 'overdue') {
            $studentFinancials[$studentId]['admin_bill_overdue'] += $balance;
        }
        if (($bill['proof_status'] ?? '') === 'submitted') {
            $studentFinancials[$studentId]['admin_proofs_pending']++;
        }
    } elseif (($bill['recipient_role'] ?? '') === 'owner' && isset($ownerByUserId[$recipientId])) {
        $ownerId = $ownerByUserId[$recipientId];
        $ownerFinancials[$ownerId]['admin_bills'] += $amount;
        $ownerFinancials[$ownerId]['admin_bill_paid'] += $amountPaid;
        $ownerFinancials[$ownerId]['admin_bill_balance'] += $balance;
        if (($bill['display_status'] ?? '') === 'overdue') {
            $ownerFinancials[$ownerId]['admin_bill_overdue'] += $balance;
        }
        if (($bill['proof_status'] ?? '') === 'submitted') {
            $ownerFinancials[$ownerId]['admin_proofs_pending']++;
        }
    }
}
?>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-2"><div class="card h-100"><div class="card-body">
        <div class="text-muted small">Students</div>
        <div class="fs-4 fw-semibold"><?php echo count($adminReportStudents); ?></div>
    </div></div></div>
    <div class="col-sm-6 col-xl-2"><div class="card h-100"><div class="card-body">
        <div class="text-muted small">Active boarding houses</div>
        <div class="fs-4 fw-semibold"><?php echo $activeHouseCount; ?></div>
        <div class="small text-muted"><?php echo count($adminReportHouses); ?> registered in total</div>
    </div></div></div>
    <div class="col-sm-6 col-xl-2"><div class="card h-100"><div class="card-body">
        <div class="text-muted small">Reservations</div>
        <div class="fs-4 fw-semibold"><?php echo $adminReservationTotal; ?></div>
        <div class="small text-muted"><?php echo $adminReservationCounts['pending']; ?> awaiting review</div>
    </div></div></div>
    <div class="col-sm-6 col-xl-2"><div class="card h-100"><div class="card-body">
        <div class="text-muted small">Owners</div>
        <div class="fs-4 fw-semibold"><?php echo count($adminReportOwners); ?></div>
    </div></div></div>
    <div class="col-sm-6 col-xl-2"><div class="card h-100"><div class="card-body">
        <div class="text-muted small">Confirmed owner collections</div>
        <div class="fs-4 fw-semibold"><?php echo formatCurrency($paidTotal); ?></div>
    </div></div></div>
    <div class="col-sm-6 col-xl-2"><div class="card h-100"><div class="card-body">
        <div class="text-muted small">Administration bill collections</div>
        <div class="fs-4 fw-semibold"><?php echo formatCurrency($adminBillCollectedTotal); ?></div>
    </div></div></div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <section class="card h-100">
            <div class="card-header bg-white py-3"><h5 class="mb-0 font-heading">Monthly fully settled owner charges</h5></div>
            <div class="card-body">
                <div class="d-flex align-items-end justify-content-around gap-2" style="height: 230px" role="img" aria-label="Bar chart showing monthly collections for the last six months">
                    <?php foreach ($adminMonthlyCollections as $month): ?>
                    <?php $barHeight = $month['amount'] > 0 ? max(5, (int)round($month['amount'] / $adminMaxCollection * 100)) : 0; ?>
                    <div class="d-flex flex-column align-items-center justify-content-end h-100 flex-fill">
                        <span class="small text-muted mb-1"><?php echo formatCurrency($month['amount']); ?></span>
                        <div class="bg-primary rounded-top w-75" style="height: <?php echo $barHeight; ?>%; min-height: <?php echo $month['amount'] > 0 ? '4px' : '0'; ?>"></div>
                        <span class="small text-muted mt-2 text-center"><?php echo escape($month['label']); ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    </div>
    <div class="col-lg-5">
        <section class="card h-100">
            <div class="card-header bg-white py-3"><h5 class="mb-0 font-heading">Reservation status</h5></div>
            <div class="card-body">
                <?php foreach ($adminReservationCounts as $status => $count): ?>
                <?php $percent = $adminReservationTotal > 0 ? (int)round($count / $adminReservationTotal * 100) : 0; ?>
                <div class="mb-3">
                    <div class="d-flex justify-content-between small mb-1">
                        <span><?php echo escape(ucfirst($status)); ?></span>
                        <span><?php echo $count; ?> (<?php echo $percent; ?>%)</span>
                    </div>
                    <div class="progress" role="progressbar" aria-label="<?php echo escape(ucfirst($status)); ?> reservations" aria-valuenow="<?php echo $percent; ?>" aria-valuemin="0" aria-valuemax="100">
                        <div class="progress-bar bg-<?php echo $status === 'approved' ? 'success' : ($status === 'pending' ? 'warning' : 'secondary'); ?>" style="width: <?php echo $percent; ?>%"></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
</div>

<section class="card mb-4">
    <div class="card-header bg-white py-3">
        <h5 class="mb-1 font-heading">Student financial statements</h5>
        <p class="text-muted small mb-0">Approved owner charges and confirmed collections are separate from administration bills.</p>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Student</th><th>Account</th><th>Reservations</th><th>Owner charges billed</th><th>Owner collections</th><th>Owner balance</th><th>Admin bills<br><small>Billed / paid / balance</small></th><th>Monitoring</th></tr></thead>
                <tbody>
                    <?php if (empty($adminReportStudents)): ?>
                    <tr><td colspan="8" class="text-center text-muted py-4">No student accounts found.</td></tr>
                    <?php else: foreach ($adminReportStudents as $student): ?>
                    <?php $statement = $studentFinancials[(int)$student['id']]; ?>
                    <tr>
                        <td><strong><?php echo escape(trim(($student['first_name'] ?? '') . ' ' . ($student['last_name'] ?? ''))); ?></strong><br><small class="text-muted"><?php echo escape($student['student_id'] ?? ''); ?> · <?php echo escape($student['email'] ?? ''); ?></small></td>
                        <td><?php echo getStatusBadge($student['user_status'] ?? 'unknown'); ?></td>
                        <td><?php echo (int)$statement['reservations_approved']; ?> approved<br><small class="text-muted"><?php echo (int)$statement['reservations_pending']; ?> pending</small></td>
                        <td><?php echo formatCurrency($statement['owner_charges']); ?></td>
                        <td><?php echo formatCurrency($statement['owner_collected']); ?></td>
                        <td><strong><?php echo formatCurrency($statement['owner_balance']); ?></strong><?php if ($statement['owner_overdue'] > 0): ?><br><small class="text-danger"><?php echo formatCurrency($statement['owner_overdue']); ?> overdue</small><?php endif; ?></td>
                        <td><?php echo formatCurrency($statement['admin_bills']); ?><br><small class="text-muted"><?php echo formatCurrency($statement['admin_bill_paid']); ?> paid · <?php echo formatCurrency($statement['admin_bill_balance']); ?> due</small></td>
                        <td>
                            <?php if ($statement['pending_owner_charges']): ?><span class="badge bg-warning text-dark"><?php echo (int)$statement['pending_owner_charges']; ?> charge(s) awaiting admin</span><br><?php endif; ?>
                            <?php if ($statement['owner_proofs_pending']): ?><span class="badge bg-info text-dark"><?php echo (int)$statement['owner_proofs_pending']; ?> proof(s) awaiting owner</span><br><?php endif; ?>
                            <?php if ($statement['admin_proofs_pending']): ?><span class="badge bg-primary"><?php echo (int)$statement['admin_proofs_pending']; ?> admin proof(s) awaiting review</span><br><?php endif; ?>
                            <?php if ($statement['admin_bill_overdue'] > 0): ?><span class="text-danger small"><?php echo formatCurrency($statement['admin_bill_overdue']); ?> admin bills overdue</span><?php endif; ?>
                            <?php if (!$statement['pending_owner_charges'] && !$statement['owner_proofs_pending'] && !$statement['admin_proofs_pending'] && $statement['admin_bill_overdue'] <= 0): ?><span class="text-muted">No pending items</span><?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<section class="card mb-4">
    <div class="card-header bg-white py-3">
        <h5 class="mb-1 font-heading">Owner financial statements</h5>
        <p class="text-muted small mb-0">Owner collections represent confirmed student payments. Administration bills are listed separately.</p>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Owner</th><th>Boarding houses</th><th>Student charges billed</th><th>Confirmed collections</th><th>Student balance</th><th>Admin bills<br><small>Billed / paid / balance</small></th><th>Monitoring</th></tr></thead>
                <tbody>
                    <?php if (empty($adminReportOwners)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">No owner accounts found.</td></tr>
                    <?php else: foreach ($adminReportOwners as $owner): ?>
                    <?php $statement = $ownerFinancials[(int)$owner['id']]; ?>
                    <tr>
                        <td><strong><?php echo escape(trim(($owner['first_name'] ?? '') . ' ' . ($owner['last_name'] ?? ''))); ?></strong><br><small class="text-muted"><?php echo escape($owner['email'] ?? ''); ?></small><br><?php echo getStatusBadge($owner['user_status'] ?? 'unknown'); ?></td>
                        <td><?php echo (int)$statement['active_houses']; ?> active / <?php echo count($statement['house_names']); ?> total<?php if ($statement['house_names']): ?><br><small class="text-muted"><?php echo escape(implode(', ', $statement['house_names'])); ?></small><?php endif; ?></td>
                        <td><?php echo formatCurrency($statement['student_charges']); ?></td>
                        <td><?php echo formatCurrency($statement['student_collected']); ?></td>
                        <td><strong><?php echo formatCurrency($statement['student_balance']); ?></strong><?php if ($statement['student_overdue'] > 0): ?><br><small class="text-danger"><?php echo formatCurrency($statement['student_overdue']); ?> overdue</small><?php endif; ?></td>
                        <td><?php echo formatCurrency($statement['admin_bills']); ?><br><small class="text-muted"><?php echo formatCurrency($statement['admin_bill_paid']); ?> paid · <?php echo formatCurrency($statement['admin_bill_balance']); ?> due</small>
                            <?php if ($statement['legacy_admin_balance'] > 0): ?><br><small class="text-muted">Legacy admin charges: <?php echo formatCurrency($statement['legacy_admin_balance']); ?> due</small><?php endif; ?>
                        </td>
                        <td>
                            <?php if ($statement['pending_charges']): ?><span class="badge bg-warning text-dark"><?php echo (int)$statement['pending_charges']; ?> charge(s) awaiting admin</span><br><?php endif; ?>
                            <?php if ($statement['student_proofs_pending']): ?><span class="badge bg-info text-dark"><?php echo (int)$statement['student_proofs_pending']; ?> student proof(s) to confirm</span><br><?php endif; ?>
                            <?php if ($statement['admin_proofs_pending']): ?><span class="badge bg-primary"><?php echo (int)$statement['admin_proofs_pending']; ?> admin proof(s) awaiting review</span><br><?php endif; ?>
                            <?php if ($statement['admin_bill_overdue'] > 0): ?><span class="text-danger small"><?php echo formatCurrency($statement['admin_bill_overdue']); ?> admin bills overdue</span><?php endif; ?>
                            <?php if (!$statement['pending_charges'] && !$statement['student_proofs_pending'] && !$statement['admin_proofs_pending'] && $statement['admin_bill_overdue'] <= 0): ?><span class="text-muted">No pending items</span><?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<section class="card mb-4">
    <div class="card-header bg-white py-3">
        <h5 class="mb-1 font-heading">Owner-to-student billing ledger</h5>
        <p class="text-muted small mb-0">Charge approval and student-proof status for each owner-issued bill.</p>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Student</th><th>Owner / property</th><th>Charge</th><th>Charge amount</th><th>Paid</th><th>Balance</th><th>Due date</th><th>Charge approval</th><th>Student proof</th></tr></thead>
                <tbody>
                    <?php
                    $studentChargeRows = array_values(array_filter($adminReportPayments, static function ($payment) {
                        return ($payment['target_role'] ?? 'student') === 'student';
                    }));
                    ?>
                    <?php if (empty($studentChargeRows)): ?>
                    <tr><td colspan="9" class="text-center text-muted py-4">No owner-to-student charges found.</td></tr>
                    <?php else: foreach ($studentChargeRows as $payment): ?>
                    <?php
                    $houseOwnerId = $ownerByHouseId[(int)($payment['boarding_house_id'] ?? 0)] ?? 0;
                    $chargeDue = (float)($payment['amount'] ?? 0) + (float)($payment['penalty_amount'] ?? 0);
                    $chargeBalance = in_array($payment['approval_status'] ?? '', ['approved'], true)
                        && ($payment['status'] ?? '') !== 'cancelled'
                        ? max(0, $chargeDue - (float)($payment['amount_paid'] ?? 0))
                        : 0;
                    ?>
                    <tr>
                        <td><?php echo escape($payment['recipient_name'] ?? 'Student'); ?><br><small class="text-muted"><?php echo escape($payment['student_id'] ?? ''); ?></small></td>
                        <td><?php echo escape($ownerNamesById[$houseOwnerId] ?? 'Unknown owner'); ?><br><small class="text-muted"><?php echo escape($payment['boarding_house_name'] ?? ''); ?></small></td>
                        <td><?php echo escape(ucfirst($payment['payment_type'] ?? 'monthly')); ?><?php if (!empty($payment['month_covered'])): ?><br><small><?php echo escape(date('F Y', strtotime($payment['month_covered']))); ?></small><?php endif; ?></td>
                        <td><?php echo formatCurrency($chargeDue); ?></td>
                        <td><?php echo formatCurrency($payment['amount_paid'] ?? 0); ?></td>
                        <td><?php echo formatCurrency($chargeBalance); ?></td>
                        <td><?php echo !empty($payment['due_date']) ? formatDate($payment['due_date']) : '-'; ?></td>
                        <td><?php echo getStatusBadge($payment['approval_status'] ?? 'pending'); ?><?php if (!empty($payment['review_notes'])): ?><br><small class="text-muted"><?php echo escape($payment['review_notes']); ?></small><?php endif; ?></td>
                        <td><?php echo getStatusBadge($payment['proof_status'] ?? 'none'); ?><?php if (!empty($payment['proof_image'])): ?><br><a class="small" href="<?php echo BASE_URL; ?>/index.php?page=payment-proof&amp;id=<?php echo (int)$payment['id']; ?>">View proof</a><?php endif; ?><?php if (!empty($payment['proof_review_notes'])): ?><br><small class="text-muted"><?php echo escape($payment['proof_review_notes']); ?></small><?php endif; ?></td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<section class="card mb-4">
    <div class="card-header bg-white py-3">
        <h5 class="mb-1 font-heading">Administration billing ledger</h5>
        <p class="text-muted small mb-0">Bills to students and owners payable to Administration; kept separate from owner-to-student charges.</p>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Recipient</th><th>Bill</th><th>Amount</th><th>Paid</th><th>Balance</th><th>Due date</th><th>Bill status</th><th>Proof review</th></tr></thead>
                <tbody>
                    <?php if (empty($adminReportAdminBills)): ?>
                    <tr><td colspan="8" class="text-center text-muted py-4">No administration bills have been issued.</td></tr>
                    <?php else: foreach ($adminReportAdminBills as $bill): ?>
                    <tr>
                        <td><strong><?php echo escape($bill['recipient_name'] ?? ''); ?></strong><br><small class="text-muted"><?php echo escape(ucfirst($bill['recipient_role'] ?? 'user') . ' · ' . ($bill['recipient_email'] ?? '')); ?></small></td>
                        <td><?php echo escape($bill['title'] ?? ''); ?><?php if (!empty($bill['description'])): ?><br><small class="text-muted"><?php echo escape($bill['description']); ?></small><?php endif; ?></td>
                        <td><?php echo formatCurrency($bill['amount'] ?? 0); ?></td>
                        <td><?php echo formatCurrency($bill['amount_paid'] ?? 0); ?></td>
                        <td><?php echo formatCurrency(max(0, (float)($bill['amount'] ?? 0) - (float)($bill['amount_paid'] ?? 0))); ?></td>
                        <td><?php echo formatDate($bill['due_date']); ?></td>
                        <td><?php echo getStatusBadge($bill['display_status'] ?? $bill['status']); ?></td>
                        <td><?php echo getStatusBadge($bill['proof_status'] ?? 'none'); ?><?php if (!empty($bill['proof_image'])): ?><br><a class="small" href="<?php echo BASE_URL; ?>/index.php?page=admin-bill-proof&amp;id=<?php echo (int)$bill['id']; ?>">View proof</a><?php endif; ?><?php if (!empty($bill['review_notes'])): ?><br><small class="text-muted"><?php echo escape($bill['review_notes']); ?></small><?php endif; ?></td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<div class="row">
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <div class="stat-icon bg-primary bg-opacity-10 text-primary mx-auto mb-3" style="width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-people fs-3"></i>
                </div>
                <h5>Student Report</h5>
                <p class="text-muted small">View all registered students and their details</p>
                <a href="<?php echo BASE_URL; ?>/index.php?page=admin/report&amp;type=students" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-download me-1"></i>Generate
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <div class="stat-icon bg-success bg-opacity-10 text-success mx-auto mb-3" style="width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-house fs-3"></i>
                </div>
                <h5>Boarding House Report</h5>
                <p class="text-muted small">View all boarding houses and their status</p>
                <a href="<?php echo BASE_URL; ?>/index.php?page=admin/report&amp;type=boarding_houses" class="btn btn-outline-success btn-sm">
                    <i class="bi bi-download me-1"></i>Generate
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <div class="stat-icon bg-warning bg-opacity-10 text-warning mx-auto mb-3" style="width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-calendar-check fs-3"></i>
                </div>
                <h5>Reservation Report</h5>
                <p class="text-muted small">View all reservations and their status</p>
                <a href="<?php echo BASE_URL; ?>/index.php?page=admin/report&amp;type=reservations" class="btn btn-outline-warning btn-sm">
                    <i class="bi bi-download me-1"></i>Generate
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <div class="stat-icon bg-info bg-opacity-10 text-info mx-auto mb-3" style="width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-currency-dollar fs-3"></i>
                </div>
                <h5>Payment Report</h5>
                <p class="text-muted small">View all payments and financial summary</p>
                <a href="<?php echo BASE_URL; ?>/index.php?page=admin/report&amp;type=payments" class="btn btn-outline-info btn-sm">
                    <i class="bi bi-download me-1"></i>Generate
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <div class="stat-icon bg-secondary bg-opacity-10 text-secondary mx-auto mb-3" style="width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-bar-chart fs-3"></i>
                </div>
                <h5>Occupancy Report</h5>
                <p class="text-muted small">View boarding house occupancy rates</p>
                <a href="<?php echo BASE_URL; ?>/index.php?page=admin/report&amp;type=occupancy" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-download me-1"></i>Generate
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <div class="stat-icon bg-danger bg-opacity-10 text-danger mx-auto mb-3" style="width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-journal-text fs-3"></i>
                </div>
                <h5>Activity Logs</h5>
                <p class="text-muted small">View system activity and audit logs</p>
                <a href="<?php echo BASE_URL; ?>/admin/logs" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-eye me-1"></i>View
                </a>
            </div>
        </div>
    </div>
</div>

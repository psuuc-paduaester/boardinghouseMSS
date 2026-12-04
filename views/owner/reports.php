<?php echo displayMessage(); ?>

<div class="row mb-4 align-items-center">
    <div class="col">
        <h4 class="font-heading mb-1">Financial Statements</h4>
        <p class="text-muted mb-0">Review charges, collections, and outstanding balances for your boarding house.</p>
    </div>
</div>

<?php if (!$reportHouse): ?>
<div class="alert alert-info">
    Register your boarding house to generate financial statements.
    <a class="alert-link" href="<?php echo BASE_URL; ?>/owner/boarding-house">Set up boarding house</a>
</div>
<?php else:
    $roomCapacity = array_sum(array_map(static function ($room) {
        return (int)($room['capacity'] ?? 0);
    }, $reportRooms));
    $roomOccupancy = array_sum(array_map(static function ($room) {
        return (int)($room['current_occupancy'] ?? 0);
    }, $reportRooms));
    $activeReservations = count(array_filter($reportReservations, static function ($reservation) {
        return ($reservation['status'] ?? '') === 'approved';
    }));
    $pendingReservations = count(array_filter($reportReservations, static function ($reservation) {
        return ($reservation['status'] ?? '') === 'pending';
    }));

    $reportTotals = ['billed' => 0, 'collected' => 0, 'balance' => 0, 'overdue' => 0];
    $studentStatements = [];
    foreach ($reportPayments as $payment) {
        $studentId = (int)($payment['student_id'] ?? 0);
        $amount = (float)($payment['amount'] ?? 0);
        $penalty = (float)($payment['penalty_amount'] ?? 0);
        $amountPaid = (float)($payment['amount_paid'] ?? 0);
        $totalDue = $amount + $penalty;
        $balance = max(0, $totalDue - $amountPaid);

        $reportTotals['billed'] += $totalDue;
        $reportTotals['collected'] += $amountPaid;
        $reportTotals['balance'] += $balance;
        if (($payment['status'] ?? '') === 'overdue') {
            $reportTotals['overdue'] += $balance;
        }

        if (!isset($studentStatements[$studentId])) {
            $studentStatements[$studentId] = [
                'student_id_number' => $payment['student_id_number'] ?? '',
                'student_name' => $payment['student_name'] ?? 'Unknown student',
                'charges' => 0,
                'billed' => 0,
                'collected' => 0,
                'balance' => 0,
                'overdue' => 0
            ];
        }
        $studentStatements[$studentId]['charges']++;
        $studentStatements[$studentId]['billed'] += $totalDue;
        $studentStatements[$studentId]['collected'] += $amountPaid;
        $studentStatements[$studentId]['balance'] += $balance;
        if (($payment['status'] ?? '') === 'overdue') {
            $studentStatements[$studentId]['overdue'] += $balance;
        }
    }
    uasort($studentStatements, static function ($left, $right) {
        return strcasecmp($left['student_name'], $right['student_name']);
    });

    $exportParams = ['page' => 'owner/reports', 'format' => 'csv'];
    if ($reportStartDate !== '') {
        $exportParams['from'] = $reportStartDate;
    }
    if ($reportEndDate !== '') {
        $exportParams['to'] = $reportEndDate;
    }
    if ($reportStudentId > 0) {
        $exportParams['student_id'] = $reportStudentId;
    }
    if ($reportStatus !== '') {
        $exportParams['status'] = $reportStatus;
    }
    $exportUrl = BASE_URL . '/index.php?' . http_build_query($exportParams);
?>
<div id="owner-financial-report">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <h5 class="mb-1"><?php echo escape($reportHouse['name']); ?></h5>
            <div class="small text-muted">Generated <?php echo escape($reportGeneratedAt); ?></div>
        </div>
        <div class="d-flex gap-2 d-print-none">
            <a class="btn btn-outline-success" href="<?php echo escape($exportUrl); ?>">
                <i class="bi bi-file-earmark-spreadsheet"></i> Download CSV
            </a>
            <button class="btn btn-outline-primary" type="button" onclick="window.print()">
                <i class="bi bi-printer"></i> Print / Save PDF
            </button>
        </div>
    </div>

    <form method="GET" action="<?php echo BASE_URL; ?>/index.php" class="card card-body mb-4 d-print-none">
        <input type="hidden" name="page" value="owner/reports">
        <div class="row g-3 align-items-end">
            <div class="col-sm-6 col-lg-2">
                <label class="form-label" for="report_from">Due date from</label>
                <input class="form-control" type="date" id="report_from" name="from" value="<?php echo escape($reportStartDate); ?>">
            </div>
            <div class="col-sm-6 col-lg-2">
                <label class="form-label" for="report_to">Due date to</label>
                <input class="form-control" type="date" id="report_to" name="to" value="<?php echo escape($reportEndDate); ?>">
            </div>
            <div class="col-sm-6 col-lg-3">
                <label class="form-label" for="report_student">Student</label>
                <select class="form-select" id="report_student" name="student_id">
                    <option value="">All students</option>
                    <?php foreach ($reportStudents as $student): ?>
                    <option value="<?php echo (int)$student['id']; ?>" <?php echo $reportStudentId === (int)$student['id'] ? 'selected' : ''; ?>>
                        <?php echo escape(trim(($student['student_id_number'] ? $student['student_id_number'] . ' - ' : '') . $student['name'])); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-sm-6 col-lg-2">
                <label class="form-label" for="report_status">Charge status</label>
                <select class="form-select" id="report_status" name="status">
                    <option value="">All statuses</option>
                    <?php foreach (['unpaid', 'partial', 'overdue', 'paid'] as $status): ?>
                    <option value="<?php echo $status; ?>" <?php echo $reportStatus === $status ? 'selected' : ''; ?>>
                        <?php echo escape(ucfirst($status)); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-sm-6 col-lg-3 d-flex gap-2">
                <button class="btn btn-primary" type="submit">Apply filters</button>
                <a class="btn btn-outline-secondary" href="<?php echo BASE_URL; ?>/owner/reports">Clear</a>
            </div>
        </div>
    </form>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3"><div class="card h-100"><div class="card-body">
            <div class="text-muted small">Approved charges</div>
            <div class="fs-4 fw-semibold"><?php echo formatCurrency($reportTotals['billed']); ?></div>
        </div></div></div>
        <div class="col-sm-6 col-xl-3"><div class="card h-100"><div class="card-body">
            <div class="text-muted small">Confirmed collections</div>
            <div class="fs-4 fw-semibold"><?php echo formatCurrency($reportTotals['collected']); ?></div>
        </div></div></div>
        <div class="col-sm-6 col-xl-3"><div class="card h-100"><div class="card-body">
            <div class="text-muted small">Outstanding balance</div>
            <div class="fs-4 fw-semibold"><?php echo formatCurrency($reportTotals['balance']); ?></div>
        </div></div></div>
        <div class="col-sm-6 col-xl-3"><div class="card h-100"><div class="card-body">
            <div class="text-muted small">Overdue balance</div>
            <div class="fs-4 fw-semibold"><?php echo formatCurrency($reportTotals['overdue']); ?></div>
        </div></div></div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3"><div class="card h-100"><div class="card-body">
            <div class="text-muted small">Charges awaiting Admin approval</div>
            <div class="fs-5 fw-semibold"><?php echo (int)$reportPendingCharges; ?></div>
        </div></div></div>
        <div class="col-sm-6 col-xl-3"><div class="card h-100"><div class="card-body">
            <div class="text-muted small">Proofs awaiting your review</div>
            <div class="fs-5 fw-semibold"><?php echo (int)$reportPendingProofs; ?></div>
        </div></div></div>
        <div class="col-sm-6 col-xl-3"><div class="card h-100"><div class="card-body">
            <div class="text-muted small">Current occupancy</div>
            <div class="fs-5 fw-semibold"><?php echo $roomOccupancy; ?> / <?php echo $roomCapacity; ?></div>
        </div></div></div>
        <div class="col-sm-6 col-xl-3"><div class="card h-100"><div class="card-body">
            <div class="text-muted small">Reservations</div>
            <div class="fs-5 fw-semibold"><?php echo $activeReservations; ?> active</div>
            <div class="small text-muted"><?php echo $pendingReservations; ?> pending</div>
        </div></div></div>
    </div>

    <section class="card mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 font-heading">Student financial statements</h5>
            <small class="text-muted">Totals reflect approved charges matching the selected filters.</small>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Student ID</th>
                        <th>Student</th>
                        <th>Charges</th>
                        <th>Total billed</th>
                        <th>Collected</th>
                        <th>Balance</th>
                        <th>Overdue</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($studentStatements)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">No approved charges match these filters.</td></tr>
                    <?php else: ?>
                    <?php foreach ($studentStatements as $statement): ?>
                    <tr>
                        <td><?php echo escape($statement['student_id_number'] ?: '-'); ?></td>
                        <td><?php echo escape($statement['student_name']); ?></td>
                        <td><?php echo (int)$statement['charges']; ?></td>
                        <td><?php echo formatCurrency($statement['billed']); ?></td>
                        <td><?php echo formatCurrency($statement['collected']); ?></td>
                        <td><?php echo formatCurrency($statement['balance']); ?></td>
                        <td><?php echo formatCurrency($statement['overdue']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="card">
        <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between gap-2">
            <div>
                <h5 class="mb-0 font-heading">Charge and collection ledger</h5>
                <small class="text-muted">Partial collections remain open and are shown with their outstanding balance.</small>
            </div>
            <span class="small text-muted"><?php echo count($reportPayments); ?> records</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Student</th>
                        <th>Charge</th>
                        <th>Due date</th>
                        <th>Amount</th>
                        <th>Penalty</th>
                        <th>Total due</th>
                        <th>Collected</th>
                        <th>Balance</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($reportPayments)): ?>
                    <tr><td colspan="9" class="text-center text-muted py-4">No approved charges match these filters.</td></tr>
                    <?php else: ?>
                    <?php foreach ($reportPayments as $payment): ?>
                    <?php
                        $amount = (float)($payment['amount'] ?? 0);
                        $penalty = (float)($payment['penalty_amount'] ?? 0);
                        $amountPaid = (float)($payment['amount_paid'] ?? 0);
                        $totalDue = $amount + $penalty;
                        $balance = max(0, $totalDue - $amountPaid);
                    ?>
                    <tr>
                        <td>
                            <strong><?php echo escape($payment['student_name'] ?? 'Unknown student'); ?></strong>
                            <?php if (!empty($payment['student_id_number'])): ?><br><small class="text-muted"><?php echo escape($payment['student_id_number']); ?></small><?php endif; ?>
                        </td>
                        <td>
                            <?php echo escape(ucfirst($payment['payment_type'] ?? 'Charge')); ?>
                            <?php if (!empty($payment['month_covered'])): ?><br><small class="text-muted"><?php echo escape(date('F Y', strtotime($payment['month_covered']))); ?></small><?php endif; ?>
                        </td>
                        <td><?php echo !empty($payment['due_date']) ? formatDate($payment['due_date']) : '-'; ?></td>
                        <td><?php echo formatCurrency($amount); ?></td>
                        <td><?php echo formatCurrency($penalty); ?></td>
                        <td><?php echo formatCurrency($totalDue); ?></td>
                        <td><?php echo formatCurrency($amountPaid); ?></td>
                        <td><?php echo formatCurrency($balance); ?></td>
                        <td><?php echo getStatusBadge($payment['status'] ?? 'unpaid'); ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
<?php endif; ?>

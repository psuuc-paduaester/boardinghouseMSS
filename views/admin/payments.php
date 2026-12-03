<?php echo displayMessage(); ?>

<div class="row mb-4">
    <div class="col-12">
        <h4 class="font-heading">Payments</h4>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Student</th>
                        <th>Boarding House</th>
                        <th>Amount</th>
                        <th>Type</th>
                        <th>Due Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($payments)): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">No payments found</td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($payments as $pay): ?>
                    <tr>
                        <td>#<?php echo $pay['id']; ?></td>
                        <td><?php echo $pay['student_name'] ?? '-'; ?></td>
                        <td><?php echo $pay['boarding_house_name'] ?? '-'; ?></td>
                        <td><?php echo formatCurrency($pay['amount']); ?></td>
                        <td><?php echo ucfirst($pay['payment_type'] ?? ''); ?></td>
                        <td><?php echo formatDate($pay['due_date']); ?></td>
                        <td><?php echo getStatusBadge($pay['status']); ?></td>
                        <td>
                            <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#viewPay<?php echo $pay['id']; ?>">
                                <i class="bi bi-eye"></i>
                            </button>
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
                                    <p><strong>Student:</strong> <?php echo $pay['student_name'] ?? '-'; ?></p>
                                    <p><strong>Boarding House:</strong> <?php echo $pay['boarding_house_name'] ?? '-'; ?></p>
                                    <p><strong>Amount:</strong> <?php echo formatCurrency($pay['amount']); ?></p>
                                    <p><strong>Type:</strong> <?php echo ucfirst($pay['payment_type'] ?? ''); ?></p>
                                    <p><strong>Due Date:</strong> <?php echo formatDate($pay['due_date']); ?></p>
                                    <p><strong>Paid Date:</strong> <?php echo $pay['paid_date'] ? formatDate($pay['paid_date']) : '-'; ?></p>
                                    <p><strong>Status:</strong> <?php echo getStatusBadge($pay['status']); ?></p>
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

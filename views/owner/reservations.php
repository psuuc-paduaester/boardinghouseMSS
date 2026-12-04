<?php echo displayMessage(); ?>

<div class="row mb-4">
    <div class="col-12">
        <h4 class="font-heading">Reservations</h4>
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
<?php elseif (empty($reservations)): ?>
<div class="card">
    <div class="card-body">
        <div class="text-center py-5">
            <i class="bi bi-calendar-check display-1 text-muted"></i>
            <h5 class="mt-3">No Reservations</h5>
            <p class="text-muted">You don't have any reservations yet.</p>
        </div>
    </div>
</div>
<?php else: ?>
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Contact</th>
                        <th>Room</th>
                        <th>Move-in Date</th>
                        <th>Duration</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reservations as $res): ?>
                    <tr>
                        <td>
                            <strong><?php echo htmlspecialchars($res['student_first_name'] ?? ''); ?> <?php echo htmlspecialchars($res['student_last_name'] ?? ''); ?></strong>
                            <br><small class="text-muted"><?php echo htmlspecialchars($res['student_id_number'] ?? ''); ?></small>
                        </td>
                        <td>
                            <?php if (!empty($res['student_phone'])): ?>
                            <small><?php echo htmlspecialchars($res['student_phone']); ?></small>
                            <?php else: ?>
                            <small class="text-muted">Not provided</small>
                            <?php endif; ?>
                        </td>
                        <td><?php echo !empty($res['room_number']) ? htmlspecialchars($res['room_number']) : '<span class="text-muted">Not assigned</span>'; ?></td>
                        <td><?php echo formatDate($res['move_in_date']); ?></td>
                        <td><?php echo intval($res['duration_months']); ?> months</td>
                        <td><?php echo getStatusBadge($res['status']); ?></td>
                        <td>
                            <?php if ($res['status'] === 'pending'): ?>
                            <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#approveModal<?php echo intval($res['id']); ?>" title="Approve">
                                <i class="bi bi-check"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal<?php echo intval($res['id']); ?>" title="Reject">
                                <i class="bi bi-x"></i>
                            </button>
                            
                            <!-- Approve Modal -->
                            <div class="modal fade" id="approveModal<?php echo intval($res['id']); ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form method="POST" action="<?php echo BASE_URL; ?>/index.php?page=owner/reservations">
                                            <input type="hidden" name="form_action" value="handle_reservation">
                                            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                            <input type="hidden" name="reservation_id" value="<?php echo intval($res['id']); ?>">
                                            <input type="hidden" name="action" value="approve">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Approve Reservation</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Are you sure you want to approve this reservation for <strong><?php echo htmlspecialchars($res['student_first_name'] ?? ''); ?> <?php echo htmlspecialchars($res['student_last_name'] ?? ''); ?></strong>?</p>
                                                <div class="mb-3">
                                                    <label class="form-label">Notes (Optional)</label>
                                                    <textarea class="form-control" name="notes" rows="2" placeholder="Add any notes for the student"></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-success">Approve</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Reject Modal -->
                            <div class="modal fade" id="rejectModal<?php echo intval($res['id']); ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form method="POST" action="<?php echo BASE_URL; ?>/index.php?page=owner/reservations">
                                            <input type="hidden" name="form_action" value="handle_reservation">
                                            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                            <input type="hidden" name="reservation_id" value="<?php echo intval($res['id']); ?>">
                                            <input type="hidden" name="action" value="reject">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Reject Reservation</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Are you sure you want to reject this reservation?</p>
                                                <div class="mb-3">
                                                    <label class="form-label">Reason (Optional)</label>
                                                    <textarea class="form-control" name="notes" rows="2" placeholder="Reason for rejection"></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-danger">Reject</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <?php else: ?>
                            <span class="text-muted">-</span>
                            <?php endif; ?>
                            <?php if (in_array($res['status'], ['pending', 'approved'], true) && in_array($res['termination_status'] ?? 'none', ['none', 'rejected'], true)): ?>
                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#cancelModal<?php echo intval($res['id']); ?>" title="Request termination">
                                <i class="bi bi-x-circle"></i> Termination request
                            </button>
                            <div class="modal fade" id="cancelModal<?php echo intval($res['id']); ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form method="POST" action="<?php echo BASE_URL; ?>/index.php?page=owner/reservations">
                                            <input type="hidden" name="form_action" value="handle_reservation">
                                            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                            <input type="hidden" name="reservation_id" value="<?php echo intval($res['id']); ?>">
                                            <input type="hidden" name="action" value="cancel">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Cancel Reservation</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Submit a termination request for administrator approval?</p>
                                                <label class="form-label" for="terminationReason<?php echo intval($res['id']); ?>">Reason</label>
                                                <textarea class="form-control" id="terminationReason<?php echo intval($res['id']); ?>" name="notes" rows="3" maxlength="1000" required></textarea>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                                                <button type="submit" class="btn btn-warning">Submit request</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <?php elseif (($res['termination_status'] ?? '') === 'pending'): ?>
                            <span class="badge bg-warning text-dark">Termination awaiting admin</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>

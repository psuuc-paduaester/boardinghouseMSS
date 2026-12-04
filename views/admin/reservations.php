<?php echo displayMessage(); ?>

<div class="row mb-4">
    <div class="col-12">
        <h4 class="font-heading">Reservations</h4>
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
                        <th>Room</th>
                        <th>Move-in Date</th>
                        <th>Status</th>
                        <th>Termination</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($reservations)): ?>
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">No reservations found</td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($reservations as $res): ?>
                    <tr>
                        <td>#<?php echo $res['id']; ?></td>
                        <td><?php echo $res['student_first_name'] . ' ' . $res['student_last_name']; ?></td>
                        <td><?php echo $res['boarding_house_name']; ?></td>
                        <td><?php echo $res['room_number'] ?? '-'; ?></td>
                        <td><?php echo formatDate($res['move_in_date']); ?></td>
                        <td><?php echo getStatusBadge($res['status']); ?></td>
                        <td>
                            <?php echo getStatusBadge($res['termination_status'] ?? 'none'); ?>
                            <?php if (!empty($res['termination_reason'])): ?><small class="d-block text-muted"><?php echo escape($res['termination_reason']); ?></small><?php endif; ?>
                        </td>
                        <td><small><?php echo timeAgo($res['created_at']); ?></small></td>
                        <td>
                            <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#viewRes<?php echo $res['id']; ?>">
                                <i class="bi bi-eye"></i>
                            </button>
                            <?php if (($res['termination_status'] ?? 'none') === 'pending'): ?>
                            <form method="POST" action="<?php echo BASE_URL; ?>/index.php?page=admin/reservations" class="d-grid gap-1 mt-1">
                                <input type="hidden" name="form_action" value="review_termination">
                                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                <input type="hidden" name="reservation_id" value="<?php echo (int)$res['id']; ?>">
                                <input class="form-control form-control-sm" name="review_notes" maxlength="1000" placeholder="Review note (optional)">
                                <div class="d-flex gap-1">
                                    <button type="submit" name="decision" value="approved" class="btn btn-sm btn-success" onclick="return confirm('Approve termination and release the room?')">Approve</button>
                                    <button type="submit" name="decision" value="rejected" class="btn btn-sm btn-outline-danger" onclick="return confirm('Reject this termination request?')">Reject</button>
                                </div>
                            </form>
                            <?php endif; ?>
                            <?php if (in_array($res['status'], ['pending', 'approved'], true)): ?>
                            <form method="POST" action="<?php echo BASE_URL; ?>/index.php?page=admin/reservations" class="d-grid gap-1 mt-1" onsubmit="return confirm('Terminate this reservation immediately?')">
                                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                <input type="hidden" name="id" value="<?php echo (int)$res['id']; ?>">
                                <input type="hidden" name="action" value="terminate">
                                <input class="form-control form-control-sm" name="termination_reason" maxlength="1000" placeholder="Admin termination reason" required>
                                <button type="submit" class="btn btn-sm btn-outline-danger">Terminate directly</button>
                            </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                    
                    <div class="modal fade" id="viewRes<?php echo $res['id']; ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Reservation #<?php echo $res['id']; ?></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <p><strong>Student:</strong> <?php echo $res['student_first_name'] . ' ' . $res['student_last_name']; ?></p>
                                    <p><strong>Boarding House:</strong> <?php echo $res['boarding_house_name']; ?></p>
                                    <p><strong>Room:</strong> <?php echo $res['room_number'] ?? 'Not assigned'; ?></p>
                                    <p><strong>Move-in Date:</strong> <?php echo formatDate($res['move_in_date']); ?></p>
                                    <p><strong>Duration:</strong> <?php echo $res['duration_months']; ?> months</p>
                                    <p><strong>Status:</strong> <?php echo getStatusBadge($res['status']); ?></p>
                                    <p><strong>Notes:</strong> <?php echo $res['notes'] ?? 'None'; ?></p>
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

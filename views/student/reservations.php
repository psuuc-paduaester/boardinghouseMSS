<?php echo displayMessage(); ?>

<div class="row mb-4">
    <div class="col-12">
        <h4 class="font-heading">My Reservations</h4>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <?php if (empty($reservations)): ?>
        <div class="text-center py-5">
            <i class="bi bi-calendar-check display-1 text-muted"></i>
            <h5 class="mt-3">No Reservations</h5>
            <p class="text-muted">You haven't made any reservations yet.</p>
            <a href="<?php echo BASE_URL; ?>/student/search" class="btn btn-primary">Search Boarding Houses</a>
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Boarding House</th>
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
                        <td><?php echo escape($res['boarding_house_name'] ?? ''); ?></td>
                        <td><?php echo escape($res['room_number'] ?? 'Not assigned'); ?></td>
                        <td><?php echo formatDate($res['move_in_date']); ?></td>
                        <td><?php echo $res['duration_months']; ?> months</td>
                        <td><?php echo getStatusBadge($res['status']); ?></td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#reservationDetails<?php echo intval($res['id']); ?>" aria-label="View reservation details"><i class="bi bi-eye"></i></button>
                            <?php if (in_array($res['status'], ['pending', 'approved'], true) && in_array($res['termination_status'] ?? 'none', ['none', 'rejected'], true)): ?>
                            <form method="POST" action="<?php echo BASE_URL; ?>/index.php?page=student/reservations" class="d-inline" onsubmit="return confirm('Submit this termination request to the administrator?')">
                                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                <input type="hidden" name="id" value="<?php echo intval($res['id']); ?>">
                                <input type="hidden" name="action" value="cancel">
                                <input type="text" name="termination_reason" class="form-control form-control-sm d-inline-block" style="max-width: 150px" maxlength="500" placeholder="Reason" required aria-label="Termination reason">
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Request termination">
                                    <i class="bi bi-x-circle"></i>
                                    <span class="d-none d-md-inline">Request termination</span>
                                </button>
                            </form>
                            <?php elseif (($res['termination_status'] ?? '') === 'pending'): ?>
                            <span class="badge bg-warning text-dark">Termination awaiting admin</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
            <?php foreach ($reservations as $res): ?>
            <div class="modal fade" id="reservationDetails<?php echo intval($res['id']); ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Reservation details</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p><strong>Boarding house:</strong> <?php echo escape($res['boarding_house_name'] ?? ''); ?></p>
                            <p><strong>Address:</strong> <?php echo escape($res['boarding_house_address'] ?? 'Not provided'); ?></p>
                            <p><strong>Room:</strong> <?php echo escape($res['room_number'] ?? 'Not assigned'); ?><?php echo !empty($res['room_type']) ? ' (' . escape(ucfirst($res['room_type'])) . ')' : ''; ?></p>
                            <p><strong>Move-in date:</strong> <?php echo escape(formatDate($res['move_in_date'])); ?></p>
                            <p><strong>Duration:</strong> <?php echo intval($res['duration_months']); ?> months</p>
                            <p><strong>Status:</strong> <?php echo getStatusBadge($res['status']); ?></p>
                            <?php if (($res['termination_status'] ?? 'none') !== 'none'): ?><p><strong>Termination:</strong> <?php echo getStatusBadge($res['termination_status']); ?></p><?php endif; ?>
                            <?php if (!empty($res['termination_reason'])): ?><p><strong>Termination reason:</strong> <?php echo escape($res['termination_reason']); ?></p><?php endif; ?>
                            <?php if (!empty($res['admin_notes'])): ?><div class="alert alert-light mb-0"><strong>Notes:</strong> <?php echo nl2br(escape($res['admin_notes'])); ?></div><?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

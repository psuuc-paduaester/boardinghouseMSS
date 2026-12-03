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
                            <button class="btn btn-sm btn-info"><i class="bi bi-eye"></i></button>
                            <?php if ($res['status'] === 'pending' || ($res['status'] === 'approved' && ($res['move_in_date'] ?? '') > date('Y-m-d'))): ?>
                            <form method="POST" action="<?php echo BASE_URL; ?>/index.php?page=student/reservations" class="d-inline" onsubmit="return confirm('Cancel this reservation?')">
                                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                <input type="hidden" name="id" value="<?php echo intval($res['id']); ?>">
                                <input type="hidden" name="action" value="cancel">
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Cancel reservation">
                                    <i class="bi bi-x-circle"></i>
                                    <span class="d-none d-md-inline">Cancel</span>
                                </button>
                            </form>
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

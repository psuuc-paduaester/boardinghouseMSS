<?php echo displayMessage(); ?>

<div class="row mb-4">
    <div class="col-12">
        <h4 class="font-heading">Feedback Management</h4>
        <p class="text-muted">View and manage user feedback</p>
        <div class="alert alert-info" role="note">
            Submitter identities are visible only in this administrator view.
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <?php if (empty($feedbacks)): ?>
        <p class="text-muted text-center py-4">No feedback available</p>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Student</th>
                        <th>Boarding House</th>
                        <th>Rating</th>
                        <th>Comment</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($feedbacks as $feedback): ?>
                    <tr>
                        <td><?php echo $feedback['id']; ?></td>
                        <td><?php echo escape(trim(($feedback['first_name'] ?? '') . ' ' . ($feedback['last_name'] ?? ''))); ?></td>
                        <td><?php echo escape($feedback['boarding_house_name'] ?? ''); ?></td>
                        <td><span class="text-warning" aria-label="<?php echo intval($feedback['rating'] ?? 0); ?> out of 5 stars"><?php echo str_repeat('★', max(0, min(5, (int)($feedback['rating'] ?? 0)))); ?></span></td>
                        <td><?php echo escape(mb_substr((string)($feedback['comment'] ?? ''), 0, 70)); ?><?php echo mb_strlen((string)($feedback['comment'] ?? '')) > 70 ? '…' : ''; ?></td>
                        <td><span class="badge bg-<?php echo ($feedback['status'] ?? '') === 'approved' ? 'success' : (($feedback['status'] ?? '') === 'hidden' ? 'secondary' : 'warning'); ?>"><?php echo escape(ucfirst($feedback['status'] ?? 'pending')); ?></span></td>
                        <td><small class="text-muted"><?php echo escape(date('M d, Y', strtotime($feedback['created_at']))); ?></small></td>
                        <td>
                            <div class="d-flex flex-wrap gap-1">
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#viewFeedback<?php echo intval($feedback['id']); ?>" aria-label="View feedback">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <?php if (($feedback['status'] ?? '') !== 'approved'): ?>
                                <form method="POST" action="<?php echo BASE_URL; ?>/index.php?page=admin/feedback" class="d-inline">
                                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                    <input type="hidden" name="id" value="<?php echo intval($feedback['id']); ?>">
                                    <input type="hidden" name="action" value="approve">
                                    <button type="submit" class="btn btn-sm btn-success" title="Approve"><i class="bi bi-check-lg"></i></button>
                                </form>
                                <?php else: ?>
                                <form method="POST" action="<?php echo BASE_URL; ?>/index.php?page=admin/feedback" class="d-inline">
                                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                    <input type="hidden" name="id" value="<?php echo intval($feedback['id']); ?>">
                                    <input type="hidden" name="action" value="hide">
                                    <button type="submit" class="btn btn-sm btn-outline-secondary" title="Hide"><i class="bi bi-eye-slash"></i></button>
                                </form>
                                <?php endif; ?>
                                <form method="POST" action="<?php echo BASE_URL; ?>/index.php?page=admin/feedback" class="d-inline" onsubmit="return confirmDelete('Delete this feedback permanently?')">
                                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                    <input type="hidden" name="id" value="<?php echo intval($feedback['id']); ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
            <?php foreach ($feedbacks as $feedback): ?>
            <div class="modal fade" id="viewFeedback<?php echo intval($feedback['id']); ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Feedback details</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p class="mb-1"><strong>Student:</strong> <?php echo escape(trim(($feedback['first_name'] ?? '') . ' ' . ($feedback['last_name'] ?? ''))); ?></p>
                            <p class="mb-1"><strong>Boarding house:</strong> <?php echo escape($feedback['boarding_house_name'] ?? ''); ?></p>
                            <p class="mb-3"><strong>Rating:</strong> <span class="text-warning"><?php echo str_repeat('★', max(0, min(5, (int)($feedback['rating'] ?? 0)))); ?></span></p>
                            <div class="p-3 bg-light rounded text-break"><?php echo nl2br(escape($feedback['comment'] ?? '')); ?></div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

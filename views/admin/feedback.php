<?php echo displayMessage(); ?>

<div class="row mb-4">
    <div class="col-12">
        <h4 class="font-heading">Feedback Management</h4>
        <p class="text-muted">View and manage user feedback</p>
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
                        <th>User</th>
                        <th>Type</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($feedbacks as $feedback): ?>
                    <tr>
                        <td><?php echo $feedback['id']; ?></td>
                        <td><?php echo $feedback['user_id']; ?></td>
                        <td><span class="badge bg-info"><?php echo ucfirst($feedback['type'] ?? 'general'); ?></span></td>
                        <td><?php echo $feedback['subject'] ?? '-'; ?></td>
                        <td><?php echo substr($feedback['message'] ?? '', 0, 50); ?>...</td>
                        <td><small class="text-muted"><?php echo date('M d, Y', strtotime($feedback['created_at'])); ?></small></td>
                        <td>
                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#viewModal<?php echo $feedback['id']; ?>">
                                <i class="bi bi-eye"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

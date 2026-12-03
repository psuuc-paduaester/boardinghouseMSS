<?php echo displayMessage(); ?>

<div class="row mb-4">
    <div class="col-12">
        <h4 class="font-heading">Activity Logs</h4>
        <p class="text-muted">System activity and audit trail</p>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <?php if (empty($logs)): ?>
        <p class="text-muted text-center py-4">No activity logs available</p>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User ID</th>
                        <th>Action</th>
                        <th>Description</th>
                        <th>IP Address</th>
                        <th>Date/Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($logs as $log): ?>
                    <tr>
                        <td><?php echo $log['id']; ?></td>
                        <td><?php echo $log['user_id']; ?></td>
                        <td><span class="badge bg-primary"><?php echo ucfirst($log['action'] ?? ''); ?></span></td>
                        <td><?php echo $log['description'] ?? '-'; ?></td>
                        <td><small class="text-muted"><?php echo $log['ip_address'] ?? '-'; ?></small></td>
                        <td><small class="text-muted"><?php echo date('M d, Y g:i A', strtotime($log['created_at'])); ?></small></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php echo displayMessage(); ?>

<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="font-heading mb-0">User Management</h4>
            <p class="text-muted">Manage system users and their roles</p>
        </div>
        <div>
            <a href="?status=all" class="btn btn-sm <?php echo ($_GET['status'] ?? 'all') === 'all' ? 'btn-primary' : 'btn-outline-primary'; ?>">All</a>
            <a href="?status=pending" class="btn btn-sm <?php echo ($_GET['status'] ?? '') === 'pending' ? 'btn-warning' : 'btn-outline-warning'; ?>">Pending Approval</a>
            <a href="?status=active" class="btn btn-sm <?php echo ($_GET['status'] ?? '') === 'active' ? 'btn-success' : 'btn-outline-success'; ?>">Active</a>
            <a href="?status=inactive" class="btn btn-sm <?php echo ($_GET['status'] ?? '') === 'inactive' ? 'btn-secondary' : 'btn-outline-secondary'; ?>">Inactive</a>
        </div>
    </div>
</div>

<?php
$allowedStatuses = ['pending', 'active', 'inactive', 'rejected'];
$statusFilter = $_GET['status'] ?? 'all';
if (!in_array($statusFilter, $allowedStatuses, true) && $statusFilter !== 'all') {
    $statusFilter = 'all';
}
if ($statusFilter === 'all') {
    $users = $db->resultSet('SELECT * FROM users ORDER BY created_at DESC');
} else {
    $users = $db->resultSet('SELECT * FROM users WHERE status = :status ORDER BY created_at DESC', ['status' => $statusFilter]);
}
?>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No users found</td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?php echo intval($user['id']); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td><span class="badge bg-<?php echo ($user['role'] ?? '') === 'admin' ? 'danger' : (($user['role'] ?? '') === 'owner' ? 'warning' : 'info'); ?>"><?php echo ucfirst($user['role'] ?? ''); ?></span></td>
                        <td><?php echo getStatusBadge($user['status']); ?></td>
                        <td><small class="text-muted"><?php echo date('M d, Y', strtotime($user['created_at'])); ?></small></td>
                        <td>
                            <?php if ($user['status'] === 'pending'): ?>
                            <form method="POST" action="<?php echo BASE_URL; ?>/index.php?page=admin/users" class="d-inline">
                                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                <input type="hidden" name="id" value="<?php echo intval($user['id']); ?>">
                                <input type="hidden" name="action" value="approve_user">
                                <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Approve this user? They will be able to login.')">
                                    <i class="bi bi-check-circle"></i> Approve
                                </button>
                            </form>
                            <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal<?php echo intval($user['id']); ?>">
                                <i class="bi bi-x-circle"></i> Reject
                            </button>
                            
                            <!-- Reject Modal -->
                            <div class="modal fade" id="rejectModal<?php echo intval($user['id']); ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form method="POST" action="<?php echo BASE_URL; ?>/index.php?page=admin/users">
                                            <input type="hidden" name="form_action" value="reject_user">
                                            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                            <input type="hidden" name="user_id" value="<?php echo intval($user['id']); ?>">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Reject User Registration</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Are you sure you want to reject this user registration?</p>
                                                <div class="mb-3">
                                                    <label class="form-label">Reason (will be sent to user)</label>
                                                    <textarea class="form-control" name="rejection_reason" rows="3" placeholder="Reason for rejection"></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-danger">Reject User</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <?php elseif ($user['status'] === 'active' && intval($user['id']) !== intval($_SESSION['user_id'])): ?>
                            <form method="POST" action="<?php echo BASE_URL; ?>/index.php?page=admin/users" class="d-inline">
                                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                <input type="hidden" name="id" value="<?php echo intval($user['id']); ?>">
                                <input type="hidden" name="action" value="deactivate_user">
                                <button type="submit" class="btn btn-sm btn-warning" onclick="return confirm('Deactivate this user? They will not be able to login.')">
                                    <i class="bi bi-dash-circle"></i>
                                </button>
                            </form>
                            <?php elseif ($user['status'] === 'inactive'): ?>
                            <form method="POST" action="<?php echo BASE_URL; ?>/index.php?page=admin/users" class="d-inline">
                                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                <input type="hidden" name="id" value="<?php echo intval($user['id']); ?>">
                                <input type="hidden" name="action" value="activate_user">
                                <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Activate this user?')">
                                    <i class="bi bi-check-circle"></i>
                                </button>
                            </form>
                            <?php endif; ?>
                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#viewModal<?php echo intval($user['id']); ?>">
                                <i class="bi bi-eye"></i>
                            </button>
                        </td>
                    </tr>
                    
                    <!-- View Modal -->
                    <div class="modal fade" id="viewModal<?php echo intval($user['id']); ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">User Details</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <p><strong>User ID:</strong> <?php echo intval($user['id']); ?></p>
                                    <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                                    <p><strong>Role:</strong> <?php echo ucfirst($user['role']); ?></p>
                                    <p><strong>Status:</strong> <?php echo getStatusBadge($user['status']); ?></p>
                                    <p><strong>Created:</strong> <?php echo date('F j, Y g:i A', strtotime($user['created_at'])); ?></p>
                                    <hr>
                                    <p class="text-muted"><small>Password cannot be viewed for security reasons. User must use password reset feature.</small></p>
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

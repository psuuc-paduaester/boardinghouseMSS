<?php echo displayMessage(); ?>

<div class="row mb-4">
    <div class="col-12">
        <h4 class="font-heading">Students</h4>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form method="GET" class="mb-3">
            <input type="hidden" name="page" value="admin/students">
            <div class="row">
                <div class="col-md-8">
                    <input type="text" class="form-control" name="search" placeholder="Search by name, student ID, or email..." value="<?php echo $search ?? ''; ?>">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search me-2"></i>Search</button>
                </div>
            </div>
        </form>
        
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Student ID</th>
                        <th>Name</th>
                        <th>Course</th>
                        <th>Year</th>
                        <th>UniFAST</th>
                        <th>Verified</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($students)): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">No students found</td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($students as $s): ?>
                    <tr>
                        <td><?php echo $s['student_id']; ?></td>
                        <td><?php echo $s['first_name'] . ' ' . $s['last_name']; ?></td>
                        <td><?php echo $s['course']; ?></td>
                        <td><?php echo $s['year_level']; ?></td>
                        <td>
                            <?php if ($s['is_unifast_scholar']): ?>
                            <span class="badge bg-success">Yes</span>
                            <?php else: ?>
                            <span class="badge bg-secondary">No</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($s['residency_verified']): ?>
                            <span class="badge bg-success">Verified</span>
                            <?php else: ?>
                            <span class="badge bg-warning">Pending</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo getStatusBadge($s['user_status'] ?? ''); ?></td>
                        <td>
                            <div class="btn-group">
                                <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#viewStudent<?php echo $s['id']; ?>">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <?php if (!$s['residency_verified']): ?>
                                <form method="POST" action="<?php echo BASE_URL; ?>/index.php?page=admin/students" class="d-inline">
                                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                    <input type="hidden" name="id" value="<?php echo intval($s['id']); ?>">
                                    <input type="hidden" name="action" value="verify">
                                    <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Verify residency?')">
                                        <i class="bi bi-check-circle"></i>
                                    </button>
                                </form>
                                <?php endif; ?>
                                <form method="POST" action="<?php echo BASE_URL; ?>/index.php?page=admin/students" class="d-inline" onsubmit="return confirmDelete('Delete this student and their account? This cannot be undone.')">
                                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                    <input type="hidden" name="id" value="<?php echo intval($s['id']); ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete student"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    
                    <!-- View Modal -->
                    <div class="modal fade" id="viewStudent<?php echo $s['id']; ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title"><?php echo $s['first_name'] . ' ' . $s['last_name']; ?></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <p><strong>Student ID:</strong> <?php echo $s['student_id']; ?></p>
                                    <p><strong>Email:</strong> <?php echo $s['email']; ?></p>
                                    <p><strong>Phone:</strong> <?php echo $s['phone']; ?></p>
                                    <p><strong>Course:</strong> <?php echo $s['course']; ?></p>
                                    <p><strong>Year Level:</strong> <?php echo $s['year_level']; ?></p>
                                    <p><strong>Address:</strong> <?php echo $s['address']; ?></p>
                                    <p><strong>UniFAST Scholar:</strong> <?php echo $s['is_unifast_scholar'] ? 'Yes' : 'No'; ?></p>
                                    <p><strong>Residency Verified:</strong> <?php echo $s['residency_verified'] ? 'Yes' : 'No'; ?></p>
                                    <p><strong>Registered:</strong> <?php echo formatDate($s['registered_at']); ?></p>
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

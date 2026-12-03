<?php echo displayMessage(); ?>

<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <h4 class="font-heading mb-0">Rooms</h4>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addRoomModal">
            <i class="bi bi-plus me-2"></i>Add Room
        </button>
    </div>
</div>

<?php if (!$boarding_house): ?>
<div class="card">
    <div class="card-body text-center py-5">
        <i class="bi bi-house-exclamation display-1 text-muted"></i>
        <h5 class="mt-3">No Boarding House</h5>
        <p class="text-muted">Please register your boarding house first before adding rooms.</p>
        <a href="<?php echo BASE_URL; ?>/owner/boarding-house" class="btn btn-primary">Register Boarding House</a>
    </div>
</div>
<?php elseif (empty($rooms)): ?>
<div class="card">
    <div class="card-body">
        <div class="text-center py-5">
            <i class="bi bi-door-open display-1 text-muted"></i>
            <h5 class="mt-3">No Rooms Added</h5>
            <p class="text-muted">Add rooms to start receiving tenants.</p>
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
                        <th>Room #</th>
                        <th>Type</th>
                        <th>Floor</th>
                        <th>Capacity</th>
                        <th>Occupancy</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rooms as $room): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($room['room_number']); ?></td>
                        <td><?php echo ucfirst(htmlspecialchars($room['room_type'] ?? '')); ?></td>
                        <td><?php echo intval($room['floor']); ?></td>
                        <td><?php echo intval($room['capacity']); ?></td>
                        <td><?php echo intval($room['current_occupancy']); ?>/<?php echo intval($room['capacity']); ?></td>
                        <td><?php echo formatCurrency($room['price']); ?></td>
                        <td>
                            <?php if ($room['is_available']): ?>
                            <span class="badge bg-success">Available</span>
                            <?php else: ?>
                            <span class="badge bg-secondary">Full</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#editRoomModal<?php echo intval($room['id']); ?>">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form method="POST" action="<?php echo BASE_URL; ?>/index.php?page=owner/rooms" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this room?')">
                                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                <input type="hidden" name="id" value="<?php echo intval($room['id']); ?>">
                                <input type="hidden" name="action" value="delete">
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    
                    <!-- Edit Room Modal -->
                    <div class="modal fade" id="editRoomModal<?php echo intval($room['id']); ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form method="POST" action="<?php echo BASE_URL; ?>/index.php?page=owner/rooms">
                                    <input type="hidden" name="form_action" value="save_room">
                                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                    <input type="hidden" name="room_id" value="<?php echo intval($room['id']); ?>">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Room</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">Room Number</label>
                                            <input type="text" class="form-control" name="room_number" value="<?php echo htmlspecialchars($room['room_number']); ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Room Type</label>
                                            <select class="form-select" name="room_type" required>
                                                <option value="single" <?php echo ($room['room_type'] ?? '') === 'single' ? 'selected' : ''; ?>>Single</option>
                                                <option value="double" <?php echo ($room['room_type'] ?? '') === 'double' ? 'selected' : ''; ?>>Double</option>
                                                <option value="triple" <?php echo ($room['room_type'] ?? '') === 'triple' ? 'selected' : ''; ?>>Triple</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Floor</label>
                                            <input type="number" class="form-control" name="floor" value="<?php echo intval($room['floor']); ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Capacity</label>
                                            <input type="number" class="form-control" name="capacity" value="<?php echo intval($room['capacity']); ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Price (PHP)</label>
                                            <input type="number" class="form-control" name="price" value="<?php echo floatval($room['price']); ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Description</label>
                                            <textarea class="form-control" name="description" rows="2"><?php echo htmlspecialchars($room['description'] ?? ''); ?></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary">Update Room</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Add Room Modal -->
<div class="modal fade" id="addRoomModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="<?php echo BASE_URL; ?>/index.php?page=owner/rooms">
                <input type="hidden" name="form_action" value="save_room">
                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Room</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Room Number</label>
                        <input type="text" class="form-control" name="room_number" placeholder="e.g., 101, 102, A1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Room Type</label>
                        <select class="form-select" name="room_type" required>
                            <option value="single">Single</option>
                            <option value="double">Double</option>
                            <option value="triple">Triple</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Floor</label>
                        <input type="number" class="form-control" name="floor" value="1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Capacity</label>
                        <input type="number" class="form-control" name="capacity" placeholder="Maximum number of tenants" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Price (PHP)</label>
                        <input type="number" class="form-control" name="price" placeholder="Monthly rental price" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description (Optional)</label>
                        <textarea class="form-control" name="description" rows="2" placeholder="Room description, amenities, etc."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Room</button>
                </div>
            </form>
        </div>
    </div>
</div>

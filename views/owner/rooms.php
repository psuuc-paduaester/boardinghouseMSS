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
                        <th>Photos</th>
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
                        <td>
                            <?php if (!empty($room['images'])): ?>
                            <div class="d-flex align-items-center gap-1">
                                <?php foreach (array_slice($room['images'], 0, 3) as $roomImage): ?>
                                <a href="<?php echo escape(imageStorageUrl((string)$roomImage)); ?>" target="_blank" rel="noopener noreferrer">
                                    <img src="<?php echo escape(imageStorageUrl((string)$roomImage)); ?>" alt="Room <?php echo escape($room['room_number']); ?> photo" class="rounded" style="width:40px;height:40px;object-fit:cover">
                                </a>
                                <?php endforeach; ?>
                                <?php if (count($room['images']) > 3): ?><span class="badge bg-secondary">+<?php echo count($room['images']) - 3; ?></span><?php endif; ?>
                            </div>
                            <?php else: ?>
                            <span class="text-muted">No photos</span>
                            <?php endif; ?>
                        </td>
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
                            <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#editRoomModal<?php echo (int)$room['id']; ?>" aria-label="Edit room <?php echo escape($room['room_number']); ?>">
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
                    
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>

<?php if (!empty($rooms)): ?>
<?php foreach ($rooms as $room): ?>
<div class="modal fade" id="editRoomModal<?php echo (int)$room['id']; ?>" tabindex="-1" aria-labelledby="editRoomModalTitle<?php echo (int)$room['id']; ?>" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data" action="<?php echo BASE_URL; ?>/index.php?page=owner/rooms" class="room-image-form">
                <input type="hidden" name="form_action" value="save_room">
                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                <input type="hidden" name="room_id" value="<?php echo (int)$room['id']; ?>">
                <div class="modal-header">
                    <h5 class="modal-title" id="editRoomModalTitle<?php echo (int)$room['id']; ?>">Edit Room</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h6 class="text-uppercase text-muted small fw-semibold border-bottom pb-2 mb-3">Room details</h6>
                    <div class="mb-3">
                        <label class="form-label" for="roomNumber<?php echo (int)$room['id']; ?>">Room Number</label>
                        <input type="text" class="form-control" id="roomNumber<?php echo (int)$room['id']; ?>" name="room_number" value="<?php echo escape($room['room_number']); ?>" maxlength="20" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="roomType<?php echo (int)$room['id']; ?>">Room Type</label>
                        <select class="form-select" id="roomType<?php echo (int)$room['id']; ?>" name="room_type" required>
                            <option value="single" <?php echo ($room['room_type'] ?? '') === 'single' ? 'selected' : ''; ?>>Single</option>
                            <option value="double" <?php echo ($room['room_type'] ?? '') === 'double' ? 'selected' : ''; ?>>Double</option>
                            <option value="triple" <?php echo ($room['room_type'] ?? '') === 'triple' ? 'selected' : ''; ?>>Triple</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="roomFloor<?php echo (int)$room['id']; ?>">Floor</label>
                        <input type="number" class="form-control" id="roomFloor<?php echo (int)$room['id']; ?>" name="floor" value="<?php echo intval($room['floor']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="roomCapacity<?php echo (int)$room['id']; ?>">Capacity</label>
                        <input type="number" class="form-control" id="roomCapacity<?php echo (int)$room['id']; ?>" name="capacity" min="1" max="100" value="<?php echo intval($room['capacity']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="roomPrice<?php echo (int)$room['id']; ?>">Price (PHP)</label>
                        <input type="number" class="form-control" id="roomPrice<?php echo (int)$room['id']; ?>" name="price" min="0.01" max="10000000" step="0.01" value="<?php echo floatval($room['price']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="roomDescription<?php echo (int)$room['id']; ?>">Description</label>
                        <textarea class="form-control" id="roomDescription<?php echo (int)$room['id']; ?>" name="description" rows="2"><?php echo escape($room['description'] ?? ''); ?></textarea>
                    </div>
                    <h6 class="text-uppercase text-muted small fw-semibold border-bottom pb-2 mb-3">Room gallery</h6>
                    <?php if (!empty($room['images'])): ?>
                    <div class="mb-3">
                        <label class="form-label d-block">Current photos</label>
                        <div class="d-flex flex-wrap gap-2">
                            <?php foreach ($room['images'] as $roomImage): ?>
                            <a href="<?php echo escape(imageStorageUrl((string)$roomImage)); ?>" target="_blank" rel="noopener noreferrer">
                                <img src="<?php echo escape(imageStorageUrl((string)$roomImage)); ?>" alt="Room <?php echo escape($room['room_number']); ?> photo" class="rounded" style="width:72px;height:60px;object-fit:cover">
                            </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                    <div class="mb-3">
                        <label class="form-label" for="roomImages<?php echo (int)$room['id']; ?>">Add room photos</label>
                        <input class="form-control" type="file" id="roomImages<?php echo (int)$room['id']; ?>" name="room_images[]" accept="image/jpeg,image/png,image/gif,image/webp" multiple data-existing-count="<?php echo count($room['images'] ?? []); ?>">
                        <div class="form-text">A room must have at least 1 photo in total. You may add more here.</div>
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
<?php endif; ?>

<!-- Add Room Modal -->
<div class="modal fade" id="addRoomModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data" action="<?php echo BASE_URL; ?>/index.php?page=owner/rooms" class="room-image-form">
                <input type="hidden" name="form_action" value="save_room">
                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Room</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <h6 class="text-uppercase text-muted small fw-semibold border-bottom pb-2 mb-3">Room details</h6>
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
                    <h6 class="text-uppercase text-muted small fw-semibold border-bottom pb-2 mb-3">Room gallery</h6>
                    <div class="mb-3">
                        <label class="form-label" for="newRoomImages">Room photos *</label>
                        <input class="form-control" type="file" id="newRoomImages" name="room_images[]" accept="image/jpeg,image/png,image/gif,image/webp" multiple required data-existing-count="0">
                        <div class="form-text">Select at least 1 valid JPEG, PNG, GIF, or WebP image. Maximum 5 MB per image.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Room</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    document.querySelectorAll('.room-image-form').forEach(function(form) {
        form.addEventListener('submit', function(event) {
            var input = form.querySelector('input[name="room_images[]"]');
            var existingCount = Number(input.dataset.existingCount) || 0;
            if (existingCount + input.files.length < 1) {
                input.setCustomValidity('Each room must have at least 1 photo.');
                input.reportValidity();
                event.preventDefault();
                return;
            }
            input.setCustomValidity('');
        });
    });
    </script>
</div>

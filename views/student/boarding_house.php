<?php echo displayMessage(); ?>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                    <div>
                        <h2 class="font-heading mb-1"><?php echo escape($boarding_house['name']); ?></h2>
                        <p class="text-muted mb-0"><i class="bi bi-geo-alt me-1"></i><?php echo escape($boarding_house['address']); ?></p>
                    </div>
                    <?php echo getStatusBadge($boarding_house['accreditation_status']); ?>
                </div>
                <?php if (!empty($boarding_house['description'])): ?>
                <p><?php echo nl2br(escape($boarding_house['description'])); ?></p>
                <?php endif; ?>
                <?php if (!empty($boarding_house['amenities']) && is_array($boarding_house['amenities'])): ?>
                <h5 class="mt-4">Amenities</h5>
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach ($boarding_house['amenities'] as $amenity): ?>
                    <span class="badge bg-light text-dark border"><?php echo escape($amenity); ?></span>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
                <?php if (!empty($boarding_house['rules'])): ?>
                <h5 class="mt-4">House Rules</h5>
                <p class="mb-0"><?php echo nl2br(escape($boarding_house['rules'])); ?></p>
                <?php endif; ?>
                <div class="mt-4">
                    <strong>Contact:</strong> <?php echo escape($boarding_house['contact_person'] ?? ''); ?>
                    <?php if (!empty($boarding_house['contact_phone'])): ?> · <?php echo escape($boarding_house['contact_phone']); ?><?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header bg-white"><h5 class="mb-0">Request a Reservation</h5></div>
            <div class="card-body">
                <?php if (empty($rooms)): ?>
                <p class="text-muted mb-0">There are currently no rooms available to reserve.</p>
                <?php else: ?>
                <form method="POST" action="<?php echo BASE_URL; ?>/index.php?page=student/boarding-house&amp;id=<?php echo (int)$boarding_house['id']; ?>">
                    <input type="hidden" name="form_action" value="submit_reservation">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    <input type="hidden" name="boarding_house_id" value="<?php echo (int)$boarding_house['id']; ?>">
                    <div class="mb-3">
                        <label class="form-label" for="room_id">Available room</label>
                        <select class="form-select" id="room_id" name="room_id" required>
                            <option value="">Select a room</option>
                            <?php foreach ($rooms as $room): ?>
                            <option value="<?php echo (int)$room['id']; ?>">
                                <?php echo escape($room['room_number']); ?> · <?php echo escape(ucfirst($room['room_type'])); ?> · <?php echo formatCurrency($room['price']); ?> / month
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="move_in_date">Move-in date</label>
                        <input class="form-control" type="date" id="move_in_date" name="move_in_date" min="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="duration">Duration</label>
                        <select class="form-select" id="duration" name="duration" required>
                            <?php for ($months = 1; $months <= 24; $months++): ?>
                            <option value="<?php echo $months; ?>"><?php echo $months; ?> month<?php echo $months === 1 ? '' : 's'; ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="notes">Notes (optional)</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3" maxlength="2000"></textarea>
                    </div>
                    <button class="btn btn-primary w-100" type="submit">Submit reservation request</button>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

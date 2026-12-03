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

<?php if (is_numeric($boarding_house['latitude'] ?? null) && is_numeric($boarding_house['longitude'] ?? null)
    && abs((float)$boarding_house['latitude']) <= 90 && abs((float)$boarding_house['longitude']) <= 180): ?>
<div class="card mt-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center gap-2">
        <h5 class="mb-0"><i class="bi bi-map me-2"></i>Location</h5>
        <a class="btn btn-sm btn-outline-primary" target="_blank" rel="noopener noreferrer" href="https://www.openstreetmap.org/?mlat=<?php echo rawurlencode((string)$boarding_house['latitude']); ?>&amp;mlon=<?php echo rawurlencode((string)$boarding_house['longitude']); ?>#map=17/<?php echo rawurlencode((string)$boarding_house['latitude']); ?>/<?php echo rawurlencode((string)$boarding_house['longitude']); ?>">
            <i class="bi bi-signpost-2 me-1"></i>Directions
        </a>
    </div>
    <div class="card-body">
        <div id="boardingHouseDetailMap" role="application" aria-label="Map showing <?php echo escape($boarding_house['name']); ?>" class="rounded border" style="height: 340px; background: #eef2f6;"></div>
        <?php if (!empty($boarding_house['distance_from_campus'])): ?>
        <small class="text-muted d-block mt-2">Approximately <?php echo number_format((float)$boarding_house['distance_from_campus'], 1); ?> km from campus.</small>
        <?php endif; ?>
    </div>
</div>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
(() => {
    const mapElement = document.getElementById('boardingHouseDetailMap');
    if (!mapElement) return;
    if (typeof L === 'undefined') {
        mapElement.textContent = 'Map service is temporarily unavailable.';
        return;
    }
    const point = [<?php echo (float)$boarding_house['latitude']; ?>, <?php echo (float)$boarding_house['longitude']; ?>];
    const map = L.map(mapElement, { scrollWheelZoom: false }).setView(point, 16);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);
    const marker = L.marker(point).addTo(map);
    const popup = document.createElement('strong');
    popup.textContent = <?php echo json_encode((string)$boarding_house['name'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
    marker.bindPopup(popup);
})();
</script>
<?php else: ?>
<div class="alert alert-info mt-4"><i class="bi bi-geo-alt me-2"></i>This boarding house has not added a map location yet.</div>
<?php endif; ?>

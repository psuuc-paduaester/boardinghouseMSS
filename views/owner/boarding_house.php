<?php
$editHouseLatitude = $boarding_house['latitude'] ?? '';
$editHouseLongitude = $boarding_house['longitude'] ?? '';
$savedLocation = null;

if (is_numeric($editHouseLatitude) && is_numeric($editHouseLongitude)) {
    $latitude = (float)$editHouseLatitude;
    $longitude = (float)$editHouseLongitude;
    if (abs($latitude) > 90 && abs($longitude) <= 90) {
        [$latitude, $longitude] = [$longitude, $latitude];
    }
    if (abs($latitude) <= 90 && is_finite($longitude)) {
        $longitude = fmod($longitude + 180, 360);
        if ($longitude < 0) $longitude += 360;
        $savedLocation = [$latitude, $longitude - 180];
        $editHouseLatitude = $savedLocation[0];
        $editHouseLongitude = $savedLocation[1];
    }
}
?>
<?php echo displayMessage(); ?>

<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <h4 class="font-heading mb-0">My Boarding House</h4>
        <?php if ($boarding_house): ?>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editBhModal">
            <i class="bi bi-pencil me-2"></i>Edit Details
        </button>
        <?php endif; ?>
    </div>
</div>

<?php if (!$boarding_house): ?>
<div class="card">
    <div class="card-body text-center py-5">
        <i class="bi bi-house display-1 text-muted"></i>
        <h5 class="mt-3">No Boarding House Registered</h5>
        <p class="text-muted">Register your boarding house to start receiving tenants.</p>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#registerBhModal">
            <i class="bi bi-plus me-2"></i>Register Boarding House
        </button>
    </div>
</div>
<?php else: ?>

<div class="card mb-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><?php echo htmlspecialchars($boarding_house['name']); ?></h5>
        <?php echo getStatusBadge($boarding_house['accreditation_status']); ?>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <p><strong>Address:</strong> <?php echo htmlspecialchars($boarding_house['address'] ?? 'Not specified'); ?></p>
                <p><strong>Barangay:</strong> <?php echo htmlspecialchars($boarding_house['barangay'] ?? 'Not specified'); ?></p>
                <p><strong>Description:</strong> <?php echo htmlspecialchars($boarding_house['description'] ?? 'No description'); ?></p>
                <?php if (!empty($boarding_house['distance_from_campus'])): ?>
                <p><strong>Distance from Campus:</strong> <?php echo number_format($boarding_house['distance_from_campus'], 1); ?> km</p>
                <?php endif; ?>
            </div>
            <div class="col-md-6">
                <p><strong>Single Room:</strong> <?php echo formatCurrency($boarding_house['rental_single'] ?? 0); ?></p>
                <p><strong>Double Room:</strong> <?php echo formatCurrency($boarding_house['rental_double'] ?? 0); ?></p>
                <p><strong>Triple Room:</strong> <?php echo formatCurrency($boarding_house['rental_triple'] ?? 0); ?></p>
                <p><strong>Contact Person:</strong> <?php echo htmlspecialchars($boarding_house['contact_person'] ?? 'Not specified'); ?></p>
                <p><strong>Contact Phone:</strong> <?php echo htmlspecialchars($boarding_house['contact_phone'] ?? 'Not specified'); ?></p>
            </div>
        </div>
        <?php if (!empty($boarding_house['images'])): ?>
        <hr>
        <h6 class="mb-3">Property photos</h6>
        <div class="row g-2">
            <?php foreach ($boarding_house['images'] as $houseImage): ?>
            <div class="col-6 col-md-3">
                <a href="<?php echo escape(imageStorageUrl((string)$houseImage)); ?>" target="_blank" rel="noopener noreferrer">
                    <img src="<?php echo escape(imageStorageUrl((string)$houseImage)); ?>" alt="<?php echo escape($boarding_house['name']); ?> property photo" class="img-fluid rounded" style="width:100%;height:110px;object-fit:cover">
                </a>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        <?php if ($savedLocation !== null): ?>
        <hr>
        <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
            <div>
                <h6 class="mb-1"><i class="bi bi-geo-alt me-1"></i>Registered location</h6>
                <small class="text-muted">Your saved map pin is shown to students browsing houses.</small>
            </div>
            <a class="btn btn-sm btn-outline-primary flex-shrink-0" target="_blank" rel="noopener noreferrer" href="https://www.openstreetmap.org/?mlat=<?php echo rawurlencode((string)$savedLocation[0]); ?>&amp;mlon=<?php echo rawurlencode((string)$savedLocation[1]); ?>#map=17/<?php echo rawurlencode((string)$savedLocation[0]); ?>/<?php echo rawurlencode((string)$savedLocation[1]); ?>">
                <i class="bi bi-box-arrow-up-right me-1"></i>Open map
            </a>
        </div>
        <div id="ownerHouseMap" role="application" aria-label="Map showing your registered boarding-house location" class="rounded border" style="height: 320px; background: #eef2f6;"></div>
        <?php else: ?>
        <div class="alert alert-warning mt-3 mb-0"><i class="bi bi-geo-alt me-2"></i>No location pin is saved yet. Edit your boarding house and select its map location so students can find it.</div>
        <?php endif; ?>
    </div>
</div>

<!-- Boarding House Stats -->
<div class="row">
    <div class="col-md-4 mb-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-door-open display-4 text-primary"></i>
                <h5 class="mt-2">Total Rooms</h5>
                <h3><?php echo isset($room_count) ? intval($room_count) : 0; ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-people display-4 text-success"></i>
                <h5 class="mt-2">Current Tenants</h5>
                <h3><?php echo isset($tenant_count) ? intval($tenant_count) : 0; ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-cash-stack display-4 text-warning"></i>
                <h5 class="mt-2">Pending Payments</h5>
                <h3><?php echo isset($pending_payments) ? intval($pending_payments) : 0; ?></h3>
            </div>
        </div>
    </div>
</div>

<?php endif; ?>

<!-- Register Boarding House Modal -->
<div class="modal fade" id="registerBhModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data" action="<?php echo BASE_URL; ?>/index.php?page=owner/boarding-house">
                <input type="hidden" name="form_action" value="save_boarding_house">
                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                <div class="modal-header">
                    <h5 class="modal-title">Register Boarding House</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <h6 class="text-uppercase text-muted small fw-semibold border-bottom pb-2 mb-3">Property details</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Boarding House Name</label>
                            <input type="text" class="form-control" name="name" required placeholder="e.g., Santos Boarding House">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Barangay</label>
                            <input type="text" class="form-control" name="barangay" required placeholder="e.g., San Juan">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Full Address</label>
                        <textarea class="form-control" name="address" rows="2" required placeholder="Complete address"></textarea>
                    </div>
                    <?php $campusLatitude = (float)getSystemSetting('campus_lat', CAMPUS_LAT); $campusLongitude = (float)getSystemSetting('campus_lng', CAMPUS_LNG); ?>
                    <h6 class="text-uppercase text-muted small fw-semibold border-bottom pb-2 mb-3">Location</h6>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <div><label class="form-label fw-semibold mb-1">Pin your boarding-house location</label><div class="small text-muted">Click the map or drag the marker to the exact property location.</div></div>
                            <button type="button" class="btn btn-sm btn-outline-secondary locate-house-button" data-map="registerHouseMap"><i class="bi bi-crosshair me-1"></i>Use my location</button>
                        </div>
                        <div id="registerHouseMap" class="house-location-picker rounded border" role="application" aria-label="Choose boarding-house location on the map" style="height: 300px; background: #eef2f6;"></div>
                        <input type="hidden" name="latitude" value="">
                        <input type="hidden" name="longitude" value="">
                        <div class="form-text house-location-readout" aria-live="polite">No map location selected yet.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="registerHouseDescription">Description</label>
                        <textarea class="form-control" id="registerHouseDescription" name="description" rows="3" placeholder="Describe your boarding house"></textarea>
                    </div>
                    <h6 class="text-uppercase text-muted small fw-semibold border-bottom pb-2 mb-3">Property photos</h6>
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label class="form-label" for="registerHouseImages">Property photos</label>
                            <input class="form-control" type="file" id="registerHouseImages" name="house_images[]" accept="image/jpeg,image/png,image/gif,image/webp" multiple>
                            <div class="form-text">Optional. Add up to 10 JPEG, PNG, GIF, or WebP images (maximum 5 MB each).</div>
                        </div>
                    </div>
                    <h6 class="text-uppercase text-muted small fw-semibold border-bottom pb-2 mb-3">Rental prices</h6>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Single Room Price (PHP)</label>
                            <input type="number" class="form-control" name="rental_single" min="0.01" step="0.01" value="<?php echo escape(getSystemSetting('default_rental_single', DEFAULT_RENTAL_SINGLE)); ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Double Room Price (PHP)</label>
                            <input type="number" class="form-control" name="rental_double" min="0.01" step="0.01" value="<?php echo escape(getSystemSetting('default_rental_double', DEFAULT_RENTAL_DOUBLE)); ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Triple Room Price (PHP)</label>
                            <input type="number" class="form-control" name="rental_triple" min="0.01" step="0.01" value="<?php echo escape(getSystemSetting('default_rental_triple', DEFAULT_RENTAL_TRIPLE)); ?>" required>
                        </div>
                    </div>
                    <h6 class="text-uppercase text-muted small fw-semibold border-bottom pb-2 mb-3">Contact information</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Contact Person</label>
                            <input type="text" class="form-control" name="contact_person" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Contact Phone</label>
                            <input type="text" class="form-control" name="contact_phone" required placeholder="e.g., 09123456789">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Submit for Accreditation</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Boarding House Modal -->
<?php if ($boarding_house): ?>
<div class="modal fade" id="editBhModal" tabindex="-1" aria-labelledby="editBhModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data" action="<?php echo BASE_URL; ?>/index.php?page=owner/boarding-house">
                <input type="hidden" name="form_action" value="save_boarding_house">
                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                <div class="modal-header">
                    <h5 class="modal-title" id="editBhModalTitle">Edit Boarding House</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h6 class="text-uppercase text-muted small fw-semibold border-bottom pb-2 mb-3">Property details</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Boarding House Name</label>
                            <input type="text" class="form-control" name="name" value="<?php echo htmlspecialchars($boarding_house['name'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Barangay</label>
                            <input type="text" class="form-control" name="barangay" value="<?php echo htmlspecialchars($boarding_house['barangay'] ?? ''); ?>" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Full Address</label>
                        <textarea class="form-control" name="address" rows="2" required><?php echo htmlspecialchars($boarding_house['address'] ?? ''); ?></textarea>
                    </div>
                    <h6 class="text-uppercase text-muted small fw-semibold border-bottom pb-2 mb-3">Location</h6>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <div><label class="form-label fw-semibold mb-1">Pin your boarding-house location</label><div class="small text-muted">Click the map or drag the marker to update the property location.</div></div>
                            <button type="button" class="btn btn-sm btn-outline-secondary locate-house-button" data-map="editHouseMap"><i class="bi bi-crosshair me-1"></i>Use my location</button>
                        </div>
                        <div id="editHouseMap" class="house-location-picker rounded border" role="application" aria-label="Update boarding-house location on the map" style="height: 300px; background: #eef2f6;"></div>
                        <div class="row g-2">
                            <div class="col-sm-6">
                                <label class="form-label" for="editHouseLatitude">Latitude (-90 to 90)</label>
                                <input class="form-control" type="number" id="editHouseLatitude" name="latitude" min="-90" max="90" step="any" value="<?php echo escape($editHouseLatitude); ?>" required>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="editHouseLongitude">Longitude</label>
                                <input class="form-control" type="number" id="editHouseLongitude" name="longitude" step="any" value="<?php echo escape($editHouseLongitude); ?>" required>
                            </div>
                        </div>
                        <div class="form-text">Enter decimal degrees. Latitude must be -90 to 90; longitudes outside -180 to 180 are wrapped to the equivalent map coordinate. Negative, positive, and zero values are accepted.</div>
                        <div class="form-text house-location-readout" aria-live="polite">Location coordinates will appear here.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="editHouseDescription">Description</label>
                        <textarea class="form-control" id="editHouseDescription" name="description" rows="3"><?php echo htmlspecialchars($boarding_house['description'] ?? ''); ?></textarea>
                    </div>
                    <h6 class="text-uppercase text-muted small fw-semibold border-bottom pb-2 mb-3">Property photos</h6>
                    <div class="mb-3">
                        <label class="form-label">Current property photos</label>
                        <?php if (!empty($boarding_house['images'])): ?>
                        <div class="row g-2 mb-2">
                            <?php foreach ($boarding_house['images'] as $houseImage): ?>
                            <div class="col-4 col-md-2">
                                <a href="<?php echo escape(imageStorageUrl((string)$houseImage)); ?>" target="_blank" rel="noopener noreferrer">
                                    <img src="<?php echo escape(imageStorageUrl((string)$houseImage)); ?>" alt="Current boarding-house photo" class="img-fluid rounded" style="width:100%;height:70px;object-fit:cover">
                                </a>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php else: ?>
                        <div class="form-text mb-2">No property photos have been uploaded.</div>
                        <?php endif; ?>
                        <label class="form-label" for="editHouseImages">Add property photos</label>
                        <input class="form-control" type="file" id="editHouseImages" name="house_images[]" accept="image/jpeg,image/png,image/gif,image/webp" multiple>
                        <div class="form-text">New photos are added to the current gallery. Upload up to 10 images, maximum 5 MB each.</div>
                    </div>
                    <h6 class="text-uppercase text-muted small fw-semibold border-bottom pb-2 mb-3">Rental prices</h6>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Single Room Price (PHP)</label>
                            <input type="number" class="form-control" name="rental_single" value="<?php echo floatval($boarding_house['rental_single'] ?? 1500); ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Double Room Price (PHP)</label>
                            <input type="number" class="form-control" name="rental_double" value="<?php echo floatval($boarding_house['rental_double'] ?? 2500); ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Triple Room Price (PHP)</label>
                            <input type="number" class="form-control" name="rental_triple" value="<?php echo floatval($boarding_house['rental_triple'] ?? 3500); ?>" required>
                        </div>
                    </div>
                    <h6 class="text-uppercase text-muted small fw-semibold border-bottom pb-2 mb-3">Contact information</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Contact Person</label>
                            <input type="text" class="form-control" name="contact_person" value="<?php echo htmlspecialchars($boarding_house['contact_person'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Contact Phone</label>
                            <input type="text" class="form-control" name="contact_phone" value="<?php echo htmlspecialchars($boarding_house['contact_phone'] ?? ''); ?>" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
(() => {
    const campus = [<?php echo $campusLatitude ?? (float)getSystemSetting('campus_lat', CAMPUS_LAT); ?>, <?php echo $campusLongitude ?? (float)getSystemSetting('campus_lng', CAMPUS_LNG); ?>];
    const savedHouse = <?php echo json_encode($savedLocation, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
    if (typeof L === 'undefined') {
        document.querySelectorAll('.house-location-picker, #ownerHouseMap').forEach((element) => {
            element.textContent = 'Map service is temporarily unavailable. Please reload and try again.';
        });
        return;
    }

    const maps = new Map();
    const createMap = (element, initialLocation, picker) => {
        const map = L.map(element, { scrollWheelZoom: false }).setView(initialLocation || campus, picker ? 14 : 16);
        L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}', {
            maxZoom: 19,
            attribution: 'Tiles &copy; Esri'
        }).addTo(map);

        let marker = null;
        if (picker) {
            const campusLabel = <?php echo json_encode((string)getSystemSetting('campus_name', CAMPUS_NAME), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
            L.marker(campus, { title: campusLabel }).addTo(map).bindPopup(campusLabel);

            const form = element.closest('form');
            const latitudeInput = form.querySelector('input[name="latitude"]');
            const longitudeInput = form.querySelector('input[name="longitude"]');
            const readout = form.querySelector('.house-location-readout');
            const normalizeLongitude = (value) => ((value + 180) % 360 + 360) % 360 - 180;
            const setLocation = (position) => {
                let rawLatitude = Number(position.lat);
                let rawLongitude = Number(position.lng);
                if (!Number.isFinite(rawLatitude) || !Number.isFinite(rawLongitude)) return;
                if (Math.abs(rawLatitude) > 90 && Math.abs(rawLongitude) <= 90) {
                    [rawLatitude, rawLongitude] = [rawLongitude, rawLatitude];
                }
                if (Math.abs(rawLatitude) > 90) return;
                const latitude = Number(rawLatitude.toFixed(7));
                const longitude = Number(normalizeLongitude(rawLongitude).toFixed(7));
                latitudeInput.value = latitude;
                longitudeInput.value = longitude;
                readout.textContent = 'Latitude: ' + latitude.toFixed(6) + ', Longitude: ' + longitude.toFixed(6);
                if (!marker) {
                    marker = L.marker([latitude, longitude], { draggable: true }).addTo(map);
                    marker.on('dragend', () => setLocation(marker.getLatLng()));
                } else {
                    marker.setLatLng([latitude, longitude]);
                }
                if (Math.abs(rawLongitude - longitude) > 180) {
                    map.setView([latitude, longitude], map.getZoom());
                }
            };

            const updateMapFromCoordinates = () => {
                if (latitudeInput.value === '' || longitudeInput.value === '') return;
                const latitude = Number(latitudeInput.value);
                const longitude = Number(longitudeInput.value);
                if (!Number.isFinite(latitude) || !Number.isFinite(longitude) || Math.abs(latitude) > 90) return;
                setLocation({ lat: latitude, lng: longitude });
                map.setView([latitude, normalizeLongitude(longitude)], Math.max(map.getZoom(), 14));
            };
            latitudeInput.addEventListener('change', updateMapFromCoordinates);
            longitudeInput.addEventListener('change', updateMapFromCoordinates);

            if (initialLocation) setLocation({ lat: initialLocation[0], lng: initialLocation[1] });
            map.on('click', (event) => setLocation(event.latlng));
            maps.set(element.id, { map, setLocation });
        } else if (initialLocation) {
            L.marker(initialLocation).addTo(map).bindPopup('Registered boarding-house location');
        }

        return map;
    };

    const ownerMap = document.getElementById('ownerHouseMap');
    if (ownerMap && savedHouse) createMap(ownerMap, savedHouse, false);

    document.querySelectorAll('.house-location-picker').forEach((element) => {
        const modal = element.closest('.modal');
        if (modal) {
            modal.addEventListener('shown.bs.modal', () => {
                if (!maps.has(element.id)) {
                    const form = element.closest('form');
                    const latitudeValue = form.querySelector('input[name="latitude"]').value;
                    const longitudeValue = form.querySelector('input[name="longitude"]').value;
                    const lat = Number(latitudeValue);
                    const lng = Number(longitudeValue);
                    const hasLocation = latitudeValue !== '' && longitudeValue !== ''
                        && Number.isFinite(lat) && Number.isFinite(lng) && Math.abs(lat) <= 90;
                    createMap(element, hasLocation ? [lat, normalizeLongitude(lng)] : null, true);
                }
                window.setTimeout(() => maps.get(element.id).map.invalidateSize(), 100);
            });
        }
    });

    document.querySelectorAll('.locate-house-button').forEach((button) => {
        button.addEventListener('click', () => {
            const mapEntry = maps.get(button.dataset.map);
            if (!mapEntry) return;
            if (!navigator.geolocation) {
                window.alert('Location services are not available in this browser. You can still click or drag the map pin.');
                return;
            }
            button.disabled = true;
            navigator.geolocation.getCurrentPosition((position) => {
                const point = { lat: position.coords.latitude, lng: position.coords.longitude };
                mapEntry.map.setView([point.lat, point.lng], 17);
                mapEntry.setLocation(point);
                button.disabled = false;
            }, () => {
                window.alert('Could not access your location. Allow location access or select the pin manually.');
                button.disabled = false;
            }, { enableHighAccuracy: true, timeout: 10000, maximumAge: 60000 });
        });
    });
})();
</script>

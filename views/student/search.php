<?php echo displayMessage(); ?>

<div class="row mb-4">
    <div class="col-12">
        <h4 class="font-heading">Search Boarding Houses</h4>
        <p class="text-muted">Find accredited boarding houses within <?php echo escape(getSystemSetting('radius_limit', RADIUS_LIMIT)); ?>km from <?php echo escape(getSystemSetting('campus_name', CAMPUS_NAME)); ?></p>
    </div>
</div>

<!-- Search & Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?php echo BASE_URL; ?>/student/search" class="row g-3">
            <div class="col-md-4">
                <input type="text" class="form-control" name="search" placeholder="Search by name or address..." value="<?php echo escape($search); ?>">
            </div>
            <div class="col-md-3">
                <select class="form-select" name="max_price">
                    <option value="">Max Price</option>
                    <option value="1500" <?php echo ($filters['max_price'] ?? '') == 1500 ? 'selected' : ''; ?>>1,500</option>
                    <option value="2000" <?php echo ($filters['max_price'] ?? '') == 2000 ? 'selected' : ''; ?>>2,000</option>
                    <option value="2500" <?php echo ($filters['max_price'] ?? '') == 2500 ? 'selected' : ''; ?>>2,500</option>
                    <option value="3000" <?php echo ($filters['max_price'] ?? '') == 3000 ? 'selected' : ''; ?>>3,000</option>
                    <option value="3500" <?php echo ($filters['max_price'] ?? '') == 3500 ? 'selected' : ''; ?>>3,500</option>
                </select>
            </div>
            <div class="col-md-3">
                <div class="form-check mt-2">
                    <input class="form-check-input" type="checkbox" name="within_radius" id="within_radius" value="1" <?php echo !empty($filters['within_radius']) ? 'checked' : ''; ?>>
                    <label class="form-check-label" for="within_radius">Within <?php echo escape(getSystemSetting('radius_limit', RADIUS_LIMIT)); ?>km only</label>
                </div>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search me-2"></i>Search</button>
            </div>
        </form>
    </div>
</div>

<!-- Results -->
<div class="row">
    <?php if (empty($boarding_houses)): ?>
    <div class="col-12">
        <div class="alert alert-info">
            <i class="bi bi-info-circle me-2"></i>No boarding houses found. Try adjusting your search criteria.
        </div>
    </div>
    <?php else: ?>
    <?php foreach ($boarding_houses as $bh): ?>
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card h-100">
            <div class="position-relative">
                <?php if (!empty($bh['images'][0])): ?>
                <img src="<?php echo escape(imageStorageUrl((string)$bh['images'][0])); ?>" class="card-img-top" alt="<?php echo escape($bh['name']); ?>" style="height: 200px; object-fit: cover;">
                <?php else: ?>
                <div class="card-img-top bg-light text-muted d-flex flex-column align-items-center justify-content-center" role="img" aria-label="No property photo" style="height: 200px;"><i class="bi bi-house display-4"></i><span>No photo available</span></div>
                <?php endif; ?>
                <span class="position-absolute top-0 end-0 m-2">
                    <?php echo getStatusBadge($bh['accreditation_status']); ?>
                </span>
                <?php if (is_numeric($bh['distance_from_campus'] ?? null) && (float)$bh['distance_from_campus'] <= 2): ?>
                <span class="position-absolute bottom-0 start-0 m-2 badge bg-success">
                    <i class="bi bi-geo-alt me-1"></i><?php echo number_format($bh['distance_from_campus'], 1); ?> km
                </span>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <h5 class="card-title"><?php echo escape($bh['name']); ?></h5>
                <p class="text-muted small mb-2"><i class="bi bi-geo-alt me-1"></i><?php echo escape($bh['address']); ?></p>
                
                <div class="d-flex align-items-center mb-2">
                    <?php if ($bh['rating'] > 0): ?>
                    <div class="me-2">
                        <?php echo renderRating($bh['rating'], false); ?>
                    </div>
                    <small class="text-muted">(<?php echo $bh['total_ratings']; ?>)</small>
                    <?php else: ?>
                    <small class="text-muted">No ratings yet</small>
                    <?php endif; ?>
                </div>
                
                <div class="row text-center mb-3">
                    <div class="col-4">
                        <small class="text-muted">Single</small>
                        <div class="fw-bold text-primary"><?php echo formatCurrency($bh['rental_single']); ?></div>
                    </div>
                    <div class="col-4">
                        <small class="text-muted">Double</small>
                        <div class="fw-bold text-primary"><?php echo formatCurrency($bh['rental_double']); ?></div>
                    </div>
                    <div class="col-4">
                        <small class="text-muted">Triple</small>
                        <div class="fw-bold text-primary"><?php echo formatCurrency($bh['rental_triple']); ?></div>
                    </div>
                </div>
                
                <a href="<?php echo BASE_URL; ?>/index.php?page=student/boarding-house&amp;id=<?php echo (int)$bh['id']; ?>" class="btn btn-outline-primary w-100">View Details</a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Map Section -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 font-heading"><i class="bi bi-map me-2"></i>Map View</h5>
            </div>
            <div class="card-body">
                <div id="map" role="application" aria-label="Map of nearby boarding houses" style="height: 400px; width: 100%; background: #eee;"></div>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
(() => {
    const mapElement = document.getElementById('map');
    if (!mapElement || typeof L === 'undefined') {
        if (mapElement) mapElement.textContent = 'Map service is temporarily unavailable.';
        return;
    }

    const locations = <?php
        $mapLocations = [];
        foreach ($boarding_houses as $house) {
            if (is_numeric($house['latitude'] ?? null) && is_numeric($house['longitude'] ?? null)
                && abs((float)$house['latitude']) <= 90 && abs((float)$house['longitude']) <= 180) {
                $mapLocations[] = [
                    'id' => (int)$house['id'],
                    'name' => (string)$house['name'],
                    'lat' => (float)$house['latitude'],
                    'lng' => (float)$house['longitude'],
                    'distance' => is_numeric($house['distance_from_campus'] ?? null) ? (float)$house['distance_from_campus'] : null
                ];
            }
        }
        echo json_encode($mapLocations, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
    ?>;
    const campus = [<?php echo (float)getSystemSetting('campus_lat', CAMPUS_LAT); ?>, <?php echo (float)getSystemSetting('campus_lng', CAMPUS_LNG); ?>];
    const map = L.map(mapElement, { scrollWheelZoom: false }).setView(campus, 13);
    L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}', {
        maxZoom: 19,
        attribution: 'Tiles &copy; Esri'
    }).addTo(map);
    L.marker(campus).addTo(map).bindPopup(
        <?php echo json_encode((string)getSystemSetting('campus_name', CAMPUS_NAME), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>
    );

    locations.forEach((location) => {
        const popup = document.createElement('span');
        const title = document.createElement('strong');
        title.textContent = location.name;
        popup.appendChild(title);
        if (location.distance !== null) {
            const distance = document.createElement('span');
            distance.textContent = ' · ' + location.distance.toFixed(1) + ' km from campus';
            popup.appendChild(distance);
        }
        const link = document.createElement('a');
        link.href = '<?php echo BASE_URL; ?>/index.php?page=student/boarding-house&id=' + encodeURIComponent(location.id);
        link.textContent = ' View details';
        popup.appendChild(document.createElement('br'));
        popup.appendChild(link);
        L.marker([location.lat, location.lng]).addTo(map).bindPopup(popup);
    });
})();
</script>

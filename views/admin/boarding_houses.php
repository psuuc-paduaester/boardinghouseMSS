<?php echo displayMessage(); ?>

<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <h4 class="font-heading mb-0">Boarding Houses</h4>
        <div>
            <a href="?status=all" class="btn btn-sm <?php echo ($status ?? '') === '' ? 'btn-primary' : 'btn-outline-primary'; ?>">All</a>
            <a href="?status=approved" class="btn btn-sm <?php echo ($status ?? '') === 'approved' ? 'btn-success' : 'btn-outline-success'; ?>">Approved</a>
            <a href="?status=pending" class="btn btn-sm <?php echo ($status ?? '') === 'pending' ? 'btn-warning' : 'btn-outline-warning'; ?>">Pending</a>
            <a href="?status=rejected" class="btn btn-sm <?php echo ($status ?? '') === 'rejected' ? 'btn-danger' : 'btn-outline-danger'; ?>">Rejected</a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="boardingHousesTable">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Owner</th>
                        <th>Address</th>
                        <th>Distance</th>
                        <th>Status</th>
                        <th>Listing</th>
                        <th>Rating</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($boarding_houses)): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">No boarding houses found</td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($boarding_houses as $bh): ?>
                    <tr>
                        <td>
                            <strong><?php echo $bh['name']; ?></strong>
                        </td>
                        <td><?php echo $bh['owner_first_name'] . ' ' . $bh['owner_last_name']; ?></td>
                        <td><?php echo $bh['address']; ?></td>
                        <td><?php echo is_numeric($bh['distance_from_campus'] ?? null) ? number_format((float)$bh['distance_from_campus'], 1) . ' km' : 'Not available'; ?></td>
                        <td><?php echo getStatusBadge($bh['accreditation_status']); ?></td>
                        <td><span class="badge bg-<?php echo !empty($bh['is_active']) ? 'success' : 'secondary'; ?>"><?php echo !empty($bh['is_active']) ? 'Active' : 'Paused'; ?></span></td>
                        <td>
                            <?php if ($bh['rating'] > 0): ?>
                            <?php echo renderRating($bh['rating']); ?>
                            <?php else: ?>
                            <span class="text-muted">No ratings</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="btn-group">
                                <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#viewModal<?php echo $bh['id']; ?>">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <?php if ($bh['accreditation_status'] === 'pending'): ?>
                                <form method="POST" action="<?php echo BASE_URL; ?>/index.php?page=admin/boarding-houses" class="d-inline">
                                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                    <input type="hidden" name="id" value="<?php echo intval($bh['id']); ?>">
                                    <input type="hidden" name="action" value="approve">
                                    <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Approve this boarding house?')">
                                        <i class="bi bi-check"></i>
                                    </button>
                                </form>
                                <form method="POST" action="<?php echo BASE_URL; ?>/index.php?page=admin/boarding-houses" class="d-inline">
                                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                    <input type="hidden" name="id" value="<?php echo intval($bh['id']); ?>">
                                    <input type="hidden" name="action" value="reject">
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Reject this boarding house?')">
                                        <i class="bi bi-x"></i>
                                    </button>
                                </form>
                                <?php endif; ?>
                                <?php if ($bh['accreditation_status'] === 'approved'): ?>
                                <form method="POST" action="<?php echo BASE_URL; ?>/index.php?page=admin/boarding-houses" class="d-inline" onsubmit="return confirm('Change this listing’s availability?')">
                                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                    <input type="hidden" name="id" value="<?php echo intval($bh['id']); ?>">
                                    <input type="hidden" name="action" value="toggle_active">
                                    <button type="submit" class="btn btn-sm btn-outline-<?php echo !empty($bh['is_active']) ? 'warning' : 'success'; ?>" title="<?php echo !empty($bh['is_active']) ? 'Pause listing' : 'Activate listing'; ?>">
                                        <i class="bi bi-<?php echo !empty($bh['is_active']) ? 'pause-circle' : 'play-circle'; ?>"></i>
                                    </button>
                                </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    
                    <!-- View Modal -->
                    <div class="modal fade" id="viewModal<?php echo $bh['id']; ?>" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title"><?php echo $bh['name']; ?></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p><strong>Owner:</strong> <?php echo $bh['owner_first_name'] . ' ' . $bh['owner_last_name']; ?></p>
                                            <p><strong>Contact:</strong> <?php echo $bh['owner_phone']; ?></p>
                                            <p><strong>Address:</strong> <?php echo $bh['address']; ?></p>
                                            <p><strong>Barangay:</strong> <?php echo $bh['barangay']; ?></p>
                                            <p><strong>Business permit:</strong>
                                                <?php if (!empty($bh['owner_business_permit'])): ?>
                                                <a href="<?php echo BASE_URL; ?>/index.php?page=business-permit&amp;owner_id=<?php echo (int)$bh['owner_id']; ?>" target="_blank" rel="noopener noreferrer">View permit image</a>
                                                <?php else: ?>
                                                <span class="text-muted">Not provided</span>
                                                <?php endif; ?>
                                            </p>
                                        </div>
                                        <div class="col-md-6">
                                            <p><strong>Single Room:</strong> <?php echo formatCurrency($bh['rental_single']); ?></p>
                                            <p><strong>Double Room:</strong> <?php echo formatCurrency($bh['rental_double']); ?></p>
                                            <p><strong>Triple Room:</strong> <?php echo formatCurrency($bh['rental_triple']); ?></p>
                                            <p><strong>Distance:</strong> <?php echo is_numeric($bh['distance_from_campus'] ?? null) ? number_format((float)$bh['distance_from_campus'], 1) . ' km' : 'Not available'; ?></p>
                                            <?php if (is_numeric($bh['latitude'] ?? null) && is_numeric($bh['longitude'] ?? null)): ?>
                                            <a class="btn btn-sm btn-outline-primary" target="_blank" rel="noopener noreferrer" href="https://www.openstreetmap.org/?mlat=<?php echo rawurlencode((string)$bh['latitude']); ?>&amp;mlon=<?php echo rawurlencode((string)$bh['longitude']); ?>#map=17/<?php echo rawurlencode((string)$bh['latitude']); ?>/<?php echo rawurlencode((string)$bh['longitude']); ?>"><i class="bi bi-map me-1"></i>View location</a>
                                            <?php else: ?>
                                            <p class="text-muted"><i class="bi bi-geo-alt me-1"></i>No map location supplied</p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <hr>
                                    <p><strong>Description:</strong></p>
                                    <p><?php echo $bh['description'] ?? 'No description'; ?></p>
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

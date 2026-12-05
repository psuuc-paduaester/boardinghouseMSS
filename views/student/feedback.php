<?php echo displayMessage(); ?>

<div class="row mb-4">
    <div class="col-12">
        <h4 class="font-heading">Feedback</h4>
        <p class="text-muted">Submit feedback about your boarding house experience</p>
        <div class="alert alert-info" role="note">
            Your name is hidden from boarding house owners and other users. Only administrators can see who submitted feedback.
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 font-heading">Submit Feedback</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="<?php echo BASE_URL; ?>/index.php?page=student/feedback">
            <input type="hidden" name="form_action" value="submit_feedback">
            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
            
            <div class="mb-3">
                <label class="form-label">Boarding House</label>
                <select name="boarding_house_id" class="form-select" required>
                    <option value="">Select Boarding House</option>
                    <?php
                    $bhModel = new BoardingHouse();
                    $boarding_houses = $bhModel->getAll(['status' => 'approved']);
                    foreach ($boarding_houses as $bh):
                    ?>
                    <option value="<?php echo $bh['id']; ?>"><?php echo $bh['name']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Rating</label>
                <div class="rating">
                    <?php for ($i = 5; $i >= 1; $i--): ?>
                    <input type="radio" name="rating" value="<?php echo $i; ?>" id="rating<?php echo $i; ?>" <?php echo $i === 5 ? 'checked' : ''; ?>>
                    <label for="rating<?php echo $i; ?>" aria-label="<?php echo $i; ?> star<?php echo $i === 1 ? '' : 's'; ?>"><i class="bi bi-star-fill"></i></label>
                    <?php endfor; ?>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Comment</label>
                <textarea name="comment" class="form-control" rows="4" placeholder="Share your experience..."></textarea>
            </div>
            
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-send me-2"></i>Submit Feedback
            </button>
        </form>
    </div>
</div>

<div class="card mt-4">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 font-heading">My feedback</h5>
    </div>
    <div class="card-body">
        <?php if (empty($my_feedbacks)): ?>
        <p class="text-muted text-center py-3 mb-0">You have not submitted feedback yet.</p>
        <?php else: ?>
        <div class="d-grid gap-3">
            <?php foreach ($my_feedbacks as $feedback): ?>
            <article class="border rounded p-3">
                <div class="d-flex justify-content-between align-items-start gap-3 mb-2">
                    <div>
                        <h6 class="mb-1"><?php echo escape($feedback['boarding_house_name'] ?? 'Boarding House'); ?></h6>
                        <span class="text-warning" aria-label="<?php echo intval($feedback['rating'] ?? 0); ?> out of 5 stars"><?php echo str_repeat('★', max(0, min(5, (int)($feedback['rating'] ?? 0)))); ?></span>
                        <small class="text-muted ms-2"><?php echo escape(formatDate($feedback['created_at'])); ?></small>
                    </div>
                    <span class="badge bg-<?php echo ($feedback['status'] ?? '') === 'approved' ? 'success' : (($feedback['status'] ?? '') === 'hidden' ? 'secondary' : 'warning'); ?>"><?php echo escape(ucfirst($feedback['status'] ?? 'pending')); ?></span>
                </div>
                <?php if (($feedback['status'] ?? '') === 'pending'): ?>
                <form method="POST" action="<?php echo BASE_URL; ?>/index.php?page=student/feedback">
                    <input type="hidden" name="form_action" value="update_feedback">
                    <input type="hidden" name="feedback_id" value="<?php echo intval($feedback['id']); ?>">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label" for="rating-<?php echo intval($feedback['id']); ?>">Rating</label>
                            <select id="rating-<?php echo intval($feedback['id']); ?>" name="rating" class="form-select" required>
                                <?php for ($rating = 5; $rating >= 1; $rating--): ?>
                                <option value="<?php echo $rating; ?>" <?php echo (int)$feedback['rating'] === $rating ? 'selected' : ''; ?>><?php echo $rating; ?> star<?php echo $rating === 1 ? '' : 's'; ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="col-md-7">
                            <label class="form-label" for="comment-<?php echo intval($feedback['id']); ?>">Comment</label>
                            <textarea id="comment-<?php echo intval($feedback['id']); ?>" name="comment" class="form-control" rows="2" required><?php echo escape($feedback['comment'] ?? ''); ?></textarea>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-outline-primary" title="Save changes"><i class="bi bi-save"></i></button>
                        </div>
                    </div>
                </form>
                <div class="mt-2">
                        <form method="POST" action="<?php echo BASE_URL; ?>/index.php?page=student/feedback" onsubmit="return confirmDelete('Delete this pending feedback?')">
                            <input type="hidden" name="form_action" value="delete_feedback">
                            <input type="hidden" name="feedback_id" value="<?php echo intval($feedback['id']); ?>">
                            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                            <button type="submit" class="btn btn-outline-danger" title="Delete feedback"><i class="bi bi-trash"></i></button>
                        </form>
                </div>
                <?php else: ?>
                <p class="mb-0 text-break"><?php echo nl2br(escape($feedback['comment'] ?? '')); ?></p>
                <?php endif; ?>
            </article>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<style>
.rating {
    display: flex;
    flex-direction: row-reverse;
    gap: 5px;
}
.rating input {
    position: absolute;
    opacity: 0;
    pointer-events: none;
}
.rating label {
    cursor: pointer;
    font-size: 1.5rem;
    color: #adb5bd;
}
.rating input:checked + label,
.rating input:checked ~ label {
    color: #f0ad00;
}
.rating label:hover,
.rating label:hover ~ label {
    color: #f0ad00;
}
.rating input:focus-visible + label {
    outline: 2px solid currentColor;
    outline-offset: 3px;
}
</style>

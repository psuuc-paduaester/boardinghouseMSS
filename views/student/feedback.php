<?php echo displayMessage(); ?>

<div class="row mb-4">
    <div class="col-12">
        <h4 class="font-heading">Feedback</h4>
        <p class="text-muted">Submit feedback about your boarding house experience</p>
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
                    <label for="rating<?php echo $i; ?>"><i class="bi bi-star-fill text-warning"></i></label>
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

<style>
.rating {
    display: flex;
    flex-direction: row-reverse;
    gap: 5px;
}
.rating input {
    display: none;
}
.rating label {
    cursor: pointer;
    font-size: 1.5rem;
}
.rating input:checked ~ label {
    color: #ffc107;
}
.rating label:hover,
.rating label:hover ~ label {
    color: #ffc107;
}
</style>

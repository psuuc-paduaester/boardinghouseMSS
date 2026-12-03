<?php echo displayMessage(); ?>

<div class="row mb-4">
    <div class="col-12">
        <h4 class="font-heading">Feedback</h4>
        <p class="text-muted">View and manage feedback from tenants</p>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <?php
        $ownerId = $_SESSION['owner_id'] ?? 0;
        $bhModel = new BoardingHouse();
        $boarding_house = $bhModel->getByOwnerId($ownerId);
        $feedbacks = [];
        
        if ($boarding_house) {
            $feedbackModel = new Feedback();
            $feedbacks = $feedbackModel->getByBoardingHouseId($boarding_house['id']);
        }
        ?>
        
        <?php if (empty($feedbacks)): ?>
        <p class="text-muted text-center py-4">No feedback available</p>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Rating</th>
                        <th>Comment</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($feedbacks as $feedback): ?>
                    <tr>
                        <td><?php echo htmlspecialchars(trim(($feedback['first_name'] ?? '') . ' ' . ($feedback['last_name'] ?? ''))); ?></td>
                        <td>
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="bi bi-star<?php echo $i <= ($feedback['rating'] ?? 0) ? '-fill' : ''; ?> text-warning"></i>
                            <?php endfor; ?>
                        </td>
                        <td><?php echo htmlspecialchars($feedback['comment'] ?? '-'); ?></td>
                        <td><small class="text-muted"><?php echo date('M d, Y', strtotime($feedback['created_at'])); ?></small></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php
/**
 * View Helper Functions
 * Boarding House Management System
 */

/**
 * Load View with Layout
 */
function views($view, $data = []) {
    extract($data);
    
    $viewFile = VIEW_PATH . $view . '.php';
    
    if (!file_exists($viewFile)) {
        echo "View not found: $view";
        return;
    }
    
    // For auth pages, use auth_layout
    if (isset($data['page']) && $data['page'] === 'auth') {
        include VIEW_PATH . 'layout/auth_layout.php';
        return;
    }
    
    // For dashboard pages (admin, owner, student), include header and footer
    if (isset($data['page']) && in_array($data['page'], ['admin', 'owner', 'student'])) {
        include VIEW_PATH . 'layout/header.php';
        include $viewFile;
        include VIEW_PATH . 'layout/footer.php';
        return;
    }
    
    // Default: include view directly
    include $viewFile;
}

/**
 * Render star rating
 */
function renderRating($rating, $showValue = true) {
    $html = '<div class="rating">';
    $fullStars = floor($rating);
    $hasHalf = ($rating - $fullStars) >= 0.5;
    $emptyStars = 5 - $fullStars - ($hasHalf ? 1 : 0);
    
    for ($i = 0; $i < $fullStars; $i++) {
        $html .= '<i class="bi bi-star-fill text-warning"></i>';
    }
    
    if ($hasHalf) {
        $html .= '<i class="bi bi-star-half text-warning"></i>';
    }
    
    for ($i = 0; $i < $emptyStars; $i++) {
        $html .= '<i class="bi bi-star text-secondary"></i>';
    }
    
    if ($showValue) {
        $html .= ' <span class="ms-1">' . number_format($rating, 1) . '</span>';
    }
    
    $html .= '</div>';
    return $html;
}

/**
 * Get room type badge
 */
function getRoomTypeBadge($type) {
    $badges = [
        'single' => '<span class="badge bg-primary">Single</span>',
        'double' => '<span class="badge bg-info">Double</span>',
        'triple' => '<span class="badge bg-secondary">Triple</span>'
    ];
    return $badges[$type] ?? '<span class="badge bg-secondary">' . ucfirst($type) . '</span>';
}

/**
 * Calculate occupancy percentage
 */
function calculateOccupancy($current, $capacity) {
    if ($capacity == 0) return 0;
    return round(($current / $capacity) * 100);
}

/**
 * Get occupancy badge color
 */
function getOccupancyColor($percentage) {
    if ($percentage >= 90) return 'danger';
    if ($percentage >= 70) return 'warning';
    return 'success';
}

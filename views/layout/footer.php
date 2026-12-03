<?php
// If this is included after the main the content, close main container
?>
                </div>
            </div>
        </div>
    </main>
    
    <!-- Footer -->
    <footer class="mt-auto py-3 bg-light border-top">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="text-muted mb-0">
                        &copy; <?php echo date('Y'); ?> <?php echo escape(getSystemSetting('system_name', APP_NAME)); ?>. All rights reserved.
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="text-muted mb-0">
                        Developed for <?php echo escape(getSystemSetting('campus_name', CAMPUS_NAME)); ?>
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Auto-dismiss alerts after 5 seconds
        setTimeout(function() {
            $('.alert').fadeOut('slow', function() {
                $(this).remove();
            });
        }, 5000);
        
        // Confirm delete function
        function confirmDelete(message) {
            return confirm(message || 'Are you sure you want to delete this item? This action cannot be undone.');
        }
        
        // Form submission prevention for double-click
        $('form').on('submit', function() {
            var $submitBtn = $(this).find('button[type="submit"]');
            if ($submitBtn.length) {
                $submitBtn.prop('disabled', true);
                setTimeout(function() {
                    $submitBtn.prop('disabled', false);
                }, 3000);
            }
        });
        
        // CSRF token for AJAX requests
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    </script>
    
    <?php
    // Load page-specific scripts if any
    if (isset($page_scripts)) {
        echo $page_scripts;
    }
    ?>
</body>
</html>

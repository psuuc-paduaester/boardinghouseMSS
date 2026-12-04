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
        // Keep dialogs outside tables, overflow containers, cards, and animated page wrappers.
        window.attachBhmssModals = function(root) {
            root.querySelectorAll('.modal').forEach(function(modal) {
                if (modal.closest('.page-content')) modal.dataset.livePageModal = 'true';
                document.body.appendChild(modal);
                modal.setAttribute('role', 'dialog');
                modal.setAttribute('aria-modal', 'true');
                const title = modal.querySelector('.modal-title');
                if (title) {
                    if (!title.id) title.id = modal.id + '-title';
                    modal.setAttribute('aria-labelledby', title.id);
                }
            });
        };
        window.attachBhmssModals(document);

        // Promote flash messages above page/card stacking contexts and dismiss politely.
        document.querySelectorAll('.app-flash-toast').forEach(function(message) {
            document.body.appendChild(message);
            var dismissTimer;
            var dismiss = function() {
                dismissTimer = window.setTimeout(function() {
                    bootstrap.Alert.getOrCreateInstance(message).close();
                }, 6500);
            };
            var pause = function() { window.clearTimeout(dismissTimer); };
            message.addEventListener('mouseenter', pause);
            message.addEventListener('focusin', pause);
            message.addEventListener('mouseleave', dismiss);
            message.addEventListener('focusout', dismiss);
            dismiss();
        });
        
        // Confirm delete function
        function confirmDelete(message) {
            return confirm(message || 'Are you sure you want to delete this item? This action cannot be undone.');
        }

        $('form').on('submit', function(event) {
            if (this.hasAttribute('onsubmit')) return;
            var formAction = this.querySelector('[name="form_action"]');
            var legacyAction = this.querySelector('[name="action"]');
            var operation = legacyAction && formAction && formAction.value === 'handle_reservation'
                ? legacyAction.value
                : (formAction ? formAction.value : (legacyAction ? legacyAction.value : ''));
            if (!/^(save_|update_|delete_|create_|approve|reject|cancel|terminate|activate_|deactivate_|verify$|toggle_|record_|submit_|review_|admin_create_|admin_record_|manage_payment_)/.test(operation)) return;
            var submitter = event.originalEvent ? event.originalEvent.submitter : null;
            if (submitter && submitter.hasAttribute('onclick')) return;
            if (!window.confirm('Are you sure you want to ' + operation.replace(/_/g, ' ') + '?')) event.preventDefault();
        });
        
        // Form submission prevention for double-click
        $('form').on('submit', function(event) {
            var submitter = event.originalEvent ? event.originalEvent.submitter : null;
            if (submitter && submitter.name) {
                var hiddenSubmitter = document.createElement('input');
                hiddenSubmitter.type = 'hidden';
                hiddenSubmitter.name = submitter.name;
                hiddenSubmitter.value = submitter.value;
                this.appendChild(hiddenSubmitter);
            }

            var $submitBtn = $(this).find('button[type="submit"], input[type="submit"]');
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

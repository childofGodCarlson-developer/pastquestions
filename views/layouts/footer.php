    </main>
    
    <footer class="bg-dark text-light py-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>The Guide - Revise</h5>
                    <p>Your comprehensive library for GCE and HND past questions, mock exams, and course notes.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p>&copy; <?= date('Y') ?> The Guide - Revise. All rights reserved.</p>
                    <p>Cameroon</p>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Screenshot Prevention Script -->
    <script>
        // Prevent right-click
        document.addEventListener('contextmenu', function(e) {
            <?php if (!isset($_SESSION['subscription_expiry']) || strtotime($_SESSION['subscription_expiry']) <= time()): ?>
            e.preventDefault();
            return false;
            <?php endif; ?>
        });
        
        // Prevent common screenshot shortcuts
        document.addEventListener('keydown', function(e) {
            <?php if (!isset($_SESSION['subscription_expiry']) || strtotime($_SESSION['subscription_expiry']) <= time()): ?>
            // Disable Print Screen, F12, Ctrl+Shift+I, Ctrl+Shift+J, Ctrl+U
            if (e.key === 'PrintScreen' || 
                e.key === 'F12' || 
                (e.ctrlKey && e.shiftKey && (e.key === 'I' || e.key === 'J')) ||
                (e.ctrlKey && e.key === 'u')) {
                e.preventDefault();
                return false;
            }
            <?php endif; ?>
        });
        
        // Disable text selection for free users
        <?php if (!isset($_SESSION['subscription_expiry']) || strtotime($_SESSION['subscription_expiry']) <= time()): ?>
        document.addEventListener('selectstart', function(e) {
            e.preventDefault();
            return false;
        });
        
        document.addEventListener('dragstart', function(e) {
            e.preventDefault();
            return false;
        });
        <?php endif; ?>
    </script>
</body>
</html>

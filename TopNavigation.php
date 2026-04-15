<?php
class TopNavigation {
    private $pageTitle;

    public function __construct($pageTitle = 'Dashboard') {
        $this->pageTitle = $pageTitle;
    }

    public function render() {
        ?>
        <header class="dashboard-header bg-white sticky top-0 z-50 shadow-sm">
            <div class="flex items-center justify-between px-6 py-3 h-16">
                <div class="flex items-center">
                    <h1 class="text-xl font-semibold text-gray-800">
                        <?php echo htmlspecialchars($this->pageTitle); ?>
                    </h1>
                </div>
                
                <div class="flex items-center space-x-4">
                    <!-- Notification and message buttons -->
                </div>
            </div>
        </header>
        <?php
    }
}
?>

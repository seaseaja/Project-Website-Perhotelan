<?php
/** Simple admin navigation shown after uploading a room (upload_image.php redirects to navbar.php). */
class Navbar {
    private $userId;

    public function __construct($userId) {
        $this->userId = $userId;
    }

    public function render() {
        if (!$this->userId) {
            header('Location: login.php');
            exit;
        }
        $message = $_GET['message'] ?? '';
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8" />
            <meta name="viewport" content="width=device-width, initial-scale=1" />
            <title>Grand Horrizon Hotel</title>
            <script src="https://cdn.tailwindcss.com"></script>
        </head>
        <body class="bg-black text-[#deb887] min-h-screen">
            <nav class="flex flex-wrap gap-6 px-6 py-4 border-b border-[#deb887]/30">
                <a href="index.php" class="font-bold">Grand Horrizon</a>
                <a href="index.php#rooms">Rooms</a>
                <a href="upload_image.php">Add room</a>
                <a href="guests.php">Guests</a>
                <a href="report.php">Report</a>
                <a href="logout.php" class="ml-auto">Logout</a>
            </nav>
            <?php if ($message !== ''): ?>
                <p role="status" class="m-6 p-4 rounded border border-green-500 text-green-300">
                    <?php echo htmlspecialchars($message); ?>
                </p>
            <?php endif; ?>
        </body>
        </html>
        <?php
    }
}

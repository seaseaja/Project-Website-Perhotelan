<?php
require_once __DIR__ . '/../database.php';

class RoomUploader {
    private $conn;
    private $errors = [];

    public function __construct() {
        $this->conn = Database::getInstance()->getConnection();
    }

    public function handleRequest() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            return $this->processForm();
        }
        return false;
    }

    private function processForm() {
        $name = $this->conn->real_escape_string($_POST['name'] ?? '');
        $description = $this->conn->real_escape_string($_POST['description'] ?? '');
        $size = $this->conn->real_escape_string($_POST['size'] ?? '');
        $maxGuests = isset($_POST['max_guests']) ? (int)$_POST['max_guests'] : 0;
        $imageUrl = $this->conn->real_escape_string($_POST['image_url'] ?? '');

        if (!$name || !$description || !$size || $maxGuests <= 0 || !$imageUrl) {
            $this->errors[] = "All fields are required and must be valid.";
            return false;
        }

        $stmt = $this->conn->prepare("INSERT INTO rooms (name, description, image_path, size, max_guests) VALUES (?, ?, ?, ?, ?)");
        if (!$stmt) {
            $this->errors[] = "Prepare failed: " . $this->conn->error;
            return false;
        }
        $stmt->bind_param("ssssi", $name, $description, $imageUrl, $size, $maxGuests);
        $result = $stmt->execute();
        if (!$result) {
            $this->errors[] = "Execute failed: " . $stmt->error;
        }
        $stmt->close();
        return $result;
    }

    public function getErrors() {
        return $this->errors;
    }

    public function renderForm() {
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8" />
            <meta name="viewport" content="width=device-width, initial-scale=1" />
            <title>Upload Room Image</title>
        </head>
        <body>
            <h2>Upload Room Image via URL</h2>
            <?php if (!empty($this->errors)): ?>
                <div style="color: red;">
                    <ul>
                        <?php foreach ($this->errors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            <form action="" method="POST">
                <label for="name">Room Name:</label><br />
                <input type="text" name="name" id="name" required /><br /><br />

                <label for="description">Description:</label><br />
                <textarea name="description" id="description" required></textarea><br /><br />

                <label for="size">Size (e.g., 35 sqm):</label><br />
                <input type="text" name="size" id="size" required /><br /><br />

                <label for="max_guests">Max Guests:</label><br />
                <input type="number" name="max_guests" id="max_guests" required /><br /><br />

                <label for="image_url">Image URL:</label><br />
                <input type="url" name="image_url" id="image_url" required /><br /><br />

                <button type="submit">Add Room</button>
            </form>
        </body>
        </html>
        <?php
    }
}
?>

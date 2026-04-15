<?php
include 'koneksi.php';

// Fetch testimonials from database
$sql = "SELECT guest_name, role, rating, comment, published_at FROM testimonials ORDER BY published_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>User Reviews - Grand Horizon Hotel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="style.css" />
</head>
<body class="bg-gray-900 text-white p-8">
    <h1 class="text-4xl font-bold mb-8 text-center">User Reviews & Ratings</h1>
    <div class="max-w-4xl mx-auto space-y-8">
        <?php
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $guest_name = htmlspecialchars($row['guest_name']);
                $role = htmlspecialchars($row['role']);
                $rating = (int)$row['rating'];
                $comment = nl2br(htmlspecialchars($row['comment']));
                $published_at = date('F j, Y', strtotime($row['published_at']));

                // Generate stars for rating (max 5)
                $stars = str_repeat('&#9733;', $rating) . str_repeat('&#9734;', 5 - $rating);

                echo '<div class="bg-gray-800 rounded-lg p-6 shadow-md">';
                echo '<div class="flex justify-between items-center mb-2">';
                echo '<h3 class="text-xl font-semibold">' . $guest_name . '</h3>';
                echo '<span class="text-yellow-400 text-lg" title="Rating">' . $stars . '</span>';
                echo '</div>';
                echo '<p class="italic text-gray-400 mb-4">' . $role . '</p>';
                echo '<p class="mb-4">' . $comment . '</p>';
                echo '<p class="text-sm text-gray-500">Reviewed on ' . $published_at . '</p>';
                echo '</div>';
            }
        } else {
            echo '<p class="text-center text-gray-400">No reviews available at the moment.</p>';
        }
        ?>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>

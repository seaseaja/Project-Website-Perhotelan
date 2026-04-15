<?php
class FavoriteView {
    public function render($favoriteRooms) {
        echo <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Favorite Items</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"  rel="stylesheet">
    <style>
        body { font-family: Arial; padding: 20px; background: #1a1a1a; color: #deb887; }
        h2 { color: #deb887; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; }
        .card { background: #1a1a1a; padding: 15px; border-radius: 8px; box-shadow: 0 0 5px rgba(0,0,0,0.1); position: relative; color: #deb887; }
        .card img { width: 100%; border-radius: 6px; }
        .favorite-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            font-size: 20px;
            cursor: pointer;
            transition: color 0.3s ease;
        }
        .favorite-btn.favorited {
            color: red;
        }
    </style>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>       
    <script>
        \$(document).ready(function() {
            \$('.favorite-btn').click(function() {
                const itemId = \$(this).data('id');
                const itemType = \$(this).data('type');
                const btn = \$(this);

                \$.ajax({
                    url: 'add_favorite.php',
                    method: 'POST',
                    data: { type: itemType, item_id: itemId },
                    success: function(response) {
                        if (response.status === 'added') {
                            btn.addClass('favorited');
                            btn.html('<i class="fa-solid fa-heart"></i>');
                        } else if (response.status === 'removed') {
                            btn.removeClass('favorited');
                            btn.html('<i class="fa-regular fa-heart"></i>');
                        }
                    },
                    error: function() {
                        alert('Gagal memperbarui favorit.');
                    }
                });
            });
        });
    </script>
</head>
<body>

<h1>Favorit Saya</h1>

<!-- Rooms -->
<h2>Kamar Favorit</h2>
HTML;

        if (!empty($favoriteRooms)) {
            echo '<div class="grid">';
            foreach ($favoriteRooms as $room) {
                echo '
                <div class="card">
                    <img src="' . (!empty($room['image']) ? 'images/' . htmlspecialchars($room['image']) : 'https://via.placeholder.com/250x150?text=Room+Image') . '" alt="' . htmlspecialchars($room['name'] ?? 'Room Name') . '" />
                    <h3>' . htmlspecialchars($room['name'] ?? 'N/A') . '</h3>
                    <p>' . htmlspecialchars(substr($room['description'] ?? '', 0, 100)) . '...</p>
                    <span class="favorite-btn favorited" data-id="' . $room['id'] . '" data-type="room">
                        <i class="fa-solid fa-heart"></i>
                    </span>
                </div>';
            }
            echo '</div>';
        } else {
            echo '<p>Tidak ada kamar favorit.</p>';
        }

        echo '</body></html>';
    }
}
?>
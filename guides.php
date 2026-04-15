<?php
require_once 'classes/TourGuide.php';

$tourGuideModel = new TourGuide();
$attractions = $tourGuideModel->getAllAttractions();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Travel Guides - Grand Horizon Hotel</title>
    <link rel="stylesheet" href="style.css" />
    <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&callback=initMap" async defer></script>
    <script>
        function initMap() {
            const map = new google.maps.Map(document.getElementById("map"), {
                zoom: 11,
                center: { lat: -8.5, lng: 115.2 },
            });

            const attractions = <?php echo json_encode($attractions); ?>;

            attractions.forEach(attraction => {
                const marker = new google.maps.Marker({
                    position: { lat: parseFloat(attraction.latitude), lng: parseFloat(attraction.longitude) },
                    map: map,
                    title: attraction.name,
                });

                const infoWindow = new google.maps.InfoWindow({
                    content: `<h3>${attraction.name}</h3><p>${attraction.description}</p>`,
                });

                marker.addListener('click', () => {
                    infoWindow.open(map, marker);
                });
            });
        }
    </script>
</head>
<body>
    <h2>Local Travel Guides</h2>

    <div id="map" style="width: 100%; height: 400px; margin-bottom: 20px;"></div>

    <div class="guide">
        <h3>Top City Attractions</h3>
        <p>Explore the must-see landmarks and hidden gems of our vibrant city.</p>
        <a href="#">Read More</a>
    </div>
</body>
</html>

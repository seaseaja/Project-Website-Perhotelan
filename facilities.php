<?php
include 'koneksi.php';

// Query to get all facilities
$sql = "SELECT nama, gambar AS url_gambar, jenis FROM fasilitas_hotel ORDER BY jenis, nama";
$result = $conn->query($sql);

$internalFacilities = [];
$externalFacilities = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        if (strtolower($row['jenis']) === 'internal') {
            $internalFacilities[] = $row;
        } elseif (strtolower($row['jenis']) === 'external') {
            $externalFacilities[] = $row;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Facilities - Grand Horizon Hotel</title>
    <link rel="stylesheet" href="style.css" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">

    <div class="container mx-auto px-4 py-10">
        <h1 class="text-4xl font-bold mb-8 text-center">Our Facilities</h1>

        <?php if (count($internalFacilities) > 0): ?>
            <h2 class="text-2xl font-semibold mb-6">Internal Room Facilities</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8 mb-12">
                <?php foreach ($internalFacilities as $facility): ?>
                    <div class="bg-white rounded-lg shadow p-4 flex flex-col items-center">
                        <img src="images/<?php echo htmlspecialchars($facility['url_gambar']); ?>" alt="<?php echo htmlspecialchars($facility['nama']); ?>" class="w-32 h-32 object-cover rounded mb-4" />
                        <h3 class="text-lg font-semibold text-gray-800"><?php echo htmlspecialchars($facility['nama']); ?></h3>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (count($externalFacilities) > 0): ?>
            <h2 class="text-2xl font-semibold mb-6">External Room Facilities</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
                <?php foreach ($externalFacilities as $facility): ?>
                    <div class="bg-white rounded-lg shadow p-4 flex flex-col items-center">
                        <img src="images/<?php echo htmlspecialchars($facility['url_gambar']); ?>" alt="<?php echo htmlspecialchars($facility['nama']); ?>" class="w-32 h-32 object-cover rounded mb-4" />
                        <h3 class="text-lg font-semibold text-gray-800"><?php echo htmlspecialchars($facility['nama']); ?></h3>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (count($internalFacilities) === 0 && count($externalFacilities) === 0): ?>
            <p class="text-center text-gray-600">No facilities available at the moment.</p>
        <?php endif; ?>
    </div>

</body>
</html>

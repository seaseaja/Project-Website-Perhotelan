<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_SESSION['user_id'])) {
    // Jika belum login, tidak bisa klik favorite
    // Atau arahkan ke halaman login jika mau
} else if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $item_id = intval($_POST['item_id']);
    $item_type = $_POST['item_type'];

    $valid_types = ['room', 'ballroom', 'dining'];
    if (!in_array($item_type, $valid_types)) {
        die("Invalid item type");
    }

    // Cek apakah sudah difavoritkan
    $check_sql = "SELECT * FROM favorites WHERE user_id = ? AND item_id = ? AND item_type = ?";
    $stmt = $conn->prepare($check_sql);
    $stmt->bind_param("iis", $user_id, $item_id, $item_type);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Hapus dari favorit
        $delete_sql = "DELETE FROM favorites WHERE user_id = ? AND item_id = ? AND item_type = ?";
        $stmt = $conn->prepare($delete_sql);
        $stmt->bind_param("iis", $user_id, $item_id, $item_type);
    } else {
        // Tambahkan ke favorit
        $insert_sql = "INSERT INTO favorites (user_id, item_id, item_type) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($insert_sql);
        $stmt->bind_param("iis", $user_id, $item_id, $item_type);
    }

    $stmt->execute();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Grand Horrizon Hotel - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"  />
    <style>
        /* Sidebar Styles */
        .sidebar {
            width: 250px;
            background-color: #1e90ff; /* Blue sidebar color */
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            padding-top: 20px;
            transition: width 0.3s ease;
        }
        .sidebar-collapsed {
            width: 70px;
        }
        .sidebar-text {
            display: inline; /* Show text by default */
        }
        .sidebar-collapsed .logo-text,
        .sidebar-collapsed .menu-item .sidebar-text {
            display: none;
        }
        .sidebar-collapsed .menu-item i {
            margin-right: 0;
        }
        .content-area {
            margin-left: 250px;
            transition: margin-left 0.3s ease;
        }
        .content-expanded {
            margin-left: 70px;
        }
        /* Header Styles */
        .header {
            background-color: #ffffff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header-profile {
            display: flex;
            align-items: center;
        }
        .header-profile img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 10px;
        }
        .header-notification {
            display: flex;
            align-items: center;
            margin-left: 20px;
        }
        .header-notification i {
            font-size: 20px;
            margin-right: 5px;
        }
        .notification-badge {
            position: relative;
            top: -5px;
            right: -5px;
            background-color: red;
            color: white;
            font-size: 12px;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        /* Main Content Styles */
        .hero-section {
            background-image: url('https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            height: 600px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
            text-align: center;
        }
        .hero-section h1 {
            font-size: 4rem;
            margin-bottom: 20px;
        }
        .hero-section p {
            font-size: 1.5rem;
            margin-bottom: 30px;
        }
        .hero-section button {
            background-color: #1e90ff; 
            color: white;
            padding: 15px 30px;
            font-size: 1.2rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .hero-section button:hover {
            background-color: #1a5276;
        }
    </style>
</head>
<body class="bg-gray-100 font-sans">
        <!-- Sidebar -->
        <div class="sidebar" style="background-color: #2c2c2c; color: #d2b48c; flex-direction: column; height: 100vh; position: fixed; width: 250px; top: 0; left: 0; padding-top: 20px; display: flex;">
        <!-- Logo -->
        <div class="p-4 flex items-center border-b border-blue-700 flex-shrink-0">
            <i class="fas fa-hotel text-2xl mr-3"></i>
            <span class="logo-text text-xl font-bold">Grand Horrizon Hotel</span>
        </div>
        <!-- User Profile -->
        <?php
        include 'koneksi.php';
        $user_name = 'Guest';
        $user_photo = 'https://via.placeholder.com/100?text=User';
        if (isset($_SESSION['user_id'])) {
            $user_id = $_SESSION['user_id'];
            $stmt = $conn->prepare("SELECT full_name, foto_user FROM users WHERE id = ?");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $stmt->bind_result($user_name, $user_photo);
            $stmt->fetch();
            $stmt->close();
            if (empty($user_photo) || !file_exists($user_photo)) {
                $user_photo = 'https://via.placeholder.com/100?text=User';
            }
        }
        ?>
        <a href="profile.php" class="p-4 flex items-center border-b border-blue-700 hover:bg-blue-700 cursor-pointer flex-shrink-0" id="userProfileLink">
            <img
                src="<?php echo htmlspecialchars($user_photo); ?>"
                alt="User"
                class="w-10 h-10 rounded-full mr-3"
                id="sidebarProfilePhoto"
            />
            <div class="sidebar-text">
                <div class="font-semibold" id="sidebarUserName"><?php echo htmlspecialchars($user_name); ?></div>
                <div class="text-xs text-blue-200"></div>
            </div>
        </a>
        <!-- Main Menu -->
        <nav class="flex-1 overflow-y-auto" style="overflow-x: hidden;">
            <ul class="py-2" style="padding-bottom: 1rem;">
                <li>
<a
    href="#home" 
    class="menu-item flex items-center p-3 hover:bg-blue-700 text-blue-100"
>
    <i class="fas fa-home mr-3"></i>
    <span class="sidebar-text">Home</span>
</a>
                </li>
                <li>
<a
    href="#rooms"
    class="menu-item flex items-center p-3 hover:bg-blue-700 text-blue-100"
>
    <i class="fas fa-bed mr-3"></i>
    <span class="sidebar-text">Rooms & Suites</span>
</a>
                </li>
                <li>
                    <a
                        href="#dining"
                        class="menu-item flex items-center p-3 hover:bg-blue-700 text-blue-100"
                    >
                        <i class="fas fa-utensils mr-3"></i>
                        <span class="sidebar-text">Dining</span>
                    </a>
                </li>
                <li>
<a
    href="#facilities"
    class="menu-item flex items-center p-3 hover:bg-blue-700 text-blue-100"
>
    <i class="fas fa-swimming-pool mr-3"></i>
    <span class="sidebar-text">Facilities</span>
</a>
                </li>
                <li>
<a
    href="#tour-guides"
    class="menu-item flex items-center p-3 hover:bg-blue-700 text-blue-100"
>
    <i class="fas fa-user-tie mr-3"></i>
    <span class="sidebar-text">Tour Guides</span>
</a>
                </li>
                <li>
                    <a
                        href="guests.php"
                        class="menu-item flex items-center p-3 hover:bg-blue-700 text-blue-100"
                    >
                        <i class="fas fa-users mr-3"></i>
                        <span class="sidebar-text">Guests</span>
                    </a>
                </li>
                <li>
                    <a
                        href="report.php"
                        class="menu-item flex items-center p-3 hover:bg-blue-700 text-blue-100"
                    >
                        <i class="fas fa-chart-line mr-3"></i>
                        <span class="sidebar-text">Report</span>
                    </a>
                </li>
                <li>
<a
    href="#contact"
    class="menu-item flex items-center p-3 hover:bg-blue-700 text-blue-100"
>
    <i class="fas fa-envelope mr-3"></i>
    <span class="sidebar-text">Contact</span>
</a>
                </li>
                <li>
<a
    href="about.php"
    class="menu-item flex items-center p-3 hover:bg-blue-700 text-blue-100"
>
    <i class="fas fa-info-circle mr-3"></i>
    <span class="sidebar-text">About Us</span>
</a>
                </li>
            </ul>
        </nav>
        <!-- Collapse Button -->
        <div class="p-2 border-t border-blue-700 flex-shrink-0">
            <button
                id="toggleSidebar"
                class="w-full flex items-center justify-center p-1 hover:bg-blue-700 rounded"
            >
                <i class="fas fa-chevron-left" style="font-size: 0.6rem;"></i>
                <span class="sidebar-text ml-2"></span>
            </button>
        </div>
    </div>

    <!-- Main Content -->
    <div class="content-area flex-1 flex flex-col overflow-hidden ml-250" style="background-color: #1a1a1a; color: #d2b48c;">
        <!-- Header -->
        <header class="header bg-transparent shadow-sm z-10" style="color: #deb887;">
            <div class="flex items-center">
                <h1 class="text-xl font-semibold" style="color: #deb887;">Dashboard Overview</h1>
            </div>
            <div class="flex items-center space-x-4">
                <!-- Notification Bell -->
                <div class="relative flex items-center space-x-1">
                    <a href="notifications.php" class="p-2 rounded-full hover:bg-gray-100">
                        <i class="fas fa-bell text-gray-600"></i>
                        <?php
                        // Get unread notification count
                        $notification_count = 0;
                        $stmt = $conn->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0");
                        $stmt->bind_param("i", $_SESSION['user_id']);
                        $stmt->execute();
                        $stmt->bind_result($notification_count);
                        $stmt->fetch();
                        $stmt->close();
                        ?>
                        <?php if ($notification_count > 0): ?>
                            <span class="notification-badge absolute bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">
                                <?php echo $notification_count; ?>
                            </span>
                        <?php endif; ?>
                    </a>
                </div>
                <!-- Favorite Destinations -->
                <div class="relative">
                    <a href="favorites.php" class="p-2 rounded-full hover:bg-gray-100 text-gray-600 font-semibold">
                        Favorites
                    </a>
                </div>
                <!-- User Profile -->
                <div class="header-profile flex items-center space-x-3">
                    <img src="<?php echo htmlspecialchars($user_photo); ?>" alt="Admin User" class="w-8 h-8 rounded-full">
                    <span class="ml-2"><?php echo htmlspecialchars($user_name); ?></span>
<a href="logout.php" class="ml-4 px-3 py-1 bg-white text-black rounded-full hover:bg-gray-200 transition">Logout</a>
                </div>
            </div>
        </header>

        <!-- Main Content Area -->
        <main class="flex-1 overflow-y-auto p-4">
            <!-- Hero Section -->
            <section id="home" class="hero-section">
                <h1>Experience Luxury Redefined</h1>
                <p>Grand Hotel offers world-class accommodations with breathtaking views and exceptional service in the heart of the city.</p>
<a href="#rooms" class="py-3 px-6 rounded-lg inline-block text-center" style="background-color: #d2691e; color: white; font-weight: bold; text-decoration: none;">Book Now</a>
            </section>

            <!-- Rooms & Suites Section -->
            <section id="rooms" class="mt-10">
                <h2 class="text-3xl font-bold mb-6">Our Room Types</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <?php
                    include 'koneksi.php';
                    if ($conn->connect_error) {
                        die("Connection failed: " . $conn->connect_error);
                    }
                    $sql = "SELECT id, name, description, price_per_night, size_sqm, max_guests, amenities, image FROM rooms";
                    $result = $conn->query($sql);
                    if (!$result) {
                        die("Query failed: " . $conn->error);
                    }
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $name = htmlspecialchars($row['name']);
                            $description = htmlspecialchars($row['description']);
                            $price = htmlspecialchars($row['price_per_night']);
                            $size = htmlspecialchars($row['size_sqm']);
                            $maxGuests = htmlspecialchars($row['max_guests']);
                            $amenities = json_decode($row['amenities'], true);
                            $imageFilename = $row['image'];
                            $imageSrc = !empty($imageFilename) ? 'images/' . htmlspecialchars($imageFilename) : "https://via.placeholder.com/400x256?text=Room+Image";
echo '<div class="relative p-4 rounded-lg bg-gray-900 shadow-sm">';
                            echo '<img src="' . $imageSrc . '" alt="' . $name . '" class="w-full h-64 object-cover rounded-lg" />';
                            // Favorite button at top-right
                            echo '<div class="absolute top-2 right-2">';
                            echo '<button class="favorite-btn text-gray-400 hover:text-red-600 focus:outline-none" data-type="room" data-id="' . htmlspecialchars($row['id']) . '">';
                            echo 'Tambah ke Favorite';
                            echo '</button>';
                            echo '</div>';
                            echo '<div class="p-6">';
                            echo '<h3 class="text-xl font-bold mb-2">' . $name . '</h3>';
                            echo '<ul class="space-y-2 mb-6">';
                            echo '<li class="flex items-center"><i class="fas fa-ruler-combined text-green-500 mr-2"></i><span>' . $size . ' sqm</span></li>';
                            echo '<li class="flex items-center"><i class="fas fa-user-friends text-green-500 mr-2"></i><span>Max ' . $maxGuests . ' guests</span></li>';
                            if (is_array($amenities)) {
                                foreach ($amenities as $amenity) {
                                    echo '<li class="flex items-center">';
                                    echo '<i class="fas fa-check-circle text-green-500 mr-2"></i>';
                                    echo '<span>' . htmlspecialchars($amenity) . '</span>';
                                    echo '</li>';
                                }
                            }



                            echo '</ul>';
                            echo '<a href="booking.php?room_id=' . htmlspecialchars($row['id']) . '" class="block text-center bg-blue-500 hover:bg-blue-700 text-white py-2 px-4 rounded transition duration-300">Book Now</a>';
                            echo '</div>';
                            echo '</div>';
                        }
                    } else {
                        echo '<p class="text-center col-span-3">No rooms available at the moment.</p>';
                    }
                    ?>
                </div>
            </section>

            <!-- Ballroom Section -->
            <section id="ballroom" class="mt-10">
                <h2 class="text-3xl font-bold mb-6">Our Ballroom</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <?php
                    $sql = "SELECT * FROM ballrooms";
                    $result = $conn->query($sql);
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $name = htmlspecialchars($row['name']);
                            $description = htmlspecialchars($row['description']);
                            $price = number_format($row['price_per_night'], 0, ',', '.');
                            $size = htmlspecialchars($row['size_sqm']);
                            $maxGuests = htmlspecialchars($row['max_guests']);
                            $amenities = json_decode($row['amenities'], true);
                            $imageFilename = $row['image'];
                            $imageSrc = !empty($imageFilename) && file_exists('images/' . $imageFilename) ? 'images/' . htmlspecialchars($imageFilename) : "https://via.placeholder.com/400x256?text=Ballroom+Image";
                            echo '<div class="rounded-lg overflow-hidden shadow-lg hover:shadow-xl transition duration-300 bg-gray-900 text-white">';
                            echo '<img src="' . $imageSrc . '" alt="' . $name . '" class="w-full h-48 object-cover" />';
                            echo '<div class="p-6">';
                            echo '<h3 class="text-xl font-bold mb-2">' . $name . '</h3>';
                            echo '<p class="text-gray-300 mb-2">' . $description . '</p>';
                            echo '<p class="text-blue-400 font-bold text-lg mb-4">Rp ' . $price . ' / night</p>';
                            echo '<ul class="space-y-1 mb-4 text-gray-400">';
                            echo '<li><strong>Luas:</strong> ' . $size . ' m²</li>';
                            echo '<li><strong>Kapasitas:</strong> ' . $maxGuests . ' tamu</li>';
                            echo '<li><strong>Fasilitas:</strong> ';
                            if (is_array($amenities)) {
                                $amenityList = [];
                                foreach ($amenities as $amenity) {
                                    foreach ($amenity as $key => $value) {
                                        if ($value) {
                                            $amenityList[] = htmlspecialchars($key);
                                        }
                                    }
                                }
                                echo implode(', ', $amenityList);
                            } else {
                                echo '-';
                            }
                            echo '</li>';
                            echo '</ul>';
                            echo '<a href="booking_ballroom.php?ballroom_id=' . htmlspecialchars($row['id']) . '" class="block text-center bg-blue-500 hover:bg-blue-700 text-white py-2 px-4 rounded transition duration-300">Book Now</a>';
                            echo '</div>';
                            echo '</div>';
                        }
                    } else {
                        echo '<p class="text-center col-span-3">Tidak ada data ballroom.</p>';
                    }
                    ?>
                </div>
            </section>
            <section id="dining" class="mt-10">
                <h2 class="text-3xl font-bold mb-6">Dining Options</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <?php
                    include 'koneksi.php';
                    if ($conn->connect_error) {
                        die("Connection failed: " . $conn->connect_error);
                    }
                    $sql = "SELECT id, nama, kategori, harga, deskripsi, gambar FROM dining_options";
                    $result = $conn->query($sql);
                    if (!$result) {
                        die("Query failed: " . $conn->error);
                    }
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $name = htmlspecialchars($row['nama']);
                            $category = htmlspecialchars($row['kategori']);
                            $price = htmlspecialchars($row['harga']);
                            $description = htmlspecialchars($row['deskripsi']);
                            $imageFilename = $row['gambar'];
                            $imageSrc = !empty($imageFilename) ? 'images/' . htmlspecialchars($imageFilename) : "https://via.placeholder.com/400x256?text=Dining+Image";
                            echo '<div class="rounded-lg overflow-hidden shadow-lg hover:shadow-xl transition duration-300 bg-gray-900 text-white">';
                            echo '<img src="' . $imageSrc . '" alt="' . $name . '" class="w-full h-64 object-cover" />';
                            echo '<div class="p-6">';
                            echo '<h3 class="text-xl font-bold mb-2">' . $name . '</h3>';
                            echo '<p class="text-gray-500 italic mb-2">' . $category . '</p>';
                            echo '<p class="text-gray-700 mb-4">' . $description . '</p>';
                            echo '<p class="text-blue-600 font-bold text-lg mb-4">$' . $price . '</p>';
                            echo '<a href="booking.php?dining_id=' . htmlspecialchars($row['id']) . '" class="block text-center bg-blue-500 hover:bg-blue-700 text-white py-2 px-4 rounded transition duration-300">Book Now</a>';
                            echo '</div>';
                            echo '</div>';
                        }
                    } else {
                        echo '<p class="text-center col-span-3">No dining options available at the moment.</p>';
                    }
                    ?>
                </div>

            <!-- Facilities Section -->
            <section id="facilities" class="mt-10">
                <h2 class="text-3xl font-bold mb-6">Our Facilities</h2>
                <?php
                $internalFacilities = [];
                $externalFacilities = [];
                $sqlFacilities = "SELECT nama, gambar, jenis FROM fasilitas_hotel ORDER BY jenis, nama";
                $resultFacilities = $conn->query($sqlFacilities);
                if ($resultFacilities && $resultFacilities->num_rows > 0) {
                    while ($row = $resultFacilities->fetch_assoc()) {
                        if (strtolower($row['jenis']) === 'internal') {
                            $internalFacilities[] = $row;
                        } elseif (strtolower($row['jenis']) === 'external') {
                            $externalFacilities[] = $row;
                        }
                    }
                }
                ?>
                <?php if (count($internalFacilities) > 0): ?>
                    <h3 class="text-2xl font-semibold mb-6">Internal Room Facilities</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8 mb-12">
                        <?php foreach ($internalFacilities as $facility): ?>
                            <div class="bg-white rounded-lg shadow p-4 flex flex-col items-center">
                                <img src="images/<?php echo htmlspecialchars($facility['gambar']); ?>" alt="<?php echo htmlspecialchars($facility['nama']); ?>" class="w-32 h-32 object-cover rounded mb-4" />
                                <h4 class="text-lg font-semibold text-gray-800"><?php echo htmlspecialchars($facility['nama']); ?></h4>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <?php if (count($externalFacilities) > 0): ?>
                    <h3 class="text-2xl font-semibold mb-6">External Room Facilities</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8 mb-12">
                        <?php foreach ($externalFacilities as $facility): ?>
                            <div class="bg-white rounded-lg shadow p-4 flex flex-col items-center">
                                <img src="images/<?php echo htmlspecialchars(trim($facility['gambar'])); ?>" alt="<?php echo htmlspecialchars($facility['nama']); ?>" class="w-32 h-32 object-cover rounded mb-4" />
                                <h4 class="text-lg font-semibold text-gray-800"><?php echo htmlspecialchars($facility['nama']); ?></h4>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <?php if (count($internalFacilities) === 0 && count($externalFacilities) === 0): ?>
                    <p class="text-center text-gray-600">No facilities available at the moment.</p>
                <?php endif; ?>
            </section>

                <!-- Tour Guides Section -->
                <div class="py-16 px-4 sm:px-6 lg:px-8" id="tour-guides" style="background-color: #2c2c2c; color: #d2b48c;">
                    <div class="max-w-7xl mx-auto">
                        <h2 class="text-3xl font-bold text-center mb-12" style="color: #deb887;">Tour Guides & Attractions</h2>
                        <?php
                        include 'koneksi.php';                        if ($conn->connect_error) {
                            die("Connection failed: " . $conn->connect_error);
                        }

                        $sqlAttractions = "SELECT id, name, description, latitude, longitude, image_url FROM tourist_attractions";
                        $resultAttractions = $conn->query($sqlAttractions);

                        $attractions = [];
                        if ($resultAttractions && $resultAttractions->num_rows > 0) {
                            while ($row = $resultAttractions->fetch_assoc()) {
                                $attractions[] = $row;
                            }
                        }
                        ?>

                        <div id="map" class="w-full h-96 rounded-lg shadow mb-12"></div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                            <?php foreach ($attractions as $attraction): ?>
                                <div class="bg-white rounded-lg shadow p-4 flex flex-col items-center">
                                    <img src="images/<?php echo htmlspecialchars($attraction['image_url']); ?>" alt="<?php echo htmlspecialchars($attraction['name']); ?>" class="w-32 h-32 object-cover rounded mb-4" />
                                    <h4 class="text-lg font-semibold text-gray-800"><?php echo htmlspecialchars($attraction['name']); ?></h4>
                                    <p class="text-gray-600 text-center"><?php echo htmlspecialchars($attraction['description']); ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>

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
                    </div>
                </div>
                <!-- Contact & FAQ Section -->
                <div class="py-16 px-4 sm:px-6 lg:px-8" id="contact" style="background-color: #2c2c2c; color: #d2b48c;">
                    <div class="max-w-7xl mx-auto">
                        <!-- Contact Info -->
                        <h2 class="text-3xl font-bold text-center mb-12" style="color: #deb887;">Contact Us</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-10 mb-16">
                            <div>
                                <h3 class="text-xl font-semibold mb-4" style="color: #deb887;">Get in Touch</h3>
                                <p style="color: #d2b48c; margin-bottom: 1rem;">Have a question or need assistance? Reach out to us via the form below or through our contact details.</p>
                                <ul class="space-y-3" style="color: #d2b48c;">
                                    <li><i class="fas fa-map-marker-alt" style="color: #d2691e; margin-right: 0.5rem;"></i> Jl. Raya Kuta No. 123, Bali, Indonesia</li>
                                    <li><i class="fas fa-phone" style="color: #d2691e; margin-right: 0.5rem;"></i> +62 812 3456 7890</li>
                                    <li><i class="fas fa-envelope" style="color: #d2691e; margin-right: 0.5rem;"></i> info@Grand Horizon Hotel.com</li>
                                </ul>
                                <!-- Social Media Share Buttons -->
                                <div class="mt-6">
                                    <h4 class="font-semibold mb-3">Follow Us</h4>
                                    <div class="flex space-x-4">
                                        <a href="https://www.instagram.com/yourhotel " target="_blank" class="bg-pink-600 hover:bg-pink-700 text-white p-2 rounded-full transition">
                                            <i class="fab fa-instagram"></i>
                                        </a>
                                        <a href="https://www.facebook.com/yourhotel " target="_blank" class="bg-blue-700 hover:bg-blue-800 text-white p-2 rounded-full transition">
                                            <i class="fab fa-facebook-f"></i>
                                        </a>
                                        <a href="https://www.tiktok.com/ @yourhotel" target="_blank" class="bg-black hover:bg-gray-800 text-white p-2 rounded-full transition">
                                            <i class="fab fa-tiktok"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- Contact Form -->
                            <div>
                                <form action="#" method="POST" class="space-y-4">
                                    <div>
                                        <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                                        <input type="text" name="name" id="name" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                    </div>
                                    <div>
                                        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                                        <input type="email" name="email" id="email" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                    </div>
                                    <div>
                                        <label for="message" class="block text-sm font-medium text-gray-700">Message</label>
                                        <textarea name="message" id="message" rows="5" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"></textarea>
                                    </div>
                                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded transition duration-300">
                                        Send Message
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- FAQ Section -->
                        <h2 class="text-3xl font-bold text-center mb-10" style="color: #deb887;">Frequently Asked Questions</h2>
                        <div class="max-w-3xl mx-auto space-y-4">
                            <details class="bg-gray-100 p-4 rounded-lg group cursor-pointer" style="background-color: #3a3a3a; color: #d2b48c;">
                                <summary class="text-lg font-semibold list-none flex justify-between items-center" style="color: #deb887;">
                                    What are your check-in and check-out times?
                                    <span class="transition-transform duration-300 transform group-open:rotate-180">
                                        <i class="fas fa-chevron-down"></i>
                                    </span>
                                </summary>
                                <p class="mt-2" style="color: #d2b48c;">Check-in is from 2:00 PM and check-out is until 12:00 PM.</p>
                            </details>

                            <details class="bg-gray-100 p-4 rounded-lg group cursor-pointer">
                                <summary class="text-lg font-semibold list-none flex justify-between items-center">
                                    Can I cancel my reservation?
                                    <span class="transition-transform duration-300 transform group-open:rotate-180">
                                        <i class="fas fa-chevron-down"></i>
                                    </span>
                                </summary>
                                <p class="mt-2 text-gray-600">Yes, cancellations can be made up to 24 hours before check-in without penalty.</p>
                            </details>

                            <details class="bg-gray-100 p-4 rounded-lg group cursor-pointer">
                                <summary class="text-lg font-semibold list-none flex justify-between items-center">
                                    Is there parking available?
                                    <span class="transition-transform duration-300 transform group-open:rotate-180">
                                        <i class="fas fa-chevron-down"></i>
                                    </span>
                                </summary>
                                <p class="mt-2 text-gray-600">Yes, we offer free on-site parking for guests.</p>
                            </details>

                            <details class="bg-gray-100 p-4 rounded-lg group cursor-pointer">
                                <summary class="text-lg font-semibold list-none flex justify-between items-center">
                                    Do you have facilities for people with disabilities?
                                    <span class="transition-transform duration-300 transform group-open:rotate-180">
                                        <i class="fas fa-chevron-down"></i>
                                    </span>
                                </summary>
                                <p class="mt-2 text-gray-600">Yes, we provide accessible rooms and ramps throughout the hotel for guests with disabilities.</p>
                            </details>

                            <details class="bg-gray-100 p-4 rounded-lg group cursor-pointer">
                                <summary class="text-lg font-semibold list-none flex justify-between items-center">
                                    How do I leave a review or rate the hotel?
                                    <span class="transition-transform duration-300 transform group-open:rotate-180">
                                        <i class="fas fa-chevron-down"></i>
                                    </span>
                                </summary>
                                <p class="mt-2 text-gray-600">You can leave a review on Google, Booking.com, or by clicking the rating stars after your stay.</p>
                            </details>
                        </div>
                    </div>
                </div>
                                                    
        <script>

        // Simple animation for room cards
        document.querySelectorAll('.rounded-lg').forEach((card) => {
            card.addEventListener('mouseenter', () => {
                card.style.transform = 'translateY(-5px)';
            });
            card.addEventListener('mouseleave', () => {
                card.style.transform = '';
            });
        });

        // Smooth scrolling for navigation
        document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document
                    .querySelector(this.getAttribute('href'))
                    .scrollIntoView({
                        behavior: 'smooth',
                    });
            });
        });

        </script>

        <!-- Google Maps API -->
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCBfaV7HjZIjUFY35H_jE3UA5Y_OO_JJhM&callback=initMap" async defer></script>

<script src="script.js"></script>
</body>
</html>

<?php
// sidebar.php

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!-- Sidebar -->
<div class="sidebar bg-blue-800 text-white flex flex-col h-full fixed">
    <!-- Logo -->
    <div class="p-4 flex items-center border-b border-blue-700">
        <i class="fas fa-hotel text-2xl mr-3"></i>
        <span class="logo-text text-xl font-bold">Grand Hotel</span>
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
    <a href="profile.php" class="p-4 flex items-center border-b border-blue-700 hover:bg-blue-700 cursor-pointer" id="userProfileLink">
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
                    href="index.php#home"
                    class="menu-item flex items-center p-3 hover:bg-blue-700 text-blue-100"
                >
                    <i class="fas fa-home mr-3"></i>
                    <span class="sidebar-text">Home</span>
                </a>
            </li>
            <!-- Other menu items from your index.php -->
        </ul>
    </nav>
    
    <!-- Collapse Button -->
    <div class="p-2 border-t border-blue-700">
        <button
            id="toggleSidebar"
            class="w-full flex items-center justify-center p-1 hover:bg-blue-700 rounded"
        >
            <i class="fas fa-chevron-left" style="font-size: 0.6rem;"></i>
        </button>
    </div>
</div>
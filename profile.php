<?php
session_start();
include 'koneksi.php';

class UserProfileManager {
    private $conn;
    private $user_id;

    public function __construct($conn, $user_id) {
        $this->conn = $conn;
        $this->user_id = $user_id;
    }

    public function getUserInfo() {
        $stmt = $this->conn->prepare("SELECT full_name, email, phone, foto_user FROM users WHERE id = ?");
        $stmt->bind_param("i", $this->user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();

        if (!$user) {
            return [
                'full_name' => '',
                'email' => '',
                'phone' => '',
                'foto_user' => 'uploads/default_user.png'
            ];
        }

        return [
            'full_name' => $user['full_name'] ?? '',
            'email' => $user['email'] ?? '',
            'phone' => $user['phone'] ?? '',
            'foto_user' => $user['foto_user'] ?? 'uploads/default_user.png'
        ];
    }
}

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$profileManager = new UserProfileManager($conn, $user_id);
$userInfo = $profileManager->getUserInfo();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>User Profile - Grand Hotel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    />
</head>
<body class="bg-black font-sans">
    <div class="max-w-4xl mx-auto py-16 px-4 sm:px-6 lg:px-8 bg-black rounded-lg shadow-lg mt-10">
        <h1 class="text-3xl font-bold mb-8" style="color:#deb887;">User Profile</h1>
        <div id="message" class="mb-4 text-center" style="color:#deb887;"></div>
        <form id="profileForm" action="profile.php" method="POST" enctype="multipart/form-data" class="space-y-6">
            <div class="flex items-center space-x-6">
                <div class="shrink-0">
                    <?php if ($userInfo['foto_user'] && file_exists($userInfo['foto_user'])): ?>
                        <img id="profilePhotoPreview" class="h-24 w-24 object-cover rounded-full" src="<?php echo htmlspecialchars($userInfo['foto_user']); ?>" alt="Profile Photo" />
                    <?php else: ?>
                        <div id="profilePhotoPreview" class="h-24 w-24 bg-gray-300 rounded-full flex items-center justify-center text-gray-600">
                            <i class="fas fa-user text-3xl" style="color:#deb887;"></i>
                        </div>
                    <?php endif; ?>
                </div>
                <label class="block">
                    <span class="sr-only" style="color:#deb887;">Choose profile photo</span>
                    <input type="file" name="profile_photo" id="profile_photo" accept="image/*" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-black file:text-[#deb887] hover:file:bg-[#deb887] hover:file:text-black" />
                </label>
            </div>
            <div>
                <label for="name" class="block text-sm font-medium" style="color:#deb887;">Name</label>
                <input type="text" name="name" id="name" value="<?php echo htmlspecialchars($userInfo['full_name']); ?>" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-[#deb887] focus:border-[#deb887]" style="background-color:black; color:#deb887;" />
            </div>
            <div>
                <label for="email" class="block text-sm font-medium" style="color:#deb887;">Email</label>
                <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($userInfo['email']); ?>" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-[#deb887] focus:border-[#deb887]" style="background-color:black; color:#deb887;" />
            </div>
            <div>
                <label for="phone" class="block text-sm font-medium" style="color:#deb887;">Phone Number</label>
                <input type="text" name="phone" id="phone" value="<?php echo htmlspecialchars($userInfo['phone']); ?>" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-[#deb887] focus:border-[#deb887]" style="background-color:black; color:#deb887;" />
            </div>
            <div>
                <label for="password" class="block text-sm font-medium" style="color:#deb887;">New Password</label>
                <input type="password" name="password" id="password" placeholder="Leave blank to keep current password" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-[#deb887] focus:border-[#deb887]" style="background-color:black; color:#deb887;" />
            </div>
            <div>
                <label for="password_confirm" class="block text-sm font-medium" style="color:#deb887;">Confirm New Password</label>
                <input type="password" name="password_confirm" id="password_confirm" placeholder="Confirm new password" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-[#deb887] focus:border-[#deb887]" style="background-color:black; color:#deb887;" />
            </div>
            <button type="submit" class="bg-black hover:bg-[#deb887] text-[#deb887] hover:text-black py-2 px-4 rounded transition duration-300">Update Profile</button>
        </form>
    </div>
</body>
</html>

<script>
$(document).ready(function() {
    // Preview selected profile photo before upload
    $('#profile_photo').change(function() {
        var input = this;
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#profilePhotoPreview').attr('src', e.target.result).removeClass('bg-gray-300 flex items-center justify-center text-gray-600').html('');
            }
            reader.readAsDataURL(input.files[0]);
        }
    });

    // Handle form submission using AJAX
    $('#profileForm').on('submit', function(event) {
        event.preventDefault();

        var formData = new FormData(this);

        $.ajax({
            url: 'update_profile.php',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                var data = typeof response === 'object' ? response : JSON.parse(response);
                if (data.success) {
                    $('#profilePhotoPreview').attr('src', data.profile_photo).removeClass('bg-gray-300 flex items-center justify-center text-gray-600').html('');
                    $('#name').val(data.name);
                    $('#message').html('<p class="text-green-600">Profile updated successfully.</p>');
                    
                    // Update localStorage for sidebar update
                    localStorage.setItem('profileUpdated', JSON.stringify({
                        name: data.name,
                        profile_photo: data.profile_photo
                    }));
                } else {
                    $('#message').html('<p class="text-red-600">' + data.message + '</p>');
                }
            },
            error: function(xhr, status, error) {
                $('#message').html('<p class="text-red-600">An error occurred while updating the profile.</p>');
            }
        });
    });
});
</script>
</body>
</html>
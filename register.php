<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Grand Horrizon Hotel - Register</title>
    <script src="https://cdn.tailwindcss.com"></script> 
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" 
    />
    <style>
        /* Background Styles */
        body {
            background-color:rgb(248, 246, 246); /* pastel purple */
            box-shadow: inset 0 0 80px 40px rgba(0, 0, 0, 0.6); /* stronger inner shadow on background */
        }
        /* Form Container */
        .form-container {
            background-color: #000000; /* changed from pastel pink to black */
            padding: 2rem;
            border-radius: 1.5rem;
            color: #deb887; /* changed text color to deb887 */
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.7); /* stronger black shadow */
        }
        /* Profile Picture */
        .profile-pic {
            transition: all 0.3s ease;
        }
        .profile-pic:hover {
            transform: scale(1.05);
        }
        /* Input Fields */
        .input-highlight {
            transition: all 0.3s ease;
        }
        .input-highlight:focus {
            box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.5); /* blue focus */
            outline: none;
        }
        /* Buttons */
        button {
            cursor: pointer;
        }
        .bg-red-600 {
            background-color: #000000; /* changed to black */
            color: #deb887; /* changed text color to deb887 */
        }
        .hover\:bg-red-700 {
            background-color: #deb887; /* changed hover background to deb887 */
            color: #000000; /* changed hover text color to black */
        }
        /* Links */
        .text-red-400 {
            color: #deb887; /* changed link color to deb887 */
        }
        .hover\:text-red-300 {
            color: #deb887; /* changed hover link color to deb887 */
        }
        /* Checkbox */
        input[type="checkbox"] {
            background-color: #f8bbd0; /* pastel pink */
            border-color: #f8bbd0;
        }
    </style>
</head>
<body class="min-h-screen hotel-bg flex items-center justify-center p-4">
    <div class="max-w-4xl w-full flex justify-center items-center min-h-screen">
        <!-- Register Form -->
        <div id="register-form" class="form-container rounded-2xl text-black bg-black mx-auto">
            <h2 class="text-3xl font-bold text-center mb-2" style="color:#deb887;">Create Account</h2>
            <p class="text-center font-bold mb-8" style="color:#deb887;">Grand Horrizon Hotel</p>
            <?php if (!empty($_SESSION['auth_error'])): ?>
                <div role="alert" style="background:#3b0d0d;border:1px solid #b45309;color:#fde68a;padding:.75rem 1rem;border-radius:.5rem;margin-bottom:1rem;">
                    <?php echo htmlspecialchars($_SESSION['auth_error']); unset($_SESSION['auth_error']); ?>
                </div>
            <?php endif; ?>
            <form id="registerForm" action="auth.php" method="POST" class="space-y-6" enctype="multipart/form-data">
                <input type="hidden" name="action" value="register" />
                <div>
                    <label for="first-name" class="block text-sm font-medium mb-1" style="color:#deb887;">First Name</label>
                    <input type="text" id="first-name" name="first_name" required 
                           class="w-full px-4 py-3 rounded-lg bg-white border border-gray-300 input-highlight text-black placeholder-gray-700 focus:outline-none" />
                </div>
                <div>
                    <label for="last-name" class="block text-sm font-medium mb-1" style="color:#deb887;">Last Name</label>
                    <input type="text" id="last-name" name="last_name" required 
                           class="w-full px-4 py-3 rounded-lg bg-white border border-gray-300 input-highlight text-black placeholder-gray-700 focus:outline-none" />
                </div>
                <div>
                    <label for="register-email" class="block text-sm font-medium mb-1" style="color:#deb887;">Email</label>
                    <input type="email" id="register-email" name="email" required 
                           class="w-full px-4 py-3 rounded-lg bg-white border border-gray-300 input-highlight text-black placeholder-gray-700 focus:outline-none" />
                </div>
                <div>
                    <label for="phone" class="block text-sm font-medium mb-1" style="color:#deb887;">Phone Number</label>
                    <input type="tel" id="phone" name="phone" required 
                           class="w-full px-4 py-3 rounded-lg bg-white border border-gray-300 input-highlight text-black placeholder-gray-700 focus:outline-none" />
                </div>
                <div>
                    <label for="register-password" class="block text-sm font-medium mb-1" style="color:#deb887;">Password</label>
                    <input type="password" id="register-password" name="password" minlength="8" autocomplete="new-password" required 
                           class="w-full px-4 py-3 rounded-lg bg-white border border-gray-300 input-highlight text-black placeholder-gray-700 focus:outline-none" />
                </div>
                <div>
                    <label for="confirm-password" class="block text-sm font-medium mb-1" style="color:#deb887;">Confirm Password</label>
                    <input type="password" id="confirm-password" name="confirm_password" required 
                           class="w-full px-4 py-3 rounded-lg bg-white border border-gray-300 input-highlight text-black placeholder-gray-700 focus:outline-none" />
                </div>
                <div class="flex items-center">
                    <input type="checkbox" id="terms" name="terms" class="h-4 w-4 rounded bg-white border border-gray-300 text-red-600 focus:ring-red-500" required />
                    <label for="terms" class="ml-2 block text-sm font-bold text-black">I agree to the <a href="#" style="color:#ef4444;font-weight:600;">Terms & Conditions</a></label>
                </div>
                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 font-bold py-3 px-4 rounded-lg transition duration-300" style="color:#deb887;">
                    Create Account
                </button>
            </form>
            <div class="register-link text-center mt-4 font-bold" style="color:#deb887;">
                Already have an account? 
                <a href="login.php" class="font-semibold" style="color:#deb887;">Sign in here</a>
            </div>
        </div>
    </div>
</body>
</html>

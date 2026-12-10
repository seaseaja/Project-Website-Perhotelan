<?php

class LoginPage {
    public function __construct() {
        session_start();
    }

    public function redirectIfLoggedIn() {
        if (isset($_SESSION['user_id'])) {
            header("Location: index.php");
            exit;
        }
    }

    public function render() {
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8" />
            <meta name="viewport" content="width=device-width, initial-scale=1" />
            <title>Grand Horrizon Hotel - Login & Register</title>
            <script src="https://cdn.tailwindcss.com"></script> 
            <link
                rel="stylesheet"
                href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" 
            />
            <style>
                /* Background Styles */
                body {
                    background-color: rgb(255, 255, 255);
                    box-shadow: inset 0 0 80px 40px rgba(0, 0, 0, 0.6);
                }
                /* Form Container */
                .form-container {
                    background-color: #000000;
                    padding: 2rem;
                    border-radius: 1.5rem;
                    color: #deb887;
                    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.7);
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
                    box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.5);
                    outline: none;
                }
                /* Buttons */
                button {
                    cursor: pointer;
                }
                .bg-red-600 {
                    background-color: #000000;
                    color: #deb887;
                }
                .hover\:bg-red-700 {
                    background-color: #deb887;
                    color: #000000;
                }
                /* Links */
                .text-red-400 {
                    color: #deb887;
                }
                .hover\:text-red-300 {
                    color: #deb887;
                }
                /* Checkbox */
                input[type="checkbox"] {
                    background-color: #f8bbd0;
                    border-color: #f8bbd0;
                }
                /* Override forgot password link color */
                .forgot-password-link {
                    color: #deb887 !important;
                    transition: color 0.3s ease;
                }
                .forgot-password-link:hover {
                    color: #deb887 !important;
                }
            </style>
        </head>
        <body class="min-h-screen hotel-bg flex items-center justify-center p-4">
            <div class="max-w-4xl w-full flex justify-center items-center min-h-screen">
                <!-- Login Form -->
                <div id="login-form" class="form-container rounded-2xl text-black bg-black mx-auto">
                    <h2 class="text-3xl font-bold text-center mb-2" style="color:#deb887;">Welcome</h2>
                    <p class="text-center font-bold mb-8" style="color:#deb887;">Sign in to your account</p>
                    <?php if (!empty($_SESSION['auth_error'])): ?>
                <div role="alert" style="background:#3b0d0d;border:1px solid #b45309;color:#fde68a;padding:.75rem 1rem;border-radius:.5rem;margin-bottom:1rem;">
                    <?php echo htmlspecialchars($_SESSION['auth_error']); unset($_SESSION['auth_error']); ?>
                </div>
            <?php endif; ?>
            <form id="loginForm" action="auth.php" method="POST" class="space-y-6">
                        <input type="hidden" name="action" value="login" />
                        <div>
                            <label for="login-email" class="block text-sm font-medium mb-1" style="color:#deb887;">Email</label>
                            <input type="email" id="login-email" name="email" required 
                                   class="w-full px-4 py-3 rounded-lg bg-white border border-gray-300 input-highlight text-black placeholder-gray-700 focus:outline-none">
                        </div>
                        <div>
                            <label for="login-password" class="block text-sm font-medium mb-1" style="color:#deb887;">Password</label>
                            <input type="password" id="login-password" name="password" required 
                                   class="w-full px-4 py-3 rounded-lg bg-white border border-gray-300 input-highlight text-black placeholder-gray-700 focus:outline-none">
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <input type="checkbox" id="remember-me" name="remember" class="h-4 w-4 rounded bg-white border border-gray-300 text-red-600 focus:ring-red-500">
                                <label for="remember-me" class="ml-2 block text-sm font-bold text-black">Remember me</label>
                            </div>
                            <a href="#" class="forgot-password-link text-sm" style="color:#deb887;">Forgot password?</a>
                        </div>
                        <button type="submit" class="w-full bg-red-600 hover:bg-red-700 font-bold py-3 px-4 rounded-lg transition duration-300" style="color:#deb887;">
                            Sign In
                        </button>
                    </form>
                    <div class="register-link" style="color:#deb887;">
                        Don't have an account?
                        <a href="register.php" style="color:#deb887;font-weight:600;">Register here</a>
                    </div>
                </div>
            </div>
        </body>
        </html>
        <?php
    }
}
?>

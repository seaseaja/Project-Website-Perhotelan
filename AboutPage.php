<?php

class AboutPage {
    public function __construct() {
        session_start();
    }

    public function redirectIfNotLoggedIn() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: login.php");
            exit;
        }
    }

    public function render() {
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
          <meta charset="UTF-8" />
          <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
          <title>About Us - Grand Horrizon Hotel</title>
          <!-- Tailwind CDN -->
          <script src="https://cdn.tailwindcss.com"></script> 
          <!-- Font Awesome -->
          <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"  />
        </head>
        <body class="bg-black font-sans" style="color:#deb887;">

          <!-- Container Utama -->
          <div class="max-w-5xl mx-auto py-12 px-6 bg-black rounded-lg shadow-xl mt-12" style="color:#deb887;">
            
            <!-- Judul -->
            <h1 class="text-4xl font-bold text-center mb-8" style="color:#deb887;">About Us</h1>

            <!-- Paragraf 1 -->
            <p class="text-lg leading-relaxed mb-6" style="color:#deb887;">
              Welcome to Grand Horrizon Hotel, your premier destination for luxury accommodations and exceptional service. 
              Located in the heart of the city, we offer a perfect blend of comfort, elegance, and convenience.
            </p>

            <!-- Paragraf 2 -->
            <p class="text-lg leading-relaxed mb-6" style="color:#deb887;">
              Our dedicated team is committed to making your stay memorable with world-class amenities, exquisite dining options, and personalized experiences.
            </p>

            <!-- Paragraf 3 -->
            <p class="text-lg leading-relaxed mb-10" style="color:#deb887;">
              Whether you are here for business or leisure, Grand Horrizon Hotel is your home away from home.
            </p>

            <!-- Terms & Conditions -->
            <h2 class="text-3xl font-bold mb-6 text-center" style="color:#deb887;">Terms and Conditions for Staying at Grand Horrizon Hotel</h2>

            <!-- Ordered List -->
            <ol class="list-decimal list-inside space-y-3 text-lg mb-10" style="color:#deb887;">
              <li>Check-in time is from 2:00 PM and check-out time is until 12:00 PM.</li>
              <li>Guests must present a valid ID upon check-in.</li>
              <li>Reservations require a valid credit card or deposit to guarantee the booking.</li>
              <li>Cancellation must be made at least 24 hours before arrival to avoid charges.</li>
              <li>Smoking is prohibited in all guest rooms and public areas.</li>
              <li>Pets are not allowed unless specified in the booking.</li>
              <li>Guests are responsible for any damage caused to hotel property during their stay.</li>
              <li>Quiet hours are from 10:00 PM to 7:00 AM to ensure a peaceful environment.</li>
              <li>Additional guests must be registered at the front desk and may incur extra charges.</li>
              <li>The hotel is not responsible for lost or stolen items; guests are advised to use the in-room safe.</li>
            </ol>

          </div>
          <!-- Akhir Container -->

        </body>
        </html>
        <?php
    }
}
?>

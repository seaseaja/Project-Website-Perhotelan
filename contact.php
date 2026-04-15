<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Contact Us - Grand Horrizon Hotel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    />
    <link rel="stylesheet" href="style.css" />
</head>
<body class="bg-gray-100 font-sans">
    <div class="max-w-7xl mx-auto py-16 px-4 sm:px-6 lg:px-8 bg-white rounded-lg shadow-lg mt-10">
        <h1 class="text-4xl font-bold text-center mb-12">Contact Us</h1>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
            <div>
                <h2 class="text-2xl font-semibold mb-4">Get in Touch</h2>
                <p class="text-gray-700 mb-6">Have a question or need assistance? Reach out to us via the form below or through our contact details.</p>
                <ul class="space-y-3 text-gray-600">
                    <li><i class="fas fa-map-marker-alt text-blue-600 mr-2"></i> Jl. Raya Kuta No. 123, Bali, Indonesia</li>
                    <li><i class="fas fa-phone text-blue-600 mr-2"></i> +62 812 3456 7890</li>
                    <li><i class="fas fa-envelope text-blue-600 mr-2"></i> info@Grand Horrizon Hotel.com</li>
                </ul>
                <div class="mt-6">
                    <h3 class="font-semibold mb-3">Follow Us</h3>
                    <div class="flex space-x-4">
                        <a href="https://www.instagram.com/yourhotel" target="_blank" class="bg-pink-600 hover:bg-pink-700 text-white p-2 rounded-full transition">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="https://www.facebook.com/yourhotel" target="_blank" class="bg-blue-700 hover:bg-blue-800 text-white p-2 rounded-full transition">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://www.tiktok.com/@yourhotel" target="_blank" class="bg-black hover:bg-gray-800 text-white p-2 rounded-full transition">
                            <i class="fab fa-tiktok"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div>
                <form action="#" method="POST" class="space-y-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                        <input type="text" name="name" id="name" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" />
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" name="email" id="email" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" />
                    </div>
                    <div>
                        <label for="message" class="block text-sm font-medium text-gray-700">Message</label>
                        <textarea name="message" id="message" rows="5" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"></textarea>
                    </div>
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded transition duration-300">Send Message</button>
                </form>
            </div>
        </div>
        <h2 class="text-3xl font-bold text-center mt-16 mb-10">Frequently Asked Questions</h2>
        <div class="max-w-3xl mx-auto space-y-4">
            <!-- Check-in & Check-out -->
            <details class="bg-gray-100 p-4 rounded-lg group cursor-pointer">
                <summary class="text-lg font-semibold list-none flex justify-between items-center">
                    Apa waktu check-in dan check-out standar?
                    <span class="transition-transform duration-300 transform group-open:rotate-180">
                        <i class="fas fa-chevron-down"></i>
                    </span>
                </summary>
                <p class="mt-2 text-gray-600">Check-in mulai pukul 14:00 WITA, dan check-out sebelum pukul 12:00 WITA.</p>
            </details>
            <details class="bg-gray-100 p-4 rounded-lg group cursor-pointer">
                <summary class="text-lg font-semibold list-none flex justify-between items-center">
                    Apakah saya bisa melakukan early check-in atau late check-out?
                    <span class="transition-transform duration-300 transform group-open:rotate-180">
                        <i class="fas fa-chevron-down"></i>
                    </span>
                </summary>
                <p class="mt-2 text-gray-600">Tergantung ketersediaan kamar. Anda dapat menghubungi kami sebelum kedatangan untuk permintaan khusus.</p>
            </details>
            <details class="bg-gray-100 p-4 rounded-lg group cursor-pointer">
                <summary class="text-lg font-semibold list-none flex justify-between items-center">
                    Bagaimana proses check-in saat tiba di hotel?
                    <span class="transition-transform duration-300 transform group-open:rotate-180">
                        <i class="fas fa-chevron-down"></i>
                    </span>
                </summary>
                <p class="mt-2 text-gray-600">Kami akan menyambut Anda di resepsionis dengan proses cepat menggunakan ID dan konfirmasi reservasi.</p>
            </details>

            <!-- Pembatalan & Perubahan -->
            <details class="bg-gray-100 p-4 rounded-lg group cursor-pointer">
                <summary class="text-lg font-semibold list-none flex justify-between items-center">
                    Apakah reservasi bisa dibatalkan?
                    <span class="transition-transform duration-300 transform group-open:rotate-180">
                        <i class="fas fa-chevron-down"></i>
                    </span>
                </summary>
                <p class="mt-2 text-gray-600">Ya, tergantung pada jenis tarif yang dipilih. Beberapa tarif memungkinkan pembatalan gratis hingga 24 jam sebelum check-in.</p>
            </details>
            <details class="bg-gray-100 p-4 rounded-lg group cursor-pointer">
                <summary class="text-lg font-semibold list-none flex justify-between items-center">
                    Bagaimana cara membatalkan pesanan saya?
                    <span class="transition-transform duration-300 transform group-open:rotate-180">
                        <i class="fas fa-chevron-down"></i>
                    </span>
                </summary>
                <p class="mt-2 text-gray-600">Anda dapat membatalkan melalui email konfirmasi booking, atau hubungi tim layanan pelanggan kami.</p>
            </details>
            <details class="bg-gray-100 p-4 rounded-lg group cursor-pointer">
                <summary class="text-lg font-semibold list-none flex justify-between items-center">
                    Apakah ada biaya pembatalan?
                    <span class="transition-transform duration-300 transform group-open:rotate-180">
                        <i class="fas fa-chevron-down"></i>
                    </span>
                </summary>
                <p class="mt-2 text-gray-600">Jika memesan dengan tarif non-refundable, pembatalan tidak akan mendapatkan pengembalian dana.</p>
            </details>
            <details class="bg-gray-100 p-4 rounded-lg group cursor-pointer">
                <summary class="text-lg font-semibold list-none flex justify-between items-center">
                    Bisa ganti tanggal check-in setelah memesan?
                    <span class="transition-transform duration-300 transform group-open:rotate-180">
                        <i class="fas fa-chevron-down"></i>
                    </span>
                </summary>
                <p class="mt-2 text-gray-600">Bisa, selama tersedia kamar. Silakan hubungi kami untuk bantuan perubahan jadwal.</p>
            </details>

            <!-- Parkir & Transportasi -->
            <details class="bg-gray-100 p-4 rounded-lg group cursor-pointer">
                <summary class="text-lg font-semibold list-none flex justify-between items-center">
                    Apakah tersedia tempat parkir?
                    <span class="transition-transform duration-300 transform group-open:rotate-180">
                        <i class="fas fa-chevron-down"></i>
                    </span>
                </summary>
                <p class="mt-2 text-gray-600">Ya, kami menyediakan area parkir gratis untuk tamu hotel.</p>
            </details>
            <details class="bg-gray-100 p-4 rounded-lg group cursor-pointer">
                <summary class="text-lg font-semibold list-none flex justify-between items-center">
                    Apakah ada layanan antar-jemput bandara?
                    <span class="transition-transform duration-300 transform group-open:rotate-180">
                        <i class="fas fa-chevron-down"></i>
                    </span>
                </summary>
                <p class="mt-2 text-gray-600">Ya, kami menyediakan layanan antar-jemput berbayar. Harap konfirmasi minimal 24 jam sebelumnya.</p>
            </details>
            <details class="bg-gray-100 p-4 rounded-lg group cursor-pointer">
                <summary class="text-lg font-semibold list-none flex justify-between items-center">
                    Apakah ada penyewaan mobil di lokasi?
                    <span class="transition-transform duration-300 transform group-open:rotate-180">
                        <i class="fas fa-chevron-down"></i>
                    </span>
                </summary>
                <p class="mt-2 text-gray-600">Kami bekerja sama dengan mitra penyewaan mobil yang siap membantu Anda di lokasi.</p>
            </details>

            <!-- Aksesibilitas & Kebutuhan Khusus -->
            <details class="bg-gray-100 p-4 rounded-lg group cursor-pointer">
                <summary class="text-lg font-semibold list-none flex justify-between items-center">
                    Apakah hotel ramah disabilitas?
                    <span class="transition-transform duration-300 transform group-open:rotate-180">
                        <i class="fas fa-chevron-down"></i>
                    </span>
                </summary>
                <p class="mt-2 text-gray-600">Ya, kami memiliki kamar aksesibilitas lengkap dan fasilitas yang mudah diakses oleh penyandang disabilitas.</p>
            </details>
            <details class="bg-gray-100 p-4 rounded-lg group cursor-pointer">
                <summary class="text-lg font-semibold list-none flex justify-between items-center">
                    Apakah tersedia lift?
                    <span class="transition-transform duration-300 transform group-open:rotate-180">
                        <i class="fas fa-chevron-down"></i>
                    </span>
                </summary>
                <p class="mt-2 text-gray-600">Ya, semua lantai dapat diakses melalui lift/lift kursi roda sesuai kebutuhan.</p>
            </details>
            <details class="bg-gray-100 p-4 rounded-lg group cursor-pointer">
                <summary class="text-lg font-semibold list-none flex justify-between items-center">
                    Apakah staf hotel dilatih untuk melayani tamu dengan kebutuhan khusus?
                    <span class="transition-transform duration-300 transform group-open:rotate-180">
                        <i class="fas fa-chevron-down"></i>
                    </span>
                </summary>
                <p class="mt-2 text-gray-600">Staf kami telah dilatih untuk memberikan layanan inklusif bagi semua tamu.</p>
            </details>

            <!-- Ulasan & Rating -->
            <details class="bg-gray-100 p-4 rounded-lg group cursor-pointer">
                <summary class="text-lg font-semibold list-none flex justify-between items-center">
                    Bagaimana cara memberikan ulasan tentang pengalaman saya menginap?
                    <span class="transition-transform duration-300 transform group-open:rotate-180">
                        <i class="fas fa-chevron-down"></i>
                    </span>
                </summary>
                <p class="mt-2 text-gray-600">Anda dapat meninggalkan ulasan di Google, Booking.com, atau langsung di website kami.</p>
            </details>
            <details class="bg-gray-100 p-4 rounded-lg group cursor-pointer">
                <summary class="text-lg font-semibold list-none flex justify-between items-center">
                    Apakah ulasan saya akan ditampilkan di website hotel?
                    <span class="transition-transform duration-300 transform group-open:rotate-180">
                        <i class="fas fa-chevron-down"></i>
                    </span>
                </summary>
                <p class="mt-2 text-gray-600">Beberapa ulasan positif dapat kami tampilkan sebagai testimoni, dengan izin dari penulisnya.</p>
            </details>
            <details class="bg-gray-100 p-4 rounded-lg group cursor-pointer">
                <summary class="text-lg font-semibold list-none flex justify-between items-center">
                    Mengapa ulasan penting bagi kami?
                    <span class="transition-transform duration-300 transform group-open:rotate-180">
                        <i class="fas fa-chevron-down"></i>
                    </span>
                </summary>
                <p class="mt-2 text-gray-600">Ulasan membantu kami meningkatkan pelayanan dan menjadi referensi calon tamu lainnya.</p>
            </details>

            <!-- Fasilitas Makan & Restoran -->
            <details class="bg-gray-100 p-4 rounded-lg group cursor-pointer">
                <summary class="text-lg font-semibold list-none flex justify-between items-center">
                    Apakah termasuk sarapan pagi dalam harga kamar?
                    <span class="transition-transform duration-300 transform group-open:rotate-180">
                        <i class="fas fa-chevron-down"></i>
                    </span>
                </summary>
                <p class="mt-2 text-gray-600">Bergantung pada jenis kamar/tarif yang Anda pilih. Detail tersedia saat pemesanan.</p>
            </details>
            <details class="bg-gray-100 p-4 rounded-lg group cursor-pointer">
                <summary class="text-lg font-semibold list-none flex justify-between items-center">
                    Apakah restoran buka 24 jam?
                    <span class="transition-transform duration-300 transform group-open:rotate-180">
                        <i class="fas fa-chevron-down"></i>
                    </span>
                </summary>
                <p class="mt-2 text-gray-600">Restoran utama buka dari pukul 06:00 sampai 22:00 WITA. Layanan kamar tersedia 24 jam.</p>
            </details>
            <details class="bg-gray-100 p-4 rounded-lg group cursor-pointer">
                <summary class="text-lg font-semibold list-none flex justify-between items-center">
                    Apakah tersedia menu vegetarian atau vegan?
                    <span class="transition-transform duration-300 transform group-open:rotate-180">
                        <i class="fas fa-chevron-down"></i>
                    </span>
                </summary>
                <p class="mt-2 text-gray-600">Ya, kami menyediakan opsi vegetarian dan vegan di menu kami.</p>
            </details>

            <!-- Kebersihan & Protokol Kesehatan -->
            <details class="bg-gray-100 p-4 rounded-lg group cursor-pointer">
                <summary class="text-lg font-semibold list-none flex justify-between items-center">
                    Apakah hotel menjaga protokol kebersihan tinggi?
                    <span class="transition-transform duration-300 transform group-open:rotate-180">
                        <i class="fas fa-chevron-down"></i>
                    </span>
                </summary>
                <p class="mt-2 text-gray-600">Ya, kami menjalankan protokol kebersihan dan desinfektan berkala di seluruh area hotel.</p>
            </details>
            <details class="bg-gray-100 p-4 rounded-lg group cursor-pointer">
                <summary class="text-lg font-semibold list-none flex justify-between items-center">
                    Apakah staf hotel menggunakan APD?
                    <span class="transition-transform duration-300 transform group-open:rotate-180">
                        <i class="fas fa-chevron-down"></i>
                    </span>
                </summary>
                <p class="mt-2 text-gray-600">Ya, seluruh staf wajib menggunakan masker dan sarung tangan saat bertugas.</p>
            </details>
            <details class="bg-gray-100 p-4 rounded-lg group cursor-pointer">
                <summary class="text-lg font-semibold list-none flex justify-between items-center">
                    Bagaimana dengan kebersihan kamar?
                    <span class="transition-transform duration-300 transform group-open:rotate-180">
                        <i class="fas fa-chevron-down"></i>
                    </span>
                </summary>
                <p class="mt-2 text-gray-600">Kamar dibersihkan harian dengan produk antiseptik. Hand sanitizer juga tersedia di setiap lantai.</p>
            </details>

            <!-- Fasilitas Wisata & Rekreasi -->
            <details class="bg-gray-100 p-4 rounded-lg group cursor-pointer">
                <summary class="text-lg font-semibold list-none flex justify-between items-center">
                    Apakah tersedia paket wisata Bali?
                    <span class="transition-transform duration-300 transform group-open:rotate-180">
                        <i class="fas fa-chevron-down"></i>
                    </span>
                </summary>
                <p class="mt-2 text-gray-600">Ya, kami menyediakan layanan tur dan aktivitas lokal seperti kunjungan ke Tanah Lot, Ubud, dll.</p>
            </details>
            <details class="bg-gray-100 p-4 rounded-lg group cursor-pointer">
                <summary class="text-lg font-semibold list-none flex justify-between items-center">
                    Apakah ada kolam renang?
                    <span class="transition-transform duration-300 transform group-open:rotate-180">
                        <i class="fas fa-chevron-down"></i>
                    </span>
                </summary>
                <p class="mt-2 text-gray-600">Ya, kami memiliki dua kolam renang dewasa dan satu kolam anak-anak.</p>
            </details>
            <details class="bg-gray-100 p-4 rounded-lg group cursor-pointer">
                <summary class="text-lg font-semibold list-none flex justify-between items-center">
                    Apakah tersedia spa atau pijat?
                    <span class="transition-transform duration-300 transform group-open:rotate-180">
                        <i class="fas fa-chevron-down"></i>
                    </span>
                </summary>
                <p class="mt-2 text-gray-600">Spa kami menawarkan berbagai perawatan tradisional Bali. Reservasi bisa dilakukan di tempat.</p>
            </details>

            <!-- Internet & Teknologi -->
            <details class="bg-gray-100 p-4 rounded-lg group cursor-pointer">
                <summary class="text-lg font-semibold list-none flex justify-between items-center">
                    Apakah tersedia WiFi gratis?
                    <span class="transition-transform duration-300 transform group-open:rotate-180">
                        <i class="fas fa-chevron-down"></i>
                    </span>
                </summary>
                <p class="mt-2 text-gray-600">Ya, WiFi gratis tersedia di seluruh area hotel.</p>
            </details>
            <details class="bg-gray-100 p-4 rounded-lg group cursor-pointer">
                <summary class="text-lg font-semibold list-none flex justify-between items-center">
                    Seberapa cepat kecepatan internet?
                    <span class="transition-transform duration-300 transform group-open:rotate-180">
                        <i class="fas fa-chevron-down"></i>
                    </span>
                </summary>
                <p class="mt-2 text-gray-600">Kami menyediakan koneksi stabil hingga 100 Mbps untuk browsing, streaming, dan video call.</p>
            </details>
            <details class="bg-gray-100 p-4 rounded-lg group cursor-pointer">
                <summary class="text-lg font-semibold list-none flex justify-between items-center">
                    Apakah ada colokan listrik di dekat tempat tidur?
                    <span class="transition-transform duration-300 transform group-open:rotate-180">
                        <i class="fas fa-chevron-down"></i>
                    </span>
                </summary>
                <p class="mt-2 text-gray-600">Ya, setiap kamar dilengkapi dengan stop kontak strategis dan port USB.</p>
            </details>

            <!-- Keluarga & Anak-Anak -->
            <details class="bg-gray-100 p-4 rounded-lg group cursor-pointer">
                <summary class="text-lg font-semibold list-none flex justify-between items-center">
                    Apakah cocok untuk keluarga dengan anak-anak?
                    <span class="transition-transform duration-300 transform group-open:rotate-180">
                        <i class="fas fa-chevron-down"></i>
                    </span>
                </summary>
                <p class="mt-2 text-gray-600">Sangat cocok! Kami memiliki area bermain, kolam renang anak, dan menu khusus anak di restoran.</p>
            </details>
            <details class="bg-gray-100 p-4 rounded-lg group cursor-pointer">
                <summary class="text-lg font-semibold list-none flex justify-between items-center">
                    Apakah tersedia kasur tambahan untuk anak?
                    <span class="transition-transform duration-300 transform group-open:rotate-180">
                        <i class="fas fa-chevron-down"></i>
                    </span>
                </summary>
                <p class="mt-2 text-gray-600">Ya, kami menyediakan kasur tambahan atau ranjang bayi atas permintaan (tergantung ketersediaan).</p>
            </details>
            <details class="bg-gray-100 p-4 rounded-lg group cursor-pointer">
                <summary class="text-lg font-semibold list-none flex justify-between items-center">
                    Apakah ada program kids club?
                    <span class="transition-transform duration-300 transform group-open:rotate-180">
                        <i class="fas fa-chevron-down"></i>
                    </span>
                </summary>
                <p class="mt-2 text-gray-600">Untuk periode tertentu, kami menyediakan program edukatif dan rekreasi untuk anak-anak.</p>
            </details>
        </div>
    </div>

    <!-- About Us Section -->
    <section class="max-w-7xl mx-auto py-16 px-4 sm:px-6 lg:px-8 bg-white rounded-lg shadow-lg mt-16 mb-16">
        <h2 class="text-4xl font-bold text-center mb-8">About Us</h2>
        <p class="text-gray-700 text-lg leading-relaxed mb-6">
            Welcome to Grand Horizon Hotel, a sanctuary of beauty, comfort, and trust nestled in the heart of Bali. Our hotel is a perfect blend of traditional Balinese charm and modern luxury, designed to provide an unforgettable experience for both foreign and domestic travelers. From the moment you step into our elegant lobby, you will be embraced by the serene ambiance and warm hospitality that define our commitment to excellence.
        </p>
        <p class="text-gray-700 text-lg leading-relaxed mb-6">
            At Grand Horizon Hotel, we pride ourselves on offering unparalleled comfort through our meticulously designed rooms and suites, each equipped with state-of-the-art amenities to ensure your stay is as relaxing and enjoyable as possible. Whether you are here for leisure or business, our dedicated staff is always ready to cater to your every need with professionalism and genuine care.
        </p>
        <p class="text-gray-700 text-lg leading-relaxed mb-6">
            Our commitment to trustworthiness is reflected in our transparent booking policies, secure payment systems, and attentive customer service. We understand the importance of peace of mind when traveling, which is why we strive to create a safe and welcoming environment for all our guests. Whether you are exploring Bali’s breathtaking landscapes or attending a special event, Grand Horizon Hotel is your reliable home away from home.
        </p>
        <p class="text-gray-700 text-lg leading-relaxed">
            Experience the perfect harmony of natural beauty, exceptional comfort, and trusted service at Grand Horizon Hotel. We look forward to welcoming you and making your stay truly memorable.
        </p>
    </section>
</body>
</html>

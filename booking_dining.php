<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$dining_id = isset($_GET['dining_id']) ? intval($_GET['dining_id']) : 0;

if ($dining_id <= 0) {
    die("Invalid dining option selected.");
}

$dining_name = '';
$price = 0.0;
$stmt = $conn->prepare("SELECT nama, harga FROM dining_options WHERE id = ?");
if ($stmt === false) {
    die("Prepare failed: " . $conn->error);
}
$stmt->bind_param("i", $dining_id);
$stmt->execute();
$stmt->bind_result($dining_name, $price);
if (!$stmt->fetch()) {
    die("Dining option not found.");
}
$stmt->close();

$errors = [];
$success = false;
$total_price = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $booking_date = $_POST['booking_date'] ?? '';
    $payment_method = $_POST['payment_method'] ?? '';
    $guests = isset($_POST['guests']) ? intval($_POST['guests']) : 1;

    // Basic validation
    if (!$full_name) $errors[] = "Full name is required.";
    if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required.";
    if (!$phone) $errors[] = "Phone number is required.";
    if (!$booking_date) $errors[] = "Booking date is required.";
    if (!$payment_method) $errors[] = "Payment method is required.";
    if ($guests < 1) $errors[] = "Number of guests must be at least 1.";

    if (empty($errors)) {
        // Insert or update guest
        $stmt = $conn->prepare("SELECT id FROM guests WHERE email = ?");
        if (!$stmt) {
            $errors[] = "Prepare failed: " . $conn->error;
        } else {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->bind_result($guest_id);
            if ($stmt->fetch()) {
                // Guest exists, update info
                $stmt->close();
                $stmt = $conn->prepare("UPDATE guests SET full_name = ?, phone = ? WHERE id = ?");
                if (!$stmt) {
                    $errors[] = "Prepare failed: " . $conn->error;
                } else {
                    $stmt->bind_param("ssi", $full_name, $phone, $guest_id);
                    $stmt->execute();
                    $stmt->close();
                }
            } else {
                // Guest does not exist, insert new
                $stmt->close();
                $stmt = $conn->prepare("INSERT INTO guests (full_name, email, phone, created_at) VALUES (?, ?, ?, NOW())");
                if (!$stmt) {
                    $errors[] = "Prepare failed: " . $conn->error;
                } else {
                    $stmt->bind_param("sss", $full_name, $email, $phone);
                    if ($stmt->execute()) {
                        $guest_id = $stmt->insert_id;
                    } else {
                        $errors[] = "Failed to save guest.";
                    }
                    $stmt->close();
                }
            }
        }

        if (empty($errors)) {
            // Calculate total price
            $total_price = $price * $guests;

            // Save booking to the database with dining_id, total_price, payment_method
            $stmt = $conn->prepare("INSERT INTO bookings (user_id, dining_id, booking_date, total_price, payment_method) VALUES (?, ?, ?, ?, ?)");
            if (!$stmt) {
                $errors[] = "Prepare failed: " . $conn->error;
            } else {
                $stmt->bind_param("iisds", $user_id, $dining_id, $booking_date, $total_price, $payment_method);
                if ($stmt->execute()) {
                    $success = true;
                } else {
                    $errors[] = "Failed to save booking.";
                }
                $stmt->close();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Booking Dining - <?php echo htmlspecialchars($dining_name); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    />
    <link rel="stylesheet" href="style.css" />
    <!-- flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
</head>
<body class="bg-black font-sans" style="color:#deb887; padding: 1.5rem;">
    <div class="max-w-md mx-auto p-6 rounded shadow bg-black text-[#deb887] relative">
        <h1 class="text-2xl font-bold mb-6">Booking: <?php echo htmlspecialchars($dining_name); ?></h1>

        <?php if ($success): ?>
            <div class="mb-6 p-4 bg-green-100 text-green-800 rounded">
                <p>Booking successful!</p>
                <p>You have booked the dining option: <strong><?php echo htmlspecialchars($dining_name); ?></strong>.</p>
                <p>Total price: $<?php echo number_format($total_price, 2); ?>.</p>
                <p>Guest: <strong><?php echo htmlspecialchars($full_name); ?></strong> (<?php echo htmlspecialchars($email); ?>)</p>
            </div>
            <script>
                setTimeout(function() {
                    window.location.href = "profile.php";
                }, 3000);
            </script>
        <?php else: ?>
            <?php if (!empty($errors)): ?>
                <div class="mb-6 p-4 bg-red-100 text-red-800 rounded">
                    <ul class="list-disc list-inside">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <p class="font-semibold mb-4">Price per person: $<?php echo number_format($price, 2); ?></p>

                <label for="full_name" class="block font-medium mb-1">Full Name</label>
                <input type="text" id="full_name" name="full_name" required value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>" class="w-full mb-4 px-3 py-2 rounded border border-gray-300 bg-black text-[#deb887]" />

                <label for="email" class="block font-medium mb-1">Email</label>
                <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" class="w-full mb-4 px-3 py-2 rounded border border-gray-300 bg-black text-[#deb887]" />

                <label for="phone" class="block font-medium mb-1">Phone Number</label>
                <input type="text" id="phone" name="phone" required value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>" class="w-full mb-4 px-3 py-2 rounded border border-gray-300 bg-black text-[#deb887]" />

                <label for="booking_date" class="block font-medium mb-1">Booking Date</label>
                <input type="text" id="booking_date" name="booking_date" required value="<?php echo htmlspecialchars($_POST['booking_date'] ?? ''); ?>" class="w-full mb-4 px-3 py-2 rounded border border-gray-300 bg-black text-[#deb887]" placeholder="Select booking date" />

                <label for="guests" class="block font-medium mb-1">Number of Guests</label>
                <input type="number" id="guests" name="guests" min="1" value="<?php echo htmlspecialchars($_POST['guests'] ?? '1'); ?>" class="w-full mb-4 px-3 py-2 rounded border border-gray-300 bg-black text-[#deb887]" />

                <label for="payment_method" class="block font-medium mb-1">Payment Method</label>
                <select id="payment_method" name="payment_method" required class="w-full mb-6 px-3 py-2 rounded border border-gray-300 bg-black text-[#deb887]">
                    <option value="">Select a payment method</option>
                    <option value="PayPal" <?php if (($_POST['payment_method'] ?? '') === 'PayPal') echo 'selected'; ?>>PayPal</option>
                    <option value="QRIS" <?php if (($_POST['payment_method'] ?? '') === 'QRIS') echo 'selected'; ?>>QRIS</option>
                    <option value="Visa" <?php if (($_POST['payment_method'] ?? '') === 'Visa') echo 'selected'; ?>>Visa</option>
                    <option value="Bank Transfer" <?php if (($_POST['payment_method'] ?? '') === 'Bank Transfer') echo 'selected'; ?>>Bank Transfer</option>
                </select>

                <p class="font-semibold mb-6" id="total_price_display">Total price: $<?php echo number_format($total_price, 2); ?></p>

                <button type="submit" class="w-full bg-[#deb887] text-black py-2 rounded font-semibold hover:bg-[#c9a97a]">Book Now</button>
            </form>

            <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
            <script>
                const bookingDatePicker = flatpickr("#booking_date", {
                    dateFormat: "Y-m-d",
                    minDate: "today",
                    altInput: true,
                    altFormat: "F j, Y",
                    onChange: function(selectedDates, dateStr, instance) {
                        updateTotalPrice();
                    }
                });

                function updateTotalPrice() {
                    const guests = parseInt(document.getElementById('guests').value) || 1;
                    const totalPrice = guests * <?php echo $price; ?>;
                    document.getElementById('total_price_display').textContent = 'Total price: $' + totalPrice.toFixed(2);
                }

                document.getElementById('guests').addEventListener('input', updateTotalPrice);

                // Initialize total price on page load
                updateTotalPrice();
            </script>
        <?php endif; ?>
    </div>
</body>
</html>

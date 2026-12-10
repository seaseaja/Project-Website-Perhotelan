<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require_once 'classes/Booking.php';

$room_id = isset($_GET['room_id']) ? intval($_GET['room_id']) : 0;
$ballroom_id = isset($_GET['ballroom_id']) ? intval($_GET['ballroom_id']) : 0;
$dining_id = isset($_GET['dining_id']) ? intval($_GET['dining_id']) : 0;

if ($dining_id > 0) {
    header("Location: booking_dining.php?dining_id=" . $dining_id);
    exit;
}

try {
    $booking = new Booking();
    $booking->loadRoomDetails($room_id, $ballroom_id, $dining_id);
} catch (Exception $e) {
    die($e->getMessage());
}

$facilities = $booking->getFacilityList();
$facility_prices = []; // facilities are included in the room rate
$errors = [];
$success = false;
$total_price = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($booking->validateBookingData($_POST)) {
        $total_price = $booking->calculateTotalPrice();
        if ($booking->saveBooking()) {
            $success = true;
            header("Location: guests.php");
            exit;
        } else {
            $errors = $booking->getErrors();
        }
    } else {
        $errors = $booking->getErrors();
    }
}

$room_name = $booking->getRoomName();
$price_per_night = $booking->getPricePerNight();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Booking - <?php echo htmlspecialchars($room_name); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    />
    <link rel="stylesheet" href="style.css" />
    <!-- flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
</head>
<body class="bg-black font-sans">
    <div class="max-w-4xl mx-auto py-16 px-4 sm:px-6 lg:px-8 bg-black rounded-lg shadow-lg mt-10 mb-10 overflow-visible" style="overflow: visible !important; min-height: 750px;">
        <h1 class="text-3xl font-bold mb-6" style="color:#deb887;">Booking: <?php echo htmlspecialchars($room_name); ?></h1>

        <?php if ($success): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                Booking successful! Total price: $<?php echo number_format($total_price, 2); ?>.
                Payment method: <?php echo htmlspecialchars($payment_method); ?>.
            </div>
        <?php else: ?>
            <?php if (!empty($errors)): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                    <ul class="list-disc list-inside">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="mb-4">
                    <label for="full_name" class="block font-medium mb-1" style="color:#deb887;">Full Name</label>
                    <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>" required class="w-full border border-gray-300 rounded px-3 py-2" style="background-color:black; color:#deb887;" />
                </div>
                <div class="mb-4">
                    <label for="email" class="block font-medium mb-1" style="color:#deb887;">Email</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required class="w-full border border-gray-300 rounded px-3 py-2" style="background-color:black; color:#deb887;" />
                </div>
                <div class="mb-4">
                    <label for="phone" class="block font-medium mb-1" style="color:#deb887;">Phone Number</label>
                    <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>" required class="w-full border border-gray-300 rounded px-3 py-2" style="background-color:black; color:#deb887;" />
                </div>
                <div class="mb-4">
                    <label for="start_date" class="block font-medium mb-1" style="color:#deb887;">Start Date</label>
                    <input type="date" id="start_date" name="start_date" value="<?php echo htmlspecialchars($_POST['start_date'] ?? ''); ?>" required class="w-full border border-gray-300 rounded px-3 py-2" style="background-color:black; color:#deb887;" />
                </div>
                <div class="mb-4">
                    <label for="end_date" class="block font-medium mb-1" style="color:#deb887;">End Date</label>
                    <input type="date" id="end_date" name="end_date" value="<?php echo htmlspecialchars($_POST['end_date'] ?? ''); ?>" required class="w-full border border-gray-300 rounded px-3 py-2" style="background-color:black; color:#deb887;" />
                </div>
                <div class="mb-4">
                    <label class="block font-medium mb-1" style="color:#deb887;">Payment Method</label>
                    <select name="payment_method" required class="w-full border border-gray-300 rounded px-3 py-2" style="background-color:black; color:#deb887;">
                        <option value="" style="color:#deb887;">Select a payment method</option>
                        <option value="PayPal" <?php if (($_POST['payment_method'] ?? '') === 'PayPal') echo 'selected'; ?> style="color:#deb887;">PayPal</option>
                        <option value="QRIS" <?php if (($_POST['payment_method'] ?? '') === 'QRIS') echo 'selected'; ?> style="color:#deb887;">QRIS</option>
                        <option value="Visa" <?php if (($_POST['payment_method'] ?? '') === 'Visa') echo 'selected'; ?> style="color:#deb887;">Visa</option>
                        <option value="Bank Transfer" <?php if (($_POST['payment_method'] ?? '') === 'Bank Transfer') echo 'selected'; ?> style="color:#deb887;">Bank Transfer</option>
                    </select>
                </div>
                <div class="mb-4" style="color:#deb887;">
                    <p class="font-semibold">Price per night: $<?php echo number_format($price_per_night, 2); ?></p>
            <?php if (!empty($_POST['start_date']) && !empty($_POST['end_date']) && strtotime($_POST['start_date']) <= strtotime($_POST['end_date'])): ?>
                <?php
                    $days = (strtotime($_POST['end_date']) - strtotime($_POST['start_date'])) / (60 * 60 * 24) + 1;
                    $base_price = $days * $price_per_night;
                    $extra_price = 0;
                    $selected_facilities = $_POST['facilities'] ?? [];
                    foreach ($selected_facilities as $facility) {
                        if (isset($facility_prices[$facility])) {
                            $extra_price += $facility_prices[$facility] * $days;
                        }
                    }
                    $total_price = $base_price + $extra_price;
                ?>
                <p class="font-semibold">Total nights: <?php echo $days; ?></p>
                <p class="font-semibold">Base price: $<?php echo number_format($base_price, 2); ?></p>
                <p class="font-semibold">Extra facilities cost: $<?php echo number_format($extra_price, 2); ?></p>
                <p class="font-semibold">Total price: $<?php echo number_format($total_price, 2); ?></p>
            <?php endif; ?>
            </div>
            <button type="submit" class="bg-black hover:bg-[#823919] text-[#ca742] py-2 px-4 rounded w-full">Book Now</button>
            </form>
        <?php endif; ?>
    </div>
    <!-- flatpickr JS -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        const startDatePicker = flatpickr("#start_date", {
            altInput: true,
            altFormat: "F j, Y",
            dateFormat: "Y-m-d",
            minDate: "today",
            onChange: function(selectedDates, dateStr, instance) {
                if (selectedDates.length > 0) {
                    endDatePicker.set('minDate', dateStr);
                    if (endDatePicker.selectedDates.length > 0 && endDatePicker.selectedDates[0] < selectedDates[0]) {
                        endDatePicker.clear();
                    }
                }
            }
        });
        const endDatePicker = flatpickr("#end_date", {
            altInput: true,
            altFormat: "F j, Y",
            dateFormat: "Y-m-d",
            minDate: "today",
            onChange: function(selectedDates, dateStr, instance) {
                if (selectedDates.length > 0) {
                    startDatePicker.set('maxDate', dateStr);
                    if (startDatePicker.selectedDates.length > 0 && startDatePicker.selectedDates[0] > selectedDates[0]) {
                        startDatePicker.clear();
                    }
                }
            }
        });
    </script>
</body>
</html>


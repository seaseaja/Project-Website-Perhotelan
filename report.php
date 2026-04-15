<?php
session_start();
require_once 'classes/Report.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$report = new Report();

$totalGuests = $report->getTotalGuests();
$totalRooms = $report->getTotalRooms();
$today = date('Y-m-d');
$occupiedRooms = $report->getOccupiedRooms($today);
$availableRooms = $report->getAvailableRooms($today);
$revenue = $report->getTodayRevenue($today);

// For simplicity, we will simulate room occupancy data for the chart
// In real app, you would fetch occupancy data per day/week/month/year
$occupancyData = [60, 55, 70, 80, 85, 90, 88]; // Example data for a week
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Report - Grand Horrizon Hotel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    />
    <link rel="stylesheet" href="style.css" />
</head>
<body class="bg-gray-100 font-sans" style="background-color: #1a1a1a; color: #d2b48c;">
    <div class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold mb-8" style="color: #deb887;">Dashboard Overview</h1>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
            <div class="p-6 rounded-lg shadow flex items-center space-x-4" style="background-color: #2c2c2c;">
                <div class="p-3 rounded-full" style="background-color: #d2b48c;">
                    <i class="fas fa-users text-2xl" style="color: #2c2c2c;"></i>
                </div>
                <div>
                    <p class="text-sm" style="color: #d2b48c;">Total Guests</p>
                    <p class="text-2xl font-semibold" style="color: #deb887;"><?php echo $totalGuests; ?></p>
                    <p class="text-green-500 text-sm">+12% from yesterday</p>
                </div>
            </div>
            <div class="p-6 rounded-lg shadow flex items-center space-x-4" style="background-color: #2c2c2c;">
                <div class="p-3 rounded-full" style="background-color: #d2b48c;">
                    <i class="fas fa-bed text-2xl" style="color: #2c2c2c;"></i>
                </div>
                <div>
                    <p class="text-sm" style="color: #d2b48c;">Occupied Rooms</p>
                    <p class="text-2xl font-semibold" style="color: #deb887;"><?php echo $occupiedRooms; ?></p>
                    <p class="text-green-500 text-sm">+3 rooms today</p>
                </div>
            </div>
            <div class="p-6 rounded-lg shadow flex items-center space-x-4" style="background-color: #2c2c2c;">
                <div class="p-3 rounded-full" style="background-color: #d2b48c;">
                    <i class="fas fa-door-open text-2xl" style="color: #2c2c2c;"></i>
                </div>
                <div>
                    <p class="text-sm" style="color: #d2b48c;">Available Rooms</p>
                    <p class="text-2xl font-semibold" style="color: #deb887;"><?php echo $availableRooms; ?></p>
                    <p class="text-red-500 text-sm">-2 rooms today</p>
                </div>
            </div>
            <div class="p-6 rounded-lg shadow flex items-center space-x-4" style="background-color: #2c2c2c;">
                <div class="p-3 rounded-full" style="background-color: #d2b48c;">
                    <i class="fas fa-dollar-sign text-2xl" style="color: #2c2c2c;"></i>
                </div>
                <div>
                    <p class="text-sm" style="color: #d2b48c;">Today's Revenue</p>
                    <p class="text-2xl font-semibold" style="color: #deb887;">$<?php echo number_format($revenue, 2); ?></p>
                    <p class="text-green-500 text-sm">+8% from yesterday</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="p-6 rounded-lg shadow col-span-2" style="background-color: #2c2c2c;">
                <h2 class="text-xl font-semibold mb-4" style="color: #deb887;">Room Occupancy</h2>
                <canvas id="occupancyChart" height="150"></canvas>
                <div class="mt-4 flex space-x-4">
                    <button class="px-3 py-1 bg-blue-600 text-white rounded">Week</button>
                    <button class="px-3 py-1 bg-gray-200 rounded">Month</button>
                    <button class="px-3 py-1 bg-gray-200 rounded">Year</button>
                </div>
            </div>
            <?php
            // Define room status counts
            $roomStatusCounts = [
                'Occupied' => $occupiedRooms,
                'Available' => $availableRooms,
            ];
            ?>
            <div class="p-6 rounded-lg shadow" style="background-color: #2c2c2c;">
                <h2 class="text-xl font-semibold mb-4" style="color: #deb887;">Room Status</h2>
                <ul>
                    <?php foreach ($roomStatusCounts as $status => $count): ?>
                        <li class="mb-2" style="color: #d2b48c;">
                            <span class="font-semibold"><?php echo htmlspecialchars($status); ?>:</span>
                            <span><?php echo htmlspecialchars($count); ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('occupancyChart').getContext('2d');
        const occupancyChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                datasets: [{
                    label: 'Occupancy %',
                    data: <?php echo json_encode($occupancyData); ?>,
                    fill: true,
                    backgroundColor: 'rgba(210, 180, 140, 0.2)',
                    borderColor: 'rgba(210, 180, 140, 1)',
                    borderWidth: 2,
                    tension: 0.3,
                    pointRadius: 4,
                    pointBackgroundColor: 'rgba(210, 180, 140, 1)',
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        ticks: {
                            callback: function(value) {
                                return value + '%';
                            },
                            color: '#d2b48c'
                        },
                        grid: {
                            color: '#444'
                        }
                    },
                    x: {
                        ticks: {
                            color: '#d2b48c'
                        },
                        grid: {
                            color: '#444'
                        }
                    }
                },
                plugins: {
                    legend: {
                        labels: {
                            color: '#d2b48c'
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>

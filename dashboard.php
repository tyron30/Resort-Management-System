<?php
require_once 'includes/config.php';
requireLogin();

require_once 'includes/Room.php';
require_once 'includes/Booking.php';
require_once 'includes/Payment.php';

$roomModel = new Room();
$bookingModel = new Booking();
$paymentModel = new Payment();

// Get dashboard statistics
$roomStats = $roomModel->getRoomStats();
$bookingStats = $bookingModel->getBookingStats();
$todaysBookings = $bookingModel->getTodaysBookings();
$totalRevenue = $paymentModel->getTotalRevenue();

// Get chart data
$monthlyBookings = $bookingModel->getMonthlyBookings();
$monthlyRevenue = $paymentModel->getMonthlyRevenue();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Resort Management</title>
    <link rel="manifest" href="manifest.json">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .sidebar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
    </style>
</head>
<body class="min-h-screen">
    <!-- Sidebar -->
    <div class="sidebar fixed left-0 top-0 h-full w-64 text-white p-6">
        <div class="flex items-center mb-8">
            <i class="fas fa-hotel text-3xl mr-3"></i>
            <h1 class="text-xl font-bold">Resort Management</h1>
        </div>

        <nav class="space-y-2">
            <a href="dashboard.php" class="flex items-center py-3 px-4 bg-white/20 rounded-lg">
                <i class="fas fa-tachometer-alt mr-3"></i>Dashboard
            </a>
            <a href="rooms.php" class="flex items-center py-3 px-4 hover:bg-white/10 rounded-lg transition">
                <i class="fas fa-bed mr-3"></i>Rooms
            </a>
            <a href="guests.php" class="flex items-center py-3 px-4 hover:bg-white/10 rounded-lg transition">
                <i class="fas fa-users mr-3"></i>Guests
            </a>
            <a href="bookings.php" class="flex items-center py-3 px-4 hover:bg-white/10 rounded-lg transition">
                <i class="fas fa-calendar-check mr-3"></i>Bookings
            </a>
            <a href="payments.php" class="flex items-center py-3 px-4 hover:bg-white/10 rounded-lg transition">
                <i class="fas fa-credit-card mr-3"></i>Payments
            </a>
            <a href="staff.php" class="flex items-center py-3 px-4 hover:bg-white/10 rounded-lg transition">
                <i class="fas fa-user-tie mr-3"></i>Staff
            </a>
            <a href="reports.php" class="flex items-center py-3 px-4 hover:bg-white/10 rounded-lg transition">
                <i class="fas fa-chart-bar mr-3"></i>Reports
            </a>
            <a href="?logout=1" class="flex items-center py-3 px-4 hover:bg-white/10 rounded-lg transition mt-8">
                <i class="fas fa-sign-out-alt mr-3"></i>Logout
            </a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="ml-64 p-8">
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-gray-800 mb-2">Dashboard</h2>
            <p class="text-gray-600">Welcome back, <?php echo $_SESSION['username']; ?>!</p>
        </div>

        <!-- KPI Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="glass-card rounded-xl p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Total Guests</p>
                        <p class="text-3xl font-bold text-gray-800"><?php echo $bookingStats['total']; ?></p>
                    </div>
                    <i class="fas fa-users text-3xl text-blue-500"></i>
                </div>
            </div>

            <div class="glass-card rounded-xl p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Available Rooms</p>
                        <p class="text-3xl font-bold text-gray-800"><?php echo $roomStats['available']; ?></p>
                    </div>
                    <i class="fas fa-bed text-3xl text-green-500"></i>
                </div>
            </div>

            <div class="glass-card rounded-xl p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Bookings Today</p>
                        <p class="text-3xl font-bold text-gray-800"><?php echo $todaysBookings; ?></p>
                    </div>
                    <i class="fas fa-calendar-check text-3xl text-purple-500"></i>
                </div>
            </div>

            <div class="glass-card rounded-xl p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Total Revenue</p>
                        <p class="text-3xl font-bold text-gray-800"><?php echo formatCurrency($totalRevenue); ?></p>
                    </div>
                    <i class="fas fa-dollar-sign text-3xl text-yellow-500"></i>
                </div>
            </div>
        </div>

        <!-- Charts -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Monthly Bookings Chart -->
            <div class="glass-card rounded-xl p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4">Monthly Bookings</h3>
                <canvas id="bookingsChart" width="400" height="200"></canvas>
            </div>

            <!-- Revenue Trends Chart -->
            <div class="glass-card rounded-xl p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4">Revenue Trends</h3>
                <canvas id="revenueChart" width="400" height="200"></canvas>
            </div>

            <!-- Room Status Chart -->
            <div class="glass-card rounded-xl p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4">Room Status</h3>
                <canvas id="roomStatusChart" width="400" height="200"></canvas>
            </div>

            <!-- Recent Bookings -->
            <div class="glass-card rounded-xl p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4">Recent Bookings</h3>
                <div class="space-y-3">
                    <?php
                    $recentBookings = $bookingModel->getAllBookings(5);
                    foreach ($recentBookings as $booking):
                    ?>
                        <div class="flex items-center justify-between py-2 border-b border-gray-200">
                            <div>
                                <p class="font-medium"><?php echo $booking['first_name'] . ' ' . $booking['last_name']; ?></p>
                                <p class="text-sm text-gray-600">Room <?php echo $booking['room_number']; ?></p>
                            </div>
                            <span class="px-2 py-1 text-xs rounded-full <?php
                                echo $booking['status'] === 'Confirmed' ? 'bg-green-100 text-green-800' :
                                     ($booking['status'] === 'Pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-blue-100 text-blue-800');
                            ?>">
                                <?php echo $booking['status']; ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Store chart data for offline use
        const chartData = {
            monthlyBookings: {
                labels: <?php echo json_encode(array_column($monthlyBookings, 'month')); ?>,
                data: <?php echo json_encode(array_column($monthlyBookings, 'count')); ?>
            },
            monthlyRevenue: {
                labels: <?php echo json_encode(array_column($monthlyRevenue, 'month')); ?>,
                data: <?php echo json_encode(array_column($monthlyRevenue, 'revenue')); ?>
            },
            roomStats: {
                available: <?php echo $roomStats['available']; ?>,
                occupied: <?php echo $roomStats['occupied']; ?>,
                maintenance: <?php echo $roomStats['maintenance']; ?>
            }
        };

        // Save data to localStorage for offline use
        localStorage.setItem('dashboardChartData', JSON.stringify(chartData));

        // Function to load chart data (from server or localStorage)
        function loadChartData() {
            if (navigator.onLine) {
                return chartData;
            } else {
                const cachedData = localStorage.getItem('dashboardChartData');
                return cachedData ? JSON.parse(cachedData) : chartData;
            }
        }

        const data = loadChartData();

        // Monthly Bookings Chart
        const bookingsCtx = document.getElementById('bookingsChart').getContext('2d');
        new Chart(bookingsCtx, {
            type: 'bar',
            data: {
                labels: data.monthlyBookings.labels,
                datasets: [{
                    label: 'Bookings',
                    data: data.monthlyBookings.data,
                    backgroundColor: 'rgba(54, 162, 235, 0.5)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Revenue Trends Chart
        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: data.monthlyRevenue.labels,
                datasets: [{
                    label: 'Revenue (₱)',
                    data: data.monthlyRevenue.data,
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 2,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Room Status Chart
        const roomStatusCtx = document.getElementById('roomStatusChart').getContext('2d');
        new Chart(roomStatusCtx, {
            type: 'pie',
            data: {
                labels: ['Available', 'Occupied', 'Maintenance'],
                datasets: [{
                    data: [data.roomStats.available, data.roomStats.occupied, data.roomStats.maintenance],
                    backgroundColor: [
                        'rgba(75, 192, 192, 0.8)',
                        'rgba(255, 99, 132, 0.8)',
                        'rgba(255, 205, 86, 0.8)'
                    ]
                }]
            },
            options: {
                responsive: true
            }
        });

        // Show offline/online status
        function updateOnlineStatus() {
            const statusElement = document.getElementById('online-status');
            if (navigator.onLine) {
                statusElement.textContent = 'Online';
                statusElement.className = 'text-green-600';
            } else {
                statusElement.textContent = 'Offline - Using cached data';
                statusElement.className = 'text-orange-600';
            }
        }

        window.addEventListener('online', updateOnlineStatus);
        window.addEventListener('offline', updateOnlineStatus);
        updateOnlineStatus();
    </script>

    <script>
        // Register service worker for offline functionality
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js')
                    .then(registration => {
                        console.log('Service Worker registered successfully:', registration);
                    })
                    .catch(error => {
                        console.log('Service Worker registration failed:', error);
                    });
            });
        }
    </script>

    <?php if (isset($_GET['logout'])) logout(); ?>
</body>
</html>

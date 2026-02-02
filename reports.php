<?php
require_once 'includes/config.php';
require_once 'includes/Database.php';
requireLogin();

$db = new Database();

// Get analytics data
$analytics = [];

// Total guests this year
$analytics['total_guests_year'] = $db->fetchOne("SELECT COUNT(*) as count FROM guests WHERE YEAR(created_at) = YEAR(CURDATE())")['count'];

// Total bookings this year
$analytics['total_bookings_year'] = $db->fetchOne("SELECT COUNT(*) as count FROM bookings WHERE YEAR(created_at) = YEAR(CURDATE())")['count'];

// Total revenue this year
$analytics['total_revenue_year'] = $db->fetchOne("SELECT COALESCE(SUM(amount), 0) as total FROM payments WHERE YEAR(payment_date) = YEAR(CURDATE())")['total'];

// Monthly bookings data for chart
$monthlyBookings = $db->fetchAll("
    SELECT
        DATE_FORMAT(created_at, '%M %Y') as month,
        COUNT(*) as bookings
    FROM bookings
    WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
    GROUP BY YEAR(created_at), MONTH(created_at), DATE_FORMAT(created_at, '%M %Y')
    ORDER BY created_at
");

// Monthly revenue data for chart
$monthlyRevenue = $db->fetchAll("
    SELECT
        DATE_FORMAT(payment_date, '%M %Y') as month,
        SUM(amount) as revenue
    FROM payments
    WHERE payment_date >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
    GROUP BY YEAR(payment_date), MONTH(payment_date), DATE_FORMAT(payment_date, '%M %Y')
    ORDER BY payment_date
");

// Room status distribution
$roomStatus = $db->fetchAll("
    SELECT status, COUNT(*) as count
    FROM rooms
    GROUP BY status
");

// Recent bookings
$recentBookings = $db->fetchAll("
    SELECT
        b.id,
        g.first_name,
        g.last_name,
        r.room_number,
        r.type,
        b.check_in_date,
        b.check_out_date,
        b.status,
        b.total_amount
    FROM bookings b
    JOIN guests g ON b.guest_id = g.id
    JOIN rooms r ON b.room_id = r.id
    ORDER BY b.created_at DESC
    LIMIT 10
");

// Top revenue months
$topRevenueMonths = $db->fetchAll("
    SELECT
        DATE_FORMAT(payment_date, '%M %Y') as month,
        SUM(amount) as revenue
    FROM payments
    GROUP BY YEAR(payment_date), MONTH(payment_date), DATE_FORMAT(payment_date, '%M %Y')
    ORDER BY revenue DESC
    LIMIT 6
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports & Analytics - Resort Management</title>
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
            <a href="dashboard.php" class="flex items-center py-3 px-4 hover:bg-white/10 rounded-lg transition">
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
            <a href="reports.php" class="flex items-center py-3 px-4 bg-white/20 rounded-lg">
                <i class="fas fa-chart-bar mr-3"></i>Reports
            </a>
            <a href="?logout=1" class="flex items-center py-3 px-4 hover:bg-white/10 rounded-lg transition mt-8">
                <i class="fas fa-sign-out-alt mr-3"></i>Logout
            </a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="ml-64 p-8">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-800 mb-2">Reports & Analytics</h2>
                <p class="text-gray-600">Comprehensive insights into resort operations and performance</p>
            </div>
            <div class="flex space-x-3">
                <button onclick="exportReport()" class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition">
                    <i class="fas fa-download mr-2"></i>Export PDF
                </button>
                <button onclick="printReport()" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                    <i class="fas fa-print mr-2"></i>Print Report
                </button>
            </div>
        </div>

        <!-- Key Metrics -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="glass-card rounded-xl p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Total Guests (This Year)</p>
                        <p class="text-3xl font-bold text-gray-800"><?php echo number_format($analytics['total_guests_year']); ?></p>
                    </div>
                    <i class="fas fa-users text-3xl text-blue-500"></i>
                </div>
            </div>

            <div class="glass-card rounded-xl p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Total Bookings (This Year)</p>
                        <p class="text-3xl font-bold text-gray-800"><?php echo number_format($analytics['total_bookings_year']); ?></p>
                    </div>
                    <i class="fas fa-calendar-check text-3xl text-green-500"></i>
                </div>
            </div>

            <div class="glass-card rounded-xl p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Total Revenue (This Year)</p>
                        <p class="text-3xl font-bold text-gray-800">₱<?php echo number_format($analytics['total_revenue_year'], 2); ?></p>
                    </div>
                    <i class="fas fa-dollar-sign text-3xl text-yellow-500"></i>
                </div>
            </div>

            <div class="glass-card rounded-xl p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Average Booking Value</p>
                        <p class="text-3xl font-bold text-gray-800">₱<?php
                            $avgBooking = $analytics['total_bookings_year'] > 0 ? $analytics['total_revenue_year'] / $analytics['total_bookings_year'] : 0;
                            echo number_format($avgBooking, 2);
                        ?></p>
                    </div>
                    <i class="fas fa-chart-line text-3xl text-purple-500"></i>
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <!-- Monthly Bookings Chart -->
            <div class="glass-card rounded-xl p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4">Monthly Bookings</h3>
                <canvas id="bookingsChart" width="300" height="200"></canvas>
            </div>

            <!-- Monthly Revenue Chart -->
            <div class="glass-card rounded-xl p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4">Monthly Revenue</h3>
                <canvas id="revenueChart" width="300" height="200"></canvas>
            </div>
        </div>

        <!-- Room Status Pie Chart -->
        <div class="glass-card rounded-xl p-6 mb-8">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Room Status Distribution</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="flex justify-center">
                    <canvas id="roomStatusChart" width="250" height="250"></canvas>
                </div>
                <div class="space-y-4 flex flex-col justify-center">
                    <?php foreach ($roomStatus as $status): ?>
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg border-l-4 <?php
                            echo $status['status'] === 'Available' ? 'border-l-green-500' :
                                 ($status['status'] === 'Occupied' ? 'border-l-red-500' : 'border-l-yellow-500');
                        ?>">
                            <div class="flex items-center">
                                <div class="w-4 h-4 rounded-full mr-3 <?php
                                    echo $status['status'] === 'Available' ? 'bg-green-500' :
                                         ($status['status'] === 'Occupied' ? 'bg-red-500' : 'bg-yellow-500');
                                ?>"></div>
                                <span class="text-gray-700 font-medium"><?php echo $status['status']; ?></span>
                            </div>
                            <span class="font-bold text-gray-800 text-lg"><?php echo $status['count']; ?> rooms</span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Recent Bookings Table -->
        <div class="glass-card rounded-xl overflow-hidden mb-8">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-xl font-bold text-gray-800">Recent Bookings</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Guest</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Room</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Check-in</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Check-out</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php foreach ($recentBookings as $booking): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-medium text-gray-900"><?php echo $booking['first_name'] . ' ' . $booking['last_name']; ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-gray-900"><?php echo $booking['room_number']; ?> (<?php echo $booking['type']; ?>)</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-500">
                                    <?php echo date('M d, Y', strtotime($booking['check_in_date'])); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-500">
                                    <?php echo date('M d, Y', strtotime($booking['check_out_date'])); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs rounded-full <?php
                                        echo $booking['status'] === 'Confirmed' ? 'bg-green-100 text-green-800' :
                                             ($booking['status'] === 'Pending' ? 'bg-yellow-100 text-yellow-800' :
                                              ($booking['status'] === 'Checked-in' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800'));
                                    ?>">
                                        <?php echo $booking['status']; ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-900">
                                    ₱<?php echo number_format($booking['total_amount'], 2); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Top Revenue Months -->
        <div class="glass-card rounded-xl p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Top Revenue Months</h3>
            <div class="space-y-4">
                <?php foreach ($topRevenueMonths as $index => $month): ?>
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-full bg-yellow-500 text-white flex items-center justify-center font-bold mr-4">
                                <?php echo $index + 1; ?>
                            </div>
                            <span class="font-medium text-gray-800"><?php echo $month['month']; ?></span>
                        </div>
                        <span class="font-bold text-gray-800">₱<?php echo number_format($month['revenue'], 2); ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <script>
        // Monthly Bookings Chart
        const bookingsCtx = document.getElementById('bookingsChart').getContext('2d');
        const bookingsChart = new Chart(bookingsCtx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode(array_column($monthlyBookings, 'month')); ?>,
                datasets: [{
                    label: 'Bookings',
                    data: <?php echo json_encode(array_column($monthlyBookings, 'bookings')); ?>,
                    backgroundColor: 'rgba(59, 130, 246, 0.8)',
                    borderColor: 'rgba(59, 130, 246, 1)',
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

        // Monthly Revenue Chart
        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        const revenueChart = new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode(array_column($monthlyRevenue, 'month')); ?>,
                datasets: [{
                    label: 'Revenue (₱)',
                    data: <?php echo json_encode(array_column($monthlyRevenue, 'revenue')); ?>,
                    backgroundColor: 'rgba(16, 185, 129, 0.2)',
                    borderColor: 'rgba(16, 185, 129, 1)',
                    borderWidth: 2,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '₱' + value.toLocaleString();
                            }
                        }
                    }
                }
            }
        });

        // Room Status Pie Chart
        const roomStatusCtx = document.getElementById('roomStatusChart').getContext('2d');
        const roomStatusChart = new Chart(roomStatusCtx, {
            type: 'pie',
            data: {
                labels: <?php echo json_encode(array_column($roomStatus, 'status')); ?>,
                datasets: [{
                    data: <?php echo json_encode(array_column($roomStatus, 'count')); ?>,
                    backgroundColor: [
                        'rgba(16, 185, 129, 0.8)', // Available - Green
                        'rgba(239, 68, 68, 0.8)',  // Occupied - Red
                        'rgba(245, 158, 11, 0.8)'  // Maintenance - Yellow
                    ],
                    borderColor: [
                        'rgba(16, 185, 129, 1)',
                        'rgba(239, 68, 68, 1)',
                        'rgba(245, 158, 11, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        function exportReport() {
            // Simple CSV export for now
            const data = [
                ['Metric', 'Value'],
                ['Total Guests (This Year)', '<?php echo $analytics['total_guests_year']; ?>'],
                ['Total Bookings (This Year)', '<?php echo $analytics['total_bookings_year']; ?>'],
                ['Total Revenue (This Year)', '₱<?php echo number_format($analytics['total_revenue_year'], 2); ?>']
            ];

            const csvContent = "data:text/csv;charset=utf-8,"
                + data.map(row => row.join(",")).join("\n");

            const encodedUri = encodeURI(csvContent);
            const link = document.createElement("a");
            link.setAttribute("href", encodedUri);
            link.setAttribute("download", "resort_report_<?php echo date('Y-m-d'); ?>.csv");
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }

        function printReport() {
            window.print();
        }
    </script>

    <style>
        @media print {
            .sidebar, .no-print {
                display: none !important;
            }
            .glass-card {
                background: white !important;
                box-shadow: none !important;
                border: 1px solid #e5e7eb !important;
            }
            body {
                background: white !important;
            }
        }
    </style>

    <?php if (isset($_GET['logout'])) logout(); ?>
</body>
</html>

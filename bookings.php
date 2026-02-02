<?php
require_once 'includes/config.php';
requireLogin();

require_once 'includes/Booking.php';
require_once 'includes/Room.php';
require_once 'includes/Database.php';

$bookingModel = new Booking();
$roomModel = new Room();
$db = new Database();

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_booking'])) {
        $checkIn = $_POST['check_in_date'];
        $checkOut = $_POST['check_out_date'];
        $roomId = (int)$_POST['room_id'];

        // Check room availability
        $availableRooms = $roomModel->getAvailableRooms($checkIn, $checkOut);
        $roomAvailable = false;
        foreach ($availableRooms as $room) {
            if ($room['id'] == $roomId) {
                $roomAvailable = true;
                break;
            }
        }

        if (!$roomAvailable) {
            $message = 'Selected room is not available for the chosen dates.';
            $messageType = 'error';
        } else {
            $data = [
                'guest_id' => (int)$_POST['guest_id'],
                'room_id' => $roomId,
                'check_in_date' => $checkIn,
                'check_out_date' => $checkOut,
                'status' => sanitize($_POST['status'])
            ];

            $id = $bookingModel->createBooking($data);
            if ($id) {
                $message = 'Booking created successfully!';
                $messageType = 'success';
            } else {
                $message = 'Failed to create booking.';
                $messageType = 'error';
            }
        }
    } elseif (isset($_POST['edit_booking'])) {
        $id = (int)$_POST['booking_id'];
        $data = [
            'guest_id' => (int)$_POST['guest_id'],
            'room_id' => (int)$_POST['room_id'],
            'check_in_date' => $_POST['check_in_date'],
            'check_out_date' => $_POST['check_out_date'],
            'status' => sanitize($_POST['status'])
        ];

        if ($bookingModel->updateBooking($id, $data)) {
            $message = 'Booking updated successfully!';
            $messageType = 'success';
        } else {
            $message = 'Failed to update booking.';
            $messageType = 'error';
        }
    } elseif (isset($_POST['update_status'])) {
        $id = (int)$_POST['booking_id'];
        $status = sanitize($_POST['status']);

        if ($bookingModel->updateBookingStatus($id, $status)) {
            $message = 'Booking status updated successfully!';
            $messageType = 'success';
        } else {
            $message = 'Failed to update booking status.';
            $messageType = 'error';
        }
    } elseif (isset($_POST['delete_booking'])) {
        $id = (int)$_POST['booking_id'];
        if ($bookingModel->deleteBooking($id)) {
            $message = 'Booking deleted successfully!';
            $messageType = 'success';
        } else {
            $message = 'Failed to delete booking.';
            $messageType = 'error';
        }
    }
}

// Get all bookings
$bookings = $bookingModel->getAllBookings();

// Get guests and rooms for dropdowns
$guests = $db->fetchAll("SELECT id, first_name, last_name FROM guests ORDER BY first_name");
$rooms = $db->fetchAll("SELECT id, room_number, type FROM rooms ORDER BY room_number");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Management - Resort Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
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
            <a href="bookings.php" class="flex items-center py-3 px-4 bg-white/20 rounded-lg">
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
        <div class="flex justify-between items-center mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-800 mb-2">Booking Management</h2>
                <p class="text-gray-600">Manage resort bookings and reservations</p>
            </div>
            <button onclick="openAddModal()" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-plus mr-2"></i>New Booking
            </button>
        </div>

        <!-- Message -->
        <?php if ($message): ?>
            <div class="mb-6 p-4 rounded-lg <?php echo $messageType === 'success' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <!-- Bookings Table -->
        <div class="glass-card rounded-xl overflow-hidden">
            <div class="p-6 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <h3 class="text-xl font-bold text-gray-800">All Bookings</h3>
                    <div class="flex space-x-2">
                        <select id="statusFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <option value="">All Status</option>
                            <option value="Pending">Pending</option>
                            <option value="Confirmed">Confirmed</option>
                            <option value="Checked-in">Checked-in</option>
                            <option value="Checked-out">Checked-out</option>
                        </select>
                        <input type="text" id="searchInput" placeholder="Search bookings..." class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full" id="bookingsTable">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Guest</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Room</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Check-in</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Check-out</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php foreach ($bookings as $booking): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-medium text-gray-900"><?php echo $booking['first_name'] . ' ' . $booking['last_name']; ?></div>
                                    <div class="text-gray-500"><?php echo $booking['email']; ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-medium text-gray-900"><?php echo $booking['room_number']; ?></div>
                                    <div class="text-gray-500"><?php echo $booking['type']; ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-900">
                                    <?php echo formatDate($booking['check_in_date']); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-900">
                                    <?php echo formatDate($booking['check_out_date']); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <select onchange="updateStatus(<?php echo $booking['id']; ?>, this.value)" class="px-2 py-1 text-xs rounded-full border-0 <?php
                                        echo $booking['status'] === 'Confirmed' ? 'bg-green-100 text-green-800' :
                                             ($booking['status'] === 'Pending' ? 'bg-yellow-100 text-yellow-800' :
                                             ($booking['status'] === 'Checked-in' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800'));
                                    ?>">
                                        <option value="Pending" <?php echo $booking['status'] === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="Confirmed" <?php echo $booking['status'] === 'Confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                        <option value="Checked-in" <?php echo $booking['status'] === 'Checked-in' ? 'selected' : ''; ?>>Checked-in</option>
                                        <option value="Checked-out" <?php echo $booking['status'] === 'Checked-out' ? 'selected' : ''; ?>>Checked-out</option>
                                    </select>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-900">
                                    <?php echo formatCurrency($booking['total_amount']); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <button onclick="openEditModal(<?php echo $booking['id']; ?>)" class="text-blue-600 hover:text-blue-900 mr-3">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    <button onclick="deleteBooking(<?php echo $booking['id']; ?>)" class="text-red-600 hover:text-red-900">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add Booking Modal -->
    <div id="addModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="glass-card rounded-xl p-6 w-full max-w-lg">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold text-gray-800">Create New Booking</h3>
                    <button onclick="closeAddModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <form method="POST" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Guest</label>
                        <select name="guest_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <option value="">Select Guest</option>
                            <?php foreach ($guests as $guest): ?>
                                <option value="<?php echo $guest['id']; ?>"><?php echo $guest['first_name'] . ' ' . $guest['last_name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Room</label>
                        <select name="room_id" id="roomSelect" required onchange="checkAvailability()" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <option value="">Select Room</option>
                            <?php foreach ($rooms as $room): ?>
                                <option value="<?php echo $room['id']; ?>"><?php echo $room['room_number'] . ' - ' . $room['type']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Check-in Date</label>
                            <input type="date" name="check_in_date" id="checkInDate" required onchange="checkAvailability()" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Check-out Date</label>
                            <input type="date" name="check_out_date" id="checkOutDate" required onchange="checkAvailability()" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select name="status" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <option value="Pending">Pending</option>
                            <option value="Confirmed">Confirmed</option>
                        </select>
                    </div>

                    <div id="availabilityMessage" class="text-sm text-red-600 hidden">
                        Room is not available for selected dates.
                    </div>

                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="closeAddModal()" class="px-4 py-2 text-gray-600 border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</button>
                        <button type="submit" name="add_booking" id="submitBtn" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Create Booking</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Booking Modal -->
    <div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="glass-card rounded-xl p-6 w-full max-w-lg">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold text-gray-800">Edit Booking</h3>
                    <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <form method="POST" id="editForm" class="space-y-4">
                    <input type="hidden" name="booking_id" id="edit_booking_id">

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Guest</label>
                        <select name="guest_id" id="edit_guest_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <?php foreach ($guests as $guest): ?>
                                <option value="<?php echo $guest['id']; ?>"><?php echo $guest['first_name'] . ' ' . $guest['last_name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Room</label>
                        <select name="room_id" id="edit_room_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <?php foreach ($rooms as $room): ?>
                                <option value="<?php echo $room['id']; ?>"><?php echo $room['room_number'] . ' - ' . $room['type']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Check-in Date</label>
                            <input type="date" name="check_in_date" id="edit_check_in" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Check-out Date</label>
                            <input type="date" name="check_out_date" id="edit_check_out" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select name="status" id="edit_status" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <option value="Pending">Pending</option>
                            <option value="Confirmed">Confirmed</option>
                            <option value="Checked-in">Checked-in</option>
                            <option value="Checked-out">Checked-out</option>
                        </select>
                    </div>

                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="closeEditModal()" class="px-4 py-2 text-gray-600 border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</button>
                        <button type="submit" name="edit_booking" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Update Booking</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openAddModal() {
            document.getElementById('addModal').classList.remove('hidden');
            // Set minimum dates
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('checkInDate').min = today;
            document.getElementById('checkOutDate').min = today;
        }

        function closeAddModal() {
            document.getElementById('addModal').classList.add('hidden');
            document.getElementById('availabilityMessage').classList.add('hidden');
        }

        function openEditModal(bookingId) {
            // Fetch booking data and populate form
            fetch(`api/get_booking.php?id=${bookingId}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('edit_booking_id').value = data.id;
                    document.getElementById('edit_guest_id').value = data.guest_id;
                    document.getElementById('edit_room_id').value = data.room_id;
                    document.getElementById('edit_check_in').value = data.check_in_date;
                    document.getElementById('edit_check_out').value = data.check_out_date;
                    document.getElementById('edit_status').value = data.status;
                    document.getElementById('editModal').classList.remove('hidden');
                });
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
        }

        function updateStatus(bookingId, status) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.innerHTML = `
                <input type="hidden" name="booking_id" value="${bookingId}">
                <input type="hidden" name="status" value="${status}">
                <input type="hidden" name="update_status" value="1">
            `;
            document.body.appendChild(form);
            form.submit();
        }

        function deleteBooking(bookingId) {
            if (confirm('Are you sure you want to delete this booking?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="booking_id" value="${bookingId}">
                    <input type="hidden" name="delete_booking" value="1">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }

        function checkAvailability() {
            const roomId = document.getElementById('roomSelect').value;
            const checkIn = document.getElementById('checkInDate').value;
            const checkOut = document.getElementById('checkOutDate').value;
            const submitBtn = document.getElementById('submitBtn');
            const message = document.getElementById('availabilityMessage');

            if (roomId && checkIn && checkOut) {
                fetch(`api/check_availability.php?room_id=${roomId}&check_in=${checkIn}&check_out=${checkOut}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.available) {
                            message.classList.add('hidden');
                            submitBtn.disabled = false;
                        } else {
                            message.classList.remove('hidden');
                            submitBtn.disabled = true;
                        }
                    });
            }
        }

        // Search and filter functionality
        document.getElementById('searchInput').addEventListener('input', filterBookings);
        document.getElementById('statusFilter').addEventListener('change', filterBookings);

        function filterBookings() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const statusFilter = document.getElementById('statusFilter').value;
            const rows = document.querySelectorAll('#bookingsTable tbody tr');

            rows.forEach(row => {
                const guest = row.cells[0].textContent.toLowerCase();
                const room = row.cells[1].textContent.toLowerCase();
                const status = row.cells[4].querySelector('select').value;

                const matchesSearch = guest.includes(searchTerm) || room.includes(searchTerm);
                const matchesStatus = !statusFilter || status === statusFilter;

                if (matchesSearch && matchesStatus) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }
    </script>

    <?php if (isset($_GET['logout'])) logout(); ?>
</body>
</html>

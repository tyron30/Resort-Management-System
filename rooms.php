<?php
require_once 'includes/config.php';
requireLogin();

require_once 'includes/Room.php';

$roomModel = new Room();
$message = '';
$messageType = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_room'])) {
        $data = [
            'room_number' => sanitize($_POST['room_number']),
            'type' => sanitize($_POST['type']),
            'status' => sanitize($_POST['status']),
            'price_per_night' => (float)$_POST['price_per_night'],
            'description' => sanitize($_POST['description'])
        ];

        if ($roomModel->addRoom($data)) {
            $message = 'Room added successfully!';
            $messageType = 'success';
        } else {
            $message = 'Failed to add room.';
            $messageType = 'error';
        }
    } elseif (isset($_POST['edit_room'])) {
        $id = (int)$_POST['room_id'];
        $data = [
            'room_number' => sanitize($_POST['room_number']),
            'type' => sanitize($_POST['type']),
            'status' => sanitize($_POST['status']),
            'price_per_night' => (float)$_POST['price_per_night'],
            'description' => sanitize($_POST['description'])
        ];

        if ($roomModel->updateRoom($id, $data)) {
            $message = 'Room updated successfully!';
            $messageType = 'success';
        } else {
            $message = 'Failed to update room.';
            $messageType = 'error';
        }
    } elseif (isset($_POST['delete_room'])) {
        $id = (int)$_POST['room_id'];
        if ($roomModel->deleteRoom($id)) {
            $message = 'Room deleted successfully!';
            $messageType = 'success';
        } else {
            $message = 'Failed to delete room.';
            $messageType = 'error';
        }
    }
}

// Get all rooms
$rooms = $roomModel->getAllRooms();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Management - Resort Management</title>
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
            <a href="rooms.php" class="flex items-center py-3 px-4 bg-white/20 rounded-lg">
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
        <div class="flex justify-between items-center mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-800 mb-2">Room Management</h2>
                <p class="text-gray-600">Manage resort rooms and their details</p>
            </div>
            <button onclick="openAddModal()" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-plus mr-2"></i>Add Room
            </button>
        </div>

        <!-- Message -->
        <?php if ($message): ?>
            <div class="mb-6 p-4 rounded-lg <?php echo $messageType === 'success' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <!-- Rooms Table -->
        <div class="glass-card rounded-xl overflow-hidden">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-xl font-bold text-gray-800">All Rooms</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Room</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price/Night</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php foreach ($rooms as $room): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-medium text-gray-900"><?php echo $room['room_number']; ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">
                                        <?php echo $room['type']; ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs rounded-full <?php
                                        echo $room['status'] === 'Available' ? 'bg-green-100 text-green-800' :
                                             ($room['status'] === 'Occupied' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800');
                                    ?>">
                                        <?php echo $room['status']; ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-900">
                                    <?php echo formatCurrency($room['price_per_night']); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <button onclick="openEditModal(<?php echo $room['id']; ?>)" class="text-blue-600 hover:text-blue-900 mr-3">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    <button onclick="deleteRoom(<?php echo $room['id']; ?>)" class="text-red-600 hover:text-red-900">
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

    <!-- Add Room Modal -->
    <div id="addModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="glass-card rounded-xl p-6 w-full max-w-md">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold text-gray-800">Add New Room</h3>
                    <button onclick="closeAddModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <form method="POST" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Room Number</label>
                        <input type="text" name="room_number" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Type</label>
                        <select name="type" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <option value="Standard">Standard</option>
                            <option value="Deluxe">Deluxe</option>
                            <option value="Family">Family</option>
                            <option value="Suite">Suite</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select name="status" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <option value="Available">Available</option>
                            <option value="Occupied">Occupied</option>
                            <option value="Maintenance">Maintenance</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Price per Night</label>
                        <input type="number" name="price_per_night" step="0.01" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <textarea name="description" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>

                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="closeAddModal()" class="px-4 py-2 text-gray-600 border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</button>
                        <button type="submit" name="add_room" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Add Room</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Room Modal -->
    <div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="glass-card rounded-xl p-6 w-full max-w-md">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold text-gray-800">Edit Room</h3>
                    <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <form method="POST" id="editForm" class="space-y-4">
                    <input type="hidden" name="room_id" id="edit_room_id">

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Room Number</label>
                        <input type="text" name="room_number" id="edit_room_number" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Type</label>
                        <select name="type" id="edit_type" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <option value="Standard">Standard</option>
                            <option value="Deluxe">Deluxe</option>
                            <option value="Family">Family</option>
                            <option value="Suite">Suite</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select name="status" id="edit_status" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <option value="Available">Available</option>
                            <option value="Occupied">Occupied</option>
                            <option value="Maintenance">Maintenance</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Price per Night</label>
                        <input type="number" name="price_per_night" id="edit_price" step="0.01" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <textarea name="description" id="edit_description" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>

                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="closeEditModal()" class="px-4 py-2 text-gray-600 border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</button>
                        <button type="submit" name="edit_room" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Update Room</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openAddModal() {
            document.getElementById('addModal').classList.remove('hidden');
        }

        function closeAddModal() {
            document.getElementById('addModal').classList.add('hidden');
        }

        function openEditModal(roomId) {
            // Fetch room data and populate form
            fetch(`api/get_room.php?id=${roomId}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('edit_room_id').value = data.id;
                    document.getElementById('edit_room_number').value = data.room_number;
                    document.getElementById('edit_type').value = data.type;
                    document.getElementById('edit_status').value = data.status;
                    document.getElementById('edit_price').value = data.price_per_night;
                    document.getElementById('edit_description').value = data.description;
                    document.getElementById('editModal').classList.remove('hidden');
                });
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
        }

        function deleteRoom(roomId) {
            if (confirm('Are you sure you want to delete this room?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="room_id" value="${roomId}">
                    <input type="hidden" name="delete_room" value="1">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>

    <?php if (isset($_GET['logout'])) logout(); ?>
</body>
</html>

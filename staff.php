<?php
require_once 'includes/config.php';
require_once 'includes/Database.php';
requireLogin();

require_once 'includes/Staff.php';

$staffModel = new Staff();
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_staff'])) {
        $data = [
            'first_name' => sanitize($_POST['first_name']),
            'last_name' => sanitize($_POST['last_name']),
            'email' => sanitize($_POST['email']),
            'phone' => sanitize($_POST['phone']),
            'role' => sanitize($_POST['role']),
            'shift_schedule' => sanitize($_POST['shift_schedule'])
        ];

        // Check if email already exists
        $db = new Database();
        $existing = $db->fetchOne("SELECT id FROM staff WHERE email = ?", [$data['email']]);
        if ($existing) {
            $message = 'Email already exists!';
            $messageType = 'error';
        } else {
            $id = $staffModel->addStaff($data);
            if ($id) {
                $message = 'Staff member added successfully!';
                $messageType = 'success';
            } else {
                $message = 'Failed to add staff member.';
                $messageType = 'error';
            }
        }
    } elseif (isset($_POST['edit_staff'])) {
        $id = (int)$_POST['staff_id'];
        $data = [
            'first_name' => sanitize($_POST['first_name']),
            'last_name' => sanitize($_POST['last_name']),
            'email' => sanitize($_POST['email']),
            'phone' => sanitize($_POST['phone']),
            'role' => sanitize($_POST['role']),
            'shift_schedule' => sanitize($_POST['shift_schedule'])
        ];

        // Check if email exists for another staff member
        $db = new Database();
        $existing = $db->fetchOne("SELECT id FROM staff WHERE email = ? AND id != ?", [$data['email'], $id]);
        if ($existing) {
            $message = 'Email already exists!';
            $messageType = 'error';
        } else {
            $updated = $staffModel->updateStaff($id, $data);
            if ($updated) {
                $message = 'Staff member updated successfully!';
                $messageType = 'success';
            } else {
                $message = 'Failed to update staff member.';
                $messageType = 'error';
            }
        }
    } elseif (isset($_POST['delete_staff'])) {
        $id = (int)$_POST['staff_id'];
        if ($staffModel->deleteStaff($id)) {
            $message = 'Staff member deleted successfully!';
            $messageType = 'success';
        } else {
            $message = 'Failed to delete staff member.';
            $messageType = 'error';
        }
    }
}

// Get all staff
$staff = $staffModel->getAllStaff();
$staffStats = $staffModel->getStaffStats();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Management - Resort Management</title>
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
            <a href="bookings.php" class="flex items-center py-3 px-4 hover:bg-white/10 rounded-lg transition">
                <i class="fas fa-calendar-check mr-3"></i>Bookings
            </a>
            <a href="payments.php" class="flex items-center py-3 px-4 hover:bg-white/10 rounded-lg transition">
                <i class="fas fa-credit-card mr-3"></i>Payments
            </a>
            <a href="staff.php" class="flex items-center py-3 px-4 bg-white/20 rounded-lg">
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
                <h2 class="text-3xl font-bold text-gray-800 mb-2">Staff Management</h2>
                <p class="text-gray-600">Manage resort staff members and their roles</p>
            </div>
            <button onclick="openAddModal()" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-plus mr-2"></i>Add Staff
            </button>
        </div>

        <!-- Staff Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="glass-card rounded-xl p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Total Staff</p>
                        <p class="text-3xl font-bold text-gray-800"><?php echo $staffStats['total']; ?></p>
                    </div>
                    <i class="fas fa-users text-3xl text-blue-500"></i>
                </div>
            </div>

            <div class="glass-card rounded-xl p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Receptionists</p>
                        <p class="text-3xl font-bold text-gray-800"><?php echo $staffStats['receptionists']; ?></p>
                    </div>
                    <i class="fas fa-concierge-bell text-3xl text-green-500"></i>
                </div>
            </div>

            <div class="glass-card rounded-xl p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Housekeeping</p>
                        <p class="text-3xl font-bold text-gray-800"><?php echo $staffStats['housekeeping']; ?></p>
                    </div>
                    <i class="fas fa-broom text-3xl text-purple-500"></i>
                </div>
            </div>

            <div class="glass-card rounded-xl p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Managers</p>
                        <p class="text-3xl font-bold text-gray-800"><?php echo $staffStats['managers']; ?></p>
                    </div>
                    <i class="fas fa-user-tie text-3xl text-yellow-500"></i>
                </div>
            </div>
        </div>

        <!-- Message -->
        <?php if ($message): ?>
            <div class="mb-6 p-4 rounded-lg <?php echo $messageType === 'success' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <!-- Staff Table -->
        <div class="glass-card rounded-xl overflow-hidden">
            <div class="p-6 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <h3 class="text-xl font-bold text-gray-800">All Staff Members</h3>
                    <div class="flex space-x-2">
                        <select id="roleFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <option value="">All Roles</option>
                            <option value="Receptionist">Receptionist</option>
                            <option value="Housekeeping">Housekeeping</option>
                            <option value="Manager">Manager</option>
                        </select>
                        <input type="text" id="searchInput" placeholder="Search staff..." class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full" id="staffTable">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Phone</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Shift Schedule</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Joined</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php foreach ($staff as $member): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-medium text-gray-900"><?php echo $member['first_name'] . ' ' . $member['last_name']; ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-gray-900"><?php echo $member['email']; ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-gray-900"><?php echo $member['phone'] ?: '-'; ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs rounded-full <?php
                                        echo $member['role'] === 'Manager' ? 'bg-yellow-100 text-yellow-800' :
                                             ($member['role'] === 'Receptionist' ? 'bg-green-100 text-green-800' :
                                              'bg-purple-100 text-purple-800');
                                    ?>">
                                        <?php echo $member['role']; ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-gray-900"><?php echo $member['shift_schedule']; ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-500">
                                    <?php echo date('M d, Y', strtotime($member['created_at'])); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <button onclick="openEditModal(<?php echo $member['id']; ?>)" class="text-blue-600 hover:text-blue-900 mr-3">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    <button onclick="deleteStaff(<?php echo $member['id']; ?>)" class="text-red-600 hover:text-red-900">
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

    <!-- Add Staff Modal -->
    <div id="addModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="glass-card rounded-xl p-6 w-full max-w-md">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold text-gray-800">Add New Staff Member</h3>
                    <button onclick="closeAddModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <form method="POST" class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">First Name</label>
                            <input type="text" name="first_name" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Last Name</label>
                            <input type="text" name="last_name" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <input type="email" name="email" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Phone</label>
                        <input type="tel" name="phone" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Role</label>
                        <select name="role" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <option value="Receptionist">Receptionist</option>
                            <option value="Housekeeping">Housekeeping</option>
                            <option value="Manager">Manager</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Shift Schedule</label>
                        <input type="text" name="shift_schedule" placeholder="e.g., Morning 8AM-4PM" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="closeAddModal()" class="px-4 py-2 text-gray-600 border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</button>
                        <button type="submit" name="add_staff" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Add Staff</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Staff Modal -->
    <div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="glass-card rounded-xl p-6 w-full max-w-md">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold text-gray-800">Edit Staff Member</h3>
                    <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <form method="POST" id="editForm" class="space-y-4">
                    <input type="hidden" name="staff_id" id="edit_staff_id">

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">First Name</label>
                            <input type="text" name="first_name" id="edit_first_name" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Last Name</label>
                            <input type="text" name="last_name" id="edit_last_name" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <input type="email" name="email" id="edit_email" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Phone</label>
                        <input type="tel" name="phone" id="edit_phone" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Role</label>
                        <select name="role" id="edit_role" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <option value="Receptionist">Receptionist</option>
                            <option value="Housekeeping">Housekeeping</option>
                            <option value="Manager">Manager</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Shift Schedule</label>
                        <input type="text" name="shift_schedule" id="edit_shift_schedule" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="closeEditModal()" class="px-4 py-2 text-gray-600 border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</button>
                        <button type="submit" name="edit_staff" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Update Staff</button>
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

        function openEditModal(staffId) {
            // Fetch staff data and populate form
            fetch(`api/get_staff.php?id=${staffId}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('edit_staff_id').value = data.id;
                    document.getElementById('edit_first_name').value = data.first_name;
                    document.getElementById('edit_last_name').value = data.last_name;
                    document.getElementById('edit_email').value = data.email;
                    document.getElementById('edit_phone').value = data.phone;
                    document.getElementById('edit_role').value = data.role;
                    document.getElementById('edit_shift_schedule').value = data.shift_schedule;
                    document.getElementById('editModal').classList.remove('hidden');
                });
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
        }

        function deleteStaff(staffId) {
            if (confirm('Are you sure you want to delete this staff member?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="staff_id" value="${staffId}">
                    <input type="hidden" name="delete_staff" value="1">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }

        // Search and filter functionality
        document.getElementById('searchInput').addEventListener('input', filterStaff);
        document.getElementById('roleFilter').addEventListener('change', filterStaff);

        function filterStaff() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const roleFilter = document.getElementById('roleFilter').value;
            const rows = document.querySelectorAll('#staffTable tbody tr');

            rows.forEach(row => {
                const name = row.cells[0].textContent.toLowerCase();
                const email = row.cells[1].textContent.toLowerCase();
                const role = row.cells[3].textContent.trim();

                const matchesSearch = name.includes(searchTerm) || email.includes(searchTerm);
                const matchesRole = !roleFilter || role === roleFilter;

                if (matchesSearch && matchesRole) {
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

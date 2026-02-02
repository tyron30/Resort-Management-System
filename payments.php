<?php
require_once 'includes/config.php';
requireLogin();

require_once 'includes/Payment.php';
require_once 'includes/Database.php';

$paymentModel = new Payment();
$db = new Database();

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_payment'])) {
        $data = [
            'booking_id' => (int)$_POST['booking_id'],
            'amount' => (float)$_POST['amount'],
            'payment_method' => sanitize($_POST['payment_method']),
            'payment_date' => $_POST['payment_date'],
            'invoice_number' => $paymentModel->generateInvoiceNumber()
        ];

        $id = $paymentModel->addPayment($data);
        if ($id) {
            $message = 'Payment recorded successfully!';
            $messageType = 'success';
        } else {
            $message = 'Failed to record payment.';
            $messageType = 'error';
        }
    } elseif (isset($_POST['edit_payment'])) {
        $id = (int)$_POST['payment_id'];
        $data = [
            'booking_id' => (int)$_POST['booking_id'],
            'amount' => (float)$_POST['amount'],
            'payment_method' => sanitize($_POST['payment_method']),
            'payment_date' => $_POST['payment_date'],
            'invoice_number' => sanitize($_POST['invoice_number'])
        ];

        if ($paymentModel->updatePayment($id, $data)) {
            $message = 'Payment updated successfully!';
            $messageType = 'success';
        } else {
            $message = 'Failed to update payment.';
            $messageType = 'error';
        }
    } elseif (isset($_POST['delete_payment'])) {
        $id = (int)$_POST['payment_id'];
        if ($paymentModel->deletePayment($id)) {
            $message = 'Payment deleted successfully!';
            $messageType = 'success';
        } else {
            $message = 'Failed to delete payment.';
            $messageType = 'error';
        }
    }
}

// Get all payments
$payments = $paymentModel->getAllPayments();

// Get bookings for dropdown
$bookings = $db->fetchAll("SELECT b.id, g.first_name, g.last_name, r.room_number FROM bookings b JOIN guests g ON b.guest_id = g.id JOIN rooms r ON b.room_id = r.id ORDER BY b.id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Management - Resort Management</title>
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
            <a href="payments.php" class="flex items-center py-3 px-4 bg-white/20 rounded-lg">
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
                <h2 class="text-3xl font-bold text-gray-800 mb-2">Payment Management</h2>
                <p class="text-gray-600">Manage resort payments and transactions</p>
            </div>
            <button onclick="openAddModal()" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-plus mr-2"></i>Record Payment
            </button>
        </div>

        <!-- Message -->
        <?php if ($message): ?>
            <div class="mb-6 p-4 rounded-lg <?php echo $messageType === 'success' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <!-- Payments Table -->
        <div class="glass-card rounded-xl overflow-hidden">
            <div class="p-6 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <h3 class="text-xl font-bold text-gray-800">All Payments</h3>
                    <div class="flex space-x-2">
                        <input type="text" id="searchInput" placeholder="Search payments..." class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full" id="paymentsTable">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Invoice</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Guest</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Method</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php foreach ($payments as $payment): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-medium text-gray-900"><?php echo $payment['invoice_number']; ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-medium text-gray-900"><?php echo $payment['first_name'] . ' ' . $payment['last_name']; ?></div>
                                    <div class="text-gray-500">Room <?php echo $payment['room_number']; ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-900">
                                    <?php echo formatCurrency($payment['amount']); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">
                                        <?php echo $payment['payment_method']; ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-500">
                                    <?php echo formatDate($payment['payment_date']); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <button onclick="printReceipt(<?php echo $payment['id']; ?>)" class="text-blue-600 hover:text-blue-900 mr-3">
                                        <i class="fas fa-print"></i> Print
                                    </button>
                                    <button onclick="openEditModal(<?php echo $payment['id']; ?>)" class="text-green-600 hover:text-green-900 mr-3">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    <button onclick="deletePayment(<?php echo $payment['id']; ?>)" class="text-red-600 hover:text-red-900">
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

    <!-- Add Payment Modal -->
    <div id="addModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="glass-card rounded-xl p-6 w-full max-w-md">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold text-gray-800">Record New Payment</h3>
                    <button onclick="closeAddModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <form method="POST" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Booking</label>
                        <select name="booking_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <option value="">Select Booking</option>
                            <?php foreach ($bookings as $booking): ?>
                                <option value="<?php echo $booking['id']; ?>">
                                    #<?php echo $booking['id']; ?> - <?php echo $booking['first_name'] . ' ' . $booking['last_name']; ?> (Room <?php echo $booking['room_number']; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Amount</label>
                        <input type="number" name="amount" step="0.01" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Payment Method</label>
                        <select name="payment_method" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <option value="Cash">Cash</option>
                            <option value="GCash">GCash</option>
                            <option value="Card">Card</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Payment Date</label>
                        <input type="date" name="payment_date" value="<?php echo date('Y-m-d'); ?>" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="closeAddModal()" class="px-4 py-2 text-gray-600 border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</button>
                        <button type="submit" name="add_payment" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Record Payment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Payment Modal -->
    <div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="glass-card rounded-xl p-6 w-full max-w-md">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold text-gray-800">Edit Payment</h3>
                    <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <form method="POST" id="editForm" class="space-y-4">
                    <input type="hidden" name="payment_id" id="edit_payment_id">

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Booking</label>
                        <select name="booking_id" id="edit_booking_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <?php foreach ($bookings as $booking): ?>
                                <option value="<?php echo $booking['id']; ?>">
                                    #<?php echo $booking['id']; ?> - <?php echo $booking['first_name'] . ' ' . $booking['last_name']; ?> (Room <?php echo $booking['room_number']; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Amount</label>
                        <input type="number" name="amount" id="edit_amount" step="0.01" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Payment Method</label>
                        <select name="payment_method" id="edit_payment_method" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <option value="Cash">Cash</option>
                            <option value="GCash">GCash</option>
                            <option value="Card">Card</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Payment Date</label>
                        <input type="date" name="payment_date" id="edit_payment_date" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Invoice Number</label>
                        <input type="text" name="invoice_number" id="edit_invoice_number" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="closeEditModal()" class="px-4 py-2 text-gray-600 border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</button>
                        <button type="submit" name="edit_payment" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Update Payment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Receipt Modal -->
    <div id="receiptModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-xl p-8 w-full max-w-md" id="receiptContent">
                <!-- Receipt content will be populated by JavaScript -->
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

        function openEditModal(paymentId) {
            // Fetch payment data and populate form
            fetch(`api/get_payment.php?id=${paymentId}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('edit_payment_id').value = data.id;
                    document.getElementById('edit_booking_id').value = data.booking_id;
                    document.getElementById('edit_amount').value = data.amount;
                    document.getElementById('edit_payment_method').value = data.payment_method;
                    document.getElementById('edit_payment_date').value = data.payment_date;
                    document.getElementById('edit_invoice_number').value = data.invoice_number;
                    document.getElementById('editModal').classList.remove('hidden');
                });
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
        }

        function deletePayment(paymentId) {
            if (confirm('Are you sure you want to delete this payment?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="payment_id" value="${paymentId}">
                    <input type="hidden" name="delete_payment" value="1">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }

        function printReceipt(paymentId) {
            // Fetch payment data and generate receipt
            fetch(`api/get_payment.php?id=${paymentId}`)
                .then(response => response.json())
                .then(data => {
                    const receiptHtml = `
                        <div class="text-center mb-6">
                            <h2 class="text-2xl font-bold text-gray-800">Resort Management</h2>
                            <p class="text-gray-600">Payment Receipt</p>
                        </div>
                        <div class="border-t border-b border-gray-300 py-4 mb-4">
                            <div class="flex justify-between mb-2">
                                <span class="font-medium">Invoice Number:</span>
                                <span>${data.invoice_number}</span>
                            </div>
                            <div class="flex justify-between mb-2">
                                <span class="font-medium">Payment Date:</span>
                                <span>${new Date(data.payment_date).toLocaleDateString()}</span>
                            </div>
                            <div class="flex justify-between mb-2">
                                <span class="font-medium">Amount:</span>
                                <span class="font-bold">₱${parseFloat(data.amount).toFixed(2)}</span>
                            </div>
                            <div class="flex justify-between mb-2">
                                <span class="font-medium">Payment Method:</span>
                                <span>${data.payment_method}</span>
                            </div>
                        </div>
                        <div class="text-center text-sm text-gray-600">
                            <p>Thank you for your payment!</p>
                            <button onclick="window.print()" class="mt-4 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Print Receipt</button>
                            <button onclick="closeReceiptModal()" class="mt-4 ml-2 bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700">Close</button>
                        </div>
                    `;
                    document.getElementById('receiptContent').innerHTML = receiptHtml;
                    document.getElementById('receiptModal').classList.remove('hidden');
                });
        }

        function closeReceiptModal() {
            document.getElementById('receiptModal').classList.add('hidden');
        }

        // Search functionality
        document.getElementById('searchInput').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('#paymentsTable tbody tr');

            rows.forEach(row => {
                const invoice = row.cells[0].textContent.toLowerCase();
                const guest = row.cells[1].textContent.toLowerCase();
                const amount = row.cells[2].textContent.toLowerCase();
                const method = row.cells[3].textContent.toLowerCase();

                if (invoice.includes(searchTerm) || guest.includes(searchTerm) || amount.includes(searchTerm) || method.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    </script>

    <?php if (isset($_GET['logout'])) logout(); ?>
</body>
</html>

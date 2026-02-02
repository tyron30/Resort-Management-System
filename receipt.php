<?php
require_once 'includes/config.php';
require_once 'includes/Database.php';
requireLogin();

if (!isset($_GET['id'])) {
    header('Location: payments.php');
    exit();
}

$db = new Database();

$payment = $db->fetchOne("
    SELECT p.*, b.check_in_date, b.check_out_date, g.first_name, g.last_name, r.room_number, r.type
    FROM payments p
    JOIN bookings b ON p.booking_id = b.id
    JOIN guests g ON b.guest_id = g.id
    JOIN rooms r ON b.room_id = r.id
    WHERE p.id = ?
", [(int)$_GET['id']]);

if (!$payment) {
    header('Location: payments.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Receipt - Resort Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }
        .receipt-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        @media print {
            body {
                background: white !important;
            }
            .receipt-card {
                background: white !important;
                box-shadow: none !important;
                border: 1px solid #e5e7eb !important;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body class="min-h-screen py-8">
    <div class="container mx-auto px-4 max-w-2xl">
        <div class="receipt-card rounded-xl p-8 shadow-lg">
            <!-- Header -->
            <div class="text-center mb-8">
                <div class="flex items-center justify-center mb-4">
                    <i class="fas fa-hotel text-4xl text-blue-600 mr-3"></i>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">Resort Management</h1>
                        <p class="text-gray-600">Professional Resort Services</p>
                    </div>
                </div>
                <div class="border-t border-b border-gray-300 py-4">
                    <h2 class="text-2xl font-bold text-gray-800">PAYMENT RECEIPT</h2>
                </div>
            </div>

            <!-- Receipt Details -->
            <div class="mb-8">
                <div class="grid grid-cols-2 gap-8 mb-6">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-3">Receipt Information</h3>
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Receipt No:</span>
                                <span class="font-medium"><?php echo $payment['invoice_number']; ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Date:</span>
                                <span class="font-medium"><?php echo date('M d, Y', strtotime($payment['payment_date'])); ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Time:</span>
                                <span class="font-medium"><?php echo date('h:i A', strtotime($payment['created_at'])); ?></span>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-3">Guest Information</h3>
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Name:</span>
                                <span class="font-medium"><?php echo $payment['first_name'] . ' ' . $payment['last_name']; ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Room:</span>
                                <span class="font-medium"><?php echo $payment['room_number'] . ' (' . $payment['type'] . ')'; ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Check-in:</span>
                                <span class="font-medium"><?php echo date('M d, Y', strtotime($payment['check_in_date'])); ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Check-out:</span>
                                <span class="font-medium"><?php echo date('M d, Y', strtotime($payment['check_out_date'])); ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Details -->
                <div class="border-t border-gray-300 pt-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Payment Details</h3>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-gray-600">Payment Method:</span>
                            <span class="font-medium px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm">
                                <?php echo $payment['payment_method']; ?>
                            </span>
                        </div>
                        <div class="flex justify-between items-center text-xl">
                            <span class="font-semibold text-gray-800">Total Amount:</span>
                            <span class="font-bold text-green-600">₱<?php echo number_format($payment['amount'], 2); ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="border-t border-gray-300 pt-6">
                <div class="text-center">
                    <p class="text-gray-600 mb-4">
                        Thank you for choosing our resort! We hope you had a wonderful stay.
                    </p>
                    <div class="flex justify-center space-x-8 text-sm text-gray-500">
                        <div>
                            <i class="fas fa-phone mr-1"></i>
                            +1 (555) 123-4567
                        </div>
                        <div>
                            <i class="fas fa-envelope mr-1"></i>
                            info@resortmanagement.com
                        </div>
                        <div>
                            <i class="fas fa-globe mr-1"></i>
                            www.resortmanagement.com
                        </div>
                    </div>
                </div>
            </div>

            <!-- Print Button -->
            <div class="text-center mt-8 no-print">
                <button onclick="window.print()" class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 transition mr-4">
                    <i class="fas fa-print mr-2"></i>Print Receipt
                </button>
                <button onclick="window.close()" class="bg-gray-600 text-white px-8 py-3 rounded-lg hover:bg-gray-700 transition">
                    <i class="fas fa-times mr-2"></i>Close
                </button>
            </div>
        </div>
    </div>

    <script>
        // Auto-print when page loads (optional)
        // window.onload = function() {
        //     window.print();
        // };
    </script>
</body>
</html>

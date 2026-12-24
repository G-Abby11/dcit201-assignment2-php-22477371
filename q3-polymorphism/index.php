<?php
declare(strict_types=1);

/*
 * Name: Gausu Abiba
 * Student ID: 22477371
 * Course: DCIT 201
 * Question: 3 - Polymorphism Test
 */

require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/Checkout.php';

echo "===== CHECKOUT PAYMENT TEST =====\n\n";

// Create the payment methods
$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567812345678"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];

// Process each payment
$totalFees = 0.0;

foreach ($payments as $payment) {
    echo checkout($payment, 200.00) . "\n";

    $totalFees += $payment->getFee(200.00);
}

// Display total fees
echo "\nTotal Fees: GHS " . number_format($totalFees, 2) . "\n";

// Test invalid mobile money number
echo "\n===== ERROR TEST =====\n";

try {
    new MobileMoney(Network::MTN, "12345");
} catch (InvalidArgumentException $e) {
    echo "Invalid mobile money number rejected: ";
    echo $e->getMessage() . "\n";
}

echo "\n===== TESTING COMPLETE =====\n";
<?php
declare(strict_types=1);

// Name: ETORNAM WUGAH
// Student ID: 22458421
// Question 3: Polymorphism

require_once 'Network.php';
require_once 'PaymentMethod.php';
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        "%s | Amount: GHS %.2f | Fee: GHS %.2f | Total: GHS %.2f",
        $method->getName(),
        $amount,
        $fee,
        $total
    );
}

echo "CAMPUS SHOP PAYMENT CHECKOUT\n";
echo "----------------------------\n";

$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567890123456"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];

$totalFees = 0.0;

foreach ($payments as $payment) {
    echo checkout($payment, 200.00) . "\n";
    $totalFees += $payment->getFee(200.00);
}

echo "\nTOTAL FEES: GHS " . number_format($totalFees, 2) . "\n";

// Test invalid mobile number
echo "\nINVALID MOBILE MONEY TEST\n";

try {
    $invalidPayment = new MobileMoney(Network::MTN, "12345");
} catch (InvalidArgumentException $e) {
    echo "Rejected: " . $e->getMessage() . "\n";
}

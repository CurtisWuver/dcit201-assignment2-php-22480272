<?php
declare(strict_types=1);

/*
 * Name: Curtis Kafui Wuver
 * Student ID: 22480272
 * Question 3: Polymorphism - test program
 */

require_once __DIR__ . "/Network.php";
require_once __DIR__ . "/PaymentMethod.php";
require_once __DIR__ . "/MobileMoney.php";
require_once __DIR__ . "/CardPayment.php";
require_once __DIR__ . "/CashPayment.php";
require_once __DIR__ . "/BankTransfer.php";

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;
    return "Amount GHS " . number_format($amount, 2)
        . " | " . $method->getName()
        . " | Fee GHS " . number_format($fee, 2)
        . " | Total GHS " . number_format($total, 2);
}

$methods = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("4539123456781234"),
    new CashPayment(),
    new BankTransfer("GCB Bank"),
];

echo "Networks: ";
foreach (Network::cases() as $network) {
    echo $network->value . " ";
}
echo PHP_EOL . PHP_EOL;

echo "Checkout for GHS 200.00:" . PHP_EOL;
$totalFees = 0.0;
foreach ($methods as $method) {
    echo checkout($method, 200.00) . PHP_EOL;
    $totalFees = $totalFees + $method->getFee(200.00);
}
echo PHP_EOL;
echo "Total fees: GHS " . number_format($totalFees, 2) . PHP_EOL;
echo PHP_EOL;

echo "Invalid mobile money number:" . PHP_EOL;
try {
    new MobileMoney(Network::Telecel, "241234567");
} catch (InvalidArgumentException $e) {
    echo "InvalidArgumentException: " . $e->getMessage() . PHP_EOL;
}

echo "Invalid mobile money number not starting with 0:" . PHP_EOL;
try {
    new MobileMoney(Network::AirtelTigo, "5012345678");
} catch (InvalidArgumentException $e) {
    echo "InvalidArgumentException: " . $e->getMessage() . PHP_EOL;
}

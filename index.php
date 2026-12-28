<?php
declare(strict_types=1);
// Name: Boakye Vanessa Sedinam | Student ID: 22442108 | Question 3: Polymorphism

require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;
    return sprintf(
        'Amount: GHS %.2f | Method: %s | Fee: GHS %.2f | Total: GHS %.2f',
        $amount,
        $method->getName(),
        $fee,
        $total
    );
}

echo "=== Q3: Checkout Payment Methods ===" . PHP_EOL;

$amount = 200.00;
$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4532-1111-2222-9876'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$totalFees = 0.0;
foreach ($methods as $method) {
    echo checkout($method, $amount) . PHP_EOL;
    $totalFees += $method->getFee($amount);
}

echo PHP_EOL . sprintf('Total of all fees: GHS %.2f', $totalFees) . PHP_EOL;

try {
    new MobileMoney(Network::Telecel, '12345');
} catch (InvalidArgumentException $e) {
    echo "Caught invalid MoMo number: " . $e->getMessage() . PHP_EOL;
}

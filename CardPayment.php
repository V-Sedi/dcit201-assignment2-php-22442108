<?php
declare(strict_types=1);
// Name: Boakye Vanessa Sedinam | Student ID: 22442108 | Question 3: Polymorphism

require_once __DIR__ . '/PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    private string $cardNumber;

    public function __construct(string $cardNumber)
    {
        $digits = preg_replace('/\D/', '', $cardNumber) ?? '';
        if (strlen($digits) < 4) {
            throw new InvalidArgumentException('Card number must have at least 4 digits.');
        }
        $this->cardNumber = $digits;
    }

    public function getName(): string
    {
        $lastFour = substr($this->cardNumber, -4);
        return "Card ending in {$lastFour}";
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.025, 2);
    }
}

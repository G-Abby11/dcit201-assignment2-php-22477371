<?php
declare(strict_types=1);

/*
 * Name: Gausu Abiba
 * Student ID: 22477371
 * Course: DCIT 201
 * Question: 3 - Polymorphism
 */

class CardPayment implements PaymentMethod
{
    private string $cardNumber;

    public function __construct(string $cardNumber)
    {
        if (!preg_match('/^\d+$/', $cardNumber) || strlen($cardNumber) < 4) {
            throw new InvalidArgumentException(
                "Card number must contain at least 4 digits."
            );
        }

        $this->cardNumber = $cardNumber;
    }

    public function getName(): string
    {
        return "Card ending in " . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}
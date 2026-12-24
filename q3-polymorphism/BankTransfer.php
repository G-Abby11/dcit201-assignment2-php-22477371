<?php
declare(strict_types=1);

/*
 * Name: Gausu Abiba
 * Student ID: 22477371
 * Course: DCIT 201
 * Question: 3 - Polymorphism
 */

class BankTransfer implements PaymentMethod
{
    public function __construct(
        private string $bankName
    ) {
        if (trim($bankName) === '') {
            throw new InvalidArgumentException(
                "Bank name cannot be empty."
            );
        }
    }

    public function getName(): string
    {
        return "Bank Transfer (" . $this->bankName . ")";
    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}
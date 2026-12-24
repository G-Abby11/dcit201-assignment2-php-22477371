<?php
declare(strict_types=1);

/*
 * Name: Gausu Abiba
 * Student ID: 22477371
 * Course: DCIT 201
 * Question: 3 - Polymorphism
 */

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
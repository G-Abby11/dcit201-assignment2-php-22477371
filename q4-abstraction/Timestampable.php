<?php
declare(strict_types=1);

/*
 * Name: Gausu Abiba
 * Student ID: 22477371
 * Course: DCIT 201
 * Question: 4 - Abstraction
 */

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}
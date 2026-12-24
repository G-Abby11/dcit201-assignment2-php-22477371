<?php
declare(strict_types=1);

/*
 * Name: Gausu Abiba
 * Student ID: 22477371
 * Course: DCIT 201
 * Question: 4 - Abstraction
 */

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
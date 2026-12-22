<?php
// Name: Alex Kwesi Adjei | Student ID: 22494038 | Question 3
declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}

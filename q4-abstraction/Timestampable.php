<?php
// Name: Alex Kwesi Adjei | Student ID: 22494038 | Question 4
declare(strict_types=1);

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on $date";
    }
}

<?php
// Name: Alex Kwesi Adjei | Student ID: 22494038 | Question 4
declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}

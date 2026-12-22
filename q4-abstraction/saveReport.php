<?php
// Name: Alex Kwesi Adjei | Student ID: 22494038 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $folder = __DIR__ . '/output';
    if (!is_dir($folder) && !mkdir($folder, 0775, true)) {
        throw new RuntimeException('Could not create the output folder.');
    }

    $path = "output/$basename." . $e->getFileExtension();
    if (file_put_contents(__DIR__ . "/$path", $e->export($rows)) === false) {
        throw new RuntimeException("Could not save $path.");
    }

    return $path;
}

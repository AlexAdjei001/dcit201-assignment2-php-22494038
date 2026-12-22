<?php
// Name: Alex Kwesi Adjei | Student ID: 22494038 | Question 1
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

header('Content-Type: text/plain');

$record = new StudentRecord('12345678', '  Ama Mensah  ');
echo "Student: {$record->getName()} ({$record->studentId})\n\n";

function tryAdd(StudentRecord $record, string $code, float $score): void
{
    $result = $record->addScore($code, $score) ? 'added' : 'rejected';
    echo "$code = $score: $result\n";
}

echo "Valid scores\n";
tryAdd($record, 'DCIT 201', 84);
tryAdd($record, 'DCIT 203', 79.5);
tryAdd($record, 'MATH 223', 62);

echo "\nInvalid scores\n";
tryAdd($record, 'DCIT 205', 105); // above 100
tryAdd($record, 'DCIT 201', 70);  // duplicate
tryAdd($record, 'dcit201', 70);   // bad format

echo "\nCourses: {$record->getCourseCount()}\n";
echo "Average: {$record->getAverage()}\n\n";

foreach (['DCIT 201', 'DCIT 203', 'MATH 223', 'STAT 111'] as $code) {
    echo "$code grade: {$record->getGrade($code)}\n";
}

echo "\nProtection tests\n";

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Empty name: {$e->getMessage()}\n";
}

try {
    $record->scores['DCIT 201'] = 100;
} catch (Error $e) {
    echo "Outside access: {$e->getMessage()}\n";
}

try {
    $record->studentId = '87654321';
} catch (Error $e) {
    echo "Changing ID: {$e->getMessage()}\n";
}

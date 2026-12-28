<?php
declare(strict_types=1);
// Name: Boakye Vanessa Sedinam | Student ID: 22442108 | Question 1: Encapsulation

require_once __DIR__ . '/StudentRecord.php';

echo "=== Q1: Student Academic Record ===" . PHP_EOL;

$record = new StudentRecord('22442108', 'Boakye Vanessa Sedinam');
echo "Student: {$record->getName()} (ID: {$record->studentId})" . PHP_EOL;

echo "Add DCIT 201 (84.5): " . ($record->addScore('DCIT 201', 84.5) ? 'true' : 'false') . PHP_EOL;
echo "Add MATH 223 (76.0): " . ($record->addScore('MATH 223', 76.0) ? 'true' : 'false') . PHP_EOL;
echo "Add STAT 221 (68.0): " . ($record->addScore('STAT 221', 68.0) ? 'true' : 'false') . PHP_EOL;

echo "Add score > 100 (ECON 211, 105): " . ($record->addScore('ECON 211', 105.0) ? 'true' : 'false') . PHP_EOL;
echo "Add duplicate (DCIT 201, 90): " . ($record->addScore('DCIT 201', 90.0) ? 'true' : 'false') . PHP_EOL;
echo "Add bad code (dcit201, 70): " . ($record->addScore('dcit201', 70.0) ? 'true' : 'false') . PHP_EOL;

echo "Courses added: {$record->getCourseCount()}" . PHP_EOL;
echo "Average score: " . number_format($record->getAverage(), 2) . PHP_EOL;
echo "Grade DCIT 201: {$record->getGrade('DCIT 201')}" . PHP_EOL;
echo "Grade MATH 223: {$record->getGrade('MATH 223')}" . PHP_EOL;
echo "Grade STAT 221: {$record->getGrade('STAT 221')}" . PHP_EOL;
echo "Grade PHYS 201 (not added): {$record->getGrade('PHYS 201')}" . PHP_EOL;

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Caught empty name error: " . $e->getMessage() . PHP_EOL;
}

try {
    /** @phpstan-ignore-next-line */
    echo $record->scores['DCIT 201'];
} catch (Error $e) {
    echo "Caught private \$scores access error: " . $e->getMessage() . PHP_EOL;
}

try {
    /** @phpstan-ignore-next-line */
    $record->studentId = '99999999';
} catch (Error $e) {
    echo "Caught readonly \$studentId error: " . $e->getMessage() . PHP_EOL;
}

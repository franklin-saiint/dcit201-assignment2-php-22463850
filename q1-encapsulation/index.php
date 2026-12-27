<?php
// Name: Emmanuel Anane | Student ID: 22463850 | Question 1
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

// shows true or false as words
function show(string $label, bool $result): void
{
    echo $label . ': ' . ($result ? 'true' : 'false') . PHP_EOL;
}

$record = new StudentRecord('22463850', '  Emmanuel Anane  ');
echo "Record for {$record->getName()} ({$record->studentId})" . PHP_EOL;
echo 'Average with no scores: ' . number_format($record->getAverage(), 2) . PHP_EOL;

show('Add DCIT 201 = 82', $record->addScore('DCIT 201', 82));
show('Add DCIT 203 = 76.5', $record->addScore('DCIT 203', 76.5));
show('Add MATH 223 = 64', $record->addScore('MATH 223', 64));
show('Add STAT 221 = 101', $record->addScore('STAT 221', 101));
show('Add STAT 221 = -1', $record->addScore('STAT 221', -1));
show('Add DCIT 201 again', $record->addScore('DCIT 201', 90));
show('Add dcit201', $record->addScore('dcit201', 70));

echo 'Score for DCIT 203: ' . $record->getScore('DCIT 203') . PHP_EOL;
echo 'Course count: ' . $record->getCourseCount() . PHP_EOL;
echo 'Average: ' . number_format($record->getAverage(), 2) . PHP_EOL;

foreach (['DCIT 201', 'DCIT 203', 'MATH 223', 'STAT 221'] as $course) {
    echo "Grade for $course: " . $record->getGrade($course) . PHP_EOL;
}

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo 'Empty name rejected: ' . $e->getMessage() . PHP_EOL;
}

try {
    new StudentRecord('123', 'Test Student');
} catch (InvalidArgumentException $e) {
    echo 'Bad ID rejected: ' . $e->getMessage() . PHP_EOL;
}

try {
    echo count($record->scores);
} catch (Error $e) {
    echo 'Access blocked: ' . $e->getMessage() . PHP_EOL;
}

try {
    $record->studentId = '11111111';
} catch (Error $e) {
    echo 'Change blocked: ' . $e->getMessage() . PHP_EOL;
}

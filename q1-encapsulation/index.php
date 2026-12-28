<?php
// Name: Djangmatey Raphael Kofi | Student ID: 22446517 | Question 1
declare(strict_types=1);

require 'StudentRecord.php';

$student = new StudentRecord('12345678', '  Ama Mensah  ');
echo "Name: " . $student->getName() . PHP_EOL;
echo "ID: " . $student->studentId . PHP_EOL;
echo "Average with no scores: " . $student->getAverage() . PHP_EOL;

// var_export prints true or false
echo "Add DCIT 201, 85: " . var_export($student->addScore('DCIT 201', 85), true) . PHP_EOL;
echo "Add MATH 223, 72: " . var_export($student->addScore('MATH 223', 72), true) . PHP_EOL;
echo "Add STAT 111, 64.5: " . var_export($student->addScore('STAT 111', 64.5), true) . PHP_EOL;

echo "Score above 100: " . var_export($student->addScore('UGRC 110', 120), true) . PHP_EOL;
echo "Duplicate course: " . var_export($student->addScore('DCIT 201', 90), true) . PHP_EOL;
echo "Bad course code: " . var_export($student->addScore('dcit201', 50), true) . PHP_EOL;

echo "DCIT 201 score: " . $student->getScore('DCIT 201') . PHP_EOL;
echo "Courses: " . $student->getCourseCount() . PHP_EOL;
echo "Average: " . $student->getAverage() . PHP_EOL;

foreach (['DCIT 201', 'MATH 223', 'STAT 111', 'UGRC 110'] as $code) {
    echo "Grade for $code: " . $student->getGrade($code) . PHP_EOL;
}

try {
    $student->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . PHP_EOL;
}

try {
    new StudentRecord('123', 'Kofi');
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . PHP_EOL;
}

try {
    echo $student->scores['DCIT 201'];
} catch (Error $e) {
    echo "Error: " . $e->getMessage() . PHP_EOL;
}

try {
    $student->studentId = '87654321';
} catch (Error $e) {
    echo "Error: " . $e->getMessage() . PHP_EOL;
}
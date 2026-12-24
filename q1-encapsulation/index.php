<?php
declare(strict_types=1);

/*
 * Name: Gausu Abiba
 * Student ID: 22477371
 * Course: DCIT 201
 * Question: 1 - Encapsulation Test
 */

require_once __DIR__ . '/StudentRecord.php';

echo "===== STUDENT ACADEMIC RECORD TEST =====\n\n";

$student = new StudentRecord("22477371", "Gausu Abiba");

echo "Student ID: " . $student->studentId . "\n";
echo "Student Name: " . $student->getName() . "\n\n";

echo "Adding DCIT 201: ";
var_dump($student->addScore("DCIT 201", 85.0));

echo "Adding STAT 112: ";
var_dump($student->addScore("STAT 112", 75.0));

echo "Adding MATH 126: ";
var_dump($student->addScore("MATH 126", 65.0));

echo "\nAdding score above 100: ";
var_dump($student->addScore("ECON 102", 110.0));

echo "Adding duplicate course: ";
var_dump($student->addScore("DCIT 201", 90.0));

echo "Adding invalid course code: ";
var_dump($student->addScore("dcit201", 80.0));

echo "\n===== ACADEMIC RESULTS =====\n";

echo "DCIT 201 Score: " . $student->getScore("DCIT 201") . "\n";
echo "DCIT 201 Grade: " . $student->getGrade("DCIT 201") . "\n";
echo "STAT 112 Grade: " . $student->getGrade("STAT 112") . "\n";
echo "MATH 126 Grade: " . $student->getGrade("MATH 126") . "\n";
echo "Missing Course Grade: " . $student->getGrade("UGRC 110") . "\n";
echo "Total Courses: " . $student->getCourseCount() . "\n";
echo "Average Score: " . $student->getAverage() . "\n";

echo "\n===== ERROR TESTS =====\n";

try {
    new StudentRecord("1234", "Invalid Student");
} catch (InvalidArgumentException $e) {
    echo "Invalid student ID rejected: " . $e->getMessage() . "\n";
}

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Empty name rejected: " . $e->getMessage() . "\n";
}

try {
    $student->scores;
} catch (Error $e) {
    echo "Private scores protected.\n";
}

try {
    $student->studentId = "12345678";
} catch (Error $e) {
    echo "Readonly student ID protected.\n";
}

$emptyStudent = new StudentRecord("12345678", "Empty Student");
echo "Average with no scores: " . $emptyStudent->getAverage() . "\n";

echo "\n===== TESTING COMPLETE =====\n";
<?php
declare(strict_types=1);

// Name: ETORNAM WUGAH
// Student ID: 22458421
// Question 1: Encapsulation

require_once 'StudentRecord.php';
$student = new StudentRecord("12345678", "Etornam Wugah");

echo "STUDENT ACADEMIC RECORD\n";
echo "-----------------------\n";

echo "Student ID: " . $student->studentId . "\n";
echo "Student Name: " . $student->getName() . "\n";
echo "\nADDING COURSE SCORES\n";

var_dump($student->addScore("DCIT 201", 85));
var_dump($student->addScore("MATH 223", 76));
var_dump($student->addScore("STAT 211", 68));
var_dump($student->addScore("DCIT 205", 55));

echo "\nTESTING INVALID ENTRIES\n";

var_dump($student->addScore("DCIT 210", 105));
var_dump($student->addScore("DCIT 201", 90));
var_dump($student->addScore("DCIT201", 80));
var_dump($student->addScore("MATH 224", -5));

echo "\nACADEMIC SUMMARY\n";

echo "Number of Courses: " . $student->getCourseCount() . "\n";
echo "Average Score: " . $student->getAverage() . "\n";

echo "\nCOURSE GRADES\n";

echo "DCIT 201: " . $student->getGrade("DCIT 201") . "\n";
echo "MATH 223: " . $student->getGrade("MATH 223") . "\n";
echo "STAT 211: " . $student->getGrade("STAT 211") . "\n";
echo "DCIT 205: " . $student->getGrade("DCIT 205") . "\n";
echo "DCIT 299: " . $student->getGrade("DCIT 299") . "\n";

echo "\nTESTING ENCAPSULATION\n";

// Test empty name
try {
    $student->setName("");
} catch (InvalidArgumentException $e) {
    echo "Empty name rejected: " . $e->getMessage() . "\n";
}

// Test private scores
try {
    var_dump($student->scores);
} catch (Error $e) {
    echo "Private scores protected: " . $e->getMessage() . "\n";
}

// Test readonly student ID
try {
    $student->studentId = "87654321";
} catch (Error $e) {
    echo "Readonly ID protected: " . $e->getMessage() . "\n";
}
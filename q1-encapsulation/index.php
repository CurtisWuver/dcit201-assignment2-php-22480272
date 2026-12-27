<?php
declare(strict_types=1);

/*
 * Name: Curtis Kafui Wuver
 * Student ID: 22480272
 * Question 1: Encapsulation - test program
 */

require_once __DIR__ . "/StudentRecord.php";

$record = new StudentRecord("22480272", "  Curtis Wuver  ");
echo "Student: " . $record->getName() . " (" . $record->studentId . ")" . PHP_EOL;
echo PHP_EOL;

echo "Adding scores:" . PHP_EOL;
echo "DCIT 201 = 78.5 -> " . var_export($record->addScore("DCIT 201", 78.5), true) . PHP_EOL;
echo "DCIT 203 = 64 -> " . var_export($record->addScore("DCIT 203", 64.0), true) . PHP_EOL;
echo "DCIT 205 = 90 -> " . var_export($record->addScore("DCIT 205", 90.0), true) . PHP_EOL;
echo "DCIT 207 = 44 -> " . var_export($record->addScore("DCIT 207", 44.0), true) . PHP_EOL;
echo "DCIT 209 = 55 -> " . var_export($record->addScore("DCIT 209", 55.0), true) . PHP_EOL;
echo PHP_EOL;

echo "Rejected:" . PHP_EOL;
echo "DCIT 211 = 101 -> " . var_export($record->addScore("DCIT 211", 101.0), true) . PHP_EOL;
echo "DCIT 201 again = 60 -> " . var_export($record->addScore("DCIT 201", 60.0), true) . PHP_EOL;
echo "DCIT201 = 70 -> " . var_export($record->addScore("DCIT201", 70.0), true) . PHP_EOL;
echo "dcit 201 = 70 -> " . var_export($record->addScore("dcit 201", 70.0), true) . PHP_EOL;
echo "DCIT 2012 = 70 -> " . var_export($record->addScore("DCIT 2012", 70.0), true) . PHP_EOL;
echo PHP_EOL;

echo "Course count: " . $record->getCourseCount() . PHP_EOL;
echo "Average: " . $record->getAverage() . PHP_EOL;
echo "Score for DCIT 205: " . $record->getScore("DCIT 205") . PHP_EOL;
echo PHP_EOL;

echo "Grades:" . PHP_EOL;
echo "DCIT 201: " . $record->getGrade("DCIT 201") . PHP_EOL;
echo "DCIT 203: " . $record->getGrade("DCIT 203") . PHP_EOL;
echo "DCIT 205: " . $record->getGrade("DCIT 205") . PHP_EOL;
echo "DCIT 207: " . $record->getGrade("DCIT 207") . PHP_EOL;
echo "DCIT 209: " . $record->getGrade("DCIT 209") . PHP_EOL;
echo "DCIT 999: " . $record->getGrade("DCIT 999") . PHP_EOL;
echo PHP_EOL;

echo "setName trims: ";
$record->setName("  Ama Mensah  ");
echo "[" . $record->getName() . "]" . PHP_EOL;
echo PHP_EOL;

echo "Empty name:" . PHP_EOL;
try {
    $record->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "InvalidArgumentException: " . $e->getMessage() . PHP_EOL;
}

echo "Bad student ID:" . PHP_EOL;
try {
    new StudentRecord("2248027", "Kofi Boateng");
} catch (InvalidArgumentException $e) {
    echo "InvalidArgumentException: " . $e->getMessage() . PHP_EOL;
}

echo "Reading scores from outside:" . PHP_EOL;
try {
    echo $record->scores["DCIT 201"] . PHP_EOL;
} catch (Error $e) {
    echo "Error: " . $e->getMessage() . PHP_EOL;
}

echo "Changing the student ID:" . PHP_EOL;
try {
    $record->studentId = "99999999";
} catch (Error $e) {
    echo "Error: " . $e->getMessage() . PHP_EOL;
}

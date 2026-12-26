<?php

require_once 'StudentRecord.php';

try {
    // Create student record
    $student = new StudentRecord("22459701", "Henry Ofosu Hene");

    echo "<h2>Student Academic Record</h2>";

    echo "Student ID: " . $student->studentId . "<br>";
    echo "Student Name: " . $student->getName() . "<br><br>";

    // Add valid scores
    echo "<h3>Adding Scores</h3>";

    var_dump($student->addScore("DCIT 201", 85));
    echo "<br>";

    var_dump($student->addScore("DCIT 202", 78));
    echo "<br>";

    var_dump($student->addScore("DCIT 203", 65));
    echo "<br>";

    // Test invalid scores
    echo "<h3>Testing Invalid Scores</h3>";

    echo "Score above 100: ";
    var_dump($student->addScore("DCIT 204", 110));
    echo "<br>";

    echo "Duplicate course: ";
    var_dump($student->addScore("DCIT 201", 90));
    echo "<br>";

    echo "Badly formatted course code: ";
    var_dump($student->addScore("dcit201", 80));
    echo "<br>";

    // Display average
    echo "<h3>Academic Performance</h3>";

    echo "Number of Courses: " . $student->getCourseCount() . "<br>";
    echo "Average Score: " . $student->getAverage() . "<br><br>";

    // Display grades
    echo "<h3>Course Grades</h3>";

    echo "DCIT 201: " . $student->getGrade("DCIT 201") . "<br>";
    echo "DCIT 202: " . $student->getGrade("DCIT 202") . "<br>";
    echo "DCIT 203: " . $student->getGrade("DCIT 203") . "<br>";
    echo "DCIT 204: " . $student->getGrade("DCIT 204") . "<br>";

    // Test empty name
    echo "<h3>Testing Encapsulation</h3>";

    try {
        $student->setName("   ");
    } catch (InvalidArgumentException $e) {
        echo "Empty name rejected: " . $e->getMessage() . "<br>";
    }

    // Test private scores
    try {
        $student->scores;
    } catch (Error $e) {
        echo "Private scores protected: " . $e->getMessage() . "<br>";
    }

    // Test readonly student ID
    try {
        $student->studentId = "22459702";
    } catch (Error $e) {
        echo "Student ID protected: " . $e->getMessage() . "<br>";
    }

} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage();
}

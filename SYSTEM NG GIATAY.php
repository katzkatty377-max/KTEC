
<?php

// STUDENT GRADE MANAGEMENT SYSTEM

$students = [];
$choice = 0;

// Function to calculate average
function calculateAverage($grade1, $grade2, $grade3) {
    $average = ($grade1 + $grade2 + $grade3) / 3;
    return $average;
}

// Function to check student result
function checkResult($average) {
    if ($average >= 75) {
        return "PASSED";
    } else {
        return "FAILED";
    }
}

// Main Menu
do {

    echo "\n================================\n";
    echo "     STUDENT GRADE SYSTEM\n";
    echo "================================\n";
    echo "1. Add Student\n";
    echo "2. View All Students\n";
    echo "3. Search Student\n";
    echo "4. Update Student\n";
    echo "5. Exit\n";
    echo "================================\n";

    echo "Enter your choice: ";
    $choice = intval(trim(fgets(STDIN)));

    switch ($choice) {

        // ADD STUDENT
        case 1:

            echo "\nEnter student name: ";
            $name = trim(fgets(STDIN));

            echo "Enter first grade: ";
            $grade1 = floatval(trim(fgets(STDIN)));

            echo "Enter second grade: ";
            $grade2 = floatval(trim(fgets(STDIN)));

            echo "Enter third grade: ";
            $grade3 = floatval(trim(fgets(STDIN)));

            $students[] = [
                "name" => $name,
                "grade1" => $grade1,
                "grade2" => $grade2,
                "grade3" => $grade3
            ];

            echo "\nStudent added successfully!\n";

            break;


        // VIEW ALL STUDENTS
        case 2:

            echo "\n================================\n";
            echo "       STUDENT RECORDS\n";
            echo "================================\n";

            if (count($students) == 0) {

                echo "No student records found.\n";

            } else {

                foreach ($students as $student) {

                    $average = calculateAverage(
                        $student["grade1"],
                        $student["grade2"],
                        $student["grade3"]
                    );

                    $result = checkResult($average);

                    echo "\nName: " . $student["name"] . "\n";
                    echo "Grade 1: " . $student["grade1"] . "\n";
                    echo "Grade 2: " . $student["grade2"] . "\n";
                    echo "Grade 3: " . $student["grade3"] . "\n";
                    echo "Average: " . number_format($average, 2) . "\n";
                    echo "Result: " . $result . "\n";

                    echo "-------------------------------\n";
                }

                echo "\nTotal Students: " . count($students) . "\n";
            }

            break;


        // SEARCH STUDENT
        case 3:

            echo "\nEnter student name to search: ";
            $searchName = trim(fgets(STDIN));

            $found = false;

            foreach ($students as $student) {

                if (strtolower($student["name"]) == strtolower($searchName)) {

                    $average = calculateAverage(
                        $student["grade1"],
                        $student["grade2"],
                        $student["grade3"]
                    );

                    $result = checkResult($average);

                    echo "\nStudent Found!\n";
                    echo "Name: " . $student["name"] . "\n";
                    echo "Average: " . number_format($average, 2) . "\n";
                    echo "Result: " . $result . "\n";

                    $found = true;

                    break;
                }
            }

            if ($found == false) {
                echo "\nStudent not found!\n";
            }

            break;


        // UPDATE STUDENT
        case 4:

            echo "\nEnter student name to update: ";
            $oldName = trim(fgets(STDIN));

            $found = false;

            foreach ($students as $index => $student) {

                if (strtolower($student["name"]) == strtolower($oldName)) {

                    echo "Enter new student name: ";
                    $newName = trim(fgets(STDIN));

                    $students[$index]["name"] = $newName;

                    echo "\nStudent information updated!\n";

                    $found = true;

                    break;
                }
            }

            if ($found == false) {
                echo "\nStudent not found!\n";
            }

            break;


        // EXIT
        case 5:

            echo "\nThank you for using\n";
            echo "Student Grade Management System!\n";

            break;


        // INVALID CHOICE
        default:

            echo "\nInvalid choice! Please try again.\n";

            break;
    }

} while ($choice != 5);

?>
